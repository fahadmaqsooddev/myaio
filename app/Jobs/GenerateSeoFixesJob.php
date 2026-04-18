<?php

namespace App\Jobs;

use App\Helpers\GPTPromptsType;
use App\Models\SeoPageElementIssue;
use App\Models\SeoScore;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class GenerateSeoFixesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $projectId;
    protected $elementType;

    public $timeout = 1200;
    public $tries   = 3;
    public $backoff = [30, 60, 120];

    public function __construct($projectId, $elementType)
    {
        $this->projectId   = $projectId;
        $this->elementType = $elementType;
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');
        try {
            $openGraphTypes = ['og_title', 'og_description', 'og_url'];
            $twitterTypes = ['twitter_card', 'twitter_site', 'twitter_title', 'twitter_description'];

            $seo_score = SeoScore::where('project_id', $this->projectId)->where('status_for_job', true)->latest()->first();

            if (!$seo_score) {
                return [
                    'success' => false,
                    'error'   => 'Data Not found',
                ];
            }
            if (in_array($this->elementType, $openGraphTypes)) {
                $issues = \App\Models\SeoAuditAdditionalData::where('project_id', $this->projectId)
                    ->where('type', 'open_graph')
                    ->where('deployed_' . $this->elementType, false)
                    ->where('seo_score_id', $seo_score->id)
                    ->get();
            } else if (in_array($this->elementType, $twitterTypes)) {
                $issues = \App\Models\SeoAuditAdditionalData::where('project_id', $this->projectId)
                    ->where('type', 'twitter_card')
                    ->where('deployed_' . $this->elementType, false)
                    ->where('seo_score_id', $seo_score->id)
                    ->get();
            } else {
                $issues = SeoPageElementIssue::where('project_id', $this->projectId)
                    ->where('element_type', $this->elementType)
                    ->where('ai_text', null)
                    ->where('seo_score_id', $seo_score->id)->where('status_fix', false)
                    ->get();
            }

            if ($issues->isEmpty()) {
                return;
            }

            $chunks = $issues->chunk(20);

            foreach ($chunks as $chunkIndex => $chunk) {
                if ($chunkIndex > 0) {
                    sleep(2);
                }

                $this->processChunk($chunk);
            }
        } catch (Exception $e) {
            if (
                strpos($e->getMessage(), 'rate_limit') !== false ||
                strpos($e->getMessage(), '429') !== false
            ) {
                $this->release(120);
                return;
            }

            throw $e;
        }
    }

    private function processChunk($chunk)
    {
        $formattedData = $this->formatDataForAI($chunk);

        if (empty($formattedData)) {
            return;
        }

        $response = GPTPromptsType::seo_issues_ai_fixes($this->elementType, $formattedData, $this->projectId);

        if ($response instanceof \Illuminate\Http\JsonResponse) {
            $responseData = $response->getData(true);
            if (isset($responseData['data'])) {
                $response = $responseData['data'];
            } else {
                $response = $responseData;
            }
        }

        if (! $response || ! isset($response[$this->elementType])) {
            throw new Exception("Invalid AI response for {$this->elementType}");
        }

        $this->updateDatabaseWithFixes($response[$this->elementType]);
    }

    private function formatDataForAI($issues)
    {
        $formatted = [];

        foreach ($issues as $issue) {
            switch ($this->elementType) {
                case 'titleTags':
                    $formatted[] = [
                        'id'            => $issue->id,
                        'status'        => $issue->status_fix ? 1 : 0,
                        'pageUrl'       => $issue->page_url,
                        'originalTitle' => $issue->deployed_text ?? $issue->text,
                        'suggestedFix'  => "",
                    ];
                    break;

                case 'metaKeywords':
                    $formatted[] = [
                        'id'              => $issue->id,
                        'status'          => $issue->status_fix ? 1 : 0,
                        'pageUrl'         => $issue->page_url,
                        'originalKeyword' => $issue->deployed_text ?? $issue->text,
                        'suggestedFix'    => "",
                    ];
                    break;

                case 'metaDescription':
                    $formatted[] = [
                        'id'           => $issue->id,
                        'status'       => $issue->status_fix ? 1 : 0,
                        'pageUrl'      => $issue->page_url,
                        'originalMeta' => $issue->deployed_text ?? $issue->text,
                        'suggestedFix' => "",
                    ];
                    break;

                case 'missingImageAltText':
                    $formatted[] = [
                        'id'           => $issue->id,
                        'status'       => $issue->status_fix ? 1 : 0,
                        'imageUrl'     => $issue->deployed_text ?? $issue->text,
                        'pageUrl'      => $issue->page_url,
                        'suggestedFix' => "",
                    ];
                    break;

                case 'missingHeadings':
                    $formatted[] = [
                        'id'            => $issue->id,
                        'status'        => $issue->status_fix ? 1 : 0,
                        'pageUrl'       => $issue->page_url,
                        'headingType'   => strtoupper($issue->subtype ?? ''),
                        'headingText'   => $issue->deployed_text ?? $issue->text,
                        'headingLength' => $issue->heading_length,
                        'suggestedFix'  => "",
                    ];
                    break;
                case 'og_title':
                    $formatted[] = [
                        'id'           => $issue->id,
                        'type'         => 'og_title',
                        'pageUrl'      => $issue->url,
                        'og_title'     => $issue->og_title,
                        'suggestedFix' => "",
                    ];
                    break;

                case 'og_description':
                    $formatted[] = [
                        'id'             => $issue->id,
                        'type'           => 'og_description',
                        'pageUrl'        => $issue->url,
                        'og_description' => $issue->og_description,
                        'suggestedFix'   => "",
                    ];
                    break;

                case 'og_url':
                    $formatted[] = [
                        'id'           => $issue->id,
                        'type'         => 'og_url',
                        'pageUrl'      => $issue->url,
                        'og_url'       => $issue->og_url,
                        'suggestedFix' => "",
                    ];
                    break;

                case 'twitter_card':
                    $formatted[] = [
                        'id'           => $issue->id,
                        'type'         => 'twitter_card',
                        'pageUrl'      => $issue->url,
                        'twitter_card' => $issue->twitter_card,
                        'suggestedFix' => "",
                    ];
                    break;

                case 'twitter_site':
                    $formatted[] = [
                        'id'           => $issue->id,
                        'type'         => 'twitter_site',
                        'pageUrl'      => $issue->url,
                        'twitter_site' => $issue->twitter_site,
                        'suggestedFix' => "",
                    ];
                    break;

                case 'twitter_title':
                    $formatted[] = [
                        'id'            => $issue->id,
                        'type'          => 'twitter_title',
                        'pageUrl'       => $issue->url,
                        'twitter_title' => $issue->twitter_title,
                        'suggestedFix'  => "",
                    ];
                    break;

                case 'twitter_description':
                    $formatted[] = [
                        'id'                  => $issue->id,
                        'type'                => 'twitter_description',
                        'pageUrl'             => $issue->url,
                        'twitter_description' => $issue->twitter_description,
                        'suggestedFix'        => "",
                    ];
                    break;
            }
        }

        return $formatted;
    }

    private function updateDatabaseWithFixes($fixes)
    {
        DB::beginTransaction();

        try {
            $openGraphTypes = ['og_title', 'og_description', 'og_url'];
            $twitterTypes = ['twitter_card', 'twitter_site', 'twitter_title', 'twitter_description'];

            foreach ($fixes as $fix) {

                if (isset($fix['id']) && isset($fix['suggestedFix']) && ! empty($fix['suggestedFix'])) {
                    if (in_array($this->elementType, $openGraphTypes)) {
                        $dataAdditional = \App\Models\SeoAuditAdditionalData::where('id', $fix['id'])->where('type', 'open_graph')->first();

                        if ($dataAdditional) {
                            $column = 'ai_text_' . $fix['type'];
                            $dataAdditional[$column] = $fix['suggestedFix'];
                            $dataAdditional['fix_generated_at'] = now();
                            $dataAdditional->save();
                        }
                    } else if (in_array($this->elementType, $twitterTypes)) {
                        // Update SeoAuditAdditionalData table
                        $dataAdditional = \App\Models\SeoAuditAdditionalData::where('id', $fix['id'])->where('type', 'twitter_card')->first();

                        if ($dataAdditional) {
                            $column = 'ai_text_' . $fix['type'];
                            $dataAdditional[$column] = $fix['suggestedFix'];
                            $dataAdditional['fix_generated_at'] = now();
                            $dataAdditional->save();
                        }
                    } else {
                        SeoPageElementIssue::where('id', $fix['id'])
                            ->update([
                                'ai_text'          => $fix['suggestedFix'],
                                'fix_generated_at' => now(),
                            ]);
                    }
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
