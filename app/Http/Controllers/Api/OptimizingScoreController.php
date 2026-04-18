<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\SiteAuditService;
use Illuminate\Support\Facades\Cache;

class OptimizingScoreController extends Controller
{

    protected SiteAuditService $audit;

    public function __construct(SiteAuditService $audit)
    {
        $this->audit = $audit;
    }
    public function overview(Request $request)
    {
        // -------------------- Scores (all start at 0) --------------------
        $RobotsScore                = 0; //10
        $SitemapScore               = 0; //10
        $headingStructure           = 0; //10
        $contentRelevance           = 0; //10
        // h1,h2,h3 these all three holds 10 points collectively
        $H1                         = 0; //3.34
        $H2                         = 0; //3.33
        $H3                         = 0; //3.33
        $Onpagecontentrelevance     = 0; //10
        $Backlinkscount             = 0; //10
        $DomainAuthority            = 0; // raw placeholder
        $PageAuthority              = 0; // raw placeholder
        $SpamScore                  = 0;
        $DomainAuthorityScore       = 0;
        $PageAuthorityScore         = 0;
        $SchemaScore                = 0;
        $SSLCertificate             = 0; // agr valid to 3
        $HeaderFooterparameterchecks= 0; //2
        $KnowledgeGraph             = 0; //2
        $IndexScore                 = 0; //2
        $Imageoptimization          = 0; //2
        $URLSlug                    = 0; //2
        $MenuStructure              = 0; //2
        $SocialMediaLinks           = 0; //2
        $PSIMobileScore             = 0;

        try {
            $baseWebsite = $request->website;
            $targetKeyword = $request->targetKeyword;
            
            $fiveFactors = $this-> GetSeoFiveFactorsScore($baseWebsite, $targetKeyword);
            $data = $fiveFactors->getData(true);
            if($data){
                $RobotsScore = isset($data['robotScore']['score']) ? (int) $data['robotScore']['score'] : 0;
                $SitemapScore = isset($data['sitemapQuality']['score']) ? (int) $data['sitemapQuality']['score']: 0;
                $headingStructure = isset($data['headingScore']) ? (int) $data['headingScore'] : 0;
                $Backlinkscount = isset ($data['backlinkHealth']) ? (int) $data['backlinkHealth'] : 0;
                $contentRelevance = isset ($data['contentRelevanceScore']['final_score']) ? (int) $data['contentRelevanceScore']['final_score'] : 0;
            }
          
            $robotsMatchDetails =  $data['robotScore'] ?? [];
            $sitemapMatchDetails = $data['sitemapQuality'] ?? [];
            $contentRelevanceDetails = $data['contentRelevanceScore'] ?? [];

            // --------------------   SSL verification   -----------------------
            $sslResult = $this->audit->checkSslCertificate($baseWebsite);
            $SSLCertificate        = $sslResult['score'];     // 3 or 0
            $sslverificationDetails = $sslResult['details'];

            // -------------------- Header & Footer score -----------------------
            $hfResult = $this->audit->checkHeaderFooter($baseWebsite);
            $HeaderFooterparameterchecks = $hfResult['score']; // 0, 1, or 2
            $headerFooterDetails         = $hfResult['details'];

            // -------------------- Social media links score -----------------------
            $socialResult       = $this->audit->checkSocialMediaLinks($baseWebsite, $headerFooterDetails);
            $SocialMediaLinks   = $socialResult['score'];      // 0, 1, or 2
            $socialLinksDetails = $socialResult['details'];
            
            // -------------------- Image optimization score -----------------------
            $imageResult       = $this->audit->checkImageOptimization($baseWebsite);
            $Imageoptimization = $imageResult['score'];     // 0, 1, or 2
            $imageDetails      = $imageResult['details'];

            // -------------------- URL slug structure score (homepage) -----------------------
            $urlSlugResult  = $this->audit->checkUrlSlugStructure($baseWebsite);
            $URLSlug        = $urlSlugResult['score'];      // 0, 1, or 2
            $urlSlugDetails = $urlSlugResult['details'];

            // -------------------- Calculate Index Score -----------------------
            $indexResult  = $this->audit->calculateIndexScore($baseWebsite);
            $IndexScore   = $indexResult['score'];
            $indexDetails = $indexResult;

            // -------------------- Menu Structure Score -----------------------
            $menuResult = $this->audit->checkMenuStructure($baseWebsite);
            $MenuStructure = $menuResult['score'];
            $menuDetails = $menuResult['details'];

            // -------------------- Calculating Moz including DA, PA, Spam Score -----------------------
            $mozScores = $this->audit->getMozAuthorityScores($baseWebsite);

            $DomainAuthorityScore = $mozScores['scores']['da']['score'];
            $PageAuthorityScore   = $mozScores['scores']['pa']['score'];
            $SpamScore            = $mozScores['scores']['spam']['score'];
            $mozDetails = $mozScores;

            // -------------------- Calculating PSI Mobile performance Score -----------------------
            $psiMobileResult = $this->audit->checkPsiMobilePerformance($baseWebsite);

            $PSIMobileScore  = $psiMobileResult['score'];   // 0, 2, 3, or 5
            $psiMobileDetail = $psiMobileResult['details'];

            // -------------------- Schema Markup Score -----------------------
            $schemaResult = $this->audit->calculateSchemaMarkupScore($baseWebsite);
            $SchemaScore  = $schemaResult['score'] ?? 0;
            $schemaDetail = $schemaResult['details'] ?? null;

            // -------------------- Knowledge Graph readiness score -----------------------
            $kgResult       = $this->audit->checkKnowledgeGraph($baseWebsite, $schemaResult, $headerFooterDetails);
            $KnowledgeGraph = $kgResult['score'];      // 0, 1, or 2
            $kgDetails      = $kgResult['details'];

            // ----- details placeholders so the response shape stays identical -----

            $backlinksBreakdown = [
                'total_backlinks'      => 0,
                'nofollow_backlinks'   => 0,
                'dofollow_backlinks'   => 0,
                'computed_total_check' => 0,
                'dofollow_percent'     => 0,
                'points'               => 0,
            ];

            $bertDetails = [
                'endpoint' => 'https://api.seoreviewtools.com/bert-score/',
                'url'      => $baseWebsite,
                'keyword'  => null,
                'status'   => 'skipped',
                'score'    => null,
                'points'   => 0,
                'label'    => null,
                'raw'      => null,
                'error'    => 'BERT relevance logic not implemented yet.',
            ];

            // ---- Total score (currently only zeros, you’ll extend later) ----
            $totalscore =
                $contentRelevance +
                $headingStructure +
                $RobotsScore +
                $SitemapScore +
                $SchemaScore +
                $SSLCertificate +
                $HeaderFooterparameterchecks +
                $Backlinkscount +
                $DomainAuthorityScore +
                $PageAuthorityScore +
                $SpamScore +
                $KnowledgeGraph +
                $IndexScore +
                $Imageoptimization +
                $URLSlug +
                $MenuStructure +
                $SocialMediaLinks +
                $PSIMobileScore +
                $Onpagecontentrelevance;

            $overallScore = $totalscore;

            $result = [
                'status'  => true,
                'message' => 'Audit completed successfully',
                'scores' => [
                    'contentRelevance'           => $contentRelevance,
                    'headingStructure'           => $headingStructure,
                    'RobotsTxtScore'             => $RobotsScore,
                    'SitemapScore'               => $SitemapScore,
                    'SchemaScore'                => $SchemaScore,
                    'SSLCertificate'             => $SSLCertificate,
                    'Header&FooterScore'         => $HeaderFooterparameterchecks,
                    'ImageOptimizationScore'     => $Imageoptimization,
                    'HeadingsScore'              => $H1 + $H2 + $H3, // currently 0
                    'Backlinkscount'             => $Backlinkscount,
                    'DomainAuthority'            => $DomainAuthorityScore,
                    'PageAuthority'              => $PageAuthorityScore,
                    'SocialMediaLinks'           => $SocialMediaLinks,
                    'URLSlug'                    => $URLSlug,
                    'MenuStructure'              => $MenuStructure,
                    'SpamScore'                  => $SpamScore,
                    'IndexScore'                 => $IndexScore,
                    'PSIMobileScore' => $PSIMobileScore,
                    'KnowledgeGraph'             => $KnowledgeGraph,
                    'Onpagecontentrelevance'     => $Onpagecontentrelevance,
                ],
                'details' => [
                    'SSLCertificateDetail' => $sslverificationDetails,
                    'contentRelevanceDetails'    => $contentRelevanceDetails,
                    'HeaderFooterDetail' => $headerFooterDetails,
                    'ImageOptimizationDetail' => $imageDetails,
                    'KnowledgeGraph'     => $kgDetails,
                    'Indexing'       => $indexDetails,
                    'RobotsTxt'          => $robotsMatchDetails,
                    'Sitemap'            => $sitemapMatchDetails,
                    'Schema'             => $schemaDetail,
                    'backlinks'          => $backlinksBreakdown,
                    'Social media link'  => $socialLinksDetails,
                    'url_slug'           => $urlSlugDetails,
                    'menu_structure'     => $menuDetails,
                    'MozUrlMetrics'      => [
                        'mozDetail'        => $mozDetails,
                    ],
                    'PSIMobileScoreDetail' => $psiMobileDetail,
                ],
                'BERTRelevance' => $bertDetails,
                'scores_meta'    => [
                    'note' => 'Base skeleton: all scores = 0. Implement logic step by step.',
                ],
                'TotalScore'        => $totalscore,
                'overallScore'      => $overallScore,
            ];

            return response()->json($result, 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error during audit',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function GetSeoFiveFactorsScore($baseWebsite, $targetKeyword)
    {
        try {
            
            $robotScore = $this->audit->checkRobotScore($baseWebsite);
            $siteMapQuality = $this->audit->checkSiteMapQuality($baseWebsite);
            $headingStructureScore = $this->audit->checkHeadingStructureScore($baseWebsite);
            $homePageScore = $this->audit->checkContentRelevanceScore($baseWebsite, $targetKeyword);
            $backLinkHealth = $this->audit->checkBacklinksHealth($baseWebsite);
            $result = [
                'robotScore' => $robotScore,
                'sitemapQuality' => $siteMapQuality,
                'headingScore' => $headingStructureScore,
                'backlinkHealth' => $backLinkHealth,
                'contentRelevanceScore' => $homePageScore
            ];
            return response()->json($result, 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error during audit',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
