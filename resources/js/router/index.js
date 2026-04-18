import { createRouter, createWebHistory } from "vue-router"
import NProgress from "../config/nprogress"
import { useAuthStore } from "../store/auth"
import { checkOnboardingCompletion, isOnboardingComplete, getNextIncompleteStep } from "../utils/onboardingUtils"

// Auth Routes
import Login from "../components/auth/Login.vue"
import RegisterRefactored from "../components/auth/RegisterRefactored.vue"
import Onboarding from "../components/auth/Onboarding.vue"
import ForgotPassword from "../components/auth/ForgotPassword.vue"
import ResetPassword from "../components/auth/ResetPassword.vue"

// Layout Routes
import AuthLayout from "../layouts/AuthLayout.vue"
import DashboardLayout from "../layouts/DashboardLayout.vue"

// Module Components
import Projects from "../components/modules/Projects.vue"
import SiteMetrics from "../components/modules/SiteMetricsModule.vue"
import Keywords from "../components/modules/keywords/KeywordsModule.vue"
import keywordMagicTool from "../components/modules/keywords/keywordMagicTool.vue"
import keywordRankModule from "../components/modules/keywords/keywordRankModule.vue"
import keywordGapAnalysis from "../components/modules/keywords/keywordGapAnalysis.vue"
import KeywordResultsPage from "../components/modules/keywords/KeywordResultsPage.vue"
import RankTrackerResult from "../components/modules/keywords/KeywordRankTracker/RankTrackerResult.vue"
import KeywordGapAnalysisResults from "../components/modules/keywords/KeywordGapAnalysisResults.vue"
import GbpGalactic from "../components/modules/GBPModule.vue"
import ReportBuilder from "../components/modules/ReportBuilderModule.vue"
import AuthorityBuilding from "../components/modules/AuthorityBuildingModule.vue"
import Schema from "../components/modules/Schema.vue"
import BulkAnalyzer from "../components/modules/BulkAnalyzer.vue"
import MyAioV from "../components/modules/MyAioV.vue"

// Report builder components

import ProjectList from "../components/modules/report-builder/ProjectList.vue"
import FullReport from "../components/modules/report-builder/FullReport.vue"
import Detail from "../components/modules/report-builder/Detail.vue"

// MY AIO & Audit Submodules
import AllSites from "../components/modules/myaio-audit/AllSites.vue"
import OverviewPage from "../components/modules/myaio-audit/Overview1/OverviewPage.vue"
import CrawlMonitoring from "../components/modules/myaio-audit/CrawlMonitoring.vue"
import InstallationGuide from "../components/modules/myaio-audit/InstallationGuide.vue"
import AllAudits from "../components/modules/myaio-audit/AllAudits.vue"
import AuditOverview from "../components/modules/myaio-audit/AuditOverview.vue"
import PageExplorer from "../components/modules/myaio-audit/PageExplorer.vue"
import ContentVelocity from "../components/modules/myaio-audit/ContentVelocity.vue"
import DomainLevel from "../components/modules/myaio-audit/DomainLevel.vue"
import Issues from "../components/modules/myaio-audit/Issues.vue"
import PagePruning from "../components/modules/myaio-audit/PagePruning.vue"
import SiteVisualization from "../components/modules/myaio-audit/SiteVisualization.vue"
import EmailAlerts from "../components/modules/myaio-audit/EmailAlerts.vue"
import LiveMonitoring from "../components/modules/myaio-audit/LiveMonitoring.vue"

// Content Submodules
import ContentGenius from "../components/modules/content/ContentGenius.vue"
import OnpageAudit from "../components/modules/content/OnpageAudit.vue"
import TopicalMaps from "../components/modules/content/TopicalMaps.vue"
import ContentPlanner from "../components/modules/content/ContentPlanner.vue"
import Scholar from "../components/modules/content/Scholar.vue"
import ContentQualityDetail from "../components/modules/content/ContentQualityDetail.vue"
import MetaGenerator from "../components/modules/content/MetaGenerator.vue"
import AIContentTemplates from "../components/modules/content/AIContentTemplates.vue"
import ContentRewriting from "../components/modules/content/ContentRewriting.vue"

//authority building submenu
import PrDistribution from "../components/modules/authority-building/PrDistribution.vue"
import CloudStack from "../components/modules/authority-building/CloudStack.vue"
import Indexer from "../components/modules/authority-building/Indexer.vue"
import Quest from "../components/modules/authority-building/Quest.vue"
import Campaigns from "../components/modules/authority-building/Campaigns.vue"
import Inbox from "../components/modules/authority-building/Inbox.vue"
import Sent from "../components/modules/authority-building/Sent.vue"
import Template from "../components/modules/authority-building/Template.vue"

// PPC Submodules
import GoogleAds from "../components/modules/ppc/GoogleAds.vue"
import MetaAds from "../components/modules/ppc/MetaAds.vue"

// Site Metrics Submodules
import SiteMetricsAllSites from "../components/modules/site-metrics/AllSites.vue"
import SiteMetricsOverview from "../components/modules/site-metrics/Overview.vue"
import TopicalDominance from "../components/modules/site-metrics/TopicalDominance.vue"
import SiteMetricsKeywords from "../components/modules/site-metrics/Keywords.vue"
import SiteMetricsPages from "../components/modules/site-metrics/Pages.vue"
import Subdomains from "../components/modules/site-metrics/Subdomains.vue"
import PositionChanges from "../components/modules/site-metrics/PositionChanges.vue"
import Backlinks from "../components/modules/site-metrics/Backlinks.vue"
import Competitors from "../components/modules/site-metrics/Competitors/Competitors.vue"
import { default as SiteMetricsGoogleAds } from "../components/modules/site-metrics/GoogleAds.vue"
import FacebookAds from "../components/modules/site-metrics/FacebookAds.vue"
import GscAllSites from "../components/modules/site-metrics/GscAllSites.vue"
import GscOverview from "../components/modules/site-metrics/GscOverview.vue"
import GscKeywords from "../components/modules/site-metrics/GscKeywords.vue"
import GscPages from "../components/modules/site-metrics/GscPages.vue"
import GscSiteEvents from "../components/modules/site-metrics/GscSiteEvents.vue"

import GbpProjects from "../components/modules/gbp-galactic/GbpProjects.vue"
import GbpOverview from "../components/modules/gbp-galactic/overview/index.vue"
import MyTasks from "../components/modules/gbp-galactic/myTasks/index.vue"
import PostList from "../components/modules/gbp-galactic/posts/index.vue"
import Reviews from "../components/modules/gbp-galactic/reviews/index.vue"
import QAs from "../components/modules/gbp-galactic/QAs/index.vue"
import LocalSeoHeatMap from "../components/modules/gbp-galactic/seoHeatmap/index.vue"
import LocalSERPS from "../components/modules/gbp-galactic/localSERPS/index.vue"
import HeatmapKeywordView from "../components/modules/gbp-galactic/seoHeatmap/HeatmapKeywordView.vue"

//backlinks
import BackLinkResearch from "../components/modules/backlinks/BackLinkResearch.vue"
import BacklinkGapAnalysis from "../components/modules/backlinks/BacklinkGapAnalysis.vue"
import CompareBacklinks from "../components/modules/backlinks/CompareBacklinks.vue"

//LOCAL SEO

import MyBusinesses from "../components/modules/local-seo/MyBusinesses.vue"
import SeoHeatMap from "../components/modules/local-seo/SeoHeatMap.vue"
import Citation from "../components/modules/local-seo/Citation.vue"
import LocalSerps from "../components/modules/local-seo/LocalSerps.vue"
import GbpWriter from "../components/modules/local-seo/GbpWriter.vue"

//local-seo -> gbp-autmation
import GbpMyTasks from "../components/modules/local-seo/gbp-automation/GbpMyTasks.vue"
import Posts from "../components/modules/local-seo/gbp-automation/Posts.vue"
import GbpReviews from "../components/modules/local-seo/gbp-automation/GbpReviews.vue"
import QuestionAnswer from "../components/modules/local-seo/gbp-automation/QuestionAnswer.vue"
import GbpOptimization from "../components/modules/local-seo/gbp-automation/GbpOptimization.vue"
import KmlGenerator from "../components/IssueCategoriesComponent/KmlGenerator.vue"
import LocalGBPReport from "../components/modules/gbp-galactic/LocalGBPReport.vue"
// Support
import ContactSupport from "../components/support/ContactSupport.vue"

const routes = [
  {
    path: "/",
    redirect: "/dashboard",
  },
  {
    path: "/",
    component: AuthLayout,
    meta: { requiresGuest: true },
    children: [
      {
        path: "login",
        name: "login",
        component: Login,
      },
      {
        path: "register",
        name: "register",
        component: RegisterRefactored,
      },
      // {path:'/onboarding',name:'onboarding',component:Onboarding},
      {
        path: "forgot-password",
        name: "forgot-password",
        component: ForgotPassword,
      },
      {
        path: "reset-password/:token",
        name: "reset-password",
        component: ResetPassword,
      },
    ],
  },
  {
    path: "/onboarding",
    component: AuthLayout,
    meta: { requiresAuth: true },
    children: [
      {
        path: "",
        redirect: "step1",
      },
      {
        path: "step1",
        name: "onboarding-step1",
        component: Onboarding,
        props: { forceOnboarding: true },
        meta: { requiresAuth: true, onboardingStep: 1 },
      },
      {
        path: "step2",
        name: "onboarding-step2",
        component: Onboarding,
        props: { forceOnboarding: true },
        meta: { requiresAuth: true, onboardingStep: 2 },
      },
      {
        path: "step3",
        name: "onboarding-step3",
        component: Onboarding,
        props: { forceOnboarding: true },
        meta: { requiresAuth: true, onboardingStep: 3 },
      },
      {
        path: "step4",
        name: "onboarding-step4",
        component: Onboarding,
        props: { forceOnboarding: true },
        meta: { requiresAuth: true, onboardingStep: 4 },
      },
      {
        path: "step5",
        name: "onboarding-step5",
        component: Onboarding,
        props: { forceOnboarding: true },
        meta: { requiresAuth: true, onboardingStep: 5 },
      },
      {
        path: "step6",
        name: "onboarding-step6",
        component: Onboarding,
        props: { forceOnboarding: true },
        meta: { requiresAuth: true, onboardingStep: 6 },
      },
      // ✅ ADD STEP 7
      {
        path: "step7",
        name: "onboarding-step7",
        component: Onboarding,
        props: { forceOnboarding: true },
        meta: { requiresAuth: true, onboardingStep: 7 },
      },
    ],
  },
  {
    path: "/dashboard",
    component: DashboardLayout,
    meta: { requiresAuth: true },
    children: [
      {
        path: "",
        name: "projects",
        component: Projects,
      },
      // Add redirects for base paths
      {
        path: "myaio-audit",
        redirect: "myaio-audit/all-sites",
      },
      {
        path: "myaio-ppc",
        redirect: "myaio-ppc/google-ads",
      },
      {
        path: "content",
        redirect: "content/content-genius",
      },
      // MY AIO & Audit Routes (flattened)
      { path: "myaio-audit/all-sites", name: "all-sites", component: AllSites },
      {
        path: "myaio-audit/overview",
        name: "overview",
        component: OverviewPage,
      },
      {
        path: "myaio-audit/crawl-monitoring",
        name: "crawl-monitoring",
        component: CrawlMonitoring,
      },
      {
        path: "myaio-audit/installation-guide",
        name: "installation-guide",
        component: InstallationGuide,
      },
      {
        path: "myaio-audit/all-audits",
        name: "all-audits",
        component: AllAudits,
      },
      {
        path: "myaio-audit/audit-overview",
        name: "audit-overview",
        component: AuditOverview,
      },
      {
        path: "myaio-audit/page-explorer",
        name: "page-explorer",
        component: PageExplorer,
      },
      {
        path: "myaio-audit/content-velocity",
        name: "content-velocity",
        component: ContentVelocity,
      },
      {
        path: "myaio-audit/domain-level",
        name: "domain-level",
        component: DomainLevel,
      },
      { path: "myaio-audit/issues", name: "issues", component: Issues },
      {
        path: "myaio-audit/page-pruning",
        name: "page-pruning",
        component: PagePruning,
      },
      {
        path: "myaio-audit/site-visualization",
        name: "site-visualization",
        component: SiteVisualization,
      },
      {
        path: "myaio-audit/email-alerts",
        name: "email-alerts",
        component: EmailAlerts,
      },
      {
        path: "myaio-audit/live-monitoring",
        name: "live-monitoring",
        component: LiveMonitoring,
      },

      // PPC Routes (flattened)
      {
        path: "myaio-ppc/google-ads",
        name: "google-ads",
        component: GoogleAds,
      },
      { path: "myaio-ppc/meta-ads", name: "meta-ads", component: MetaAds },

      // Content Routes (flattened)
      {
        path: "content/content-genius",
        name: "content-genius",
        component: ContentGenius,
      },
      {
        path: "content/onpage-audit",
        name: "onpage-audit",
        component: OnpageAudit,
      },
      {
        path: "content/topical-maps",
        name: "topical-maps",
        component: TopicalMaps,
      },
      {
        path: "content/content-planner",
        name: "content-planner",
        component: ContentPlanner,
      },
      { path: "content/scholar", name: "scholar", component: Scholar },
      {
        path: "content/content-quality/:id",
        name: "content-quality-detail",
        component: ContentQualityDetail,
        props: true,
      },
      {
        path: "content/meta-generator",
        name: "meta-generator",
        component: MetaGenerator,
      },
      {
        path: "content/ai-content-templates",
        name: "ai-content-templates",
        component: AIContentTemplates,
      },
      {
        path: "content/content-rewriting",
        name: "content-rewriting",
        component: ContentRewriting,
      },

      // authority  building
      {
        path: "authority-building",
        redirect: "authority-building/PrDistribution",
      },
      {
        path: "authority-building/PrDistribution",
        name: "pr-distribution",
        component: PrDistribution,
      },
      {
        path: "authority-building/CloudStack",
        name: "cloud-stack",
        component: CloudStack,
      },
      {
        path: "authority-building/indexer",
        name: "indexer",
        component: Indexer,
      },
      {
        path: "authority-building/Quest",
        name: "Quest",
        component: Quest,
      },
      {
        path: "authority-building/Campaigns",
        name: "campaigns",
        component: Campaigns,
      },
      {
        path: "authority-building/Inbox",
        name: "inbox",
        component: Inbox,
      },
      {
        path: "authority-building/Sent",
        name: "sent",
        component: Sent,
      },
      {
        path: "authority-building/Template",
        name: "template",
        component: Template,
      },

      // in more -> schema
      {
        path: "/schema",
        name: "schema",
        component: Schema,
      },
      {
        path: "/bulk-url-analyzer",
        name: "bulk-url-analyzer",
        component: BulkAnalyzer,
      },
      {
        path: "/otto-page",
        name: "otto-page",
        component: MyAioV,
      },

      // Other single-level routes
      {
        path: "site-metrics",
        name: "Site-Metrics",
        component: SiteMetrics,
      },

      // backlinks
      {
        path: "/backlinks/backlink-researcher",
        name: "backlink-researcher",
        component: BackLinkResearch,
      },
      {
        path: "/backlinks/backlink-gap-analysis",
        name: "backlink-gap-analysis",
        component: BacklinkGapAnalysis,
      },
      {
        path: "/backlinks/backlink-profile-analysis",
        name: "compare-backlinks",
        component: CompareBacklinks,
      },

      //Local SEO
      {
        path: "/local-seo/seo-projects-list",
        name: "My Businesses",
        component: MyBusinesses,
      },
      {
        path: "/local-seo/local-seo",
        name: "Local SEO Heatmap",
        component: SeoHeatMap,
      },
      {
        path: "/local-seo/local-citations",
        name: "Local Citations",
        component: Citation,
      },
      {
        path: "/local-seo/gbp-automations/my-tasks",
        name: "GBP Automations",
        hasSubmenu: true,
        component: GbpMyTasks,
      },
      {
        path: "/local-search-results",
        name: "Local SERPs",
        component: LocalSerps,
      },
      {
        path: "/local-seo/ai-gmb-writer",
        name: "AI GBP Writer",
        component: GbpWriter,
      },
      {
        path: "/dashboard/gbp-galactic/heatmap-view/:id",
        name: "local-seo-heatmap-view",
        component: HeatmapKeywordView,
        props: true,
      },
      {
        path: "/local-seo/kml-generator",
        name: "Kml Generator",
        component: KmlGenerator,
      },

      //gbp-automations
      {
        path: "/local-seo/gbp-automations/my-tasks",
        name: "My Tasks",
        component: GbpMyTasks,
      },
      {
        path: "/local-seo/gbp-automations/posts",
        name: "Posts",
        component: Posts,
      },
      {
        path: "/local-seo/gbp-automations/reviews",
        name: "Reviews",
        component: GbpReviews,
      },
      {
        path: "/local-seo/gbp-automations/questions-and-answers",
        name: "Questions & Answers",
        component: QuestionAnswer,
      },
      {
        path: "/local-seo/gbp-automations/optimization",
        name: "GBP Optimization",
        component: GbpOptimization,
      },
      {
        path: "/dashboard/gbp-galactic/gbp-report",
        name: "Local GBP Report",
        component: LocalGBPReport
      },

      // Keyword Routes (flattened)
      {
        path: "/dashboard/research/keyword-researcher",
        component: Keywords,
      },
      {
        path: "/dashboard/research/keyword-magic-tool",
        component: keywordMagicTool,
      },
      {
        path: "/dashboard/research/keyword-rank-tracker",
        component: keywordRankModule,
      },
      {
        path: "/dashboard/research/keyword-gap-analysis",
        component: keywordGapAnalysis,
      },
      {
        path: "/dashboard/research/keyword-gap-analysis/results",
        component: KeywordGapAnalysisResults,
      },
      {
        path: "/keyword-results/:keyword",
        name: "keyword-results",
        component: KeywordResultsPage,
      },
      {
        path: "/rank-tracker-result/:siteId",
        name: "rank-tracker-result",
        component: RankTrackerResult,
      },

      // Report Builder Routes (flattened)
      {
        path: "/dashboard/report-builder/projects-list",
        component: ProjectList,
      },
      {
        path: "/dashboard/report-builder/full-report",
        component: FullReport,
      },
      {
        path: "/dashboard/report-builder/detail",
        component: Detail,
      },

      {
        path: "gbp-galactic",
        name: "gbp-galactic",
        component: GbpGalactic,
      },
      {
        path: "report-builder",
        name: "report-builder",
        component: ReportBuilder,
      },
      {
        path: "authority-building",
        name: "authority-building",
        component: AuthorityBuilding,
      },

      // Site Metrics Sub-routes
      { path: "site-metrics/all-sites", component: SiteMetricsAllSites },
      { path: "site-metrics/backlinks", component: Backlinks },
      { path: "site-metrics/anchors", component: Backlinks },
      { path: "site-metrics/index-pages", component: Backlinks },
      { path: "site-metrics/ref-domains", component: Backlinks },
      { path: "site-metrics/overview", component: SiteMetricsOverview },
      { path: "site-metrics/topical-dominance", component: TopicalDominance },
      { path: "site-metrics/keywords", component: SiteMetricsKeywords },
      { path: "site-metrics/pages", component: SiteMetricsPages },
      { path: "site-metrics/subdomains", component: Subdomains },
      { path: "site-metrics/position-changes", component: PositionChanges },
      { path: "site-metrics/competitors", component: Competitors },
      { path: "site-metrics/google-ads", component: SiteMetricsGoogleAds },
      { path: "site-metrics/facebook-ads", component: FacebookAds },
      { path: "site-metrics/gsc/all-sites", component: GscAllSites },
      { path: "site-metrics/gsc/overview", component: GscOverview },
      { path: "site-metrics/gsc/keywords", component: GscKeywords },
      { path: "site-metrics/gsc/pages", component: GscPages },
      { path: "site-metrics/gsc/site-events", component: GscSiteEvents },
      // { path: "site-metrics/gsc/site-structure", component: GscSiteStructure },
      { path: "gbp-galactic/gbp-projects", component: GbpProjects },
      { path: "gbp-galactic/overview", component: GbpOverview },
      { path: "gbp-galactic/my-tasks", component: MyTasks },
      { path: "gbp-galactic/posts", component: PostList },
      { path: "gbp-galactic/reviews", component: Reviews },
      { path: "gbp-galactic/QAs", component: QAs },
      { path: "gbp-galactic/seo-heatmaps", component: LocalSeoHeatMap },
      { path: "gbp-galactic/local-serps", component: LocalSERPS },
      { path: "gbp-galactic/local-citations", component: Citation },
      { path: "gbp-galactic/kml-generator", component: KmlGenerator },
    ],
  },
  // Public routes (no authentication required)
  {
    path: "/shared/content-quality/:token",
    name: "shared-content-quality",
    component: ContentQualityDetail,
    props: true,
    meta: { requiresAuth: false },
  },
  {
    path: "/support/contact",
    name: "contact-support",
    component: ContactSupport,
    meta: { requiresAuth: false },
  },
  {
    path: "/:pathMatch(.*)*",
    redirect: "/",
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

function getCurrentOnboardingProgress() {
  try {
    const savedState = localStorage.getItem("onboarding_state")
    if (savedState) {
      const state = JSON.parse(savedState)
      if (Date.now() - state.timestamp < 3600000) {
        return Math.min(state.activeStep || 1, 7)
      }
    }
  } catch (e) {
    console.warn("Failed to get onboarding progress:", e)
  }
  return 1
}

// Navigation guards
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()

  try {
    NProgress.start()

    // Don't run navigation guard if auth is still initializing
    if (window.isAuthInitializing) {
      console.log("Auth still initializing, waiting...")
      await new Promise((resolve) => setTimeout(resolve, 500))

      if (window.isAuthInitializing) {
        console.log("Auth still initializing, waiting more...")
        await new Promise((resolve) => setTimeout(resolve, 500))
      }
    }

    // Ensure the auth store is properly initialized
    if (!authStore.isInitialized) {
      console.log("Auth store not initialized, waiting...")
      await new Promise((resolve) => setTimeout(resolve, 1000))

      if (!authStore.isInitialized) {
        authStore.ensureInitialization()
        await new Promise((resolve) => setTimeout(resolve, 500))
      }
    }

    if (authStore.isHandlingRefresh) {
      console.log("Page refresh being handled, waiting...")
      await new Promise((resolve) => setTimeout(resolve, 1000))
    }

    console.log("Navigation guard - to:", to.path, "from:", from.path)
    console.log("Auth store state:", {
      hasToken: !!authStore.token,
      isAuthenticated: authStore.isAuthenticated,
      isTokenExpired: authStore.isTokenExpired,
      tokenExpiration: authStore.tokenExpiration,
      localStorageToken: !!localStorage.getItem("token"),
      isReady: authStore.isReady(),
      isInitialized: authStore.isInitialized,
    })

    // Wait for auth store to be ready if it's not initialized yet
    if (!authStore.isReady()) {
      console.log("Auth store not ready, waiting for initialization...")

      if (!authStore.isInitialized) {
        authStore.ensureInitialization()
      }

      await new Promise((resolve) => setTimeout(resolve, 200))

      if (!authStore.isReady()) {
        authStore.ensureInitialization()
        await new Promise((resolve) => setTimeout(resolve, 100))
      }
    }

    // Ensure auth store is properly initialized before proceeding
    if (!authStore.token && localStorage.getItem("token")) {
      console.log("Auth store not initialized, ensuring initialization...")

      authStore.ensureInitialization()

      if (!authStore.token) {
        console.log("Normal initialization failed, trying force restore...")
        authStore.forceRestoreFromLocalStorage()
      }

      await new Promise((resolve) => setTimeout(resolve, 100))
    }

    // Check if token exists in localStorage but not in store (sync issue)
    const localStorageToken = localStorage.getItem("token")
    if (localStorageToken && !authStore.token) {
      console.log("Token found in localStorage but not in store, syncing...")
      authStore.syncWithLocalStorage()
      await new Promise((resolve) => setTimeout(resolve, 100))
    }

    // Check if token is expired
    if (authStore.token && authStore.isTokenExpired) {
      console.log("Token expired during navigation")

      if (authStore.isTokenSignificantlyExpired()) {
        console.log("Token significantly expired")
      }

      console.log("Token recently expired, attempting refresh...")
      try {
        await authStore.refreshToken()
      } catch (error) {
        console.log("Token refresh failed")
      }
    }

    const isAuthenticated = authStore.isAuthenticated

    // === CHECK FOR OAUTH RETURNS FIRST ===
    const hasOAuthCode = to.query.code || to.query.error
    const gscRedirectContext = localStorage.getItem("gsc_redirect_context")

    if (hasOAuthCode && gscRedirectContext) {
      try {
        const context = JSON.parse(gscRedirectContext)
        console.log("OAuth return detected with context:", context)

        if (context.context === "onboarding") {
          console.log("OAuth return for onboarding - allowing access to /onboarding")
          if (to.path === "/onboarding") {
            next()
            return
          }
        }
      } catch (e) {
        console.log("Error parsing GSC redirect context:", e)
      }
    }

    // === CRITICAL: CHECK ONBOARDING STATUS EARLY ===
    const isAuthenticatedCopy = isAuthenticated
    const isOnboardingCompleteCopy = authStore.user ? isOnboardingComplete(authStore.user) : false

    console.log("Onboarding status:", {
      isComplete: isOnboardingCompleteCopy,
      isAuthenticated: isAuthenticatedCopy,
      targetPath: to.path,
      fromPath: from.path,
      hasOAuthCode: !!hasOAuthCode,
      hasGscContext: !!gscRedirectContext,
    })

    // === NEW: BLOCK ALL NAVIGATION AWAY FROM ONBOARDING IF INCOMPLETE ===
    if (isAuthenticatedCopy && !isOnboardingCompleteCopy && !hasOAuthCode) {
      const authRoutes = ["/login", "/register", "/forgot-password", "/reset-password"]
      const isAuthRoute = authRoutes.some((route) => to.path.startsWith(route))

      // Allow navigation within onboarding routes and auth routes
      if (!to.path.startsWith("/onboarding") && !isAuthRoute) {
        console.log("⛔ Onboarding incomplete - blocking navigation to:", to.path)

        // Push state to absorb multiple back clicks
        window.history.pushState(null, "", window.location.href)

        // Get the current step from user data
        let redirectStep = 1
        try {
          const userData = authStore.user
          if (userData) {
            redirectStep = getNextIncompleteStep(userData) || 1
          }
        } catch (error) {
          console.log("Error getting onboarding step:", error)
        }

        next(`/onboarding/step${redirectStep}`)
        return
      }
    }
    // === ONBOARDING STEP-TO-STEP NAVIGATION CONTROL ===
    if (to.path.startsWith("/onboarding/step")) {
      const targetStep = to.meta.onboardingStep
      const fromStep = from.meta.onboardingStep || 1

      if (hasOAuthCode && gscRedirectContext) {
        next()
        return
      }

      // ✅ NEW: Special case for step 3 → 4 (keywords saved together in step 4)
      if (fromStep === 3 && targetStep === 4) {
        console.log("✅ Allowing navigation from step 3 to step 4 (keywords will be saved together)")
        next()
        return
      }

      // Prevent backward navigation within onboarding steps
      if (fromStep && targetStep < fromStep && !hasOAuthCode) {
        console.log(`Preventing backward navigation from step ${fromStep} to step ${targetStep}`)
        next(false)
        return
      }

      const currentProgress = getCurrentOnboardingProgress()
      let actualCurrentStep = currentProgress
      let allowNavigation = false

      try {
        const userData = authStore.user

        if (userData) {
          const onboardingStatus = checkOnboardingCompletion(userData)

          console.log("🔍 Router - Onboarding Step Check:", {
            targetStep,
            fromStep,
            currentProgress,
            onboardingStatus,
          })

          if (!onboardingStatus.completed) {
            actualCurrentStep = onboardingStatus.nextStep

            // Allow navigation to ANY step up to and including the next incomplete step
            if (targetStep <= actualCurrentStep) {
              allowNavigation = true
            }
          } else {
            actualCurrentStep = 7
            allowNavigation = true
          }
        } else {
          if (targetStep <= currentProgress + 1) {
            allowNavigation = true
          }
        }
      } catch (error) {
        console.log("Error getting user data in router:", error)
        if (targetStep <= currentProgress + 1) {
          allowNavigation = true
        }
      }

      if (allowNavigation) {
        console.log(`✅ Allowing navigation to step ${targetStep}`)
        next()
        return
      } else {
        console.log(`⛔ Step ${targetStep} not accessible, redirecting to step ${actualCurrentStep}`)
        next(`/onboarding/step${Math.min(actualCurrentStep, 7)}`)
        return
      }
    }

    // Skip authentication for public routes
    if (to.meta.requiresAuth === false) {
      console.log("Public route detected, skipping authentication")
      next()
      return
    }

    // Route protection logic
    if (to.matched.some((record) => record.meta.requiresAuth)) {
      if (!isAuthenticatedCopy) {
        console.log("Not authenticated, redirecting to login")

        if (authStore.isPageRefresh && localStorage.getItem("token")) {
          console.log("Page refresh detected with localStorage data, preventing redirect to login")
          await new Promise((resolve) => setTimeout(resolve, 500))

          if (authStore.isAuthenticated) {
            console.log("Auth restored, proceeding to protected route")
            next()
            return
          }
        }

        authStore.safeClearAuth()
        next("/login")
        return
      }

      // If user is accessing onboarding but it's already complete
      if (to.path.startsWith("/onboarding") && isOnboardingCompleteCopy && !hasOAuthCode && from.path !== "/register") {
        console.log("Onboarding already complete, redirecting to dashboard")
        next("/dashboard")
        return
      }

      console.log("Authenticated and onboarding checks passed, proceeding to protected route")
      next()
    } else if (to.matched.some((record) => record.meta.requiresGuest)) {
      if (isAuthenticatedCopy) {
        // If navigating TO onboarding from register, allow it (post-registration flow)
        if (from.path === "/register" && to.path.startsWith("/onboarding")) {
          console.log("Post-registration navigation to onboarding, allowing...")
          next()
          return
        }

        console.log("Already authenticated, checking onboarding status...")

        if (!isOnboardingCompleteCopy) {
          console.log("Authenticated but onboarding not complete, redirecting to onboarding")
          const currentStep = getCurrentOnboardingProgress()
          next(`/onboarding/step${Math.max(1, currentStep)}`)
          return
        } else {
          console.log("Authenticated and onboarding complete, redirecting to dashboard")
          next("/dashboard")
          return
        }
      } else {
        console.log("Not authenticated, proceeding to guest route")
        next()
        return
      }
    } else {
      console.log("No auth requirements, proceeding")
      next()
    }
  } catch (error) {
    console.error("Navigation guard error:", error)
    NProgress.done()

    if (error.message.includes("authStore is not defined")) {
      console.log("Auth store error, attempting to proceed...")
      next()
    } else {
      next("/login")
    }
  }
})

router.afterEach(() => {
  NProgress.done()
})

router.onError(() => {
  NProgress.done()
})

export default router
