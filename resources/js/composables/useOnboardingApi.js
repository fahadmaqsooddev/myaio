import { ref } from "vue";
import axios from "axios";
import { useAuthStore } from "../store/auth";

export function useOnboardingApi(showNotification) {
  const authStore = useAuthStore();
  const loading = ref(false);

  // Handle Step 1 - Personal/Business Info
  const handleStep1Onboarding = async (
    personalInfo,
    formData,
    pluginInfo,
    websiteUrl
  ) => {
    loading.value = true;

    try {
      const token = localStorage.getItem("token");

      const formatDob = (isoDate) => {
        if (!isoDate) return "";
        const [y, m, d] = isoDate.split("-");
        return `${d}-${m}-${y}`;
      };

      const normalizeEin = (ein) => (ein || "").replace(/\D/g, "").slice(0, 9);

      const normalizeWebsite = (url) => {
        if (!url) return "";
        const trimmed = url.trim();
        if (/^https?:\/\//i.test(trimmed)) return trimmed;
        return `https://${trimmed}`;
      };

      const parseServices = (servicesString) => {
        if (!servicesString || !servicesString.trim()) return [];
        return servicesString
          .split(",")
          .map((s) => s.trim())
          .filter((s) => s.length > 0);
      };

      const payload = {
        full_name: personalInfo.fullName,
        email: personalInfo.email,
        contact_number: personalInfo.contactNumber,
        secondary_contact_number: personalInfo.secondaryContact || "",
        website: normalizeWebsite(personalInfo.website),
        PBN: personalInfo.publicBusinessName,
        DBN: personalInfo.dbaName,
        LBN: personalInfo.legalBusinessName,
        entity_type: personalInfo.entityType,
        EIN: normalizeEin(personalInfo.einNumber),
        Date_of_birth: formatDob(personalInfo.dateOfBirth),
        business_industry: personalInfo.industry || "",
        city: personalInfo.city || "",
        country: personalInfo.country || "",
        state: personalInfo.state || "",
        zip_code: personalInfo.postalCode || "",
        street_address: personalInfo.streetAddress || "",
        services: parseServices(personalInfo.services),
        last_step: 2, // Moving to step 2 (plugin activation)
      };

      const response = await axios.post("/api/onboard-user", payload, {
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          Authorization: token ? `Bearer ${token}` : "",
        },
      });

      if (response.status === 200 || response.status === 201) {
        const d = response.data.data;

        // Build auth data
        const authData = {
          user: {
            id: d.user?.id,
            email: d.user?.email,
            name: d.user_name || d.user?.name || formData?.name,
            full_name: d.user?.full_name || formData?.name,
            phone: d.phone || d.user?.phone,
            image_url: d.Profile_Image || d.user?.image_url,
            city: d.profile.city,
            country: d.profile.country,
            state: d.profile.state,
            street_address: d.profile.street_address,
            zip_code: d.profile.zip_code,
            employee_identification_number:
              d.profile.employee_identification_number,
            project_url: d.project.url || d.user?.project_url,
            project_id: d.project.id || d.user?.project_id,
            project_name: d.project.name || d.user?.project_name,
            gsc_connected: d.gsc_connected || d.user?.gsc_connected || false,
            gbp_connected: d.gbp_connected || d.user?.gbp_connected || false,
            gbp_automate: d.gbp_automate || d.user?.gbp_automate || false,
            pin_login_status:
              d.pin_login_status || d.user?.pin_login_status || false,
            social_login_status:
              d.social_login_status || d.user?.social_login_status || false,
            face_id_status: d.face_id_status || d.user?.face_id_status || false,
            biometric_status:
              d.biometric_status || d.user?.biometric_status || false,
            birth_date: d.birth_date || d.user?.birth_date,
            password_updated_at:
              d.password_updated_at || d.user?.password_updated_at,
            profile_id: d.profile?.id || d.profile || d.user?.profile_id,
            business_name:
              d.profile?.public_business_name ||
              d.business_name ||
              d.user?.business_name,
            business_address:
              d.profile?.business_address ||
              d.business_address ||
              d.user?.business_address,
            last_step: d.user?.last_step || 2,
          },
          access_token: d.access_token || token,
          refresh_token: d.refresh_token || d.user?.refresh_token,
          roles: [d.user_role || d.user?.user_role].filter(Boolean),
          permissions: d.user_permissions || d.user?.permissions || [],
          expires_in: d.expires_in || 86400,
        };

        authStore.setAuth(authData);

        // Store additional data
        if (d.profile) {
          localStorage.setItem("profile_data", JSON.stringify(d.profile));
          if (d.profile.web) {
            localStorage.setItem("website_url", d.profile.web);
            websiteUrl.value = d.profile.web;
            pluginInfo.website = d.profile.web;
          }
        }

        if (d.project) {
          pluginInfo.websiteId = d.project.website_id;
          pluginInfo.status = d.project.status;
          localStorage.setItem("website_id", d.project.website_id);
          localStorage.setItem("project_id", d.project.id.toString());
          localStorage.setItem("project_status", d.project.status);
          localStorage.setItem("project_data", JSON.stringify(d.project));
        }

        showNotification(
          "Your details are locked in. Moving you to the next step",
          "success"
        );
        return true;
      }
    } catch (err) {
      handleStep1Error(err);
      return false;
    } finally {
      loading.value = false;
    }
  };

  const handleStep1Error = (err) => {
    if (err.response) {
      if (err.response.status === 422) {
        const errors = err.response.data.errors;
        if (errors) {
          const firstError = Object.values(errors)[0];
          let errorMessage = Array.isArray(firstError)
            ? firstError[0]
            : firstError;
          errorMessage = errorMessage
            .replace(/\be i n\b/gi, "EIN")
            .replace(/\bp b n\b/gi, "PBN")
            .replace(/\bd b n\b/gi, "DBN")
            .replace(/\bl b n\b/gi, "LBN");
          showNotification(errorMessage, "error");
        } else {
          showNotification(
            err.response.data.message ||
              "Validation failed. Please check your input.",
            "error"
          );
        }
      } else if (err.response.status === 401) {
        showNotification(
          "Authentication failed. Please log in again.",
          "error"
        );
      } else {
        showNotification(
          err.response.data.message ||
            "Failed to save information. Please try again.",
          "error"
        );
      }
    } else if (err.request) {
      showNotification(
        "Network error. Please check your connection and try again.",
        "error"
      );
    } else {
      showNotification(
        "An unexpected error occurred. Please try again.",
        "error"
      );
    }
    console.error("Onboarding Step 1 error:", err);
  };

  // Check plugin status
  const checkPluginStatus = async (pluginInfo) => {
    if (!pluginInfo.websiteId) {
      showNotification(
        "Website ID not found. Please go back to Step 1.",
        "error"
      );
      return false;
    }

    try {
      const response = await axios.get(
        `/api/projects/status/${pluginInfo.websiteId}`,
        {
          params: { last_step: 3 },
        }
      );

      if (response.status === 200 && response.data) {
        pluginInfo.status = response.data.status;
        pluginInfo.name = response.data.name;
        pluginInfo.website = response.data.url;
        pluginInfo.websiteId = response.data.website_id;
        pluginInfo.projectType = response.data.project_type;

        localStorage.setItem("project_status", response.data.status);

        if (response.data.status === "active") {
          // Update last_step to 3 in auth store and localStorage after successful plugin verification
          if (authStore.user) {
            authStore.user.last_step = 3;
            localStorage.setItem("user", JSON.stringify(authStore.user));
          }

          showNotification("Plugin verified successfully!", "success");
          return true;
        } else {
          showNotification(
            "Please install the plugin first before proceeding to the next step.",
            "error"
          );
          return false;
        }
      }
    } catch (error) {
      console.error("Failed to check plugin status:", error);
      showNotification(
        "Failed to verify plugin status. Please try again.",
        "error"
      );
      return false;
    }
  };

  // Calculate SEO score
  const calculateSeoScore = async (websiteUrl) => {
    if (!websiteUrl.value || !websiteUrl.value.trim()) {
      showNotification(
        "Website URL is required to calculate SEO score",
        "error"
      );
      return false;
    }

    try {
      const id = localStorage.getItem("project_id");
      if (!id) {
        showNotification(
          "Project ID not found. Please go back to previous steps.",
          "error"
        );
        return false;
      }

      const token = localStorage.getItem("token");
      if (!token) {
        showNotification(
          "Authentication token not found. Please log in again.",
          "error"
        );
        return false;
      }

      const response = await axios.post(
        `/api/projects/${id}/calculate-seo-score`,
        {},
        {
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            Authorization: `Bearer ${token}`,
          },
        }
      );

      if (response.status === 200) {
        showNotification("SEO score calculated successfully!", "success");
        if (response.data) {
          localStorage.setItem("seo_score_data", JSON.stringify(response.data));
        }
        return true;
      }
    } catch (error) {
      console.error("Failed to calculate SEO score:", error);
      if (error.response?.status === 401) {
        showNotification(
          "Authentication failed. Please log in again.",
          "error"
        );
      } else if (error.response?.status === 404) {
        showNotification("Project not found. Please contact support.", "error");
      } else {
        showNotification(
          "Failed to calculate SEO score. Please try again.",
          "error"
        );
      }
      return false;
    }
  };

  // Add business search
  const addBusinessSearch = async (localSEO, step4SelectedKeywords) => {
    if (!localSEO.businessSearch || !localSEO.businessSearch.trim()) {
      showNotification("Business search is required", "error");
      return false;
    }

    try {
      if (!authStore.user || !authStore.user.id) {
        showNotification(
          "User data not found. Please go back to previous steps.",
          "error"
        );
        return false;
      }

      const userId = authStore.user.id;
      const token = authStore.token || localStorage.getItem("token");

      if (!token) {
        showNotification(
          "Authentication token not found. Please log in again.",
          "error"
        );
        return false;
      }

      const formattedAddress =
        localSEO.selectedLocation?.formatted_address?.trim();
      const searchText = localSEO.businessSearch?.trim();

      const payload = {
        user_id: userId,
        business_search: formattedAddress || searchText,
        business_search_text: searchText,
        local_keywords: step4SelectedKeywords.value
          .map((k) => k.term)
          .join(", "),
        last_step: 5, // Moving to step 5 (integrations)
        ...(localSEO.coordinates && {
          latitude: localSEO.coordinates.lat,
          longitude: localSEO.coordinates.lng,
        }),
        ...(localSEO.selectedLocation && {
          place_id: localSEO.selectedLocation.place_id,
          place_name: localSEO.selectedLocation.name,
          formatted_address: localSEO.selectedLocation.formatted_address,
          place_types: localSEO.selectedLocation.types,
        }),
      };

      const response = await axios.post("/api/add-business-search", payload, {
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          Authorization: `Bearer ${token}`,
        },
      });

      if (response.status === 200 || response.status === 201) {
        showNotification("Business search added successfully!", "success");

        const enrichedBusinessData = {
          ...response.data,
          business_search_text: localSEO.businessSearch.trim(),
          business_location: localSEO.selectedLocation
            ? {
                place_id: localSEO.selectedLocation.place_id,
                name: localSEO.selectedLocation.name,
                formatted_address: localSEO.selectedLocation.formatted_address,
                address_components:
                  localSEO.selectedLocation.address_components,
                types: localSEO.selectedLocation.types,
              }
            : null,
          coordinates: localSEO.coordinates
            ? {
                latitude: localSEO.coordinates.lat,
                longitude: localSEO.coordinates.lng,
              }
            : null,
          resolved_business_address:
            localSEO.selectedLocation?.formatted_address ||
            localSEO.businessSearch.trim(),
          timestamp: new Date().toISOString(),
        };

        authStore.setBusinessLocation(enrichedBusinessData);

        if (authStore.user) {
          const updatedUser = {
            ...authStore.user,
            business_address: enrichedBusinessData.resolved_business_address,
            last_step: 5, // Update last_step in user data
            ...(localSEO.selectedLocation?.name && {
              business_name:
                authStore.user.business_name || localSEO.selectedLocation.name,
            }),
          };
          authStore.user = updatedUser;
          localStorage.setItem("user", JSON.stringify(updatedUser));
        }

        return true;
      }
    } catch (error) {
      console.error("Failed to add business search:", error);
      if (error.response?.status === 401) {
        showNotification(
          "Authentication failed. Please log in again.",
          "error"
        );
      } else {
        showNotification(
          "Failed to add business search. Please try again.",
          "error"
        );
      }
      return false;
    }
  };

  // Store business graph keywords
  const storeBusinessGraphKeywords = async (
    step3SelectedKeywords,
    step4SelectedKeywords
  ) => {
    try {
      const projectId = localStorage.getItem("project_id");
      const token = localStorage.getItem("token");

      if (!projectId) {
        showNotification(
          "Project ID not found. Please go back to previous steps.",
          "error"
        );
        return false;
      }

      if (!token) {
        showNotification(
          "Authentication token not found. Please log in again.",
          "error"
        );
        return false;
      }

      const websiteKeywordsString = step3SelectedKeywords.value
        .map((k) => k.term)
        .join(", ");
      const localKeywordsString = step4SelectedKeywords.value
        .map((k) => k.term)
        .join(", ");

      const payload = {
        project_id: Number.parseInt(projectId),
        local_keywords: localKeywordsString,
        website_keywords: websiteKeywordsString,
        last_step: 5, // Moving to step 5 (integrations)
      };

      const response = await axios.post(
        "/api/business-graph-keywords/store",
        payload,
        {
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            Authorization: `Bearer ${token}`,
          },
        }
      );

      if (response.status === 200 || response.status === 201) {
        showNotification("Taking you to integrations!", "success");

        localStorage.setItem(
          "business_graph_keywords",
          JSON.stringify({
            website_keywords: websiteKeywordsString,
            local_keywords: localKeywordsString,
            stored_at: new Date().toISOString(),
          })
        );

        try {
          authStore.setKeywords({
            website_keywords: websiteKeywordsString,
            local_keywords: localKeywordsString,
          });
        } catch (e) {
          console.warn("Failed to update store keywords after register:", e);
        }

        return true;
      }
    } catch (error) {
      console.error("Failed to store business graph keywords:", error);
      showNotification("Failed to save keywords. Please try again.", "error");
      return false;
    }
  };

  // Finalize onboarding - set last_step to 7 to indicate "All Set" clicked
  const finalizeOnboarding = async () => {
    try {
      const token = localStorage.getItem("token");
      const userId = authStore.user?.id;

      if (!token || !userId) {
        console.warn("[finalizeOnboarding] Missing token or userId");
        return false;
      }

      const response = await axios.post(
        "/api/finalize-onboarding",
        {
          user_id: userId,
          last_step: 7,
        },
        {
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            Authorization: `Bearer ${token}`,
          },
        }
      );

      if (response.status === 200 || response.status === 201) {
        // Update auth store
        if (authStore.user) {
          authStore.user.last_step = 7;
          localStorage.setItem("user", JSON.stringify(authStore.user));
        }
        console.log(
          "[finalizeOnboarding] Onboarding finalized, last_step set to 7"
        );
        return true;
      }
    } catch (error) {
      console.error("Failed to finalize onboarding:", error);
      // Don't block the flow if this fails - still allow user to proceed to dashboard
      // But update local state anyway
      if (authStore.user) {
        authStore.user.last_step = 7;
        localStorage.setItem("user", JSON.stringify(authStore.user));
      }
      return true;
    }
  };

  return {
    loading,
    handleStep1Onboarding,
    checkPluginStatus,
    calculateSeoScore,
    addBusinessSearch,
    storeBusinessGraphKeywords,
    finalizeOnboarding,
  };
}
