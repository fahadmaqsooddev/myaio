import axios from 'axios';

// Get auth token
const getAuthToken = () => localStorage.getItem('token') || '';

// Create axios instance with default config
const apiClient = axios.create({
  baseURL: '/api',
  timeout: 30000,
});

// Add request interceptor to include auth token
apiClient.interceptors.request.use(
  (config) => {
    const token = getAuthToken();
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Add response interceptor for error handling
apiClient.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    if (error.response?.status === 401) {
      // Token expired or invalid
      localStorage.removeItem('token');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

// Keyword API functions
export const keywordApi = {
  // Search keywords (single or multiple)
  searchKeywords: (keywords, country = 'US') => {
    return apiClient.post('/keywords/search', {
      keywords,
      country
    });
  },

  // Get detailed keyword data
  getKeywordDetails: (keyword, country = 'US') => {
    return apiClient.post('/keywords/details', {
      keyword,
      country
    });
  },

  // Create keyword list
  createKeywordList: (name, keywords, country = 'US') => {
    return apiClient.post('/keywords/create-list', {
      name,
      keywords,
      country
    });
  },

  // Get user's keyword lists
  getKeywordLists: () => {
    return apiClient.get('/keywords/lists');
  },

  // Get keywords for a specific list
  getListKeywords: (listId) => {
    return apiClient.post('/keywords/list-keywords', {
      list_id: listId
    });
  },

  // Get search history
  getSearchHistory: () => {
    return apiClient.get('/keywords/research-history');
  },

  // Legacy endpoint for backward compatibility
  getKeywords: () => {
    return apiClient.get('/keywords/keyword-view');
  }
};

// Export the configured axios instance for direct use if needed
export default apiClient;
