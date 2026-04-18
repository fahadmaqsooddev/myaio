import IssueDetailTable from '@/components/common/IssueDetailTable.vue';
import TopicalMapsAndSupplementalContent from '@/components/IssueCategoriesComponent/TopicalMapsAndSupplementalContent.vue';
import AILandingPageBuilder from '@/components/IssueCategoriesComponent/AILandingPageBuilder.vue';
import SchemaMarkup from '@/components/IssueCategoriesComponent/SchemaMarkup.vue'; 
import MyTasks from '@/components/IssueCategoriesComponent/MyTasks.vue'; 
import GBPOptimization from '@/components/IssueCategoriesComponent/GBPOptimization.vue'; 
import LocalCitations from '@/components/IssueCategoriesComponent/LocalCitations.vue'; 
import GBPPosts from '@/components/IssueCategoriesComponent/GBPPosts.vue'; 
import QASuggestions from '@/components/IssueCategoriesComponent/QASuggestions.vue'; 
import Reviews from '@/components/IssueCategoriesComponent/Reviews.vue';
import CloudStacks from '@/components/IssueCategoriesComponent/CloudStacks.vue';
import PressReleaseDistribution from '@/components/IssueCategoriesComponent/PressReleaseDistribution.vue'; // <-- Verify this path
import Wildfire from '@/components/IssueCategoriesComponent/WildFire.vue';
import Campaigns from '@/components/IssueCategoriesComponent/Campaigns.vue'; 
import Inbox from '@/components/IssueCategoriesComponent/Inbox.vue';
import Templates from '@/components/IssueCategoriesComponent/Templates.vue';
import SemanticKGOptimzation from '@/components/IssueCategoriesComponent/SemanticKGOptimzation.vue';
import KnowledgeTrustEnhancement from '@/components/IssueCategoriesComponent/KnowledgeTrustEnhancement.vue';
import CustomHTMLContent from '@/components/IssueCategoriesComponent/CustomHTMLContent.vue';


export const issueDataMap = {
  // ==========================================================
  // TECHNICAL SEO (Existing Categories)
  // ==========================================================
  'Title Tags': {
    component: IssueDetailTable,
    tablesData: [
      {
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'originalTitle', label: 'ORIGINAL TITLE' },
          { key: 'suggestedFix', label: 'MY AIO SUGGESTED FIX' }
        ],
        data: [
          { status: '✅', pageUrl: 'example.com/page1', originalTitle: 'Old Title 1', suggestedFix: 'New Title 1' },
          { status: '⚠️', pageUrl: 'example.com/page2', originalTitle: 'Old Title 2', suggestedFix: 'New Title 2' }
        ],
        pageTitleLabel: 'Page Title',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Meta Description': {
    component: IssueDetailTable,
    tablesData: [
      {
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'originalMeta', label: 'ORIGINAL META' },
          { key: 'suggestedMeta', label: 'MY AIO SUGGESTED META' }
        ],
        data: [
          { status: '✅', pageUrl: 'example.com/desc1', originalMeta: 'Old Desc 1', suggestedMeta: 'New Desc 1' },
          { status: '❌', pageUrl: 'example.com/desc2', originalMeta: 'Old Desc 2', suggestedMeta: 'New Desc 2' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Missing Image Alt Text': {
    component: IssueDetailTable,
    tablesData: [
      {
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'imageUrl', label: 'IMAGE URL' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'suggestedAlt', label: 'MY AIO SUGGESTED ALT' }
        ],
        data: [
          { status: '⚠️', imageUrl: 'img1.png', pageUrl: 'example.com/img-page1', suggestedAlt: 'Suggested Alt 1' },
          { status: '✅', imageUrl: 'img2.png', pageUrl: 'example.com/img-page2', suggestedAlt: 'Suggested Alt 2' }
        ],
        pageTitleLabel: 'Image URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  // ==========================================================
  // ADDED: Issues Links
  // ==========================================================
  'Issues with Links': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Issues with Links',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'redirectLinks', label: 'REDIRECT LINKS' },
          { key: 'brokenLinks', label: 'BROKEN LINKS' }
        ],
        data: [ // Dummy Data Injected Here
            { status: '✅', pageUrl: 'example.com/page-1', redirectLinks: '0', brokenLinks: '0' },
            { status: '⚠️', pageUrl: 'example.com/page-2', redirectLinks: '2', brokenLinks: '0' },
            { status: '❌', pageUrl: 'example.com/page-3', redirectLinks: '0', brokenLinks: '3' },
            { status: '✅', pageUrl: 'example.com/page-4', redirectLinks: '0', brokenLinks: '0' },
            { status: '⚠️', pageUrl: 'example.com/page-5', redirectLinks: '1', brokenLinks: '0' },
            { status: '❌', pageUrl: 'example.com/page-6', redirectLinks: '0', brokenLinks: '1' },
            { status: '✅', pageUrl: 'example.com/page-7', redirectLinks: '0', brokenLinks: '0' },
            { status: '⚠️', pageUrl: 'example.com/page-8', redirectLinks: '5', brokenLinks: '0' },
            { status: '❌', pageUrl: 'example.com/page-9', redirectLinks: '0', brokenLinks: '2' },
            { status: '✅', pageUrl: 'example.com/page-10', redirectLinks: '0', brokenLinks: '0' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Headings Length': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'H1 Length',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'original', label: 'ORIGINAL H1' },
          { key: 'suggestedFix', label: 'MY AIO SUGGESTED FIX' }
        ],
        data: [
          { status: '✅', pageUrl: 'example.com/h1-page1', original: 'Old H1 1', suggestedFix: 'New H1 1' },
          { status: '❌', pageUrl: 'example.com/h1-page2', original: 'Old H1 2', suggestedFix: 'New H1 2' }
        ],
        pageTitleLabel: 'H1 Length',
        customTableButtons: [],
      },
      {
        label: 'H2 Length',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'original', label: 'ORIGINAL H2' },
          { key: 'suggestedFix', label: 'MY AIO SUGGESTED FIX' }
        ],
        data: [
          { status: '⚠️', pageUrl: 'example.com/h2-page1', original: 'Old H2 1', suggestedFix: 'New H2 1' },
          { status: '✅', pageUrl: 'example.com/h2-page2', original: 'Old H2 2', suggestedFix: 'New H2 2' }
        ],
        pageTitleLabel: 'H2 Length',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Missing Headings': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Pages Missing H1/H2 Headings',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'missingType', label: 'MISSING HEADING TYPE' },
          { key: 'suggestedFix', label: 'MY AIO SUGGESTED FIX' }
        ],
        data: [
          { status: '❌', pageUrl: 'example.com/no-h1-page', missingType: 'H1', suggestedFix: 'Add a relevant H1' },
          { status: '⚠️', pageUrl: 'example.com/h1-only-page', missingType: 'H2', suggestedFix: 'Add H2s for section organization' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Canonical Link': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Canonicalization Issues',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'canonicalUrl', label: 'CANONICAL URL' },
          { key: 'issueType', label: 'ISSUE TYPE' }
        ],
        data: [
          { status: '❌', pageUrl: 'example.com/duplicate', canonicalUrl: 'example.com/original', issueType: 'Missing Canonical' },
          { status: '⚠️', pageUrl: 'example.com/wrong-canonical', canonicalUrl: 'example.com/irrelevant', issueType: 'Incorrect Canonical' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Open Graph': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Open Graph Issues',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'missingProperty', label: 'MISSING PROPERTY' },
          { key: 'suggestedFix', label: 'SUGGESTED FIX' }
        ],
        data: [
          { status: '❌', pageUrl: 'example.com/article', missingProperty: 'og:title', suggestedFix: 'Add og:title tag' },
          { status: '⚠️', pageUrl: 'example.com/product', missingProperty: 'og:image', suggestedFix: 'Specify high-res image' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Twitter Card': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Twitter Card Issues',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'missingProperty', label: 'MISSING PROPERTY' },
          { key: 'suggestedFix', label: 'SUGGESTED FIX' }
        ],
        data: [
          { status: '❌', pageUrl: 'example.com/news', missingProperty: 'twitter:card', suggestedFix: 'Add Twitter Card type' },
          { status: '⚠️', pageUrl: 'example.com/event', missingProperty: 'twitter:title', suggestedFix: 'Provide concise title' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Miscellaneous': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Other Identified Issues',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'issueDescription', label: 'ISSUE DESCRIPTION' },
          { key: 'suggestedAction', label: 'SUGGESTED ACTION' }
        ],
        data: [
          { status: '⚠️', pageUrl: 'example.com/old-content', issueDescription: 'Low word count', suggestedAction: 'Expand content' },
          { status: '❌', pageUrl: 'example.com/slow-page', issueDescription: 'Slow loading speed', suggestedAction: 'Optimize images/scripts' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Custom HTML Content': {
    component: CustomHTMLContent,
  },


  // ==========================================================
  // CONTENT OPTIMIZATIONS (Existing Categories)
  // ==========================================================
  'Missing Keywords': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Missing Keywords Overview',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'suggestedKeywords', label: 'SUGGESTED KEYWORDS' },
          { key: 'relevanceScore', label: 'RELEVANCE SCORE' }
        ],
        data: [
          { status: '⚠️', pageUrl: 'example.com/blog-post-1', suggestedKeywords: 'SEO, digital marketing, content strategy', relevanceScore: '75%' },
          { status: '✅', pageUrl: 'example.com/product-page-a', suggestedKeywords: 'luxury watches, automatic movement', relevanceScore: '90%' },
          { status: '❌', pageUrl: 'example.com/service-page-x', suggestedKeywords: 'local plumbing, emergency repair', relevanceScore: '60%' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Internal Linking Opportunities': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Internal Linking Suggestions',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'targetPage', label: 'TARGET PAGE' },
          { key: 'sourcePage', label: 'SOURCE PAGE' },
          { key: 'anchorTextSuggestion', label: 'ANCHOR TEXT SUGGESTION' }
        ],
        data: [
          { status: '⚠️', targetPage: 'example.com/blog/related-article', sourcePage: 'example.com/blog/topic-a', anchorTextSuggestion: 'read more about [topic]' },
          { status: '✅', targetPage: 'example.com/service/sub-service', sourcePage: 'example.com/service-main', anchorTextSuggestion: 'explore our [sub-service]' },
          { status: '❌', targetPage: 'example.com/new-page', sourcePage: 'example.com/old-page', anchorTextSuggestion: 'learn about [new topic]' }
        ],
        pageTitleLabel: 'Target Page',
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Semantic Analysis and Knowledge Graph Optimization': {
    component: SemanticKGOptimzation,
  },
  'Knowledge Based Trust and Factual Enhancement': {
    component: KnowledgeTrustEnhancement,
  },
  'Links Analysis': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Outbound & Broken Links',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'linkedUrl', label: 'LINKED URL' },
          { key: 'linkType', label: 'LINK TYPE' },
          { key: 'suggestedAction', label: 'SUGGESTED ACTION' }
        ],
        data: [
          { status: '❌', pageUrl: 'example.com/blog/old-post', linkedUrl: 'external-broken.com', linkType: 'Broken External', suggestedAction: 'Remove or replace' },
          { status: '⚠️', pageUrl: 'example.com/contact', linkedUrl: 'example.com/privacy', linkType: 'Internal', suggestedAction: 'Ensure target exists and is relevant' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },
  'Meta Keywords': {
    component: IssueDetailTable,
    tablesData: [
      {
        label: 'Meta Keywords Usage',
        columns: [
          { key: 'status', label: 'STATUS' },
          { key: 'pageUrl', label: 'PAGE URL' },
          { key: 'keywordsUsed', label: 'KEYWORDS USED' },
          { key: 'suggestion', label: 'SUGGESTION' }
        ],
        data: [
          { status: '⚠️', pageUrl: 'example.com/old-page', keywordsUsed: 'seo, ranking, content', suggestion: 'Consider removing, not used by modern search engines' },
          { status: '✅', pageUrl: 'example.com/new-page', keywordsUsed: 'None', suggestion: 'Good, focus on content' }
        ],
        pageTitleLabel: 'Page URL',
        customTableButtons: [],
      }
    ],
    hasEnableAll: true,
    hasRollbackAll: true,
  },

  // ==========================================================
  // Custom Components (Categories that don't use IssueDetailTable directly)
  // ==========================================================
  'Topical Maps and Supplemental Content': {
    component: TopicalMapsAndSupplementalContent,
    // No tablesData, hasEnableAll, hasRollbackAll, etc., as it's a custom component
    // that manages its own display logic.
  },
  'AI Landing Page Builder': {
    component: AILandingPageBuilder,
    // This component will handle its own display, no tablesData or bulk actions props.
  },
  'Schema Markup': { // <-- NEW ENTRY for Schema Markup
    component: SchemaMarkup,
    // This component will handle its own display, no tablesData or bulk actions props.
  },

  'My Tasks': { // <-- NEW ENTRY for My Tasks
    component: MyTasks,
    // This component handles its own custom table and buttons, so no tablesData or bulk actions props.
  },

  'GBP Optimization': { // <-- NEW ENTRY for GBP Optimizations
    component: GBPOptimization,
    // This component has a highly custom layout with a progress bar, multiple button groups,
    // and a split table/preview view.
  },
  'Local Citations': { // <-- NEW ENTRY for Local Citations
    component: LocalCitations,
    // This component uses IssueDetailTable internally but has a custom header.
  },
  'GBP Posts': { // <-- NEW ENTRY for GBP Posts
    component: GBPPosts,
    // This component has a specific header, filter bar, and custom table content with images and buttons.
  },
  'Question & Answer Suggestions': { // <-- NEW ENTRY for Q&A Suggestions
    component: QASuggestions,
    // This component has a specific header, filter bar, and custom table with edit/delete actions.
  },
  'Reviews': { // <-- NEW ENTRY for Reviews
    component: Reviews,
    // This component will have a specific header, filter bar, and custom table for reviews.
  },
  'Cloud Stacks': { // <-- NEW ENTRY for Cloud Stacks
    component: CloudStacks,
    // This component will have a specific header, filter bar, and custom table for cloud stacks.
  },
  'Press Release Distribution': { // <-- NEW ENTRY for Press Release Distribution
    component: PressReleaseDistribution,
    // This component will have a specific header, filter bar, and custom table for press releases.
  },
  'WILDFIRE': { // <-- NEW ENTRY for Wildfire
    component: Wildfire,
    // This component will have a specific header, filter bar, and custom table for outlinks/wildfire.
  },
  'Campaigns': { // <-- NEW ENTRY for Campaigns
    component: Campaigns,
    // This component will have a specific header, filter bar, and custom table for campaigns.
  },
  'Inbox': { // <-- NEW ENTRY for Inbox
    component: Inbox,
    // This component will have a specific header, filter bar, and custom table for inbox.
  },
  'Templates': { // <-- NEW ENTRY for Templates
    component: Templates,
    // This component will have a specific header, filter bar, and custom grid for templates.
  },
};