import { ref, reactive } from "vue";
import axios from "axios";
import { useAuthStore } from "../store/auth";

export function usePsychometric(showNotification) {
  const authStore = useAuthStore();

  // Test state
  const psychometricTest = reactive({
    currentQuestion: 1,
    answers: {},
    totalQuestions: 0,
    isComplete: false,
    result: null,
    isLoading: false,
  });

  // Questions from API
  const psychometricQuestions = ref([]);
  const isLoadingQuestions = ref(false);

  // Get authentication token
  const getAuthToken = () => {
    return authStore.token || localStorage.getItem("token");
  };

  // Get authentication headers
  const getAuthHeaders = () => {
    const token = getAuthToken();
    return {
      "Content-Type": "application/json",
      Accept: "application/json",
      Authorization: `Bearer ${token}`,
    };
  };

  // Fetch questions from backend
  const fetchQuestions = async () => {
    try {
      isLoadingQuestions.value = true;
      const token = getAuthToken();

      if (!token) {
        showNotification("Authentication required. Please log in.", "error");
        return false;
      }

      const response = await axios.get("/api/psychometric/questions", {
        headers: getAuthHeaders(),
      });

      console.log("API Response:", response.data); // Debug log

      // Handle { success: true, data: [...] } structure
      if (
        response.data &&
        response.data.success &&
        Array.isArray(response.data.data)
      ) {
        psychometricQuestions.value = response.data.data;
        psychometricTest.totalQuestions = response.data.data.length;
        return true;
      }

      showNotification("Invalid response format from server", "error");
      return false;
    } catch (error) {
      console.error("Failed to fetch questions:", error);

      if (error.response?.status === 401) {
        showNotification("Session expired. Please log in again.", "error");
      } else {
        showNotification(
          "Failed to load assessment questions. Please try again.",
          "error"
        );
      }
      return false;
    } finally {
      isLoadingQuestions.value = false;
    }
  };

  // Fetch user's previous answers (optional - call manually if needed)
  const fetchUserAnswers = async (userId) => {
    try {
      const token = getAuthToken();

      if (!token) {
        console.log("No authentication token available");
        return null;
      }

      const response = await axios.get(`/api/psychometric/user/${userId}`, {
        headers: getAuthHeaders(),
      });

      if (response.data && response.data.answers) {
        // Populate existing answers
        const answersMap = {};
        response.data.answers.forEach((answer) => {
          answersMap[answer.question_id] = answer.option_id;
        });
        psychometricTest.answers = answersMap;

        // Calculate result if all questions are answered
        if (
          Object.keys(answersMap).length === psychometricTest.totalQuestions
        ) {
          psychometricTest.isComplete = true;
          calculateBusinessType();
        }
      }

      return response.data;
    } catch (error) {
      // It's okay if user has no previous answers
      if (error.response?.status === 404) {
        console.log("No previous answers found for this user");
      } else if (error.response?.status === 401) {
        console.log("Authentication required to fetch previous answers");
      } else {
        console.log("Error fetching previous answers:", error);
      }
      return null;
    }
  };

  // Get current question
  const getCurrentQuestion = () => {
    if (psychometricQuestions.value.length === 0) {
      return null;
    }
    return (
      psychometricQuestions.value.find(
        (q, index) => index + 1 === psychometricTest.currentQuestion
      ) || psychometricQuestions.value[0]
    );
  };

  // Handle answer selection - store question_id and option_id
  const handleAnswerSelection = (questionId, optionId) => {
    psychometricTest.answers[questionId] = optionId;

    setTimeout(() => {
      if (psychometricTest.currentQuestion < psychometricTest.totalQuestions) {
        psychometricTest.currentQuestion++;
      } else {
        completeAssessment();
      }
    }, 300);
  };

  // Navigation
  const handleQuestionNavigation = () => {
    if (psychometricTest.currentQuestion < psychometricTest.totalQuestions) {
      psychometricTest.currentQuestion++;
    } else {
      completeAssessment();
    }
  };

  const previousQuestion = () => {
    if (psychometricTest.currentQuestion > 1) {
      psychometricTest.currentQuestion--;
    }
  };

  // Complete assessment
  const completeAssessment = async () => {
    psychometricTest.isComplete = true;
    calculateBusinessType();
    const success = await submitPsychometricTest();
    if (success) {
      showNotification("Assessment completed successfully!", "success");
    }
  };

  // Calculate result based on answer patterns
  const calculateBusinessType = () => {
    const counts = { A: 0, B: 0, C: 0, D: 0 };

    psychometricQuestions.value.forEach((question) => {
      const selectedOptionId = psychometricTest.answers[question.id];
      if (selectedOptionId && question.options) {
        // Find the index of the selected option
        const selectedIndex = question.options.findIndex(
          (opt) => opt.id === selectedOptionId
        );

        if (selectedIndex !== -1) {
          // Map index to type: first option->A, second->B, etc.
          const types = ["A", "B", "C", "D"];
          const type = types[selectedIndex];
          if (counts[type] !== undefined) {
            counts[type]++;
          }
        }
      }
    });

    const maxCount = Math.max(...Object.values(counts));
    const dominantType = Object.keys(counts).find(
      (key) => counts[key] === maxCount
    );
    psychometricTest.result = dominantType;
  };

  // Submit answers to API
  const submitPsychometricTest = async () => {
    try {
      psychometricTest.isLoading = true;
      const token = getAuthToken();
      const userId = authStore.user?.id;

      if (!token) {
        showNotification(
          "Authentication required. Please log in again.",
          "error"
        );
        return false;
      }

      if (!userId) {
        showNotification("User ID not found. Please log in again.", "error");
        return false;
      }

      // Format answers according to API requirements
      const answers = Object.entries(psychometricTest.answers).map(
        ([questionId, optionId]) => ({
          question_id: Number(questionId),
          option_id: Number(optionId),
        })
      );

      const payload = {
        user_id: userId,
        answers: answers,
        last_step: 6, // Onboarding complete
      };

      const response = await axios.post("/api/psychometric/answers", payload, {
        headers: getAuthHeaders(),
      });

      if (response.status === 200 || response.status === 201) {
        showNotification("Assessment results saved successfully!", "success");

        if (authStore.user) {
          authStore.user.last_step = 6;
          authStore.user.psychometric_completed = true;
          localStorage.setItem("user", JSON.stringify(authStore.user));
        }

        return true;
      }
    } catch (error) {
      console.error("Failed to submit psychometric test:", error);

      // Handle specific error cases
      if (error.response?.status === 401) {
        showNotification("Session expired. Please log in again.", "error");
      } else if (error.response?.status === 422) {
        showNotification(
          "Invalid data submitted. Please check your answers.",
          "error"
        );
      } else {
        showNotification(
          "Failed to save assessment results. Please try again.",
          "error"
        );
      }
      return false;
    } finally {
      psychometricTest.isLoading = false;
    }
  };

  // Initialize - ONLY fetch questions, NOT previous answers
  const initializePsychometric = async (force = false) => {
    const token = getAuthToken();

    if (!token) {
      showNotification("Please log in to access the assessment.", "error");
      return false;
    }

    // Check if user has already completed psychometric (last_step >= 6)
    // Skip this check if force=true (when user clicks "Try Again")
    if (!force) {
      const lastStep = authStore.user?.last_step || 0;
      if (lastStep >= 6) {
        console.log(
          "[usePsychometric] User already completed psychometric (last_step:",
          lastStep,
          "), showing completion screen"
        );
        psychometricTest.isComplete = true;
        // Set a default result if needed
        if (!psychometricTest.result) {
          psychometricTest.result = "A"; // Default result type
        }
        return true;
      }
    } else {
      // Reset test state when forcing retry
      psychometricTest.isComplete = false;
      psychometricTest.currentQuestion = 1;
      psychometricTest.answers = {};
      psychometricTest.result = null;
    }

    // Only fetch questions - removed fetchUserAnswers call
    const success = await fetchQuestions();
    return success;
  };

  return {
    psychometricTest,
    psychometricQuestions,
    isLoadingQuestions,
    fetchQuestions,
    fetchUserAnswers, // Still available if you want to call it manually
    getCurrentQuestion,
    handleQuestionNavigation,
    handleAnswerSelection,
    previousQuestion,
    completeAssessment,
    calculateBusinessType,
    submitPsychometricTest,
    initializePsychometric,
    getAuthToken, // Expose for debugging if needed
  };
}
