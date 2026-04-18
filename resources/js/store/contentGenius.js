// store/content.js
import { defineStore } from "pinia";
import {
  fetchRelatedKeywords,
  getArticles,
  generateArticleWithAi,
  getContentOptimization,
  updateArticle,
  saveArticle,
  createArticle,
  saveScoreData,
  getKeyWordCompetiotrs
} from "../services/contentGeniusApis";
import { useNotificationStore } from "./notification";
// helper: same as your api.js
function getKeywordsArray(keywords) {
  if (Array.isArray(keywords)) {
    if (
      keywords.length === 1 &&
      typeof keywords[0] === "string" &&
      keywords[0].includes(",")
    ) {
      return keywords[0]
        .split(",")
        .map((k) => k.trim())
        .filter(Boolean);
    }
    return keywords.filter((k) => k && k.trim());
  }
  if (typeof keywords === "string") {
    return keywords
      .split(",")
      .map((k) => k.trim())
      .filter(Boolean);
  }
  return [];
}
function safeParse(key) {
  const raw = localStorage.getItem(key);
  try {
    return raw && raw !== "undefined" ? JSON.parse(raw) : [];
  } catch {
    return [];
  }
}
export const useContentStore = defineStore("contentGenius", {
  state: () => ({
    isLoading: JSON.parse(localStorage.getItem("isLoading") || "false"),
    articles: JSON.parse(localStorage.getItem("articles") || "[]"),
    pagination: JSON.parse(localStorage.getItem("pagination") || "null"),
    contentEditorData: JSON.parse(
      localStorage.getItem("contentEditorData") || "null"
    ),
    optimizeContent: JSON.parse(
      localStorage.getItem("optimizeContent") || "null"
    ),
    competitors: safeParse("competitors"),
    payload: JSON.parse(localStorage.getItem("payload") || "null"),
    Id: JSON.parse(localStorage.getItem("creatingArtilcleId") || "null"),
    contentGeneratingState: JSON.parse(localStorage.getItem("state") || "null"),
    loadTable: JSON.parse(localStorage.getItem("loadTable") || "null"),
  }),

  getters: {
    getArticles: (state) => state.articles,
    getPagination: (state) => state.pagination,
    getLoadingState: (state) => state.isLoading,
    getContentState: (state) => state.contentGeneratingState,
    getTableLoadingState: (state) => state.loadTable,
    getContentEditorData: (state) => (state.contentEditorData),
    getOptimizeContent : (state) => (state.optimizeContent),
    getkeyWordCompetitor: (state) => (state.competitors)
  },

  actions: {
    saveLoadingState(loading) {
      this.isLoading = loading;
      localStorage.setItem("isLoading", JSON.stringify(this.isLoading));
    },
setArticles(articles) {
  try {
    // ✅ Normalize incoming data shape
    if (!Array.isArray(articles)) {
      if (articles?.data && Array.isArray(articles.data)) {
        // Case 1: Laravel-style pagination { data: [ ... ] }
        articles = articles.data;
      } else if (articles?.articles && Array.isArray(articles.articles)) {
        // Case 2: { articles: [ ... ] }
        articles = articles.articles;
      } else {
        console.warn("⚠️ setArticles received invalid data:", articles);
        articles = [];
      }
    }

    this.articles = articles;

    const articlesJson = JSON.stringify(articles);

    // ✅ Protect against large payloads (4MB localStorage limit)
    if (articlesJson.length > 4 * 1024 * 1024) {
      console.warn("Articles data too large for localStorage, storing minimal data only");

      const minimalArticles = articles.map(article => ({
        id: article.id,
        title: article.title,
        status: article.status,
        created_at: article.created_at,
        updated_at: article.updated_at,
        keywords: article.keywords
      }));

      localStorage.setItem("articles", JSON.stringify(minimalArticles));
    } else {
      localStorage.setItem("articles", articlesJson);
    }

  } catch (error) {
    console.error("❌ Failed to store articles in localStorage:", error);

    try {
      const minimalArticles = (Array.isArray(articles) ? articles : []).map(article => ({
        id: article.id,
        title: article.title,
        status: article.status,
        created_at: article.created_at,
        updated_at: article.updated_at,
        keywords: article.keywords
      }));
      localStorage.setItem("articles", JSON.stringify(minimalArticles));
    } catch (retryError) {
      console.error("Failed to store minimal articles data:", retryError);
    }
  }
},


    setPagination(pagination) {
      this.pagination = pagination;
      localStorage.setItem("pagination", JSON.stringify(this.pagination));
    },

    setContentEditorData(data) {
      this.contentEditorData = data;
      localStorage.setItem(
        "contentEditorData",
        JSON.stringify(this.contentEditorData)
      );
    },

    setOptimizeContent(data) {
      this.optimizeContent = data;
      localStorage.setItem(
        "optimizeContent",
        JSON.stringify(this.optimizeContent)
      );
    },
        
    setkeyWordCompetitor(data) {
      this.competitors = data;
      localStorage.setItem(
        "competitors",
        JSON.stringify(this.competitors)
      );
    },

    setPayload(payload) {
      this.payload = payload;
      localStorage.setItem("payload", JSON.stringify(this.payload));
    },

    clearPayload() {
      this.payload = null;
      localStorage.removeItem("payload");
    },
    setContentGeneratingId(id) {
      this.Id = id;
      localStorage.setItem("setContentGeneratingId", JSON.stringify(this.Id));
    },
    setContentState(state) {
      this.contentGeneratingState = state
      localStorage.setItem("state", JSON.stringify(this.contentGeneratingState))
    },
    setTableLoadingState(state){
      this.loadTable = state
      localStorage.setItem("TableLoadingState", JSON.stringify(this.loadTable))
    },
    resetArticles() {
      this.articles = [];
      this.pagination = null;

      localStorage.removeItem("articles");
      localStorage.removeItem("pagination");
    },

    // Utility function to clean up localStorage when quota is exceeded
    cleanupLocalStorage() {
      try {
        // Remove large data items that might be causing quota issues
        const itemsToRemove = [
          'articles',
          'contentEditorData', 
          'optimizedContent',
          'payload',
          'isLoading',
          'TableLoadingState'
        ];
        
        itemsToRemove.forEach(item => {
          localStorage.removeItem(item);
        });
        
        console.log('LocalStorage cleaned up to free space');
      } catch (error) {
        console.error('Failed to cleanup localStorage:', error);
      }
    },

    async getContentData({ aiArticleTitle, keywords, selectedCountry,contentType, folder, token }) {
      const notificationStore = useNotificationStore();
      localStorage.removeItem('competitors')
      try {
        if (!aiArticleTitle || !keywords || !contentType) {
          notificationStore.error("Missing Fields Found", 5000);
          this.setTableLoadingState(false);
          return;
        }

        // Capitalize
        aiArticleTitle =
          aiArticleTitle.charAt(0).toUpperCase() + aiArticleTitle.slice(1);
        keywords = getKeywordsArray(keywords).map(
          (k) => k.charAt(0).toUpperCase() + k.slice(1)
        );

        this.saveLoadingState(true);

        const data = await fetchRelatedKeywords(
          getKeywordsArray(keywords),
          "English",
          selectedCountry.name,
          token
        );
        if (data.errors) {
          this.saveLoadingState(false);
          const messages = Object.values(data.errors).flat().join("\n");
          notificationStore.error(messages, 5000);
          return;
        }

        const keywordData = data.data;
        if (!keywordData) return;

        const relatedKeyWordName = [];
        let contentKeywords = null
        if(keywordData[0].related_keywords.data){
          Object.values(keywordData[0].related_keywords.data).forEach((item) => {
            relatedKeyWordName.push(item.keyword);
          });
          const getFormatedKeyWords = (keywordData) => {
            const keywords = [];
            const suggestedKeywords = [];
            let suggestedId = 1;

            Object.keys(keywordData).forEach((key, index) => {
              const item = keywordData[key];
              const related = item.related_keywords?.data?.[0];

              // Always push keyword
              keywords.push({
                id: index + 1,
                name: item.keyword,
                metrics: {
                  sv: related?.avg_search_volume ?? 0,
                  kd: related?.keyword_difficulty ?? 0,
                  cpc: formatCPC(related?.cpc ?? 0),
                },
                color: "green",
              });

              // Suggested keywords
              const suggested = item.suggested_keywords?.data || [];
              suggested.forEach((s) => {
                suggestedKeywords.push({
                  id: suggestedId++,
                  text: s.text ?? s.keyword,
                  metrics: {
                    sv: s.metrics?.avg_search_volume ?? s.avg_search_volume ?? 0,
                    kd: s.metrics?.keyword_difficulty ?? s.keyword_difficulty ?? 0,
                    cpc: formatCPC(s.metrics?.cpc ?? s.cpc ?? 0),
                  },
                });
              });
            });

            return {
              relatedKeywords: keywords,
              suggestedKeywords: suggestedKeywords,
            };
          };

          const formatCPC = (value) => {
            if (value == null) return "$0";
            const num = parseFloat(String(value).replace(/[^0-9.]/g, "")) || 0;
            return "$" + num;
          };
          contentKeywords = getFormatedKeyWords(keywordData);
        }else{
          // relatedKeyWordName = getKeywordsArray(keywords)
            const getFormatedKeyWords = (keywords) => {
            const formatKeyword = getKeywordsArray(keywords);
            console.log("formatKeyword:", formatKeyword);
  
            const keywordsData = [];
            formatKeyword.forEach((item, index) => {
              console.log("item, index", item, index);
  
              keywordsData.push({
                id: index + 1,
                name: item, // ✅ use string directly
                metrics: {
                  sv: 0,
                  kd: 0,
                  cpc: 0,
                },
                color: "green",
              });
            });
  
            return {
              relatedKeywords: keywordsData,
            };
          };
          contentKeywords = getFormatedKeyWords(keywords);
        }

        this.setContentState("KeyWordsDataFetched")
        this.setTableLoadingState(false)
        //  Create article
        const createdArticle = await createArticle(keywords, aiArticleTitle, folder);
        this.setTableLoadingState(true)

        this.setContentState("ArticleCreated")
        const fetchedArticlesData = await getArticles(1);
        this.resetArticles()
        this.setArticles(fetchedArticlesData)
        this.setPagination({
          current_page: fetchedArticlesData.current_page,
          last_page: fetchedArticlesData.last_page,
          per_page: fetchedArticlesData.per_page,
          total: fetchedArticlesData.total,
        });
        this.setTableLoadingState(false)

        const createdArticleId = createdArticle.data.id;
        this.setContentGeneratingId(createdArticleId);
        this.setContentEditorData({
          title: aiArticleTitle,
          keywordData: contentKeywords,
          location: selectedCountry.name,
          id: createdArticleId,
          createdOn: createdArticle.data?.created_on
        });

        //  Generate AI article
        const article = await generateArticleWithAi(
          getKeywordsArray(keywords),
          aiArticleTitle,
          contentType,
          token
        );
        
        await updateArticle(createdArticle.data, token);
        this.setContentState("ArticleUpdated")
        this.setTableLoadingState(true)

        const updatedArticle = await getArticles(
          1,
          this.pagination.per_page,
          token
        );

        this.setContentEditorData({
          title: aiArticleTitle,
          article: article,
          keywordData: contentKeywords,
          location: selectedCountry.name,
          id: createdArticleId,
          createdOn: createdArticle.data?.created_on

        });
        this.setContentState("BlogGenerated")

        this.setkeyWordCompetitor (
           await getKeyWordCompetiotrs(
            getKeywordsArray(keywords)[0],
            selectedCountry.name,
          )
        )
        // Optimize content
        this.setOptimizeContent(
          await getContentOptimization(
            article.blog,
            aiArticleTitle,
            "",
            getKeywordsArray(keywords)[0],
            relatedKeyWordName.length > 0 ? relatedKeyWordName : getKeywordsArray(keywords),
            token
          )
        );
        this.setTableLoadingState(false)

        this.setContentState("DoneOptimizedScore")

        await saveScoreData(
          createdArticleId, 
          token, 
          this.competitors,
          this.optimizeContent
        );
        createdArticle.data.wordCount = this.optimizeContent.word_count;
        createdArticle.data.factuality = this.optimizeContent.factuality_score;
        createdArticle.data.status = "Needs review";
        await updateArticle(createdArticle.data, token);
        this.setContentState("scoreUpdated")

        // Save article
        await saveArticle(
          contentKeywords,
          article.blog,
          createdArticleId,
          keywords,
          contentType,
          token
        );
        this.resetArticles()
        const finalArticles = await getArticles(
          1,
          10,
          token
        );
        this.setArticles(finalArticles)
        this.setContentState("ArticleCreated")
        this.saveLoadingState(false);

        this.setPayload({
          aiArticleTitle,
          keywords,
          selectedCountry,
          createdArticleId,
          contentKeywords,
          article,
        });
        
      } catch (err) {
        this.saveLoadingState(false);
        console.error("Failed to load articles:", err);
      }
    },
  },
});
