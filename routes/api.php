<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\QuickBooksController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\PageSpeedController;
use App\Http\Controllers\Api\ContentGenius\SeoReviewToolsController;

use App\Http\Controllers\Api\SEOAuditController;
use App\Http\Controllers\Api\PPCController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\SEOReportsController;
use App\Http\Controllers\Api\KeywordsController;
use App\Http\Controllers\Api\KeywordController;
use App\Http\Controllers\Api\KeywordsRankController;
use App\Http\Controllers\Api\GBPGalacticController;
use App\Http\Controllers\Api\AuthorityBuildingController;
use App\Http\Controllers\Api\SiteMetrics;
use App\Http\Controllers\Api\OptimizingScoreController;
use App\Http\Controllers\Api\BacklinksController;
use App\Http\Controllers\Api\BulkUrlAnalyzerController;
use App\Http\Controllers\Api\MyAioV1Controller;
use App\Http\Controllers\Api\LocalSeoController;
use App\Http\Controllers\Api\TopicalMapController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\ContentGenius\ImageGenController;
use App\Http\Controllers\Api\ContentGenius\CreateAiArticleController;
use App\Http\Controllers\Api\ContentGenius\FreeStockImageController;
use App\Http\Controllers\Api\ContentGenius\SeoContentOptimizationController;
use App\Http\Controllers\Api\ContentGenius\TopRankingCompetitorController;
use App\Http\Controllers\Api\SeoMetatagsController;
use App\Http\Controllers\Api\siteMatrix\siteMatrixController;
use App\Http\Controllers\Api\SiteMatrix\SiteExplorerController;
use App\Http\Controllers\Api\SiteMatrix\DataForSeoProxyController;
use App\Http\Controllers\Api\SiteMatrix\PagesReportController;
use App\Http\Controllers\Api\SiteMatrix\SubdomainsReportController;
use App\Http\Controllers\Api\SiteMatrix\KeywordsReportController;
use App\Http\Controllers\Api\SiteMatrix\PaidKeywordsReportController;
use App\Http\Controllers\Api\SiteMatrix\ReferringDomainsController;
use App\Http\Controllers\Api\SiteMatrix\KeywordsSplitReportController;
use App\Http\Controllers\Api\SiteMatrix\BacklinkSummaryController;
use App\Http\Controllers\Api\SiteMatrix\BacklinkController;
use App\Http\Controllers\Api\KmlController;
use App\Http\Controllers\Api\SiteMatrix\BacklinkTrendsController;
use App\Http\Controllers\Api\SiteMatrix\DomainPagesSummaryController;
use App\Http\Controllers\Api\SiteMatrix\AnchorsController;
use App\Http\Controllers\Api\SiteMatrix\ReferringNetworksController;
use App\Http\Controllers\Api\SiteMatrix\HolisticSeoController;
use App\Http\Controllers\Test2Controller;
use App\Http\Controllers\Api\SeoHeatmapController;
use App\Http\Controllers\Api\SiteMatrix\PositionHistoryController;
use App\Http\Controllers\Api\SiteMatrix\PositionHistoryControllerOrg;
use App\Http\Controllers\Api\SiteMatrix\SearchTypeSummaryController;
use App\Http\Controllers\Api\SiteMatrix\OrganicCompetitorsController;
use App\Http\Controllers\Api\SiteMatrix\OrganicSiteMetricsCompetitorsController;
use App\Http\Controllers\Api\SiteMatrix\OrgKeywordsSerpstatController;
use App\Http\Controllers\Api\SiteMatrix\KeywordsSerpstatController;
use App\Http\Controllers\Api\SiteMatrix\KeywordsHistoryController;
use App\Http\Controllers\Api\GBPScoringController;
use App\Services\GoogleBusinessService;
use App\Http\Controllers\Api\GMBContentController;
use App\Http\Controllers\Api\SiteMatrix\PagesReportReadController;
use App\Http\Controllers\Api\BusinessGraphKeywordsController;
use App\Http\Controllers\Api\issue_fixes\sitemapIssueFixController;
use App\Http\Controllers\Api\issue_fixes\robotTxtFixController;
use App\Http\Controllers\Api\issue_fixes\domainIssueFixController;



use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\PaymentPlan\SubscriptionController;
use App\Http\Controllers\Api\PaymentPlan\PaymentPlanController;
use App\Http\Controllers\Api\LocalCitationController;

use App\Http\Controllers\Api\ReportBuilderController;


use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

use App\Http\Controllers\Api\SEOSiteAuditController;
//use App\Http\Controllers\Api\SEOSiteAuditIssuesController;
use App\Http\Controllers\Api\ContentGenius\ArticleController;
use App\Http\Controllers\Api\ContentGenius\FolderController;
use App\Http\Controllers\Api\ContentGenius\GetFoldersController;
use App\Http\Controllers\Api\ContentGenius\GetFolderByIdController;
use App\Http\Controllers\Api\GoogleAuthController;
use App\Http\Controllers\Api\GoogleBusinessController;
use App\Http\Controllers\Api\ContentGenius\KeywordArticleContentController;
use App\Http\Controllers\Api\GoogleSearchConsoleController;
use App\Http\Controllers\Api\ContentGenius\ArticleAnalysisScoreController;
use App\Http\Controllers\Api\ContentGenius\SeoMetaController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\knowledgeGraphController;
use App\Http\Controllers\Api\LocalGBPController;
use App\Http\Controllers\Api\SEOSiteAuditIssuesController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SiteMatrix\SpamScoreController;
use App\Http\Controllers\Api\UserOnboardingController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Api\PsychometricController;
use App\Http\Controllers\Api\SeoPageExplorer;

Route::get('/payment-plans', [PaymentPlanController::class, 'index']);
Route::post('/checkout/subscribe', [SubscriptionController::class, 'store']);
Route::middleware(['api'])->group(function () {
    Route::post('/upload-image', [UploadController::class, 'uploadImage']);

    // Test route
    Route::get('/test', function () {
        return response()->json(['message' => 'API is working!']);
    });

    // Auth routes
    Route::post('login', [LoginController::class, 'login']);
    Route::post('validate', [LoginController::class, 'validate_credentials']);
    Route::post('register', [RegisterController::class, 'register']);
    Route::post('check_otp', [RegisterController::class, 'check_otp']);


    Route::get('/gsc/callback', [GoogleSearchConsoleController::class, 'handleCallback']);

    // Public token validation route
    Route::get('test-token', [LoginController::class, 'validateToken']);
    // Data for seo labs api
    Route::post('related-keyword', [SeoReviewToolsController::class, 'relatedKeywords']);

    // Image Generation by Ideogram
    Route::post('generate-image', [ImageGenController::class, 'generate']);

    // Ai Article by AI
    Route::post('/generate-blog', [CreateAiArticleController::class, 'generate']);

    // Free stock images
    Route::post('/freepik-images', [FreeStockImageController::class, 'index']);

    // Seo content optimization Api
    Route::post('/content-optimization', [SeoContentOptimizationController::class, 'contentOptimization']);

    // Top ranking competitor Api
    Route::post('/serp', [TopRankingCompetitorController::class, 'serp']);

    // ================= Psycometric ================
    Route::middleware(['validate.token'])->prefix('psychometric')->group(function () {
    Route::post('/add-question', [PsychometricController::class, 'addQuestions']);
    Route::patch('/update-question', [PsychometricController::class, 'updateQuestion']);
    Route::patch('/update-option', [PsychometricController::class, 'updateOption']);
    Route::delete('/question/{id}', [PsychometricController::class, 'deleteQuestion']);
    Route::get('/questions', [PsychometricController::class, 'getQuestions']);
    Route::post('/answers', [PsychometricController::class, 'storeAnswers']);
    Route::get('/user/{id}', [PsychometricController::class, 'getUserAnswers']);
});

    // ================= Feedback ================
    
    Route::post('/save-feedback', [FeedbackController::class, 'storeUserFeedback']);
});
Route::post('/kml/generate', [KmlController::class, 'generate']);
// Auth routes
Route::post('login', [LoginController::class, 'login']);
Route::post('register', [RegisterController::class, 'register']);

// Public routes (no authentication required)
Route::get('/shared/content-quality/{token}', [App\Http\Controllers\Api\ContentQualityController::class, 'showShared']);
Route::get('/shared/content-quality/{token}/content-clarity', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedContentClarity']);
Route::get('/shared/content-quality/{token}/factuality', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedFactuality']);
Route::get('/shared/content-quality/{token}/human-effort', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedHumanEffort']);
Route::get('/shared/content-quality/{token}/information-gain', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedInformationGain']);
Route::get('/shared/content-quality/{token}/content-freshness', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedContentFreshness']);
Route::get('/shared/content-quality/{token}/user-intent', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedUserIntent']);
Route::get('/shared/content-quality/{token}/entities', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedEntities']);
Route::get('/shared/content-quality/{token}/contextual-flow', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedContextualFlow']);
Route::get('/shared/content-quality/{token}/numerical-score', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedNumericalScore']);
Route::get('/shared/content-quality/{token}/query-relevance', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedQueryRelevance']);
Route::get('/shared/content-quality/{token}/readability', [App\Http\Controllers\Api\ContentQualityController::class, 'getSharedReadability']);

// Public token validation route
Route::get('test-token', [LoginController::class, 'validateToken']);
// Data for seo labs api



// Onboarding APIs
Route::post('/onboard-user', [UserOnboardingController::class, 'onboardUser']);

Route::prefix('business-graph-keywords')->group(function () {
    // On Boarding Keywords
    Route::post('/store', [BusinessGraphKeywordsController::class, 'storeKeywords']);
});

// Protected routes
Route::middleware(['validate.token'])->group(function () {
    Route::post('logout', [LoginController::class, 'logout']);
    Route::post('refresh', [LoginController::class, 'refresh']);
    Route::get('me', [LoginController::class, 'me']);
    Route::get('/site-metrics/keywords/organic', [SiteMetrics::class, 'metricsOrganicKeywords']);
    Route::post('/finalize-onboarding', [UserOnboardingController::class, 'updateLastStep']);

    // Debug route to check authentication status
    // Route::get('debug-auth', function () {
    //     return response()->json([
    //         'message' => 'Authentication debug info',
    //         'user' => auth()->user(),
    //         'user_id' => auth()->id(),
    //         'is_authenticated' => auth()->check(),
    //         'guard' => auth()->getDefaultDriver(),
    //         'token' => auth()->getToken(),
    //         'token_payload' => auth()->payload(),
    //         'token_expires_at' => auth()->payload()->get('exp'),
    //         'current_time' => time(),
    //         'token_valid' => auth()->payload()->get('exp') > time()
    //     ]);
    // });

    // Token validation route
    Route::get('validate-token', [LoginController::class, 'validateToken']);

    // Profile Routes
    Route::put('/profile', [ProfileController::class, 'updateProfile']);
    Route::post('/add-business-search', [ProfileController::class, 'add_google_business']);
    Route::put('/profile/update-password', [ProfileController::class, 'updatePassword']);
    // Dashboard Routes
    Route::get('/quickbooks/balance', [QuickBooksController::class, 'getBalance']);
    Route::get('/seo/score', [SeoController::class, 'getScore']);
    Route::get('/tasks/pending', [TaskController::class, 'getPendingTasks']);
    Route::get('/tasks/recent-activity', [TaskController::class, 'getRecentActivity']);

    // OnPage Audit
    Route::get('/content/onpage-audits', [ContentController::class, 'onPageAudit']);
    // Run Page Audit with API
    Route::post('/content/run-page-audit', [ContentController::class, 'runPageAudit']);
    // Delete Page Audit
    Route::delete('/content/delete-audit/{id}', [ContentController::class, 'deleteAudit']);
    // Check Audit Status
    Route::get('/content/audit-status/{id}', [ContentController::class, 'getAuditStatus']);

    // Bulk Audit Routes
    Route::get('/content/bulk-audit-template', [ContentController::class, 'downloadBulkTemplate']);
    Route::post('/content/process-bulk-file', [ContentController::class, 'processBulkFile']);
    Route::post('/content/process-google-sheets', [ContentController::class, 'processGoogleSheets']);
    Route::post('/content/generate-bulk-audits', [ContentController::class, 'generateBulkAudits']);
    // ============ ============== =============== Projects ============== =============== ===============

    Route::post('/projects', [ProjectController::class, 'store']);
    Route::get('/projects/status/{website_id}', [ProjectController::class, 'checkSeoScoreStatus']);
    Route::get('/projects/all', [ProjectController::class, 'getAllProjects']);
    Route::get('/projects/active', [ProjectController::class, 'getActiveProjects']);
    Route::put('/projects/{id}/activate', [ProjectController::class, 'activateProject']);
    Route::put('/projects/{id}/deactivate', [ProjectController::class, 'deactivateProject']);

    // Website Configuration
    Route::post('/projects/{id}/configuration', [ProjectController::class, 'saveProjectConfiguration']);
    Route::get('/projects/{id}/configuration', [ProjectController::class, 'getProjectConfiguration']);
    Route::put('/projects/{id}/configuration', [ProjectController::class, 'updateProjectConfiguration']);
    Route::get('/projects/social-platforms', [ProjectController::class, 'getSocialPlatforms']);

    // Route::post('/projects/{projectId}/calculate-seo-score', [ProjectController::class, 'calculateSEOScore']);
    // Route::get('/projects/{projectId}/seo-score-status', [ProjectController::class, 'checkSEOScoreStatus']);
    // SEO Score History & Details
    Route::get('/projects/{id}/seo-scores', [ProjectController::class, 'getSeoScores']);
    Route::get('/projects/{id}/seo-scores/latest', [ProjectController::class, 'getLatestSeoScore']);
    Route::get('/projects/{id}/seo-scores/{scoreId}', [ProjectController::class, 'getSeoScoreDetails']);
    Route::post('/projects/{id}/calculate-seo-score', [ProjectController::class, 'calculateSeoScore']);
    Route::get('/projects/{id}/seo-score-status', [ProjectController::class, 'checkSeoScoreStatus']);

    // --- GSC Tracking
    // Gsc Insights
    Route::get('/projects/gsc-tracking/gsc-insights-list', [ProjectController::class, 'gscInsights']);

    // Keyword Rank Tracker
    Route::get('/projects/gsc-tracking/keyword-rank', [ProjectController::class, 'keywordRankTracker']);

    // Local Seo
    Route::get('/projects/local-seo-stats', [ProjectController::class, 'localSeoStats']);

    // ========= ============== =============== MyAio & Audit ================= =============== ============

    // All sites
    Route::get('/all-sites', [SEOAuditController::class, 'allSites']);
    // SEo Issues
    Route::post('/seo-issues', [SEOAuditController::class, 'generateSeoIssues']);

    // seo issue ai text regenrate 
    Route::post('/issue-text-regenrate', [SEOAuditController::class, 'ai_element_text_regenrate']);
    Route::post('/issue-additional-text-regenrate', [SEOAuditController::class, 'ai_additional_text_regenrate']);

    // SEO Issue Fixes
    Route::post('/seo-issues-fixes', [SEOAuditController::class, 'seo_issues_fixes']);

    //seo indexing 
    Route::post('/seo-total-pages', [SEOAuditController::class, 'total_non_index_pages']);
    Route::post('/seo-total-index-pages', [SEOAuditController::class, 'total_index_pages']);
    Route::post('/seo-page-index', [SEOAuditController::class, 'index_page']);
    Route::post('/check-index-pages-status', [SEOAuditController::class, 'check_status_of_indexing']);


    // SEo markup
    Route::post('/seo-markup', [SEOAuditController::class, 'seo_markup']);


    // website Analytics 
    Route::post('/website_analytics', [SEOAuditController::class, 'website_analytics']);

    // open graph
    Route::post('/seo-open-graph', [SEOAuditController::class, 'openGraph']);

    // Twitter card
    Route::post('/seo-twitter-card', [SEOAuditController::class, 'twitterCard']);

    // Deploy additional (Open Graph) fixes
    Route::post('/seo-additional-issue-fix', [SEOAuditController::class, 'seo_additional_issues_fixes']);

    // ========= ============== =============== MKnowledge Graph ================= =============== ============
    Route::get('/knowledge-graph-keywords/{projectId}', [knowledgeGraphController::class, 'get_keywords_against_pages']);
    Route::post('/add-knowledge-graph-keywords', [knowledgeGraphController::class, 'add_keywords_against_page']);
    Route::post('/add-services', [knowledgeGraphController::class, 'add_services']);
    Route::get('/get-services/{projectId}', [knowledgeGraphController::class, 'get_services_against_project']);
    Route::post('/add-knowledge-graph-services-keywords', [knowledgeGraphController::class, 'add_keywords_against_services']);
    Route::get('/testets', [knowledgeGraphController::class, 'getKeywordsFromUrl']);




    // ============= Overview =================
    Route::post('/seo-audit/check-non-canonical-links', [SEOAuditController::class, 'checkNonCanonicalLinks']);
    Route::get('/seo-audit/audit-stats/{projectId}', [SEOAuditController::class, 'getProjectSeoStats']);
    // Seo Overview Report
    Route::get('/seo/report', [SEOAuditController::class, 'seoOverviewReport']);
    Route::post('/seo/overview', [SEOAuditController::class, 'overview']);
    // Seo Integrations
    Route::get('/seo/integrations', [SEOAuditController::class, 'seoIntegrations']);

    // Crawl Monitoring
    Route::get('/crawl-monitoring/crawler-stats', [SEOAuditController::class, 'crawlerStats']);

    // ========== Site Audit
    // All Audits
    Route::post('/all-audits/projects-pages-count', [SEOSiteAuditController::class, 'projectsAndPagesCount']);
    Route::post('/all-audits/audited-sites', [SEOSiteAuditController::class, 'auditedSites']);

    // ------------- Page Explorer ---------------
    Route::post('/audit/page-explorer', [SEOSiteAuditController::class, 'pageExplorer']);

    // ------------ Live Monitoring -------------
    Route::post('/audit/live-monitoring', [SEOSiteAuditController::class, 'liveMonitoring']);

    // ---------- Email Alerts -----------------
    Route::get('audit/email-alerts', [SEOAuditController::class, 'emailAlerts']);

    // ------------ Domain Level ---------------

    Route::post('/audit/domain-level-audit', [SEOSiteAuditController::class, 'domainLevel']);

    // ------------ Site Issues ---------------

    Route::post('/audit/seo_site_issues', [SEOSiteAuditIssuesController::class, 'generateSeoIssuesFromCrawler']);


    // ========= ============== =============== Page Explorer ================= =============== ============
    Route::post('/page/audit', [SeoPageExplorer::class, 'page_overview']);



    // ========== ========= ============ My Aio PPC ============= ============= ==================

    // Google Ads Accounts
    Route::get('/ppc/google-ads-accounts', [PPCController::class, 'googleAdsAccounts']);

    // Google Ads Businesses
    Route::get('/ppc/google-ads-businesses', [PPCController::class, 'googleAdsBusinesses']);

    // Meta Ads
    Route::get('/ppc/meta-ads', [PPCController::class, 'metaAdsData']);

    //  ======== =========== ============= Content Controller =========== ========== =============

    // Content Genius Articles
    Route::get('/content/articles', [ContentController::class, 'articlesList']);
    // OnPage Audit
    Route::get('/content/onpage-audits', [ContentController::class, 'onPageAudit']);
    // Topical Maps
    Route::get('/content/pillar-ideas', [ContentController::class, 'pillarIdeas']);
    // Content Planner
    Route::get('/content/content-planner', [ContentController::class, 'contentPlanner']);

    // -------- All Sites --------Site Explorer
    Route::get('/site-metrics/site-explorer', [SiteMetrics::class, 'siteExplorer']);
    // Content Planner dynamic API routes
    Route::prefix('content/planner')->group(function () {
        Route::get('clusters', [App\Http\Controllers\Api\ContentPlannerController::class, 'index']);
        Route::post('generate', [App\Http\Controllers\Api\ContentPlannerController::class, 'generate']);
        Route::post('export', [App\Http\Controllers\Api\ContentPlannerController::class, 'export']);
        Route::post('share', [App\Http\Controllers\Api\ContentPlannerController::class, 'share']);
        Route::delete('clusters', [App\Http\Controllers\Api\ContentPlannerController::class, 'destroy']);
    });

    // -------- All Sites --------Site Explorer
    Route::get('/site-metrics/site-explorer', [SiteMetrics::class, 'siteExplorer']);

    // ----------- Pages --------------

    // Organic pages
    Route::get('/site-metrics/pages/organic-pages', [SiteMetrics::class, 'organicPages']);
    // Paid pages
    Route::get('/site-metrics/pages/paid-pages', [SiteMetrics::class, 'paidPages']);

    // --------- Position Changes -------------

    // Organic Position changes
    Route::get('/site-metrics/position-changes/organic', [SiteMetrics::class, 'organicPositionChanges']);

    // --------------- BackLinks -------------------
    // Backlinks Stats Overview
    Route::get('/site-metrics/backlinks/stats', [SiteMetrics::class, 'backlinksStats']);

    // Backlinks List
    Route::get('/site-metrics/backlinks/list', [SiteMetrics::class, 'backlinksList']);

    // ----------- Keywords -------------
    // Organic Keywords

    // ------------------ Subdomains ----------------
    Route::get('/site-metrics/subdomains/organic', [SiteMetrics::class, 'organicSubdomains']);

    // ----------- Competitors --------------
    Route::get('/site-metrics/competitors/competitors-results', [SiteMetrics::class, 'competitorResults']);
    // ==================  Issues fix Start  ==================
    Route::post('/issue_fix/fix_sitemap', [sitemapIssueFixController::class, 'fixSitemapIssues']);
    Route::post('/issue_fix/fix_robot_txt', [robotTxtFixController::class, 'fixRobotTxtIssues']);
    Route::post('/issue_fix/fix_domain_issues', [domainIssueFixController::class, 'fixDomainIssues']);
    // ==================  Issues fix End  ==================
    // ==================  Site Matrix  ==================
    Route::post('/whois_overview', [siteMatrixController::class, 'overview']);
    Route::post('/site_explorer', [SiteExplorerController::class, 'explore']); // domain + pages

    Route::post('/dfs/on_page/instant',  [DataForSeoProxyController::class, 'onPageInstant']);
    Route::post('/dfs/backlinks/summary', [DataForSeoProxyController::class, 'backlinksSummary']);
    Route::post('/dfs/whois/overview',   [DataForSeoProxyController::class, 'whoisOverview']);
    Route::post('/site_metrics/pages', [PagesReportController::class, 'pages']);
    Route::post('/site_metrics/pages/latest', [PagesReportReadController::class, 'latest']);
    Route::post('/site_metrics/pages/{id}', [PagesReportReadController::class, 'byId']); // direct id

    Route::post('/site_metrics/subdomains', [SubdomainsReportController::class, 'subdomains']);
    Route::post('/site_metrics/keywords', [KeywordsReportController::class, 'keywords']);
    Route::post('/site_metrics/keywords_history', [PositionHistoryController::class, 'positionHistory']);
    Route::post('/site_metrics/org_keywords_history', [PositionHistoryControllerOrg::class, 'positionHistoryOrganic']);
    Route::get('/site_metrics/domain_keywords', [OrgKeywordsSerpstatController::class, 'getDomainKeywords']);
    Route::get('/site_metrics/ad_keywords',     [OrgKeywordsSerpstatController::class, 'getAdKeywords']);
    Route::post('/site_metrics/get_keywords',     [KeywordsSerpstatController::class, 'getDomainKeywordsBoth']);
    Route::post('/site_metrics/get_keywords_history',     [KeywordsHistoryController::class, 'getDomainKeywordsHistory']);

    Route::post('site_metrics/search_type_summary', [SearchTypeSummaryController::class, 'summary']);
    Route::post('/site_metrics/serpstat/organic_competitors',  [OrganicCompetitorsController::class, 'fetch']);
    Route::post('/site_metrics/serpstat/organic_competitors_overview',  [OrganicSiteMetricsCompetitorsController::class, 'organicCompetitorOverview']);
    Route::post('/site_metrics/competitors', [OrganicSiteMetricsCompetitorsController::class, 'organicAndPaidOverview']);
    Route::post('/site_metrics/keywords/paid', [PaidKeywordsReportController::class, 'paid']);
    Route::post('site-metrics/backlinks-summary', [BacklinkSummaryController::class, 'summary']);
    Route::post('site-metrics/backlink', [BacklinkController::class, 'index']);
    Route::post('site-metrics/referring-domains', [ReferringDomainsController::class, 'index']);
    Route::post('/get-spam-score', [SpamScoreController::class, 'getSpamScore']);
    Route::post('site-metrics/backlink-trends', [BacklinkTrendsController::class, 'trends']);
    Route::post('/site_metrics/keywords', [KeywordsSplitReportController::class, 'keywords']);
    Route::post('/site-metrics/index-pages', [DomainPagesSummaryController::class, 'index']);
    Route::post('/site-matrix/anchors', [AnchorsController::class, 'index']);
    Route::post('/site-matrix/referring-networks', [ReferringNetworksController::class, 'index']);

    Route::post('/site-metrics/holistic-seo', HolisticSeoController::class);

    // ============================================== Content Genius
    Route::post('related-keyword', [SeoReviewToolsController::class, 'relatedKeywords']);

    // Image Generation by Ideogram
    Route::post('generate-image', [ImageGenController::class, 'generate']);

    // Ai Article by AI
    Route::post('/generate-blog', [CreateAiArticleController::class, 'generate']);

    // Free stock images
    Route::post('/freepik-images', [FreeStockImageController::class, 'index']);

    // Seo content optimization Api
    Route::post('/content-optimization', [SeoContentOptimizationController::class, 'contentOptimization']);

    // Top ranking competitor Api
    Route::post('/serp', [TopRankingCompetitorController::class, 'serp']);

    // content genius article Api
    Route::post('/article', [ArticleController::class, 'articles']);

    // Folder create Api
    Route::post('/create-folder', [FolderController::class, 'store']);

    // Get folders Api
    Route::get('/folders', [GetFoldersController::class, 'index']);

    // Get folder by ID Api
    Route::post('/get-folder', [GetFolderByIdController::class, 'show']);

    // Update article Api
    Route::put('/article/update', [ArticleController::class, 'update']);

    // Get paginated article
    Route::post('/article/paginate', [ArticleController::class, 'getPaginatedArticles']);

    // Get Deleted paginated article
    Route::post('/article/deleted-paginate', [ArticleController::class, 'getDeletedArticles']);

    // Api to soft delete the article
    Route::patch('/articles/delete', [ArticleController::class, 'toggleDelete']);

    // Store keyword and article content
    Route::post('/keyword-article', [KeywordArticleContentController::class, 'store']);
    Route::post('/keyword-article-update', [KeywordArticleContentController::class, 'update']);

    //Api to generate meta title and descriptions
    Route::post('/seo/generate-meta', [SeoMetaController::class, 'generateMeta']);

    //Api to insert meta and update title
    Route::post('seo/upsert-meta', [SeoMetaController::class, 'insertMetaAndUpdateTitle']);

    Route::post('/keyword-article-update', [KeywordArticleContentController::class, 'update']);



    // Article analysis score Api
    Route::post('/analysis-score', [ArticleAnalysisScoreController::class, 'upsert']);

    Route::post('/site-metrics/overview', [OptimizingScoreController::class, 'overview']);
    // Route::post('/site-metrics/revamp-overview', [OptimizingScore::class, 'overview']);






    Route::middleware(['validate.token'])->group(function () {

        // GSC Routes
        Route::get('/gsc/auth-url', [GoogleSearchConsoleController::class, 'getAuthUrl']);
        // Route::post('/gsc/exchange-token', [GoogleSearchConsoleController::class, 'exchangeToken']);
        Route::get('/gsc/check-connection', [GoogleSearchConsoleController::class, 'checkConnection']);
        Route::post('/gsc/disconnect', [GoogleSearchConsoleController::class, 'disconnect']);
        Route::get('/gsc/sites', [GoogleSearchConsoleController::class, 'getVerifiedSites']);
        Route::post('/gsc/metrics', [GoogleSearchConsoleController::class, 'fetchMetrics']);
        Route::post('/gsc/site-stats', [GoogleSearchConsoleController::class, 'getSiteStats']);
        Route::post('/gsc/pages-metrics', [GoogleSearchConsoleController::class, 'getPagesWithMetrics']);
        Route::post('/gsc/backlinks', [GoogleSearchConsoleController::class, 'getBacklinkMetrics']);
        Route::post('/gsc/keywords', [GoogleSearchConsoleController::class, 'getKeywords']);
        Route::post('/gsc/keyword-metrics', [GoogleSearchConsoleController::class, 'getKeywordMetrics']);
        Route::post('/gsc/keyword-distribution', [GoogleSearchConsoleController::class, 'getKeywordDistribution']);
        Route::post('/gsc/metrics-timeseries', [GoogleSearchConsoleController::class, 'getMonthlyMetrics']);
        Route::post('/gsc/ranking', [GoogleSearchConsoleController::class, 'getDailyRankings']);
        Route::post('/gsc/organic-pages-by-traffic', [GoogleSearchConsoleController::class, 'getOrganicPagesByTraffic']);
        Route::post('/gsc/page-detail', [GoogleSearchConsoleController::class, 'getPageDetail']);
        Route::post('/gsc/daily-keyword-distribution', [GoogleSearchConsoleController::class, 'getDailyKeywordDistribution']);
        Route::post('/gsc/keyword-detail', [GoogleSearchConsoleController::class, 'getKeywordDetail']);
        Route::post('/gsc/keyword-movements', [GoogleSearchConsoleController::class, 'getKeywordMovements']);
        Route::post('/gsc/keyword-movements-details', [GoogleSearchConsoleController::class, 'getDetailedKeywordMovements']);
        Route::post('/gsc/sitemaps', [GoogleSearchConsoleController::class, 'getSitemaps']);

        // Site Events
        Route::post('/gsc/events', [GoogleSearchConsoleController::class, 'createEvent']);
        Route::get('/gsc/events', [GoogleSearchConsoleController::class, 'getEvents']);
        Route::get('/gsc/events/{eventId}', [GoogleSearchConsoleController::class, 'getEventDetails']);
        // SiteStructure
        Route::post('/gsc/site-structure-metrics', [GoogleSearchConsoleController::class, 'getSiteStructureWithMetrics']);
    });
    // Topical Maps Routes
    Route::prefix('content/topical-maps')->group(function () {
        Route::get('/', [TopicalMapController::class, 'index']);
        Route::post('/', [TopicalMapController::class, 'store']);
        Route::get('/{id}', [TopicalMapController::class, 'show']);
        Route::delete('/{id}', [TopicalMapController::class, 'destroy']);
        Route::get('/folders/list', [TopicalMapController::class, 'getFolders']);
        Route::post('/folders', [TopicalMapController::class, 'createFolder']);
        Route::get('/{id}/api-data', [TopicalMapController::class, 'getApiData']);
        Route::get('/{id}/generate-diagram', [TopicalMapController::class, 'generateDiagram']);
        Route::post('/save-selected-ideas', [TopicalMapController::class, 'saveSelectedIdeas']);
        Route::get('/{id}/selected-ideas', [TopicalMapController::class, 'getSelectedIdeas']);
        Route::put('/{id}/folder-settings', [TopicalMapController::class, 'updateFolderSettings']);

        // Individual idea management routes
        Route::post('/save-idea', [TopicalMapController::class, 'saveIdea']);
        Route::post('/remove-idea', [TopicalMapController::class, 'removeIdea']);
        Route::delete('/{id}/clear-ideas', [TopicalMapController::class, 'clearIdeas']);

        // Export route
        Route::get('/{id}/export', [TopicalMapController::class, 'exportTopicalMap']);

        // Content creation tracking routes
        Route::post('/save-idea-content', [TopicalMapController::class, 'saveIdeaContent']);
        Route::get('/{id}/idea-content-status', [TopicalMapController::class, 'getIdeaContentStatus']);
    });


    // SEO Metatags Generation Routes
    Route::prefix('seo-metatags')->group(function () {
        Route::post('/generate-single', [SeoMetatagsController::class, 'generateSingle']);
        Route::post('/generate-bulk', [SeoMetatagsController::class, 'generateBulk']);
        Route::post('/export-excel', [SeoMetatagsController::class, 'exportExcel']);
        Route::get('/download-template', [SeoMetatagsController::class, 'downloadTemplate']);
        Route::get('/stored', [SeoMetatagsController::class, 'getStoredMetatags']);
        Route::delete('/{id}', [SeoMetatagsController::class, 'deleteMetatag']);
    });

    Route::prefix('content/content-quality')->group(function () {
        Route::get('scores', [App\Http\Controllers\Api\ContentQualityController::class, 'index']);
        Route::post('analyze', [App\Http\Controllers\Api\ContentQualityController::class, 'analyze']);
        Route::get('{id}', [App\Http\Controllers\Api\ContentQualityController::class, 'show']);
        Route::get('{id}/complete', [App\Http\Controllers\Api\ContentQualityController::class, 'showComplete']);
        Route::post('{id}/share', [App\Http\Controllers\Api\ContentQualityController::class, 'share']);
        Route::delete('{id}', [App\Http\Controllers\Api\ContentQualityController::class, 'destroy']);
        Route::get('{id}/content-clarity', [App\Http\Controllers\Api\ContentQualityController::class, 'getContentClarity']);
        Route::get('{id}/factuality', [App\Http\Controllers\Api\ContentQualityController::class, 'getFactuality']);
        Route::get('{id}/human-effort', [App\Http\Controllers\Api\ContentQualityController::class, 'getHumanEffort']);
        Route::get('{id}/information-gain', [App\Http\Controllers\Api\ContentQualityController::class, 'getInformationGain']);
        Route::get('{id}/content-freshness', [App\Http\Controllers\Api\ContentQualityController::class, 'getContentFreshness']);
        Route::get('{id}/user-intent', [App\Http\Controllers\Api\ContentQualityController::class, 'getUserIntent']);
        Route::get('{id}/entities', [App\Http\Controllers\Api\ContentQualityController::class, 'getEntities']);
        Route::get('{id}/contextual-flow', [App\Http\Controllers\Api\ContentQualityController::class, 'getContextualFlow']);
        Route::get('{id}/numerical-score', [App\Http\Controllers\Api\ContentQualityController::class, 'getNumericalScore']);
        Route::get('{id}/query-relevance', [App\Http\Controllers\Api\ContentQualityController::class, 'getQueryRelevance']);
        Route::get('{id}/readability', [App\Http\Controllers\Api\ContentQualityController::class, 'getReadability']);
    });

    // Content Rewrite AI Settings
    Route::get('/content-rewrite/settings', [App\Http\Controllers\Api\ContentRewriteController::class, 'getSettings']);
    Route::post('/content-rewrite/settings', [App\Http\Controllers\Api\ContentRewriteController::class, 'updateSettings']);
    Route::get('/content-rewrite/options', [App\Http\Controllers\Api\ContentRewriteController::class, 'getAvailableOptions']);
    Route::post('/content-rewrite/rewrite', [App\Http\Controllers\Api\ContentRewriteController::class, 'rewriteContent']);
    Route::get('/content-rewrite/history', [App\Http\Controllers\Api\ContentRewriteController::class, 'getHistory']);

    // New Keyword Research API Routes
    Route::post('/keywords/research', [KeywordsController::class, 'searchKeywords']);
    Route::post('/keywords/details', [KeywordsController::class, 'getKeywordDetails']);
    Route::post('/keywords/create-list', [KeywordsController::class, 'createKeywordList']);
    Route::get('/keywords/lists', [KeywordsController::class, 'keywordsList']);
    Route::post('/keywords/list-keywords', [KeywordsController::class, 'getListKeywords']);
    Route::get('/keywords/research-history', [KeywordsController::class, 'getHistory']);
    Route::post('/keywords/research-history', [KeywordsController::class, 'addHistory']);
    Route::delete('/keywords/delete-list', [KeywordsController::class, 'deleteKeywordList']);
    Route::delete('/keywords/delete-history', [KeywordsController::class, 'deleteSearchHistory']);
    Route::post('/keywords/fetch-data', [KeywordsController::class, 'fetchKeywordData']);




    // Keyword Research Detail Metrics
    Route::post('/keywords/detail-metrics', [App\Http\Controllers\Api\KeywordController::class, 'getDetailMetrics']);




    //PSI API

    Route::post('/psi-metrics',[SEOAuditController::class,'getPSIMetrics']);

    // OnPageAudit Routes

   
    Route::post('/topical-terms', [ContentController::class, 'getTopicalTerms']);
    Route::post('/questions', [ContentController::class, 'getQuestions']);
    Route::post('/meta-tags', [ContentController::class, 'getMetaTags']);
    Route::post('/get-backlinks-metrics', [ContentController::class, 'getBacklinksMetrics']);
    Route::post('/scrape', [ContentController::class, 'extractContent']);
    Route::post('/seo/instant', [ContentController::class, 'instant']);
    Route::post('/link-preview', [ContentController::class, 'fetchLinkPreview'])->name('link-preview.fetch');

    Route::post('/content/page-structure-competitors', [ContentController::class, 'pagestructureCompetitors']);
    Route::post('/serp-data', [ContentController::class, 'getSerpDataWithContentScores']);
    Route::post('/generate-report', [ContentController::class, 'exportPdf']);
    Route::post('/get-content-scores', [ContentController::class, 'getContentScores']);
    Route::post('/average-referring-domains', [ContentController::class, 'getAverageReferringDomains']);
    Route::post('/content/competitor-content-scores', [ContentController::class, 'competitorContentScores']);
    Route::post('/get-inoutlinks', [ContentController::class, 'getInternalExternalLinks']);
    Route::delete('/delete-outlinks/{recommendedOutlink}', [ContentController::class, 'deleteOutlinks']);
    Route::delete('/delete-inlinks/{recommendedInlink}', [ContentController::class, 'deleteInlinks']);
    Route::post('/desktop-psi', [ContentController::class, 'getDesktopMetrics']);
    Route::post('/mobile-psi', [ContentController::class, 'getMobileMetrics']);
    Route::post('/backlinks', [ContentController::class, 'getBackLinks']);


    //KeywordsRank Routes

    Route::post('/krt-sites', [KeywordsRankController::class, 'addKRTSites']);
    Route::get('/get-krt-sites', [KeywordsRankController::class, 'getKRTSites']);
    Route::delete('/delete-krt-sites/{id}', [KeywordsRankController::class, 'deleteKRTSites']);
    Route::put('/krt-sites/{id}', [KeywordsRankController::class, 'updateKRTSites']);
    Route::post('/add-krt-sites-keywords', [KeywordsRankController::class, 'addKRTSitesKeyword']);
    Route::get('/get-krt-sites-keywords', [KeywordsRankController::class, 'getKRTSitesKeywords']);
    Route::put('/update-krt-sites-keywords', [KeywordsRankController::class, 'updateKRTSitesKeywords']);
    Route::post('/keywords-pos', [KeywordsRankController::class, 'getKeywordsAndPositions']);
    Route::get('/site-overview/{siteId}', [KeywordsRankController::class, 'getSiteOverview']);
    Route::get('/top10-history/{siteId}', [KeywordsRankController::class, 'getTop10KeywordsHistory']);
    Route::get('/avg-position-history/{siteId}', [KeywordsRankController::class, 'getAvgPositionHistory']);
    Route::get('/krt-sites/{id}/description', [KeywordsRankController::class, 'getSiteDescription']);
    Route::put('/krt-sites/{id}/description', [KeywordsRankController::class, 'updateSiteDescription']);
    Route::get('/krt-sites/{siteId}/keywords', [KeywordsRankController::class, 'getKeywordsBySite']);
    Route::post('/serp-competitors', [KeywordsRankController::class, 'getCompetitors']);
    Route::post('/keyword-recrawl', [KeywordsRankController::class, 'recrawl']);
    Route::get('/fetch-keywords/{id}', [KeywordsRankController::class, 'fetchKeywords']);
    Route::post('/keywords/keywords-history-store', [KeywordsController::class, 'store']);
    Route::get('/keywords/history', [KeywordsController::class, 'keywordsHistory']);
    Route::get('/keywords/history/view-keyword', [KeywordsController::class, 'keywordHistoryView']);
    Route::delete('/keywords/history/{id}', [KeywordsController::class, 'destroy']);
    Route::post('/keyword-tracker-metrics', [KeywordsRankController::class, 'getKeywordTrackerMetrics']);



    // AI Content Generation
    Route::post('/ai/cloud-generate', [App\Http\Controllers\Api\AIContentController::class, 'generateWithCloud']);
    Route::post('/ai/gpt-generate', [App\Http\Controllers\Api\AIContentController::class, 'generateWithGPT']);

    // AI Content History
    Route::post('/ai/save-history', [App\Http\Controllers\Api\AIContentController::class, 'saveHistory']);
    Route::get('/ai/history/{template?}', [App\Http\Controllers\Api\AIContentController::class, 'getHistory']);



    //Report Builder Routes
    Route::post('/generate-report-builder',[ReportBuilderController::class,'index']);
    // ✅ new list for table
    Route::get('/reports', [ReportBuilderController::class, 'list']);

    // ✅ optional delete
    Route::delete('/reports/{id}', [ReportBuilderController::class, 'destroy']);
});



// ============ ============== =============== Projects ============== =============== ===============

// --- GSC Tracking
// Gsc Insights
Route::get('/projects/gsc-tracking/gsc-insights-list', [ProjectController::class, 'gscInsights']);

// Keyword Rank Tracker
Route::get('/projects/gsc-tracking/keyword-rank', [ProjectController::class, 'keywordRankTracker']);

// Local Seo
Route::get('/projects/local-seo-stats', [ProjectController::class, 'localSeoStats']);

// ========= ============== =============== MyAio & Audit ================= =============== ============

// All sites
Route::get('/all-sites', [SEOAuditController::class, 'allSites']);

// ============= Overview =================

// Seo Overview Report
Route::get('/seo/report', [SEOAuditController::class, 'seoOverviewReport']);
// Seo Integrations
Route::get('/seo/integrations', [SEOAuditController::class, 'seoIntegrations']);

// Crawl Monitoring
Route::get('/crawl-monitoring/crawler-stats', [SEOAuditController::class, 'crawlerStats']);

// ---------- Email Alerts -----------------
Route::get('audit/email-alerts', [SEOAuditController::class, 'emailAlerts']);

// ------------ Domain Level ---------------

//Route::get('/audit/domain-level-audit', [SEOAuditController::class, 'domainLevel']);

// ========== ========= ============ My Aio PPC ============= ============= ==================

// Google Ads Accounts
Route::get('/ppc/google-ads-accounts', [PPCController::class, 'googleAdsAccounts']);

// Google Ads Businesses
Route::get('/ppc/google-ads-businesses', [PPCController::class, 'googleAdsBusinesses']);

// Meta Ads
Route::get('/ppc/meta-ads', [PPCController::class, 'metaAdsData']);

//  ======== =========== ============= Content Controller =========== ========== =============

// Content Genius Articles
Route::get('/content/articles', [ContentController::class, 'articlesList']);

// Topical Maps
Route::get('/content/pillar-ideas', [ContentController::class, 'pillarIdeas']);
// Content Planner
Route::get('/content/keywords', [ContentController::class, 'keywordsPlanner']);


//  ========== ========== ============= Keywords ============== ========== ===============



// Keywords List (Legacy)
// -- Keyword View (keyword Research (list))
Route::get('/keywords/keyword-view', [KeywordsController::class, 'keywords']);

// Keywords History (Keywords Magic Tool)
Route::get('/keywords/history', [KeywordsController::class, 'keywordsHistory']);
// -- View (Keyword magic tool history)
Route::get('/keywords/history/view-keyword', [KeywordsController::class, 'keywordHistoryView']);
// Keyword Ran Tracker
Route::get('/keywords/keyword-ranking', [KeywordsController::class, 'keywordTracker']);
// (Keyword Gap)
Route::get('/keywords/comparison', [KeywordsController::class, 'comparisonWithCompetitorStats']);
// -- Keyword gap Analysis (Keyword gap)
Route::get('/keywords/keyword-gap-analysis', [KeywordsController::class, 'keywordGapAnalysis']);



//Route::get('/keywords/keyword-ranking', [KrtSiteController::class, 'index']);


// =========== =========== ============ Reports Builder =========== ============= ==========
// Reports List
Route::get('/seo/reports/list', [SEOReportsController::class, 'auditedSitesReportsList']);

// ========== GBP Galatic ============

// ============ ============ ============ ========== GBP Galatic ============ ============ ============ ============

// GBP Projects List

Route::middleware('validate.token')->group(function () {
    Route::post('/gbp/location/data', [GoogleBusinessController::class, 'getLocationData']);

    Route::post('/gbp/point-competitors', [SeoHeatmapController::class, 'getPointCompetitors']);

    Route::get('/gbp/get-access/{userId}', [GoogleController::class, 'getAccessTokenByUserId']);

    Route::get('/gbp/projects', [GBPGalacticController::class, 'gbpProjectsList']);
    // Route to fetch GBP posts list (Posts)
    Route::get('/gbp-galactic/posts', [GBPGalacticController::class, 'gbpPostsList']);
    //  Route to fetch list of GBP reviews for a business
    Route::get('/gbp-galactic/reviews', [GBPGalacticController::class, 'gbpReviewsList']);
    // Get GBP review statistics
    Route::get('/gbp-galactic/review-stats', [GBPGalacticController::class, 'gbpReviewStats']);
    // Get GBP Q&A list
    Route::get('/gbp-galactic/QAs', [GBPGalacticController::class, 'gbpQAList']);
    // Get stats for GBP Q&A entries
    Route::get('/gbp-galactic/QAs-stats', [GBPGalacticController::class, 'gbpQAStats']);
    // Get Gbp My Tasks
    Route::get('/gbp-galactic/my-tasks-list', [GBPGalacticController::class, 'myTasks']);

    Route::post('/gmb/generate-content', [GMBContentController::class, 'generateContent']);
    Route::post('/gmb/generate-image-prompt', [GMBContentController::class, 'generateImagePrompt']);

    Route::post('/gbp-score', [GBPScoringController::class, 'getGbpScore']);


    Route::delete('/gbp/disconnect', [GoogleBusinessController::class, 'disconnect']);

    Route::post('/gmb/generate-report', [LocalGBPController::class, 'createReport']);
    // GBP === GBP =====

    // Route::prefix('brightlocal')->group(function () {
    //     Route::post('/create-lsg-report', [SeoHeatmapController::class, 'createLsgReport']);
    //     Route::get('/health', [SeoHeatmapController::class, 'health']);
    // });



    Route::prefix('seo-heatmap')->group(function () {
        // Keyword tracking routes
        Route::post('/create-report', [SeoHeatmapController::class, 'createLsgReport']);
        Route::get('/keywords/{id}/heatmap', [SeoHeatmapController::class, 'getKeywordHeatmap']);
        Route::put('/keywords/{id}', [SeoHeatmapController::class, 'updateKeywordConfig']);
        Route::delete('/keywords/{id}', [SeoHeatmapController::class, 'deleteKeyword']);
        Route::post('/keywords/{id}/run', [SeoHeatmapController::class, 'runKeywordReport']);
        Route::get('/profile/{profileId}/keywords', [SeoHeatmapController::class, 'listKeywords']);

        // Existing routes
        Route::get('/report/{reportId}/status', [SeoHeatmapController::class, 'checkReportStatus']);
        Route::get('/run-times', [SeoHeatmapController::class, 'getRunTimes']);
        Route::post('/competitors', [SeoHeatmapController::class, 'getCompetitors']);
        Route::post('/competitor-details', [SeoHeatmapController::class, 'getCompetitorDetails']);
        Route::delete('/locations/delete-recent', [SeoHeatmapController::class, 'deleteRecentLocations']);
    });

    // Citations
    Route::prefix('citations')->group(function () {
        Route::post('/citation-campaign', [SeoHeatmapController::class, 'createCitationCampaign']);
        Route::post('/citation-campaign/confirm/{id}', [SeoHeatmapController::class, 'confirmCampaign']);
        Route::get('/citation-campaigns/{profile_id}', [SeoHeatmapController::class, 'listCitationCampaigns']);
        Route::delete('/citation-campaign/{id}', [SeoHeatmapController::class, 'deleteCampaign']);
        Route::get('/citation-campaign/details/{id}', [SeoHeatmapController::class, 'getCampaignDetails']);
    });

    Route::post('/seo/populate-business-categories', [SeoHeatmapController::class, 'populateBusinessCategories']);
});

// =========== =========== ============ Authority Building ============== =================== =============

// Pr Distribution
Route::get('/authority-building/pr-distribution', [AuthorityBuildingController::class, 'prDistribution']);
// Cloud stacks
Route::get('/authority-building/cloud-stacks', [AuthorityBuildingController::class, 'cloudStacks']);
// LLM visibility
Route::get('/authority-building/llm-visibility', [AuthorityBuildingController::class, 'questLlmVisibility']);
// Indexer
Route::get('/authority-building/indexer', [AuthorityBuildingController::class, 'indexer']);
// Templates
Route::get('/authority-building/templates', [AuthorityBuildingController::class, 'templates']);

//  ======== ============ ========== Backlinks =========== ============== ================

// Backlinks Research
Route::get('/backlinks/backlinks-research', [BacklinksController::class, 'backlinksResearch']);

// Link gap analysis
Route::get('/backlinks/link-gap', [BacklinksController::class, 'linkGapAnalysis']);

// Compare backlinks
Route::get('/backlinks/backlink-profile-analysis', [BacklinksController::class, 'compareBacklinks']);

//  ========= =========== ============== Bulk Url Analyzer ========= =========== ================

Route::get('/bulk-url-analyzer', [BulkUrlAnalyzerController::class, 'bulkUrlAnalyzer']);
https: //discord.com/channels/@me/1354488851208470538
//  ============ ============= ========== My Aio V1 ============= ============== ==============

Route::get('/myaio-v1/domain-tasks', [MyAioV1Controller::class, 'domainTasks']);



//  ======= ============ ========== Local Seo ========== ============== ==============

//  My Businesses 
Route::get('/local-seo/my-business-list', [LocalSeoController::class, 'myBusinessesList']);

// Local Seo Heatmap
Route::get('/local-seo/local-seo-heatmap', [LocalSeoController::class, 'localSeoHeatmap']);

// GBP Automation

// -- My Tasks
Route::get('/local-seo/automation/my-tasks-businesses', [LocalSeoController::class, 'aioBusinesses']);


// -- Question and answers
Route::get('/local-seo/gbp-automation-qas', [LocalSeoController::class, 'questionAnswers']);

//  -- Reviews
Route::get('/local-seo/gbp-automation-reviews', [LocalSeoController::class, 'reviews']);

Route::post('/projects', [ProjectController::class, 'store']);
Route::get('/projects/status/{website_id}', [ProjectController::class, 'status']);
Route::post('/projects/status', [ProjectController::class, 'checkStatus']);
Route::post('/pagespeed', [PageSpeedController::class, 'analyze']);




//On Page Audit Detail Routes - Moved to API middleware group above
// Analytics for GA4
Route::post('/analytics', [AnalyticsController::class, 'fetch']);
Route::middleware('validate.token')->prefix('google')->group(function () {
    Route::get('/oauth/google/redirect/{context}', [GoogleController::class, 'redirect']);


    // Accounts
    Route::get('/accounts', [GoogleBusinessController::class, 'listAccounts']);

    // Locations
    Route::get('/accounts/{accountId}/locations', [GoogleBusinessController::class, 'listLocations']);

    // Reviews
    Route::get('/accounts/{accountId}/locations/{locationId}/reviews', [GoogleBusinessController::class, 'listReviews']);
    Route::post('/accounts/{accountId}/locations/{locationId}/reviews/{reviewId}/reply', [GoogleBusinessController::class, 'replyReview']);
    Route::patch('/accounts/{accountId}/locations/{locationId}/reviews/{reviewId}/reply', [GoogleBusinessController::class, 'updateReviewReply']);
    Route::delete('/accounts/{accountId}/locations/{locationId}/reviews/{reviewId}/reply', [GoogleBusinessController::class, 'deleteReviewReply']);

    // Questions
    Route::get('/locations/{locationId}/questions', [GoogleBusinessController::class, 'listQuestions']);
    Route::post('/locations/{locationId}/questions', [GoogleBusinessController::class, 'createQuestion']);
    Route::patch('/locations/{locationId}/questions/{questionId}', [GoogleBusinessController::class, 'updateQuestion']);
    Route::delete('/locations/{locationId}/questions/{questionId}', [GoogleBusinessController::class, 'deleteQuestion']);

    // Answers
    Route::get('/locations/{locationId}/questions/{questionId}/answers', [GoogleBusinessController::class, 'listAnswers']);
    Route::post('/locations/{locationId}/questions/{questionId}/answers', [GoogleBusinessController::class, 'createAnswer']);
    Route::patch(
        '/accounts/{accountId}/locations/{locationId}/questions/{questionId}/answers/{answerId}',
        [GoogleBusinessController::class, 'updateAnswer']
    );

    Route::delete(
        '/accounts/{accountId}/locations/{locationId}/questions/{questionId}/answers/{answerId}',
        [GoogleBusinessController::class, 'deleteAnswer']
    );

    // Posts
    Route::get('/accounts/{accountId}/locations/{locationId}/posts', [GoogleBusinessController::class, 'listPosts']);
    Route::get('/accounts/{accountId}/locations/{locationId}/posts/{postId}', [GoogleBusinessController::class, 'getPost']);
    Route::post('/accounts/{accountId}/locations/{locationId}/posts', [GoogleBusinessController::class, 'createPost']);
    Route::patch('/accounts/{accountId}/locations/{locationId}/posts/{postId}', [GoogleBusinessController::class, 'updatePost']);
    Route::delete('/accounts/{accountId}/locations/{locationId}/posts/{postId}', [GoogleBusinessController::class, 'deletePost']);
    // Media
    Route::get('/accounts/{accountId}/locations/{locationId}/media', [GoogleBusinessController::class, 'listMedia']);
    Route::post('/accounts/{accountId}/locations/{locationId}/media', [GoogleBusinessController::class, 'uploadMedia']);
    Route::patch('/accounts/{accountId}/locations/{locationId}/media/{mediaId}', [GoogleBusinessController::class, 'updateMedia']);
    Route::delete('/accounts/{accountId}/locations/{locationId}/media/{mediaId}', [GoogleBusinessController::class, 'deleteMedia']);

    //Dashboard Stats
    Route::get('/accounts/{accountId}/locations/{locationId}/stats', [GoogleBusinessController::class, 'getStats']);

    Route::post('/gmb-automate', [GoogleBusinessController::class, 'updateGmbAutomate']);
    Route::post('/business/metrics', [GoogleBusinessController::class, 'getLocationMultiMetrics']);
});

    // Local Citations
    Route::get('/test-google-sheets', function () {
    try {
        $sheets = new \App\Services\GoogleSheetsService();
        return response()->json($sheets->testConnection());
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});

    // Local Citations Routes (Protected by auth)
Route::middleware('validate.token')->group(function () {
    Route::get('/local-citations/stats', [LocalCitationController::class, 'citationOrdersStats']);
    Route::get('/local-citations', [LocalCitationController::class, 'getUserCitations']);
    Route::post('/local-citations', [LocalCitationController::class, 'createCitation']);
    Route::get('/local-citations/{orderId}', [LocalCitationController::class, 'getCitationByOrderId']);
    Route::post('/local-citations/{orderId}/sync', [LocalCitationController::class, 'forceSync']);
});


Route::post('/test-upload', function (\Illuminate\Http\Request $request) {
    dd($request->file('image'));
});

Route::get('/random-password',function(){
    echo Hash::make(123);
});