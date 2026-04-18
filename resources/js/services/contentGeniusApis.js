// api.js
import axios from "axios";
import { useAuthStore } from '../store/auth'
import { useContentStore } from '../store/contentGenius'
import html2pdf from 'html2pdf.js'; // ⬅ add this import

import { useNotificationStore } from '../store/notification'

// Related keywords
export async function fetchRelatedKeywords(keywords, hl, location, token) {
  const response = await fetch("/api/related-keyword", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "Authorization": `Bearer ${token}`,
    },
    body: JSON.stringify({ keywords, hl, location }),
  });

  return await response.json();
}

// Paginated Articles
export async function getArticles(page = 1, perPage =10) {
const contentStore = useContentStore();
contentStore.resetArticles()
const token = localStorage.getItem('token');
  const res = await axios.post(
    "/api/article/paginate",
    { page, per_page: perPage },
    {
      headers: {
        "Content-Type": "application/json",
        "Authorization": `Bearer ${token}`,
      },
    }
  );

   const pagination = {
    current_page: res.data.data.current_page,
    last_page: res.data.data.last_page,
    per_page: res.data.data.per_page,
    total: res.data.data.total,
  }
  contentStore.setArticles(res.data.data.data)
  contentStore.setPagination(pagination)
  return res.data.data;
}

// Deleted Articles
export async function getDeletedArticles(page = 1, perPage = 10, token) {
  const res = await axios.post(
    "/api/article/deleted-paginate",
    { page, per_page: perPage },
    {
      headers: {
        "Content-Type": "application/json",
        "Authorization": `Bearer ${token}`,
      },
    }
  );
  return res.data;
}

// Generate Article with AI
export async function generateArticleWithAi(keywords, title, contentType, token) {
  const auth = useAuthStore()
  const year = new Date().getFullYear();
  const response = await fetch("/api/generate-blog", {
    method: "POST",
    headers: { "Content-Type": "application/json", "Authorization": `Bearer ${token}` },
    body: JSON.stringify({ keywords, title, year,
    phone: auth.user?.phone,
    business_name: auth.user?.business_name,
    address: auth.user?.business_address,
    services_offered: auth.user.knowledge_graph?.offered_services,
    target_services: auth.user.knowledge_graph?.targeted_services || [],
    content_type: contentType
    }),
  });
  return await response.json();
}

// Content Optimization
export async function getContentOptimization(content, title, meta, keyword, keywords, token) {
  const response = await fetch("/api/content-optimization", {
    method: "POST",
    headers: { "Content-Type": "application/json", "Authorization": `Bearer ${token}` },
    body: JSON.stringify({
      body_content: content,
      title_tag: title,
      meta_description: meta,
      keyword,
      keywords,
    }),
  });
  return await response.json();
}

// Update Article
export async function updateArticle(article) {
const notificationStore = useNotificationStore()
const token = localStorage.getItem('token');

  const payload = {
    id: article?.id,
    title: article?.title ?? "",
    folder: typeof article.folder === "object" ? article.folder?.name : article.folder,
    folder_id: typeof article.folder === "object" ? article.folder?.id : article?.folder_id,
    status: article?.status,
    word_count: article?.wordCount,
    cs_score: article?.factuality,
    created_on: article?.created_on,
    keywords: article?.keywords,
  };

  const response = await fetch("/api/article/update", {
    method: "PUT",
    headers: { "Content-Type": "application/json", "Authorization": `Bearer ${token}` },
    body: JSON.stringify(payload),
  });
  notificationStore.success("Article Updated Successfully", 200)
  return await response.json();
}

// update editor content
export async function updateEditorContent(article, token) {
  
  const response = await fetch('/api/keyword-article-update', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${token}`,},
    body: JSON.stringify(article) 
  });

  return response
}

// Save Article
export async function saveArticle(keyWordsData, contentBlog, contentGeniusId, keywords, contentType, token) {
  const formatedData = {
    content_genius_id: contentGeniusId,
    related_suggested_keyword: {
      data: getKeywordsArray(keywords).map(keyword => ({
        keyword,
        related_keywords: {
          "tool name": "keyword_suggestions",
          data: keyWordsData.relatedKeywords || [],
        },
        suggested_keywords: {
          "tool name": "keyword_suggestions",
          data: keyWordsData.suggestedKeywords || [],
        },
      })),
    },
    content: contentBlog,
    content_type: contentType
  };

  const response = await fetch("/api/keyword-article", {
    method: "POST",
    headers: { "Content-Type": "application/json", "Authorization": `Bearer ${token}` },
    body: JSON.stringify(formatedData),
  });

  return await response.json();
}

  export async function createArticle(Keywords, title, folder){
      const auth = useAuthStore()
      const createdOn = getFormattedDate()
      const userName = auth.user.name; 
      const userEmail = auth.user.email; 
      const token = localStorage.getItem('token');

      const response = await fetch('/api/article', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`,
        },
        body: JSON.stringify({
          keywords: getKeywordsArray(Keywords), 
          title:title,
          status: "",
          word_count:0,
          assignee_name: userName,
          assignee_email: userEmail,
          created_on: createdOn,
          folder: folder.name ?? null,
          folder_id: folder.id ?? null
        })
      });
      const data = await response.json();
      return data;
  }
    function getFormattedDate() {
      const now = new Date();

      const year = now.getFullYear();
      const month = String(now.getMonth() + 1).padStart(2, "0");
      const day = String(now.getDate()).padStart(2, "0");

      const hours = String(now.getHours()).padStart(2, "0");
      const minutes = String(now.getMinutes()).padStart(2, "0");
      const seconds = String(now.getSeconds()).padStart(2, "0");

      return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
    }
    function getKeywordsArray(keywords) {
    if (Array.isArray(keywords)) {
      if (keywords.length === 1 && typeof keywords[0] === 'string' && keywords[0].includes(',')) {
        return keywords[0].split(',').map(k => k.trim()).filter(Boolean)
      }
      // Filter out empty strings
      return keywords.filter(k => k && k.trim())
    }
    if (typeof keywords === 'string') {
      return keywords.split(',').map(k => k.trim()).filter(Boolean)
    }
    return []
  }

export async function saveScoreData(contentGeniusId, token, competitors, optimizedData) {
  const basePayload = {
    content_genius_id: contentGeniusId,
    factuality_score: optimizedData?.factuality_score ?? 0,
    word_count: optimizedData?.word_count ?? 0,
    heading1_count: optimizedData?.heading1_count ?? 0,
    heading2_count: optimizedData?.heading2_count ?? 0,
    paragraph_count: optimizedData?.paragraph_count ?? 0,
    list_count: optimizedData?.list_count ?? 0,
    table_count: optimizedData?.table_count ?? 0,
    internal_links: optimizedData?.internal_links,
    external_links: optimizedData?.external_links,
    sentence_count: optimizedData?.sentence_count,
  };

  // ✅ Add competitors only if they exist
  if (competitors && competitors.length > 0) {
    basePayload.top_competitors = {
      status: "ok",
      competitors: competitors.map(c => ({
        url: c.url,
        seo_score: c.score ?? c.seo_score ?? 0,
        word_count: c.wordCount ?? c.word_count ?? 0,
        title_tag: c.title_tag || c.name || ""
      }))
    };
  }

  const response = await fetch(`/api/analysis-score`, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "Authorization": `Bearer ${token}`,
    },
    body: JSON.stringify(basePayload),
  });

  return await response.json();
}

export async function getKeyWordCompetiotrs(keyword, location) {
      const token = localStorage.getItem('token');

      try {
        if (!keyword) return;  
        const response = await fetch(`/api/serp`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${token}`, },
          body: JSON.stringify({ keyword, location })
        });
        const data = await response.json();
        const list = Array.isArray(data?.competitors)
          ? data.competitors
          : Array.isArray(data?.data?.competitors)
            ? data.data.competitors
            : [];
        return list
      } catch (error) {
        console.error('SERP fetch failed:', error);   
      } finally {
        // this.isLoading = false;                       
      }
}

export async function exportBrief(content, ContentTitle, contentLanguage) {
  if (!content) return;

  // Convert HTML string to DOM element if needed
  let editor;
  if (typeof content === 'string') {
    const temp = document.createElement('div');
    temp.innerHTML = content;
    editor = temp;
  } else {
    editor = content;
  }

  const source = editor.querySelector('#editorContainer') || editor;
  const clone = source.cloneNode(true);
  clone.removeAttribute('contenteditable');

  // Apply clean typography + page break rules
  clone.style.fontSize = '14px';
  clone.style.lineHeight = '1.7';
  clone.style.letterSpacing = '0.2px';
  clone.style.wordBreak = 'break-word';
  clone.style.whiteSpace = 'normal';
  clone.style.marginTop = '12px';

  // Add consistent spacing for child elements
  clone.querySelectorAll('p').forEach(p => {
    p.style.margin = '0 0 10px 0';
    p.style.pageBreakInside = 'avoid';
  });

  clone.querySelectorAll('img').forEach(img => {
    img.style.maxWidth = '100%';
    img.style.height = 'auto';
    img.style.pageBreakInside = 'avoid';
    img.style.margin = '8px 0';
  });

  clone.querySelectorAll('table').forEach(table => {
    table.style.width = '100%';
    table.style.borderCollapse = 'collapse';
    table.style.margin = '12px 0';
    table.style.pageBreakInside = 'avoid';
  });

  clone.querySelectorAll('h1,h2,h3').forEach(h => {
    h.style.pageBreakAfter = 'avoid';
    h.style.pageBreakInside = 'avoid';
    h.style.marginTop = '20px';
    h.style.marginBottom = '8px';
    h.style.color = '#111827';
  });

  clone.querySelectorAll('ul,ol,blockquote,pre').forEach(el => {
    el.style.pageBreakInside = 'avoid';
  });

  // Wrapper
  const wrap = document.createElement('div');
  wrap.style.padding = '32px';
  wrap.style.background = '#ffffff';
  wrap.style.color = '#111827';
  wrap.style.fontFamily = `'Inter', system-ui, -apple-system, Segoe UI, Roboto, Helvetica Neue, Arial`;
  wrap.style.maxWidth = '700px';
  wrap.style.margin = '0 auto';

  const title = (ContentTitle || 'Article').trim();

  const header = document.createElement('div');
  header.style.marginBottom = '16px';
  header.innerHTML = `
    <h1 style="margin:0 0 6px 0; font-size:26px; line-height:1.3; font-weight:700; color:#111827;">
      ${_escapeHtml(title)}
    </h1>
    <div style="font-size:12px; color:#6b7280; margin-bottom:10px;">
      Language: ${_escapeHtml(contentLanguage || 'English (US)')}
      &nbsp;•&nbsp; Exported: ${new Date().toLocaleString()}
    </div>
    <hr style="border:none; border-top:1px solid #e5e7eb; margin:0 0 12px 0;" />
  `;

  wrap.appendChild(header);
  wrap.appendChild(clone);

  // ✨ Better PDF rendering configuration
  await html2pdf().set({
    margin: [15, 15, 20, 15], // top, left, bottom, right
    filename: `${_slugify(title)}.pdf`,
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { 
      scale: 2,
      useCORS: true,
      logging: false,
      scrollY: 0,
      windowWidth: 900 // keeps consistent layout
    },
    jsPDF: { unit: 'pt', format: 'a4', orientation: 'portrait' },
    pagebreak: {
      mode: ['css', 'legacy'],
      avoid: ['h1', 'h2', 'h3', 'img', 'table', 'pre', 'blockquote', 'ul', 'ol', 'p'],
      before: ['#page-break'],
    },
  }).from(wrap).save();

  wrap.remove();
}

export function _slugify(str) {
  return (str || 'document')
    .toString()
    .normalize('NFKD')
    .replace(/[^\w\s-]/g, '')
    .trim()
    .replace(/\s+/g, '-')
    .toLowerCase() || 'document';
}

export function _escapeHtml(str) {
  return String(str).replace(/[&<>"']/g, s => (
    { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]
  ));
}

