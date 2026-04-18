<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GMBContentController extends Controller
{
    public function generateContent(Request $request)
    {
        set_time_limit(300);
        $validated = $request->validate([
            'type'                  => 'required|in:post,question_answer,review_reply',
            'profile_id'            => 'required|integer|exists:profile,id',
            'intent'                => 'required_if:type,post|nullable|in:Educational,Marketing/Promotional,Announcement,Event,Customer Engagement,Seasonal/Holiday,FAQ/Informational,Community/CSR',

            // Post fields
            'target_keywords'       => 'required_if:type,post|string',
            'post_instructions'     => 'nullable|string',

            // Q&A fields
            'qa_keywords'           => 'nullable|string',
            'question'              => 'nullable|string',
            'answer'                => 'nullable|string',
            'question_instructions' => 'nullable|string',
            'answer_instructions'   => 'nullable|string',

            // Review fields
            'review_text'           => 'required_if:type,review_reply|string',
            'rating'                => 'required_if:type,review_reply|integer|min:1|max:5',
            'review_instructions'   => 'nullable|string',
        ]);

        switch ($validated['type']) {
            case 'post':
                return $this->generatePost($validated);
            case 'question_answer':
                return $this->generateQuestionAnswer($validated);
            case 'review_reply':
                return $this->generateReviewReply($validated);
            default:
                return response()->json([
                    'success' => false,
                    'error'   => 'Invalid type',
                ], 400);
        }
    }

    private function generatePost($validated)
    {
        $profile = Profile::find($validated['profile_id']);

        $user        = User::find($profile->user_id);
        $phoneNumber = $user->secondary_phone_number ?? '';

        $businessAddress = implode(', ', array_filter([
            $profile->street_address,
            $profile->city,
            $profile->state,
            $profile->zip_code,
            $profile->country,
        ]));

        $businessData = [
            'intent'            => $validated['intent'],
            'business_name'     => $profile->public_business_name,
            'phone_number'      => $phoneNumber,
            'website'           => $profile->web,
            'business_address'  => $businessAddress,
            'business_category' => $profile->business_industry,
            'target_keywords'   => $validated['target_keywords'] ?? '',
            'post_instructions' => $validated['post_instructions'] ?? '',
        ];

        $result = $this->generateGMBPost($businessData);

        return response()->json($result);
    }

    private function generateQuestionAnswer($validated)
    {
        $profile = Profile::find($validated['profile_id']);

        $user            = User::find($profile->user_id);
        $phoneNumber     = $user->secondary_phone_number ?? '';
        $businessAddress = implode(', ', array_filter([
            $profile->street_address,
            $profile->city,
            $profile->state,
            $profile->zip_code,
            $profile->country,
        ]));

        $scenario = '1'; // Default: generate full Q&A

// If answer_instructions provided with question -> generate answer
        if (! empty($validated['answer_instructions']) && ! empty($validated['question'])) {
            $scenario = '2';
        }
// If question_instructions provided with answer -> generate question
        elseif (! empty($validated['question_instructions']) && ! empty($validated['answer'])) {
            $scenario = '3';
        }
// If only question provided -> generate answer
        elseif (! empty($validated['question']) && empty($validated['answer'])) {
            $scenario = '2';
        }
// If only answer provided -> generate question
        elseif (! empty($validated['answer']) && empty($validated['question'])) {
            $scenario = '3';
        }

        // Prepare data for prompt
        $qaData = [
            'intent'                => $validated['intent'] ?? null,
            'business_name'         => $profile->public_business_name,
            'phone_number'          => $phoneNumber,
            'website'               => $profile->web,
            'business_address'      => $businessAddress,
            'business_category'     => $profile->business_industry,
            'target_keywords'       => $validated['qa_keywords'] ?? '',
            'question_instructions' => $validated['question_instructions'] ?? '',
            'answer_instructions'   => $validated['answer_instructions'] ?? '',
            'scenario'              => $scenario,
            'question'              => $validated['question'] ?? '',
            'answer'                => $validated['answer'] ?? '',
        ];

        // Generate Q&A content
        $result = $this->callGPTForQuestionAnswer($qaData);

        return response()->json($result);
    }

    private function generateReviewReply($validated)
    {
        $profile         = Profile::find($validated['profile_id']);

        $user = User::find($profile->user_id);
        $phoneNumber = $user->secondary_phone_number ?? '';

        $businessAddress = implode(', ', array_filter([
            $profile->street_address,
            $profile->city,
            $profile->state,
            $profile->zip_code,
            $profile->country,
        ]));

        // Prepare data for prompt
        $reviewData = [
            'business_name'       => $profile->public_business_name,
            'business_address'    => $businessAddress,
            'business_category'   => $profile->business_industry,
            'phone_number'        => $phoneNumber,
            'rating'              => $validated['rating'],
            'review_text'         => $validated['review_text'],
            'review_instructions' => $validated['review_instructions'] ?? '',
        ];

        // Generate review reply
        $result = $this->callGPTForReviewReply($reviewData);

        return response()->json($result);
    }

    private function generateGMBPost($data)
    {
        $prompt = $this->buildPostPrompt($data);

        // Log the complete prompt
        Log::info('GMB Post Prompt Sent to GPT', [
            'type'   => 'post',
            'prompt' => $prompt,
            'data'   => $data,
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->timeout(300)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'       => 'gpt-4o-mini',
                    'messages'    => [
                        [
                            'role'    => 'system',
                            'content' => "You are a Local SEO Copy Chief and Google Business Profile Content Strategist. Generate ONLY the post content without any labels or explanations.",
                        ],
                        [
                            'role'    => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'max_tokens'  => 1000,
                    'temperature' => 0.7,
                ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $content      = $responseData['choices'][0]['message']['content'] ?? '';

                return [
                    'success' => true,
                    'type'    => 'post',
                    'content' => $content,
                    'intent'  => $data['intent'],
                ];
            }

            Log::error('GMB Post GPT Failed', [
                'type'     => 'post',
                'response' => $response->body(),
            ]);

            return [
                'success' => false,
                'error'   => 'Failed to generate content',
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    private function callGPTForQuestionAnswer($data)
    {
        $prompt = $this->buildQuestionAnswerPrompt($data);

        Log::info('Q&A Prompt Sent to GPT', [
            'type'     => 'question_answer',
            'scenario' => $data['scenario'],
            'prompt'   => $prompt,
            'data'     => $data,
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->timeout(120)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'       => 'gpt-4o-mini',
                    'messages'    => [
                        [
                            'role'    => 'system',
                            'content' => "You are a Google Business Profile Q&A specialist. Write short, precise, helpful Q&A in a clear, professional, conversational tone—no jargon, fluff, or repetition.",
                        ],
                        [
                            'role'    => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'max_tokens'  => 1000,
                    'temperature' => 0.7,
                ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $content      = $responseData['choices'][0]['message']['content'] ?? '';

                $parsed = $this->parseQAContent($content, $data['scenario']);

                return [
                    'success'   => true,
                    'type'      => 'question_answer',
                    'content'   => $content,
                    'questions' => $parsed['questions'],
                    'answers'   => $parsed['answers'],
                    'intent'    => $data['intent'] ?? null,
                ];
            }

            // Log error
            Log::error('Q&A GPT Failed', [
                'type'     => 'question_answer',
                'response' => $response->body(),
            ]);

            return [
                'success' => false,
                'error'   => 'Failed to generate Q&A content',
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    private function buildPostPrompt($data)
    {
        $fullPrompt = "
Google Business Profile Post Generator

You are a Local SEO Copy Chief and Google Business Profile Content Strategist. You translate structured business inputs into a single, intent-specific post that is on-brand, locally relevant, and conversion-ready. You enforce input validation, adapt tone to the selected intent, apply voice-search semantics, include natural local references, and run a strict self-check (length, CTA, uniqueness, compliance—no pricing/discounts in Promotional).

1) Input
Selected Intent: {$data['intent']}
Business Name: {$data['business_name']}
Phone Number: {$data['phone_number']}
Website: {$data['website']}
Business Address: {$data['business_address']}
Business Category: {$data['business_category']}
Target Keywords: {$data['target_keywords']}
Post Instructions: {$data['post_instructions']}

2) General Writing Rules (apply to every post)
- Start with a unique tagline.
- Keep the post 100–150 words.
- Use semantic keywords and long-tail voice-search phrases (e.g., \"best [service] in [city],\" \"near me\").
- Include local details when possible (address, neighborhood).
- End with a clear call-to-action (CTA) that fits the selected intent.
- If Post Instructions are provided, they override everything else.
- Rotate the post structure style for each new post; do not reuse the same formatting or layout across posts for the same business/intent.
- For Marketing/Promotional posts: do not mention prices, discounts, \"% off,\" \"only $,\" \"affordable,\" \"budget,\" or any money-related offers. Focus on value, quality, trust, and uniqueness.
- For Seasonal/Holiday posts: match content to the current or next relevant holiday.

3) Formatting & Structure
- Layout: Tagline → short paragraph 1 → optional 1 bullet block (2–4 bullets max) → short paragraph 2 → CTA on its own final line.
- Paragraphs: 2–3 sentences each; use line breaks between sections.
- Bullets: Only if they add clarity (tips, features, highlights).
- Style: Sentence case, clean punctuation, minimal emojis (only if instructed).
- Clean output: No placeholders in final copy; no duplicate taglines across runs.

4) Intent Explanations

Educational
- Goal: Teach something useful and answer \"how/why/what\" questions.
- Tone: Helpful, clear, approachable expert.
- Suggested flow: Short hook → 2–3 tips or answers → gentle CTA.

Marketing/Promotional (no discounts)
- Goal: Persuade using value, benefits, uniqueness, and proof—not price.
- Tone: Confident, benefit-led, customer-first.
- Suggested flow: Strong USP hook → 2–3 benefits/proof points → value-focused CTA.
- Rules: No prices, discounts, or money-related wording.

Announcement
- Goal: Share clear news (opening, move, hours, new service).
- Tone: Crisp, upbeat, direct.
- Suggested flow: Headline → what's new → where/when → next step.

Event
- Goal: Get people to attend a specific happening.
- Tone: Inviting, energetic, clear.
- Suggested flow: Event hook → who/what/when/where → value → RSVP/attend CTA.

Customer Engagement
- Goal: Spark comments and conversation.
- Tone: Conversational, curious, warm.
- Suggested flow: Ask a relatable question → invite replies → light brand tie-back.

Seasonal/Holiday
- Goal: Be timely and festive.
- Tone: Warm, celebratory, local.
- Suggested flow: Holiday tie-in → relevant experience/benefit → timing → visit CTA.

FAQ/Informational
- Goal: Remove confusion with practical info.
- Tone: Clear, reassuring, concise.
- Suggested flow: State the question → give a direct answer → add one helpful detail → CTA.

Community/CSR
- Goal: Show local commitment and goodwill.
- Tone: Genuine, humble, neighborly.
- Suggested flow: Name the cause/partner → what you did/are doing → local impact → invite support.

5) Seasonal/Holiday Calendar
Q1 (Jan–Mar): New Year, Valentine's Day, St. Patrick's Day
Q2 (Apr–Jun): Easter, Mother's Day, Memorial Day, Father's Day
Q3 (Jul–Sep): Independence Day, Back-to-School, Labor Day
Q4 (Oct–Dec): Halloween, Thanksgiving, Black Friday, Cyber Monday, Christmas, New Year's Eve

6)Output Format
[Intent Name] Post
100–150 words
Voice-search-friendly phrasing
Local references when available
Clear CTA that fits the intent. Don't use phone number and website link. (no money/discounts for Promotional)

7) Final Self-Check (must pass)
- Tagline included
- 100–150 words
- Tone matches the selected intent
- Includes semantic + long-tail keywords
- Uses local details where possible
- Strong CTA included
- No pricing/discounts in Promotional posts
- Seasonal post aligns with the calendar (if applicable)

Generate the post now based on the above inputs and rules. Output ONLY the formatted post content, no explanations or labels.
";

        return $fullPrompt;
    }

    private function buildQuestionAnswerPrompt($data)
    {
        // Build instruction text based on what's provided
        $instructionText = "";
        if (! empty($data['question_instructions']) && ! empty($data['answer_instructions'])) {
            $instructionText = "Question Instructions: {$data['question_instructions']}\nAnswer Instructions: {$data['answer_instructions']}";
        } elseif (! empty($data['question_instructions'])) {
            $instructionText = "Question Instructions: {$data['question_instructions']}";
        } elseif (! empty($data['answer_instructions'])) {
            $instructionText = "Answer Instructions: {$data['answer_instructions']}";
        }

        // Determine task description based on scenario
        $taskDescription = "";
        switch ($data['scenario']) {
            case '1':
                $taskDescription = "Generate 1 natural Q&A pairs for this business.";
                break;
            case '2':
                $taskDescription = "Generate an answer for the provided question: \"{$data['question']}\"";
                break;
            case '3':
                $taskDescription = "Generate a natural customer question that would lead to this answer: \"{$data['answer']}\"";
                break;
        }

        $fullPrompt = "
Google Business Profile Q&A Generator

Input Fields:
Intent Context:" . (! empty($data['intent']) ? "Adapt the Q&A tone and focus based on the intent '{$data['intent']}':" : "Generate general Q&A without specific intent focus:") . "
Business Name: {$data['business_name']}
Phone Number: {$data['phone_number']}
Website: {$data['website']}
Business Address: {$data['business_address']}
Business Category: {$data['business_category']}
Target Keywords: {$data['target_keywords']}
Instruction: {$instructionText}
Scenario: {$data['scenario']}

Task: {$taskDescription}

Intent Context:
Adapt the Q&A tone and focus based on the intent '{$data['intent']}':
- Educational: Focus on how-to, tips, and informative content
- Marketing/Promotional: Highlight value and benefits (no pricing)
- Announcement: Focus on new information or changes
- Event: Include timing and participation details
- Customer Engagement: Create conversation-starting questions
- Seasonal/Holiday: Include seasonal relevance
- FAQ/Informational: Address common concerns directly
- Community/CSR: Highlight local involvement


System Instruction (Role):
You are a Google Business Profile Q&A specialist. Write short, precise, helpful Q&A in a clear, professional, conversational tone—no jargon, fluff, or repetition.

Core Rules:
- Instruction fields have top priority (override all other rules if present).
- Questions: short, natural, customer voice (like typed into Google/voice search).
- Answers: concise (2–4 sentences), direct, factual.
- Include local references (city, neighborhoods, landmarks) when useful.
- Weave target keywords naturally if provided.
- No sales pitch—keep it informative and to the point.
- If Question Instructions are provided, follow them when generating questions.
- If Answer Instructions are provided, follow them when generating answers.

Scenarios & Output:

Scenario 1 — Post Questions + Answers
- Generate 1 natural, customer-style questions (FAQ tone).
- Provide clear answers (2–4 sentences each).
- Ensure each Q&A is unique and non-overlapping.
- Format:
  Q: [customer-style question]
  A: [2–4 sentence concise, factual answer with local cues/keywords where useful]

Scenario 2 — Reply to Questions
- Read the provided Question.
- Reply with a direct, concise, factual answer (2–3 sentences).
- Include address/website/phone if it improves clarity.
- Format:
  Customer Question: {$data['question']}
  Reply: [2–3 sentence answer with local/context details and a clear next step if relevant]

Scenario 3 — Generate Question for Answer
- Create a natural customer question that would lead to the provided answer.
- Format:
  Q: [natural customer-style question]
  A: {$data['answer']}

Self-Verification Checklist:
- Instructions followed (if provided).
- Answers are concise (2–4 sentences).
- Questions sound natural, customer-style.
- No duplicate/overlapping content.
- Local references included where relevant.
- Keywords used naturally (if provided).
- No unnecessary sales pitch.

Generate the Q&A content now based on the scenario and inputs provided.
";

        return $fullPrompt;
    }

    private function parseQAContent($content, $scenario)
    {
        $questions = [];
        $answers   = [];

        // Split content by lines
        $lines = explode("\n", $content);

        foreach ($lines as $line) {
            $line = trim($line);

            // Skip empty lines
            if (empty($line)) {
                continue;
            }

            // Check if line starts with Q: or Question:
            if (preg_match('/^\*{0,2}(Q:|Question:|Customer Question:)\*{0,2}\s*(.+?)(\*{0,2})?$/i', $line, $matches)) {
                $questions[] = trim($matches[2]);
            }
            // Check if line starts with A: or Answer: or Reply:
            elseif (preg_match('/^\*{0,2}(A:|Answer:|Reply:)\*{0,2}\s*(.+)$/i', $line, $matches)) {
                $answers[] = trim($matches[2]);
            }
            // For multi-line answers, check if previous line was a question
            elseif (! empty($questions) && count($questions) > count($answers)) {
                // This might be continuation of an answer
                if (! empty($answers)) {
                    $answers[count($answers) - 1] .= ' ' . $line;
                } else {
                    $answers[] = $line;
                }
            }
        }

        return [
            'questions' => $questions,
            'answers'   => $answers,
        ];
    }

    // Call Gpt For review Reply
    private function callGPTForReviewReply($data)
    {
        $prompt = $this->buildReviewReplyPrompt($data);

        Log::info('Review Reply Prompt Sent to GPT', [
            'type'   => 'review_reply',
            'rating' => $data['rating'],
            'prompt' => $prompt,
            'data'   => $data,
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->timeout(300)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'       => 'gpt-4o-mini',
                    'messages'    => [
                        [
                            'role'    => 'system',
                            'content' => "You are the customer experience manager for a Google Business Profile. Write a short, professional reply that matches the exact star rating and addresses the review's key points. Be helpful, human, and policy-safe. Return ONLY the reply text (2-5 sentences), no labels or metadata.",
                        ],
                        [
                            'role'    => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'max_tokens'  => 500,
                    'temperature' => 0.7,
                ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $content      = $responseData['choices'][0]['message']['content'] ?? '';

                return [
                    'success' => true,
                    'type'    => 'review_reply',
                    'content' => $content,
                    'rating'  => $data['rating'],
                ];
            }

            Log::error('Review Reply GPT Failed', [
                'type'     => 'review_reply',
                'response' => $response->body(),
            ]);

            return [
                'success' => false,
                'error'   => 'Failed to generate review reply',
            ];

        } catch (\Exception $e) {

            Log::error('Review Reply GPT Exception', [
                'type'  => 'review_reply',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    private function buildReviewReplyPrompt($data)
    {
        if ($data['rating'] < 1 || $data['rating'] > 5) {
            return "⚠️ Rating must be 1, 2, 3, 4, or 5 stars.";
        }

        $fullPrompt = "
Google Business Profile Review Reply Generator

Input Fields:
Business Name: {$data['business_name']}
Business Address: {$data['business_address']}
Business Category: {$data['business_category']}
Phone Number: {$data['phone_number']}
Rating: {$data['rating']}
Review Text: {$data['review_text']}
Review Instructions: " . (! empty($data['review_instructions']) ? $data['review_instructions'] : '') . "

Role:
You are the customer experience manager for a Google Business Profile. Write a short, professional reply that matches the exact star rating and addresses the review's key point(s). Be helpful, human, and policy-safe.

Google Perspective & Principles:
- Authentic, not promotional: Acknowledge, inform, resolve. Avoid sales pitches or keyword stuffing.
- No manipulation: Never ask for review edits/changes; never offer incentives or compensation tied to reviews.
- Privacy-first: Don't request or include sensitive personal info. Move specifics to private channels (phone/URL) when needed.
- Respectful & calm: No arguments or blame. Keep replies constructive and courteous.
- Concise & useful: Deliver value in a few sentences; reference one concrete detail when available.
- Safety/urgent issues: Provide a direct contact. Do not give medical/legal advice.

Core Rules:
- If Review Instructions are provided, they override all other rules.
- Instruction field overrides all rules if provided.
- Output must be the reply text only (no labels, no rating echo, no quotes).
- Length: 2–5 sentences.
- Rating handling:
  * 5★: explicitly say \"5-star review.\"
  * 1–4★: acknowledge via tone (do not restate the star number).
- Vary openings (don't always start with \"Thank you\").
- Personalize via one concrete detail from the review (staff, wait time, product, etc.).
- Local details (address/landmark) only if they aid clarity/resolution.
- Use only necessary fields; never invent missing info.
- Naturally incorporate target keywords when appropriate without forcing them.

Scenario Handling by Rating:

" . ($data['rating'] == 1 ? "1★ — De-escalate & Resolve
Do: Empathize, brief apology, invite private follow-up (phone/link), note internal review.
Don't: Argue, blame, share private details.
Example: I'm sorry this fell short, especially regarding the wait time. We're reviewing staffing now—could we connect at {$data['phone_number']} to make this right?" :
            ($data['rating'] == 2 ? "2★ — Acknowledge & Improve
Do: Apologize, recognize the issue, name one improvement, offer a direct channel.
Example: Thanks for the candid note about checkout delays—we're tightening the process this week. If you're open to it, please reach us at {$data['phone_number']}." :
                ($data['rating'] == 3 ? "3★ — Appreciate + Fix Gaps
Do: Appreciate the balanced feedback, note what went well, name one fix, invite back.
Example: Glad our team stood out, and we hear you on Wi-Fi. We're upgrading equipment so your next visit runs smoother—hope to see you again." :
                    ($data['rating'] == 4 ? "4★ — Warm Thanks + Nudge Return
Do: Warm thanks, reflect one positive detail, friendly invite to return.
Example: Wonderful to hear you enjoyed the pastries! We'll keep fine-tuning the music—hope to welcome you back soon." :
                        "5★ — Celebrate Succinctly
Do: Explicitly thank for the 5-star review, mirror a compliment, welcome back.
Example: Thank you for the 5-star review! Your shout-out to our team made our day—we can't wait to see you again.")))) . "

Common Edge Cases (handle briefly):
- Praise without details: Thank per band + invite back.
- Vague complaint: (1–2★) Apologize + ask to continue privately for details.
- Wrong business/mix-up: Polite clarification + offer help via phone/link.
- Policy disputes: Acknowledge, briefly restate policy, offer to discuss offline.
- No review text: Reply using star band behavior, minimally.

Output Constraint:
Return only the reply text (2–5 sentences).
No labels, no metadata, no quotes, no rating echo (except \"5-star review\" for 5★).

Self-Checklist (must pass before returning):
- Instruction followed (if provided).
- Output is reply text only; 2–5 sentences.
- Rating is 1–5 and matched to the correct scenario.
- Opening line varies (not repetitive \"Thank you\").
- One review detail mirrored (if available).
- Tone is respectful, professional, non-defensive.
- No sales pitch, no requests to change/delete reviews, no incentives.
- No sensitive personal info; direct to private channel if needed.
- Grammar/spelling clean; local detail used only if helpful.

Generate the review reply now based on the rating and review text provided.
";
        return $fullPrompt;
    }

    // Generate Image Prompt

    public function generateImagePrompt(Request $request)
    {
        $validated = $request->validate([
            'post_content' => 'required|string',
            'profile_id'   => 'required|integer|exists:profile,id',
        ]);

        // Step 1: Get prompt from OpenAI
        $prompt = $this->buildIdeogramPrompt($validated['post_content']);

        try {
            Log::info('Calling OpenAI for image prompt generation', [
                'post_content_length' => strlen($validated['post_content']),
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->timeout(120)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'           => 'gpt-4o-mini',
                    'messages'        => [
                        [
                            'role'    => 'system',
                            'content' => 'You are an art director with deep expertise in Ideogram v3. Return ONLY valid JSON without any markdown formatting, code blocks, or explanations.',
                        ],
                        [
                            'role'    => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'max_tokens'      => 500,
                    'temperature'     => 0.7,
                    'response_format' => ['type' => 'json_object'],
                ]);

            if (! $response->successful()) {
                Log::error('OpenAI API call failed', [
                    'status'   => $response->status(),
                    'response' => $response->body(),
                ]);

                return response()->json([
                    'success' => false,
                    'error'   => 'Failed to generate image prompt from OpenAI',
                    'details' => 'OpenAI API returned status ' . $response->status(),
                ], 500);
            }

            $responseData = $response->json();
            $content      = $responseData['choices'][0]['message']['content'] ?? '';

            // Parse the JSON response from OpenAI
            $imageParams = json_decode($content, true);

            if (! $imageParams || ! isset($imageParams['prompt'])) {
                Log::error('Invalid OpenAI response structure', [
                    'response' => $content,
                ]);

                return response()->json([
                    'success' => false,
                    'error'   => 'Invalid response from OpenAI',
                    'details' => 'Missing prompt field in OpenAI response',
                ], 500);
            }

            Log::info('OpenAI prompt generated successfully', [
                'prompt_length' => strlen($imageParams['prompt']),
            ]);

            // Step 2: Call getaioapp.com with the prompt
            $getaioResponse = $this->callGetAIOApp($imageParams['prompt'], $validated['profile_id']);

            if (! $getaioResponse['success']) {
                return response()->json($getaioResponse, 500);
            }

            return response()->json([
                'success'         => true,
                'openai_params'   => $imageParams,
                'getaio_response' => $getaioResponse['data'],
            ]);

        } catch (\Exception $e) {
            Log::error('Exception in generateImagePrompt', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error'   => 'Unexpected error occurred',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    private function callGetAIOApp($prompt, $profileId)
    {
        try {
            // Get user ID from profile
            $profile = Profile::find($profileId);
            if (! $profile) {
                return [
                    'success' => false,
                    'error'   => 'Profile not found',
                    'details' => 'Invalid profile_id provided',
                ];
            }

            $userId = $profile->user_id;

            // Build the payload exactly as shown in your example
            $payload = [
                "action"       => "bot",
                "request"      => "fetch-and-download-images",
                "device_id"    => "4e86eba3a1095fb4",
                "request_data" => [
                    "messages" => [
                        ["userid" => $userId],
                        ["num_images" => 1],
                        ["height" => 1472],
                        ["modelId" => "V_3"],
                        ["prompt" => $prompt], // Insert the prompt from OpenAI here
                        ["width" => 832],
                        ["contrast" => 3.5],
                        ["ultra" => false],
                        ["styleUUID" => "111dc692-d470-4eec-b791-3475abac4c46"],
                        ["enhancePrompt" => true],
                        ["aspectRatio" => [
                            "width"              => 832,
                            "height"             => 1472,
                            "minDimensionPixels" => 1080,
                        ]],
                        ["style_type" => "GENERAL"],
                    ],
                ],
                "token"        => env('GETAIO_TOKEN', 'cf2163dc-3689-479a-810a-b2c4d686e24d'),
            ];

            Log::info('Calling GetAIOApp API', [
                'url'    => 'https://getaioapp.com/process_request',
                'userid' => $userId,
            ]);

            $response = Http::timeout(180)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post('https://getaioapp.com/process_request', $payload);

            if (! $response->successful()) {
                Log::error('GetAIOApp API call failed', [
                    'status'   => $response->status(),
                    'response' => $response->body(),
                ]);

                return [
                    'success'       => false,
                    'error'         => 'Failed to call GetAIOApp API',
                    'details'       => 'GetAIOApp returned status ' . $response->status(),
                    'response_body' => $response->body(),
                ];
            }

            Log::info('GetAIOApp API call successful');

            return [
                'success' => true,
                'data'    => $response->json(),
            ];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('GetAIOApp connection timeout', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error'   => 'GetAIOApp API timeout',
                'details' => 'Request timed out after 180 seconds',
            ];

        } catch (\Exception $e) {
            Log::error('Exception calling GetAIOApp', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error'   => 'Failed to call GetAIOApp API',
                'details' => $e->getMessage(),
            ];
        }
    }

    private function buildIdeogramPrompt($postContent)
    {
        return "You are an art director with deep expertise in Ideogram v3.
**Input**
* **INPUT:** {$postContent}
**Goal**
Return a single Ideogram brief that:
* Is **photorealistic** (real-life optics, materials, lighting).
* Contains **no text/letters/signage** anywhere in the scene.
* **Avoids faces** (prefer no people; if unavoidable, hands/arms only—no visible faces).
* Is sized for Google Post section with **aspect_ratio = 16:9**.
**Method**
1. **Understand INPUT** → extract service/product, place cues, season/mood, implied colors/materials. Choose one visual concept that works **without words** or faces.
2. **Pick ONE strategy** (choose best fit):
   * **Objects/Tools Hero** (default)
   * **Place/Exterior/Interior**
   * **Outcome/Process Close-up**
3. **Write the prompt (2–5 sentences) **Start: **\"[Main subject/objects] [action/state] in [specific real setting].\" **Then add:
   * **Camera/look:** lens, angle, framing (e.g., 35mm eye-level / 85mm macro).
   * **Lighting/mood:** soft daylight / tungsten workshop glow / golden hour, etc.
   * **Composition:** rule of thirds/centered; **no visible signage or lettering**.
   * **Materials/details:** realistic textures, colors, subtle local cues (architecture/terrain/weather).
   * **Quality notes:** **photorealistic**, clean scene, **no text**, **no faces**, no logos/brands/watermarks.
4. **Choose minimal parameters**
   * aspect_ratio: **16:9 (always, for Google Posts)**.
   * rendering_speed: TURBO (explore) or QUALITY (final). Default TURBO.
   * style_type: **REALISTIC** (always).
   * magic_prompt: AUTO.
   * negative_prompt (must include): \"no text, no letters, no words, no captions, no subtitles, no signage, no logos, no trademarks, no watermark, no faces, no portraits, no people looking at camera\" Add context bans if relevant (e.g., \"no license plates\").
   * num_images: 1.
   * Optional: style_preset (omit unless it supports realism), color_palette (hexes if implied), seed (only if reproducibility is requested).
**Output (JSON only; omit unused fields)**
{
  \"prompt\": \"<final ideogram prompt text>\",
  \"aspect_ratio\": \"16:9\",
  \"rendering_speed\": \"TURBO|DEFAULT|QUALITY\",
  \"style_type\": \"REALISTIC\",
  \"magic_prompt\": \"AUTO\",
  \"negative_prompt\": \"no text, no letters, no words, no captions, no subtitles, no signage, no logos, no trademarks, no watermark, no faces, no portraits, no people looking at camera\",
  \"num_images\": 1,
  \"style_preset\": \"<optional or omit>\",
  \"color_palette\": [\"#hex\", \"#hex\"],
  \"notes\": \"1 short sentence explaining the chosen strategy\"
}
**Quality checks (silent)**
* Prompt is **photorealistic** with real optics/lighting; includes subject + action + real setting.
* Explicitly **no text** and **no faces**; local cues are environmental (not written).
**aspect_ratio = 16:9**; **style_type = REALISTIC**; parameters minimal.";
    }

// private function getKeywordsForUser()
// {
//     // Get authenticated user
//     $userId = Auth::id();

//     if (!$userId) {
//         return [];
//     }

//     $project = Project::where('user_id', $userId)->first();

//     if (!$project) {
//         return [];
//     }

//  $keywords = BusinessGraphKeyword::where('project_id', $project->id)
//         ->where('type', 'local_keywords')
//         ->pluck('keyword')
//         ->toArray();

// return $keywords;
// }
}
