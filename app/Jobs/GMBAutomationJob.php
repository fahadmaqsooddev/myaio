<?php
namespace App\Jobs;

use App\Http\Controllers\Api\GMBContentController;
use App\Models\GMBAutomationAnswer;
use App\Models\GMBAutomationPost;
use App\Models\GMBAutomationQuestion;
use App\Models\User;
use App\Services\GoogleBusinessService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GMBAutomationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 600;
    public $tries   = 3;

    protected int $userId;
    protected ?string $accountId;
    protected ?string $locationId;
    protected string $action;
    protected array $payload;

    public function __construct(int $userId, ?string $accountId, ?string $locationId, string $action, array $payload = [])
    {
        $this->userId     = $userId;
        $this->accountId  = $accountId;
        $this->locationId = $locationId;
        $this->action     = $action;
        $this->payload    = $payload;
    }

    public function handle(): void
    {
        Log::info('GMBAutomationJob:start', [
            'user_id'      => $this->userId,
            'account_id'   => $this->accountId,
            'location_id'  => $this->locationId,
            'payload_keys' => array_keys($this->payload),
        ]);
        $user = User::find($this->userId);
        if (! $user) {
            Log::warning('GMBAutomationJob: user not found', ['user_id' => $this->userId]);
            return;
        }

        $svc = new GoogleBusinessService();

        $profile = \App\Models\Profile::where('user_id', $user->id)->first();
        if (! $profile) {
            Log::warning('GMBAutomationJob:profile_not_found', ['user_id' => $this->userId]);
            return;
        }

        if (empty($this->accountId) || empty($this->locationId)) {
            $gbp = \App\Models\GoogleBusinessProfile::where('profile_id', $profile->id)->first();
            if (! $gbp || empty($gbp->account_id) || empty($gbp->location_id)) {
                Log::warning('GMBAutomationJob:gbp_not_found', ['user_id' => $this->userId]);
                return;
            }
            $this->accountId  = $gbp->account_id;
            $this->locationId = $gbp->location_id;
        }

        $gbpRecord = \App\Models\GoogleBusinessProfile::where('profile_id', $profile->id)->first();
        $gbpId     = $gbpRecord ? $gbpRecord->id : null;

        $this->accountId  = str_replace('accounts/', '', $this->accountId);
        $this->locationId = str_replace('locations/', '', $this->locationId);

        Log::info('GMBAutomationJob:resolved_gbp', [
            'user_id'     => $this->userId,
            'account_id'  => $this->accountId,
            'location_id' => $this->locationId,
        ]);

        $keywords = $this->getUserKeywords($user->id);

        // 1) Create one post
        try {

            $intents = ['Educational', 'Marketing/Promotional', 'Announcement', 'Event',
                'Customer Engagement', 'Seasonal/Holiday', 'FAQ/Informational', 'Community/CSR'];
            $selectedIntent = $intents[array_rand($intents)];

            $postData = $this->generateAIContent('post', $profile->id, [
                'intent'          => $selectedIntent,
                'target_keywords' => $keywords,
            ]);

            if ($postData['success']) {
                $postContent = $postData['content'];

                Log::info('GMBAutomationJob:post_ai_generated', [
                    'user_id'         => $this->userId,
                    'intent'          => $selectedIntent,
                    'content_preview' => substr($postContent, 0, 100),
                ]);

                // Step 2: Generate image based on post content
                $imageResult = $this->generateImageForPost($postContent, $profile->id);

                $imageUrl      = null;
                $imageRecordId = null;

                if ($imageResult && is_array($imageResult)) {
                    $imageUrl      = $imageResult['url'] ?? null;
                    $imageRecordId = $imageResult['record_id'] ?? null;
                } elseif ($imageResult && is_string($imageResult)) {
                    $imageUrl      = $imageResult;
                    $imageRecordId = null;
                }

                $postResp = $svc->createPost(
                    $user,
                    $this->accountId,
                    $this->locationId,
                    $postContent,
                    $imageUrl,
                    'STANDARD'
                );

                Log::info('GMBAutomationJob:create_post_response', [
                    'user_id'   => $this->userId,
                    'success'   => $postResp['success'] ?? false,
                    'has_image' => ! empty($imageUrl),
                ]);

                if ($postResp['success'] ?? false) {
                    try {
                        GMBAutomationPost::create([
                            'user_id'                    => $this->userId,
                            'google_business_profile_id' => $gbpId,
                            'gbp_account_id'             => $this->accountId,
                            'gbp_location_id'            => $this->locationId,
                            'gmb_post_id'                => basename($postResp['data']['name'] ?? null),
                            'gmb_post_name'              => $postResp['data']['name'] ?? null,
                            'intent'                     => $selectedIntent,
                            'post_content'               => $postContent,
                            'target_keywords'            => $keywords,
                            'image_url'                  => $imageUrl,
                            'image_record_id'            => $imageRecordId,
                            'status'                     => 'success',
                            'gmb_response'               => $postResp,
                            'posted_at'                  => now(),
                        ]);
                        Log::info('GMBAutomationJob:post_stored_in_db', ['user_id' => $this->userId]);
                    } catch (\Exception $e) {
                        Log::error('GMBAutomationJob:post_storage_failed', [
                            'user_id' => $this->userId,
                            'error'   => $e->getMessage(),
                        ]);
                    }
                }

                try {
                    cache()->put("gmb_last_post_response_{$this->userId}", $postResp, now()->addHours(6));
                } catch (\Throwable $e) {
                    // ignore cache errors
                }
            }
        } catch (\Throwable $e) {
            Log::warning('GMBAutomationJob: createPost failed', ['user_id' => $this->userId, 'error' => $e->getMessage()]);
        }

        sleep(2);

        // 2) Create THREE FAQs (question + answer pairs)
        for ($qaIteration = 1; $qaIteration <= 3; $qaIteration++) {

        try {
            $qaData = $this->generateAIContent('question_answer', $profile->id, [
                'qa_keywords' => $keywords,
            ]);

            Log::info('GMBAutomationJob:qa_response_debug', [
                'user_id'         => $this->userId,
                'success'         => $qaData['success'] ?? 'missing',
                'iteration'       => $qaIteration,
                'has_questions'   => ! empty($qaData['questions'] ?? []),
                'has_answers'     => ! empty($qaData['answers'] ?? []),
                'questions_count' => count($qaData['questions'] ?? []),
                'answers_count'   => count($qaData['answers'] ?? []),
                'full_response'   => $qaData
            ]);

            if ($qaData['success'] && ! empty($qaData['questions']) && ! empty($qaData['answers'])) {
                $questionText = $qaData['questions'][0];
                $answerText   = $qaData['answers'][0];

                Log::info('GMBAutomationJob:qa_ai_generated', [
                    'user_id'          => $this->userId,
                    'question_preview' => substr($questionText, 0, 100),
                    'iteration' => $qaIteration
                ]);

                $qResp = $svc->createQuestion($user, $this->locationId, $questionText);
                Log::info('GMBAutomationJob:create_question_response', [
                    'user_id'  => $this->userId,
                    'success'  => $qResp['success'] ?? null,
                    'iteration' => $qaIteration,
                    'status'   => $qResp['status'] ?? null,
                    'has_data' => isset($qResp['data']),
                ]);

                $savedQuestionId = null;
                if ($qResp['success'] ?? false) {
                    try {
                        $savedQuestion = GMBAutomationQuestion::create([
                            'user_id'                    => $this->userId,
                            'google_business_profile_id' => $gbpId,
                            'gbp_account_id'             => $this->accountId,
                            'gbp_location_id'            => $this->locationId,
                            'gmb_question_id'            => basename($qResp['data']['name'] ?? null),
                            'gmb_question_name'          => $qResp['data']['name'] ?? null,
                            'question_text'              => $questionText,
                            'target_keywords'            => $keywords,
                            'status'                     => 'success',
                            'gmb_response'               => $qResp,
                            'posted_at'                  => now(),
                        ]);
                        $savedQuestionId = $savedQuestion->id;
                        Log::info('GMBAutomationJob:question_stored_in_db', ['user_id' => $this->userId,'iteration'       => $qaIteration],);
                    } catch (\Exception $e) {
                        Log::error('GMBAutomationJob:question_storage_failed', [
                            'user_id' => $this->userId,
                            'iteration'       => $qaIteration,
                            'error'   => $e->getMessage(),
                        ]);
                    }
                }

                try {cache()->put("gmb_last_question_response_{$this->userId}_iter_{$qaIteration}", $qResp, now()->addHours(6));} catch (\Throwable $e) {}
                $questionName = $qResp['data']['name'] ?? null;

                if (! $questionName) {
                    $list = $svc->listQuestions($user, $this->locationId);
                    if (! empty($list['data']['questions'])) {
                        $questionName = $list['data']['questions'][0]['name'] ?? null;
                    }
                }

                if ($questionName) {
                    $decodedQuestionName = urldecode($questionName);
                    Log::info('GMBAutomationJob:create_answer_attempt', [
                        'user_id'        => $this->userId,
                        'question'       => $decodedQuestionName,
                        'answer_preview' => mb_substr($answerText, 0, 140),
                        'iteration'       => $qaIteration
                    ]);

                    $questionIdOnly = null;
                    if (preg_match('/\/questions\/(.+)$/', $decodedQuestionName, $matches)) {
                        $questionIdOnly = $matches[1];
                    }

                    $aResp = $svc->createAnswer($user, $this->locationId, $questionIdOnly, $answerText);

                    Log::info('GMBAutomationJob:create_answer_response', [
                        'user_id'  => $this->userId,
                        'success'  => $aResp['success'] ?? null,
                        'status'   => $aResp['status'] ?? null,
                        'has_data' => isset($aResp['data']),
                        'iteration'       => $qaIteration
                    ]);
                    if ($aResp['success'] ?? false && $savedQuestionId) {
                        try {
                            GMBAutomationAnswer::create([
                                'user_id'                    => $this->userId,
                                'google_business_profile_id' => $gbpId,
                                'question_id'                => $savedQuestionId,
                                'gbp_account_id'             => $this->accountId,
                                'gbp_location_id'            => $this->locationId,
                                'gmb_answer_id'              => basename($aResp['data']['name'] ?? null),
                                'gmb_answer_name'            => $aResp['data']['name'] ?? null,
                                'answer_text'                => $answerText,
                                'status'                     => 'success',
                                'gmb_response'               => $aResp,
                                'posted_at'                  => now(),
                            ]);
                            Log::info('GMBAutomationJob:answer_stored_in_db', ['user_id' => $this->userId,'iteration'       => $qaIteration]);
                        } catch (\Exception $e) {
                            Log::error('GMBAutomationJob:answer_storage_failed', [
                                'user_id' => $this->userId,
                                'iteration'       => $qaIteration,
                                'error'   => $e->getMessage()
                            ]);
                        }
                    }
                    try {cache()->put("gmb_last_answer_response_{$this->userId}_iter_{$qaIteration}", $aResp, now()->addHours(6));} catch (\Throwable $e) {}
                }
            }
        }catch (\Throwable $e) {
        Log::warning('GMBAutomationJob: create FAQ failed', [
            'user_id' => $this->userId, 
            'iteration' => $qaIteration,
            'error' => $e->getMessage()
        ]);
        continue;
    }

    if ($qaIteration < 3) {
        sleep(3);
    }
}

        sleep(2);

        // 3) Reply to exactly one unanswered review
        try {
            Log::info('GMBAutomationJob:list_reviews_attempt', [
                'user_id' => $this->userId,
            ]);
            $reviews = $svc->listReviews($user, $this->accountId, $this->locationId);
            Log::info('GMBAutomationJob:list_reviews_response', [
                'user_id'  => $this->userId,
                'success'  => $reviews['success'] ?? null,
                'status'   => $reviews['status'] ?? null,
                'has_data' => isset($reviews['data']),
            ]);
            try {cache()->put("gmb_last_reviews_response_{$this->userId}", $reviews, now()->addHours(6));} catch (\Throwable $e) {}
            if (! empty($reviews['data']['reviews'])) {
                Log::info('GMBAutomationJob:list_reviews_count', [
                    'user_id' => $this->userId,
                    'count'   => is_countable($reviews['data']['reviews']) ? count($reviews['data']['reviews']) : 0,
                ]);
                foreach ($reviews['data']['reviews'] as $review) {
                    if (empty($review['reviewReply'])) {
                        $reviewText = trim($review['comment'] ?? '');
                        if (empty($reviewText)) {
                            Log::info('GMBAutomationJob:skipping_review_no_text', [
                                'user_id'    => $this->userId,
                                'review_id'  => $review['reviewId'] ?? null,
                                'has_rating' => isset($review['starRating']),
                            ]);
                            continue;
                        }

                        $replyData = $this->generateAIContent('review_reply', $profile->id, [
                            'review_text' => $review['comment'] ?? '',
                            'rating'      => $review['starRating'] ?? null,
                        ]);

                        if ($replyData['success']) {
                            Log::info('GMBAutomationJob:review_reply_ai_generated', [
                                'user_id'   => $this->userId,
                                'review_id' => $review['reviewId'] ?? null,
                                'rating'    => $review['starRating'] ?? null,
                            ]);
                            $rResp = $svc->replyReview($user, $this->accountId, $this->locationId, $review['reviewId'], $replyData['content']);
                            Log::info('GMBAutomationJob:reply_review_response', [
                                'user_id'   => $this->userId,
                                'review_id' => $review['reviewId'] ?? null,
                                'success'   => $rResp['success'] ?? null,
                                'status'    => $rResp['status'] ?? null,
                                'has_data'  => isset($rResp['data']),
                            ]);
                            try {cache()->put("gmb_last_reply_response_{$this->userId}", $rResp, now()->addHours(6));} catch (\Throwable $e) {}
                            break;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('GMBAutomationJob: reply reviews failed', ['user_id' => $this->userId, 'error' => $e->getMessage()]);
        }
    }

    // Helper Methods
    // Generate Ai Content
    private function generateAIContent($type, $profileId, array $data = [])
    {
        $controller = new GMBContentController();

        $request = new Request();
        $request->merge(array_merge([
            'type'       => $type,
            'profile_id' => $profileId,
        ], $data));

        $response = $controller->generateContent($request);

        return $response->getData(true);
    }

    // Get Random (3) keywords
    private function getUserKeywords($userId)
    {
        try {
            $project = \App\Models\Project::where('user_id', $userId)->first();
            if (! $project) {
                Log::info('GMBAutomationJob:no_project_found', ['user_id' => $userId]);
                return '';
            }

            $keywords = \App\Models\BusinessGraphKeyword::where('project_id', $project->id)
                ->where('type', \App\Models\BusinessGraphKeyword::TYPE_LOCAL)
                ->inRandomOrder()
                ->take(3)
                ->pluck('keyword')
                ->implode(', ');

            Log::info('GMBAutomationJob:keywords_retrieved', [
                'user_id'          => $userId,
                'keywords_preview' => substr($keywords, 0, 100),
            ]);

            return $keywords;
        } catch (\Exception $e) {
            Log::error('GMBAutomationJob:keywords_fetch_error', [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ]);
            return '';
        }
    }

    // Generate image method
    private function generateImageForPost($postContent, $profileId, $maxRetries = 3)
    {
        $attempt   = 1;
        $baseDelay = 2;

        while ($attempt <= $maxRetries) {
            try {
                Log::info('GMBAutomationJob:image_generation_attempt', [
                    'user_id'             => $this->userId,
                    'attempt'             => $attempt,
                    'post_content_length' => strlen($postContent),
                ]);

                $controller = new GMBContentController();
                $request    = new Request();
                $request->merge([
                    'post_content' => $postContent,
                    'profile_id'   => $profileId,
                ]);

                $response  = $controller->generateImagePrompt($request);
                $imageData = $response->getData(true);

                if (! $imageData['success']) {
                    throw new \Exception($imageData['error'] ?? 'Image generation API failed');
                }

                $getaioResponse = $imageData['getaio_response'] ?? [];
                $imageUrl       = $getaioResponse['external_data']['data']['uploaded_images'][0] ?? null;
                $imageRecordId  = $getaioResponse['external_data']['data']['record_ids'][0] ?? null;

                if ($imageUrl) {
                    Log::info('GMBAutomationJob:image_generated_successfully', [
                        'user_id'   => $this->userId,
                        'attempt'   => $attempt,
                        'image_url' => $imageUrl,
                    ]);
                    return [
                        'url'       => $imageUrl,
                        'record_id' => $imageRecordId,
                    ];
                }

                throw new \Exception('No image URL in successful response');

            } catch (\Throwable $e) {
                Log::warning('GMBAutomationJob:image_generation_attempt_failed', [
                    'user_id' => $this->userId,
                    'attempt' => $attempt,
                    'error'   => $e->getMessage(),
                ]);

                if ($attempt === $maxRetries) {
                    Log::error('GMBAutomationJob:image_generation_final_failure', [
                        'user_id'        => $this->userId,
                        'total_attempts' => $attempt,
                        'final_error'    => $e->getMessage(),
                    ]);
                    return null;
                }

                $delay = $baseDelay * pow(2, $attempt - 1);
                Log::info('GMBAutomationJob:retrying_after_delay', [
                    'user_id'       => $this->userId,
                    'delay_seconds' => $delay,
                ]);
                sleep($delay);
                $attempt++;
            }
        }

        return null;
    }
}
