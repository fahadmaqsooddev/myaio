<template>
  <div class="min-h-screen">
    <!-- Header Section -->
    <div class="px-8 py-16">
      <div class="max-w-7xl mx-auto">
        <h1 class="text-5xl font-bold text-white mb-4">Email templates</h1>
        <p class="text-gray-300 text-xl mb-6 leading-relaxed">
          Create email templates for various professional and personal<br>
          communication needs.
        </p>
        <button @click="showCreateModal = true"
          class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
          Create new template
        </button>
      </div>
    </div>

    <!-- Content Section -->
    <div class="bg-white rounded-t-2xl">
      <div class="max-w-8xl mx-auto">
        <!-- Search Bar -->
        <div class="p-6">
          <div class="relative max-w-7xl mx-auto mt-[-60px]">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
              </svg>
            </div>
            <input v-model="searchTerm" type="text" placeholder="Search template"
              class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700">
          </div>
        </div>

        <!-- Templates Grid -->
        <div class="max-w-7xl mx-auto py-6 rounded-b-2xl">
          <!-- Empty State -->
          <div v-if="filteredTemplates.length === 0" class="text-center py-12">
            <div class="text-gray-400 text-lg mb-2">
              {{ searchTerm ? 'No templates found matching your search.' : 'No templates available.' }}
            </div>
            <div class="text-gray-500 text-sm">
              {{ searchTerm ? 'Try adjusting your search terms.' : 'Create your first template to get started.' }}
            </div>
          </div>

          <!-- Templates Grid -->
          <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Dynamic Template Cards -->
            <div v-for="template in filteredTemplates" :key="template.id"
              class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
              <div class="flex justify-between items-start mb-4">
                <h3 class="text-lg font-semibold text-gray-900 leading-tight pr-4">
                  {{ template.title }}
                </h3>
                <div class="relative">
                  <button @click="toggleDropdown(template.id)"
                    class="p-1 hover:bg-gray-100 rounded-full transition-colors flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 128 512">
                      <path
                        d="M64 368a48 48 0 1 0 0 96 48 48 0 1 0 0-96zm0-160a48 48 0 1 0 0 96 48 48 0 1 0 0-96zM112 96A48 48 0 1 0 16 96a48 48 0 1 0 96 0z">
                      </path>
                    </svg>
                  </button>

                  <!-- Dropdown Menu -->
                  <div v-if="activeDropdown === template.id"
                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                    <div class="py-1">
                      <button @click="editTemplate(template)"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        Edit Template
                      </button>
                      <button @click="duplicateTemplate(template)"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        Duplicate
                      </button>
                      <button @click="useTemplate(template)"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        Use Template
                      </button>
                      <hr class="my-1">
                      <button @click="confirmDelete(template)"
                        class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        Delete
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mb-6">
                <div class="text-sm text-gray-600 leading-relaxed">
                  <div class="line-clamp-4">
                    {{ getPreviewText(template.content) }}
                  </div>
                </div>
              </div>

              <div class="flex justify-between items-center">
                <span class="text-sm font-medium text-gray-700">
                  {{ template.tag }}
                </span>
                <div class="flex items-center gap-2">
                  <span class="text-xs text-gray-500">
                    {{ formatDate(template.createdAt) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Template Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="flex justify-between items-center p-6 border-b border-gray-200">
          <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">
              {{ isEditing ? 'Edit Template' : 'Create an email template' }}
            </h2>
            <p class="text-gray-600">
              Create email templates for various professional and personal communication needs.
            </p>
          </div>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-600 p-2">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 384 512">
              <path
                d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z">
              </path>
            </svg>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
          <form @submit.prevent="saveTemplate" class="space-y-6">
            <!-- Template Name -->
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-2">
                <span class="text-red-500">*</span> Name
              </label>
              <input v-model="templateForm.title" type="text" placeholder="Template name"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                required>
            </div>

            <!-- Subject -->
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-2">
                <span class="text-red-500">*</span> Subject
              </label>
              <input v-model="templateForm.subject" type="text" placeholder="Email subject"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                required>
            </div>

            <!-- Body -->
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-2">
                <span class="text-red-500">*</span> Body
              </label>

              <!-- Rich Text Editor Container -->
              <div class="border border-gray-300 rounded-2xl overflow-hidden">
                <div ref="quillEditor" class="min-h-[300px]" style="height: 300px;"></div>
              </div>

              <!-- Variables Helper -->
              <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-700 mb-3">
                  Use these variables when referencing the website and the individual you are contacting.
                </div>
                <div class="flex flex-wrap gap-2">
                  <button v-for="variable in variables" :key="variable.name" type="button"
                    @click="insertVariable(variable)"
                    class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm hover:bg-blue-200 transition-colors">
                    + {{ variable.label }}
                  </button>
                </div>
              </div>
            </div>

            <!-- Tag -->
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-2">
                Tag
              </label>
              <input v-model="templateForm.tag" type="text" placeholder="e.g., #Marketing, #Sales, #Follow-up"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-200"></div>

            <!-- Footer Buttons -->
            <div class="flex justify-between items-center">
              <button type="button" @click="closeModal"
                class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-colors">
                Cancel
              </button>
              <button type="submit"
                class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors">
                {{ isEditing ? 'Update template' : 'Create template' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl max-w-md w-full mx-4">
        <div class="p-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Delete Template</h3>
          <p class="text-gray-600 mb-6">
            Are you sure you want to delete "{{ templateToDelete?.title }}"? This action cannot be undone.
          </p>
          <div class="flex gap-4">
            <button @click="deleteTemplate"
              class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg transition-colors">
              Delete
            </button>
            <button @click="showDeleteModal = false"
              class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 px-4 rounded-lg transition-colors">
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Success Toast -->
    <div v-if="showToast" class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
      {{ toastMessage }}
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'EmailTemplatesPage',
  data() {
    return {
      searchTerm: '',
      activeDropdown: null,
      showCreateModal: false,
      showDeleteModal: false,
      showToast: false,
      quillEditor: null,
      toastMessage: '',
      isEditing: false,
      templateToDelete: null,
      templateForm: {
        id: null,
        title: '',
        subject: '',
        content: '',
        tag: ''
      },
      variables: [
        { name: 'website_url', label: 'Website URL' },
        { name: 'first_name', label: 'First name' },
        { name: 'last_name', label: 'Last name' },
        { name: 'contact_title', label: 'Contact title' },
        { name: 'photo_url', label: 'Photo URL' },
        { name: 'twitter_url', label: 'Twitter URL' },
        { name: 'linkedin_url', label: 'LinkedIn URL' },
        { name: 'github_url', label: 'GitHub URL' }
      ],
      templates: []
    }
  },
  computed: {
    filteredTemplates() {
      if (!this.searchTerm) {
        return this.templates.sort((a, b) => b.createdAt - a.createdAt)
      }

      return this.templates.filter(template => {
        const plainContent = this.stripHtml(template.content)
        return template.title.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
          plainContent.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
          template.tag.toLowerCase().includes(this.searchTerm.toLowerCase())
      }).sort((a, b) => b.createdAt - a.createdAt)
    }
  },
  methods: {

    async loadTemplates() {
      try {
        const resp = await axios.get('/api/authority-building/templates');
        this.templates = resp.data.data.templates.map(t => ({
          ...t,
          createdAt: new Date(t.createdAt)
        }));
      } catch (err) {
        console.error('Failed to load templates:', err);
      }
    },


    // NEW METHOD: Strip HTML tags from content
    stripHtml(html) {
      if (!html) return ''

      // Create a temporary div element to parse HTML
      const tempDiv = document.createElement('div')
      tempDiv.innerHTML = html

      // Get text content and clean up extra whitespace
      return tempDiv.textContent || tempDiv.innerText || ''
    },

    // NEW METHOD: Convert HTML to plain text for email use
    htmlToPlainText(html) {
      if (!html) return ''

      const tempDiv = document.createElement('div')
      tempDiv.innerHTML = html

      // Convert <br> and <p> tags to line breaks
      tempDiv.innerHTML = tempDiv.innerHTML.replace(/<br\s*\/?>/gi, '\n')
      tempDiv.innerHTML = tempDiv.innerHTML.replace(/<\/p><p>/gi, '\n\n')
      tempDiv.innerHTML = tempDiv.innerHTML.replace(/<p>/gi, '')
      tempDiv.innerHTML = tempDiv.innerHTML.replace(/<\/p>/gi, '\n')

      return tempDiv.textContent || tempDiv.innerText || ''
    },

    // NEW METHOD: Convert plain text to HTML for editor
    plainTextToHtml(plainText) {
      if (!plainText) return ''

      // Convert line breaks to <br> tags and wrap in <p> tags
      return plainText
        .split('\n\n')
        .map(paragraph => `<p>${paragraph.replace(/\n/g, '<br>')}</p>`)
        .join('')
    },

    toggleDropdown(templateId) {
      this.activeDropdown = this.activeDropdown === templateId ? null : templateId
    },

    // UPDATED METHOD: Use stripHtml for preview
    getPreviewText(content) {
      const plainText = this.stripHtml(content)
      return plainText.length > 200 ? plainText.substring(0, 200) + '...' : plainText
    },

    formatDate(date) {
      return new Intl.DateTimeFormat('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
      }).format(date)
    },

    editTemplate(template) {
      this.isEditing = true
      this.templateForm = { ...template }
      this.showCreateModal = true
      this.activeDropdown = null
      this.$nextTick(() => {
        this.initializeQuill()
      })
    },

    duplicateTemplate(template) {
      const newTemplate = {
        id: Date.now(),
        title: `${template.title} (Copy)`,
        subject: template.subject,
        content: template.content,
        tag: template.tag,
        createdAt: new Date()
      }
      this.templates.push(newTemplate)
      this.showToast = true
      this.toastMessage = 'Template duplicated successfully!'
      this.activeDropdown = null
      setTimeout(() => {
        this.showToast = false
      }, 3000)
    },

    // UPDATED METHOD: Convert HTML to plain text when using template
    useTemplate(template) {
      const plainTextContent = this.htmlToPlainText(template.content)

      // Create a formatted template object with plain text
      const emailTemplate = {
        ...template,
        content: plainTextContent
      }

      console.log('Using template with plain text:', emailTemplate)

      // You can also copy to clipboard or open in email client
      this.copyToClipboard(plainTextContent)

      this.showToast = true
      this.toastMessage = 'Template content copied to clipboard!'
      this.activeDropdown = null
      setTimeout(() => {
        this.showToast = false
      }, 3000)
    },

    // NEW METHOD: Copy plain text to clipboard
    copyToClipboard(text) {
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).catch(err => {
          console.error('Failed to copy text: ', err)
        })
      } else {
        // Fallback for older browsers
        const textArea = document.createElement('textarea')
        textArea.value = text
        document.body.appendChild(textArea)
        textArea.select()
        try {
          document.execCommand('copy')
        } catch (err) {
          console.error('Failed to copy text: ', err)
        }
        document.body.removeChild(textArea)
      }
    },

    confirmDelete(template) {
      this.templateToDelete = template
      this.showDeleteModal = true
      this.activeDropdown = null
    },

    deleteTemplate() {
      this.templates = this.templates.filter(t => t.id !== this.templateToDelete.id)
      this.showDeleteModal = false
      this.templateToDelete = null
      this.showToast = true
      this.toastMessage = 'Template deleted successfully!'
      setTimeout(() => {
        this.showToast = false
      }, 3000)
    },

    initializeQuill() {
      // Load Quill CSS
      if (!document.querySelector('link[href*="quill"]')) {
        const link = document.createElement('link')
        link.rel = 'stylesheet'
        link.href = 'https://cdn.quilljs.com/1.3.6/quill.snow.css'
        document.head.appendChild(link)
      }

      // Load Quill JS
      if (!window.Quill) {
        const script = document.createElement('script')
        script.src = 'https://cdn.quilljs.com/1.3.6/quill.min.js'
        script.onload = () => {
          this.setupQuillEditor()
        }
        document.head.appendChild(script)
      } else {
        this.setupQuillEditor()
      }
    },

    setupQuillEditor() {
      if (this.$refs.quillEditor && window.Quill) {
        this.quillEditor = new window.Quill(this.$refs.quillEditor, {
          theme: 'snow',
          placeholder: 'Email content',
          modules: {
            toolbar: [
              ['bold', 'italic', 'underline'],
              [{ 'list': 'ordered' }, { 'list': 'bullet' }],
              ['link'],
              ['clean']
            ]
          }
        })

        // UPDATED: Handle both HTML and plain text content
        if (this.templateForm.content) {
          // Check if content is HTML or plain text
          if (this.templateForm.content.includes('<') && this.templateForm.content.includes('>')) {
            // It's HTML, use it directly
            this.quillEditor.root.innerHTML = this.templateForm.content
          } else {
            // It's plain text, convert to HTML
            this.quillEditor.root.innerHTML = this.plainTextToHtml(this.templateForm.content)
          }
        }

        // Listen for content changes
        this.quillEditor.on('text-change', () => {
          this.templateForm.content = this.quillEditor.root.innerHTML
        })
      }
    },

    insertVariable(variable) {
      if (this.quillEditor) {
        const range = this.quillEditor.getSelection()
        const variableText = `{{ ${variable.name} }}`

        if (range) {
          this.quillEditor.insertText(range.index, variableText)
          this.quillEditor.setSelection(range.index + variableText.length)
        } else {
          this.quillEditor.insertText(this.quillEditor.getLength(), variableText)
        }

        this.quillEditor.focus()
      }
    },

    saveTemplate() {
      // UPDATED: Save with option to store as HTML or convert to plain text
      const templateData = {
        ...this.templateForm,
        // Store HTML content for rich editing
        htmlContent: this.templateForm.content,
        // Also store plain text version for email use
        plainTextContent: this.htmlToPlainText(this.templateForm.content)
      }

      if (this.isEditing) {
        // Update existing template
        const index = this.templates.findIndex(t => t.id === this.templateForm.id)
        if (index !== -1) {
          this.templates[index] = templateData
          this.toastMessage = 'Template updated successfully!'
        }
      } else {
        // Create new template
        const newTemplate = {
          id: Date.now(),
          title: this.templateForm.title,
          subject: this.templateForm.subject,
          content: this.templateForm.content, // Store HTML for editing
          htmlContent: this.templateForm.content,
          plainTextContent: this.htmlToPlainText(this.templateForm.content),
          tag: this.templateForm.tag.startsWith('#') ? this.templateForm.tag : `#${this.templateForm.tag}`,
          createdAt: new Date()
        }
        this.templates.push(newTemplate)
        this.toastMessage = 'Template created successfully!'
      }

      this.closeModal()
      this.showToast = true
      setTimeout(() => {
        this.showToast = false
      }, 3000)
    },

    closeModal() {
      this.showCreateModal = false
      this.isEditing = false
      this.templateForm = {
        id: null,
        title: '',
        subject: '',
        content: '',
        tag: ''
      }

      // Destroy Quill instance
      if (this.quillEditor) {
        this.quillEditor = null
      }
    }
  },

  watch: {
    showCreateModal(newVal) {
      if (newVal) {
        this.$nextTick(() => {
          this.initializeQuill()
        })
      }
    }
  },

  mounted() {
    this.loadTemplates();
    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.relative')) {
        this.activeDropdown = null
      }
    })
  }
}
</script>

<style scoped>
.line-clamp-4 {
  display: -webkit-box;
  -webkit-line-clamp: 4;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>