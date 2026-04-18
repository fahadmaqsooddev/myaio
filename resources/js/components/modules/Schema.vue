<template>
  <div class="min-h-screen ">
    <div class="mb-20">
      <!-- Header -->
      <header class="shadow-sm  backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 py-8">
          <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-100 mb-4">
              Schema Markup Generator<br>
              <span class="text-3xl">JSON-LD</span>
            </h1>
            <p class="text-gray-200 max-w-2xl mx-auto">
              Use this Schema.org structured data generator to create JSON-LD markups, including<br>
              all of the required item properties and more. Click on the Google icon to test your<br>
              markup with the Structured Data Testing Tool and/or the Rich Results Test.
            </p>
          </div>
        </div>
      </header>

      <!-- Tabs Navigation -->
      <div class="ml-6">
        <nav class="flex ">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="setActiveTab(tab.id)"
            :class="getTabClasses(tab.id)"
          >
            {{ tab.label }}
          </button>
        </nav>
      </div>
    </div>

    <!-- Main Content -->
    <div class="bg-gray-200 my-3">
      <div class="max-w-7xl mx-auto py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          
          <!-- Form Section -->
          <div class="bg-white rounded-lg shadow-sm border form-container">

            <!-- Article Form -->
            <div v-show="activeTab === 'article'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Article</h2>
                  <p class="text-gray-600">News article, Blog posting</p>
                </div>
                <button @click="clearArticleData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <select v-model="articleData.type" class="form-input">
                    <option value="">Article @type</option>
                    <option value="Article">Article</option>
                    <option value="NewsArticle">News Article</option>
                    <option value="BlogPosting">Blog Posting</option>
                  </select>
                  <input v-model="articleData.url" type="url" placeholder="Article URL" class="form-input" />
                </div>

                <div>
                  <input v-model="articleData.headline" type="text" placeholder="Headline" maxlength="110" class="form-input" />
                  <p class="text-sm text-gray-500 mt-1">{{ articleData.headline.length }}/110</p>
                </div>

                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-3">ADDITIONAL THUMBNAILS</h4>
                  <div class="space-y-3">
                    <div v-for="(image, index) in articleData.images" :key="index" class="flex gap-2">
                      <input v-model="articleData.images[index]" type="url" :placeholder="`Image #${index + 1}: URL`" class="flex-1 form-input" />
                      <button v-if="articleData.images.length > 1" @click="removeImage(index)" type="button" class="remove-button">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                      </button>
                    </div>
                    <button @click="addImage" type="button" class="add-button">+ Add Thumbnail</button>
                  </div>
                </div>

                <textarea v-model="articleData.description" placeholder="Short description of the article" rows="3" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <select v-model="articleData.authorType" class="form-input">
                    <option value="">Author @type</option>
                    <option value="Person">Person</option>
                    <option value="Organization">Organization</option>
                  </select>
                  <input v-model="articleData.author" type="text" placeholder="Author" class="form-input" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="articleData.publisher" type="text" placeholder="Publisher" class="form-input" />
                  <input v-model="articleData.publisherLogo" type="url" placeholder="Publisher Logo URL" class="form-input" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="articleData.datePublished" type="date" class="form-input" />
                  <input v-model="articleData.dateModified" type="date" class="form-input" />
                </div>
              </form>
            </div>

            <!-- Breadcrumb Form -->
            <div v-show="activeTab === 'breadcrumb'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Breadcrumb</h2>
                  <p class="text-gray-600">Breadcrumb pages</p>
                </div>
                <button @click="clearBreadcrumbData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-4">
                <div v-for="(item, index) in breadcrumbData.items" :key="index" class="flex gap-2">
                  <input v-model="breadcrumbData.items[index].name" type="text" :placeholder="'Page #' + (index + 1) + ': Name'" class="flex-1 form-input" />
                  <input v-model="breadcrumbData.items[index].url" type="url" :placeholder="'Page #' + (index + 1) + ': URL'" class="flex-1 form-input" />
                  <button v-if="breadcrumbData.items.length > 2" @click="removeBreadcrumb(index)" type="button" class="remove-button">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>
                <button @click="addBreadcrumb" type="button" class="add-button">+ Add URL</button>
              </form>
            </div>

            <!-- Event Form -->
            <div v-show="activeTab === 'event'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Event</h2>
                  <p class="text-gray-600">Event details</p>
                </div>
                <button @click="clearEventData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="eventData.name" type="text" placeholder="Event Name" class="form-input" />
                  <input v-model="eventData.image" type="url" placeholder="Image URL" class="form-input" />
                </div>

                <input v-model="eventData.description" type="text" placeholder="Event Description" class="form-input" />

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                  <input v-model="eventData.startDate" type="date" class="form-input" />
                  <input v-model="eventData.startTime" type="time" class="form-input" />
                  <input v-model="eventData.endDate" type="date" class="form-input" />
                  <input v-model="eventData.endTime" type="time" class="form-input" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <select v-model="eventData.status" class="form-input">
                    <option value="">Event Status</option>
                    <option value="EventScheduled">Scheduled</option>
                    <option value="EventPostponed">Postponed</option>
                    <option value="EventCancelled">Cancelled</option>
                  </select>
                  <select v-model="eventData.attendanceMode" class="form-input">
                    <option value="">Attendance Mode</option>
                    <option value="OfflineEventAttendanceMode">Offline</option>
                    <option value="OnlineEventAttendanceMode">Online</option>
                    <option value="MixedEventAttendanceMode">Mixed</option>
                  </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <select v-model="eventData.performerType" class="form-input">
                    <option value="">Performer @type</option>
                    <option value="Person">Person</option>
                    <option value="Organization">Organization</option>
                  </select>
                  <input v-model="eventData.performerName" type="text" placeholder="Performer's name" class="form-input" />
                </div>
              </form>
            </div>

            <!-- FAQ Form -->
            <div v-show="activeTab === 'faq'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">FAQ Page</h2>
                  <p class="text-gray-600">Frequently asked questions</p>
                </div>
                <button @click="clearFaqData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-3">QUESTIONS & ANSWERS</h4>
                  <div class="space-y-4">
                    <div v-for="(faq, index) in faqData.items" :key="index" class="border rounded-lg p-4">
                      <div class="space-y-3">
                        <input v-model="faqData.items[index].question" type="text" :placeholder="'Question #' + (index + 1)" class="form-input" />
                        <textarea v-model="faqData.items[index].answer" :placeholder="'Answer #' + (index + 1)" rows="3" class="form-input"></textarea>
                        <button v-if="faqData.items.length > 1" @click="removeFaq(index)" type="button" class="text-red-500 hover:text-red-700 text-sm">
                          Remove Question
                        </button>
                      </div>
                    </div>
                    <button @click="addFaq" type="button" class="add-button">+ Add Question</button>
                  </div>
                </div>
              </form>
            </div>

            <!-- Product Form -->
            <div v-show="activeTab === 'product'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Product</h2>
                  <p class="text-gray-600">Product information</p>
                </div>
                <button @click="clearProductData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="productData.name" type="text" placeholder="Product Name" class="form-input" />
                  <input v-model="productData.image" type="url" placeholder="Product Image URL" class="form-input" />
                </div>

                <textarea v-model="productData.description" placeholder="Product Description" rows="3" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <input v-model="productData.brand" type="text" placeholder="Brand" class="form-input" />
                  <input v-model="productData.sku" type="text" placeholder="SKU" class="form-input" />
                  <input v-model="productData.mpn" type="text" placeholder="MPN" class="form-input" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="productData.price" type="number" step="0.01" placeholder="Price" class="form-input" />
                  <select v-model="productData.currency" class="form-input">
                    <option value="">Currency</option>
                    <option value="USD">USD</option>
                    <option value="EUR">EUR</option>
                    <option value="GBP">GBP</option>
                  </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <select v-model="productData.availability" class="form-input">
                    <option value="">Availability</option>
                    <option value="InStock">In Stock</option>
                    <option value="OutOfStock">Out of Stock</option>
                    <option value="PreOrder">Pre Order</option>
                  </select>
                  <select v-model="productData.condition" class="form-input">
                    <option value="">Condition</option>
                    <option value="NewCondition">New</option>
                    <option value="UsedCondition">Used</option>
                    <option value="RefurbishedCondition">Refurbished</option>
                  </select>
                </div>
              </form>
            </div>

            <!-- Organization Form -->
            <div v-show="activeTab === 'organization'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Organization</h2>
                  <p class="text-gray-600">Organization details</p>
                </div>
                <button @click="clearOrganizationData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="organizationData.name" type="text" placeholder="Organization Name" class="form-input" />
                  <input v-model="organizationData.url" type="url" placeholder="Website URL" class="form-input" />
                </div>

                <input v-model="organizationData.logo" type="url" placeholder="Logo URL" class="form-input" />

                <textarea v-model="organizationData.description" placeholder="Organization Description" rows="3" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="organizationData.telephone" type="tel" placeholder="Telephone" class="form-input" />
                  <input v-model="organizationData.email" type="email" placeholder="Email" class="form-input" />
                </div>
              </form>
            </div>

            <!-- Person Form -->
            <div v-show="activeTab === 'person'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Person</h2>
                  <p class="text-gray-600">Person details</p>
                </div>
                <button @click="clearPersonData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="personData.name" type="text" placeholder="Full Name" class="form-input" />
                  <input v-model="personData.image" type="url" placeholder="Image URL" class="form-input" />
                </div>

                <input v-model="personData.jobTitle" type="text" placeholder="Job Title" class="form-input" />

                <textarea v-model="personData.description" placeholder="Person Description" rows="3" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="personData.telephone" type="tel" placeholder="Telephone" class="form-input" />
                  <input v-model="personData.email" type="email" placeholder="Email" class="form-input" />
                </div>

                <input v-model="personData.url" type="url" placeholder="Website URL" class="form-input" />
              </form>
            </div>

            <!-- How To Form -->
            <div v-show="activeTab === 'howto'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">How To</h2>
                  <p class="text-gray-600">How-to guide</p>
                </div>
                <button @click="clearHowToData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <input v-model="howToData.name" type="text" placeholder="How-to Title" class="form-input" />

                <textarea v-model="howToData.description" placeholder="How-to Description" rows="3" class="form-input"></textarea>

                <input v-model="howToData.image" type="url" placeholder="Image URL" class="form-input" />

                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-3">STEPS</h4>
                  <div class="space-y-4">
                    <div v-for="(step, index) in howToData.steps" :key="index" class="border rounded-lg p-4">
                      <div class="space-y-3">
                        <input v-model="howToData.steps[index].name" type="text" :placeholder="'Step ' + (index + 1) + ' Name'" class="form-input" />
                        <textarea v-model="howToData.steps[index].text" :placeholder="'Step ' + (index + 1) + ' Instructions'" rows="2" class="form-input"></textarea>
                        <button v-if="howToData.steps.length > 1" @click="removeStep(index)" type="button" class="text-red-500 hover:text-red-700 text-sm">
                          Remove Step
                        </button>
                      </div>
                    </div>
                    <button @click="addStep" type="button" class="add-button">+ Add Step</button>
                  </div>
                </div>
              </form>
            </div>

            <!-- Job Posting Form -->
            <div v-show="activeTab === 'job'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Job Posting</h2>
                  <p class="text-gray-600">Job vacancy details</p>
                </div>
                <button @click="clearJobData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <input v-model="jobData.title" type="text" placeholder="Job Title" class="form-input" />

                <textarea v-model="jobData.description" placeholder="Job Description" rows="4" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="jobData.hiringOrganization" type="text" placeholder="Company Name" class="form-input" />
                  <input v-model="jobData.employmentType" type="text" placeholder="Employment Type" class="form-input" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="jobData.addressLocality" type="text" placeholder="City" class="form-input" />
                  <input v-model="jobData.addressRegion" type="text" placeholder="State/Region" class="form-input" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="jobData.validThrough" type="date" class="form-input" />
                  <input v-model="jobData.salary" type="text" placeholder="Salary" class="form-input" />
                </div>
              </form>
            </div>

            <!-- Local Business Form -->
            <div v-show="activeTab === 'local'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Local Business</h2>
                  <p class="text-gray-600">Local business information</p>
                </div>
                <button @click="clearLocalData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="localData.name" type="text" placeholder="Business Name" class="form-input" />
                  <input v-model="localData.image" type="url" placeholder="Image URL" class="form-input" />
                </div>

                <textarea v-model="localData.description" placeholder="Business Description" rows="3" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="localData.telephone" type="tel" placeholder="Telephone" class="form-input" />
                  <input v-model="localData.email" type="email" placeholder="Email" class="form-input" />
                </div>

                <input v-model="localData.streetAddress" type="text" placeholder="Street Address" class="form-input" />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <input v-model="localData.addressLocality" type="text" placeholder="City" class="form-input" />
                  <input v-model="localData.addressRegion" type="text" placeholder="State/Region" class="form-input" />
                  <input v-model="localData.postalCode" type="text" placeholder="Postal Code" class="form-input" />
                </div>
              </form>
            </div>

            <!-- Recipe Form -->
            <div v-show="activeTab === 'recipe'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Recipe</h2>
                  <p class="text-gray-600">Recipe details</p>
                </div>
                <button @click="clearRecipeData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="recipeData.name" type="text" placeholder="Recipe Name" class="form-input" />
                  <input v-model="recipeData.image" type="url" placeholder="Recipe Image URL" class="form-input" />
                </div>

                <textarea v-model="recipeData.description" placeholder="Recipe Description" rows="3" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <input v-model="recipeData.prepTime" type="text" placeholder="Prep Time (e.g., PT30M)" class="form-input" />
                  <input v-model="recipeData.cookTime" type="text" placeholder="Cook Time (e.g., PT1H)" class="form-input" />
                  <input v-model="recipeData.recipeYield" type="text" placeholder="Serves (e.g., 4 people)" class="form-input" />
                </div>

                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-3">INGREDIENTS</h4>
                  <div class="space-y-2">
                    <div v-for="(ingredient, index) in recipeData.ingredients" :key="index" class="flex gap-2">
                      <input v-model="recipeData.ingredients[index]" type="text" :placeholder="'Ingredient ' + (index + 1)" class="flex-1 form-input" />
                      <button v-if="recipeData.ingredients.length > 1" @click="removeIngredient(index)" type="button" class="remove-button">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                      </button>
                    </div>
                    <button @click="addIngredient" type="button" class="add-button">+ Add Ingredient</button>
                  </div>
                </div>

                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-3">INSTRUCTIONS</h4>
                  <div class="space-y-2">
                    <div v-for="(instruction, index) in recipeData.instructions" :key="index" class="flex gap-2">
                      <textarea v-model="recipeData.instructions[index]" :placeholder="'Step ' + (index + 1)" rows="2" class="flex-1 form-input"></textarea>
                      <button v-if="recipeData.instructions.length > 1" @click="removeInstruction(index)" type="button" class="remove-button">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                      </button>
                    </div>
                    <button @click="addInstruction" type="button" class="add-button">+ Add Instruction</button>
                  </div>
                </div>
              </form>
            </div>

            <!-- Video Form -->
            <div v-show="activeTab === 'video'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Video</h2>
                  <p class="text-gray-600">Video details</p>
                </div>
                <button @click="clearVideoData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="videoData.name" type="text" placeholder="Video Name" class="form-input" />
                  <input v-model="videoData.thumbnailUrl" type="url" placeholder="Thumbnail URL" class="form-input" />
                </div>

                <textarea v-model="videoData.description" placeholder="Video Description" rows="3" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="videoData.contentUrl" type="url" placeholder="Video URL" class="form-input" />
                  <input v-model="videoData.duration" type="text" placeholder="Duration (e.g., PT1M33S)" class="form-input" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="videoData.uploadDate" type="date" class="form-input" />
                  <input v-model="videoData.embedUrl" type="url" placeholder="Embed URL" class="form-input" />
                </div>
              </form>
            </div>

            <!-- Website Form -->
            <div v-show="activeTab === 'website'" class="p-6">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Website</h2>
                  <p class="text-gray-600">Website details</p>
                </div>
                <button @click="clearWebsiteData" class="clear-button">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Clear all entries
                </button>
              </div>

              <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="websiteData.name" type="text" placeholder="Website Name" class="form-input" />
                  <input v-model="websiteData.url" type="url" placeholder="Website URL" class="form-input" />
                </div>

                <textarea v-model="websiteData.description" placeholder="Website Description" rows="3" class="form-input"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input v-model="websiteData.author" type="text" placeholder="Author/Publisher" class="form-input" />
                  <input v-model="websiteData.inLanguage" type="text" placeholder="Language (e.g., en-US)" class="form-input" />
                </div>
              </form>
            </div>

          </div>

          <!-- JSON Output Section -->
          <div class="bg-gray-900 rounded-lg shadow-sm json-output-container">
            <div class="p-3 border-b border-gray-700">
              <pre class="text-sm flex gap-1 text-gray-300">
                <span class="text-blue-400">&lt;script</span> 
                <span class="text-green-400">type=</span>
                <span class="text-yellow-400">"application/ld+json"</span>
                <span class="text-blue-400">&gt;</span>
              </pre>
            </div>
            
            <div class="p-4 overflow-auto max-h-96">
              <pre class="text-sm text-white whitespace-pre-wrap">{{ generatedJson }}</pre>
            </div>
            
            <div class="p-4 border-t border-gray-700">
              <pre class="text-sm t text-gray-300 mb-4">
                <span class="text-blue-400 float-left">&lt;/script&gt;</span>
              </pre>
              <div class="flex gap-3">
                <a
                  href="https://search.google.com/structured-data/testing-tool/u/0/"
                  target="_blank"
                  class="px-4 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-600 flex items-center gap-2"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                  </svg>
                  Test
                </a>
                <button
                  @click="copyMarkup"
                  :class="[
                    'px-4 py-2 rounded-md text-white flex items-center gap-2',
                    copied ? 'bg-green-600' : 'bg-purple-600 hover:bg-purple-700'
                  ]"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                  </svg>
                  {{ copied ? 'Copied!' : 'Copy Markup' }}
                </button>
              </div>
            </div>

            <!-- References -->
            <div class="p-4 border-t border-gray-700 grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <h4 class="text-sm font-medium text-gray-300 mb-2">Schema.org's references:</h4>
                <div class="space-y-1">
                  <a href="https://schema.org/Article" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm block">Article</a>
                  <a href="https://schema.org/NewsArticle" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm block">News Article</a>
                  <a href="https://schema.org/BlogPosting" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm block">Blog posting</a>
                </div>
              </div>
              <div>
                <h4 class="text-sm font-medium text-gray-300 mb-2">Google's documentation:</h4>
                <div class="space-y-1">
                  <a href="https://developers.google.com/search/docs/data-types/article" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm block">Article</a>
                  <a href="https://developers.google.com/search/docs/data-types/breadcrumb" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm block">Breadcrumb</a>
                  <a href="https://developers.google.com/search/docs/data-types/event" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm block">Event</a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, reactive } from 'vue'

// State
const activeTab = ref('article')
const copied = ref(false)

// Tabs
const tabs = [
  { id: 'article', label: 'Article' },
  { id: 'breadcrumb', label: 'Breadcrumb' },
  { id: 'event', label: 'Event' },
  { id: 'faq', label: 'FAQ Page' },
  { id: 'product', label: 'Product' },
  { id: 'organization', label: 'Organization' },
  { id: 'person', label: 'Person' },
  { id: 'howto', label: 'How To' },
  { id: 'job', label: 'Job Posting' },
  { id: 'local', label: 'Local Business' },
  { id: 'recipe', label: 'Recipe' },
  { id: 'video', label: 'Video' },
  { id: 'website', label: 'Website' }
]

// Data objects - exactly like your original
const articleData = ref({
  type: '',
  url: '',
  headline: '',
  images: [''],
  description: '',
  authorType: '',
  author: '',
  publisher: '',
  publisherLogo: '',
  datePublished: '',
  dateModified: ''
})

const breadcrumbData = ref({
  items: [{ name: '', url: '' }, { name: '', url: '' }]
})

const eventData = ref({
  name: '',
  image: '',
  description: '',
  startDate: '',
  startTime: '',
  endDate: '',
  endTime: '',
  status: '',
  attendanceMode: '',
  performerType: '',
  performerName: ''
})

const faqData = ref({
  items: [{ question: '', answer: '' }]
})

const productData = ref({
  name: '',
  image: '',
  description: '',
  brand: '',
  sku: '',
  mpn: '',
  price: '',
  currency: '',
  availability: '',
  condition: ''
})

const organizationData = ref({
  name: '',
  url: '',
  logo: '',
  description: '',
  telephone: '',
  email: ''
})

const personData = ref({
  name: '',
  image: '',
  jobTitle: '',
  description: '',
  telephone: '',
  email: '',
  url: ''
})

const howToData = ref({
  name: '',
  description: '',
  image: '',
  steps: [{ name: '', text: '' }]
})

const jobData = ref({
  title: '',
  description: '',
  hiringOrganization: '',
  employmentType: '',
  addressLocality: '',
  addressRegion: '',
  validThrough: '',
  salary: ''
})

const localData = ref({
  name: '',
  image: '',
  description: '',
  telephone: '',
  email: '',
  streetAddress: '',
  addressLocality: '',
  addressRegion: '',
  postalCode: ''
})

const recipeData = ref({
  name: '',
  image: '',
  description: '',
  prepTime: '',
  cookTime: '',
  recipeYield: '',
  ingredients: [''],
  instructions: ['']
})

const videoData = ref({
  name: '',
  thumbnailUrl: '',
  description: '',
  contentUrl: '',
  duration: '',
  uploadDate: '',
  embedUrl: ''
})

const websiteData = ref({
  name: '',
  url: '',
  description: '',
  author: '',
  inLanguage: ''
})

// Helper methods
const getTabClasses = (tabId) => [
  'px-6 py-2 text-sm font-bold border-b-2 whitespace-nowrap',
  activeTab.value === tabId
    ? 'border-yellow-500 text-gray-50'
    : 'border-transparent text-gray-500 hover:text-gray-400 hover:border-yellow-300'
]

const setActiveTab = (tabId) => {
  activeTab.value = tabId
}

// Clear methods - exactly like your original
const clearArticleData = () => {
  articleData.value = {
    type: '', url: '', headline: '', images: [''], description: '',
    authorType: '', author: '', publisher: '', publisherLogo: '',
    datePublished: '', dateModified: ''
  }
}

const clearBreadcrumbData = () => {
  breadcrumbData.value = { items: [{ name: '', url: '' }, { name: '', url: '' }] }
}

const clearEventData = () => {
  eventData.value = {
    name: '', image: '', description: '', startDate: '', startTime: '',
    endDate: '', endTime: '', status: '', attendanceMode: '',
    performerType: '', performerName: ''
  }
}

const clearFaqData = () => {
  faqData.value = { items: [{ question: '', answer: '' }] }
}

const clearProductData = () => {
  productData.value = {
    name: '', image: '', description: '', brand: '', sku: '', mpn: '',
    price: '', currency: '', availability: '', condition: ''
  }
}

const clearOrganizationData = () => {
  organizationData.value = {
    name: '', url: '', logo: '', description: '', telephone: '', email: ''
  }
}

const clearPersonData = () => {
  personData.value = {
    name: '', image: '', jobTitle: '', description: '',
    telephone: '', email: '', url: ''
  }
}

const clearHowToData = () => {
  howToData.value = {
    name: '', description: '', image: '', steps: [{ name: '', text: '' }]
  }
}

const clearJobData = () => {
  jobData.value = {
    title: '', description: '', hiringOrganization: '', employmentType: '',
    addressLocality: '', addressRegion: '', validThrough: '', salary: ''
  }
}

const clearLocalData = () => {
  localData.value = {
    name: '', image: '', description: '', telephone: '', email: '',
    streetAddress: '', addressLocality: '', addressRegion: '', postalCode: ''
  }
}

const clearRecipeData = () => {
  recipeData.value = {
    name: '', image: '', description: '', prepTime: '', cookTime: '',
    recipeYield: '', ingredients: [''], instructions: ['']
  }
}

const clearVideoData = () => {
  videoData.value = {
    name: '', thumbnailUrl: '', description: '', contentUrl: '',
    duration: '', uploadDate: '', embedUrl: ''
  }
}

const clearWebsiteData = () => {
  websiteData.value = {
    name: '', url: '', description: '', author: '', inLanguage: ''
  }
}

// Add/Remove methods - exactly like your original
const addImage = () => articleData.value.images.push('')
const removeImage = (index) => {
  if (articleData.value.images.length > 1) {
    articleData.value.images.splice(index, 1)
  }
}

const addBreadcrumb = () => breadcrumbData.value.items.push({ name: '', url: '' })
const removeBreadcrumb = (index) => {
  if (breadcrumbData.value.items.length > 2) {
    breadcrumbData.value.items.splice(index, 1)
  }
}

const addFaq = () => faqData.value.items.push({ question: '', answer: '' })
const removeFaq = (index) => {
  if (faqData.value.items.length > 1) {
    faqData.value.items.splice(index, 1)
  }
}

const addStep = () => howToData.value.steps.push({ name: '', text: '' })
const removeStep = (index) => {
  if (howToData.value.steps.length > 1) {
    howToData.value.steps.splice(index, 1)
  }
}

const addIngredient = () => recipeData.value.ingredients.push('')
const removeIngredient = (index) => {
  if (recipeData.value.ingredients.length > 1) {
    recipeData.value.ingredients.splice(index, 1)
  }
}

const addInstruction = () => recipeData.value.instructions.push('')
const removeInstruction = (index) => {
  if (recipeData.value.instructions.length > 1) {
    recipeData.value.instructions.splice(index, 1)
  }
}

// Copy functionality
const copyMarkup = async () => {
  try {
    const jsonLdScript = `<script type="application/ld+json">
${generatedJson.value}
<\/script>`
    await navigator.clipboard.writeText(jsonLdScript)
    copied.value = true
    setTimeout(() => { copied.value = false }, 2000)
  } catch (err) {
    console.error('Failed to copy:', err)
  }
}

// JSON generation - exactly like your original logic
const generatedJson = computed(() => {
  let schema = {}

  switch (activeTab.value) {
    case 'article':
      if (articleData.value.type) {
        schema = {
          "@context": "https://schema.org",
          "@type": articleData.value.type,
          headline: articleData.value.headline,
          url: articleData.value.url,
          description: articleData.value.description,
          image: articleData.value.images.filter(img => img),
          author: articleData.value.author ? {
            "@type": articleData.value.authorType || "Person",
            name: articleData.value.author
          } : undefined,
          publisher: articleData.value.publisher ? {
            "@type": "Organization",
            name: articleData.value.publisher,
            logo: articleData.value.publisherLogo ? {
              "@type": "ImageObject",
              url: articleData.value.publisherLogo
            } : undefined
          } : undefined,
          datePublished: articleData.value.datePublished,
          dateModified: articleData.value.dateModified
        }
      }
      break

    case 'breadcrumb':
      if (breadcrumbData.value.items.some(item => item.name || item.url)) {
        schema = {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          itemListElement: breadcrumbData.value.items
            .filter(item => item.name && item.url)
            .map((item, index) => ({
              "@type": "ListItem",
              position: index + 1,
              name: item.name,
              item: item.url
            }))
        }
      }
      break

    case 'event':
      if (eventData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "Event",
          name: eventData.value.name,
          image: eventData.value.image,
          description: eventData.value.description,
          startDate: eventData.value.startDate && eventData.value.startTime ? 
            `${eventData.value.startDate}T${eventData.value.startTime}` : eventData.value.startDate,
          endDate: eventData.value.endDate && eventData.value.endTime ? 
            `${eventData.value.endDate}T${eventData.value.endTime}` : eventData.value.endDate,
          eventStatus: eventData.value.status ? `https://schema.org/${eventData.value.status}` : undefined,
          eventAttendanceMode: eventData.value.attendanceMode ? `https://schema.org/${eventData.value.attendanceMode}` : undefined,
          performer: eventData.value.performerName ? {
            "@type": eventData.value.performerType || "Person",
            name: eventData.value.performerName
          } : undefined
        }
      }
      break

    case 'faq':
      if (faqData.value.items.some(item => item.question || item.answer)) {
        schema = {
          "@context": "https://schema.org",
          "@type": "FAQPage",
          mainEntity: faqData.value.items
            .filter(item => item.question && item.answer)
            .map(item => ({
              "@type": "Question",
              name: item.question,
              acceptedAnswer: {
                "@type": "Answer",
                text: item.answer
              }
            }))
        }
      }
      break

    case 'product':
      if (productData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "Product",
          name: productData.value.name,
          image: productData.value.image,
          description: productData.value.description,
          brand: productData.value.brand ? {
            "@type": "Brand",
            name: productData.value.brand
          } : undefined,
          sku: productData.value.sku,
          mpn: productData.value.mpn,
          offers: productData.value.price || productData.value.currency || productData.value.availability ? {
            "@type": "Offer",
            price: productData.value.price,
            priceCurrency: productData.value.currency,
            availability: productData.value.availability ? `https://schema.org/${productData.value.availability}` : undefined,
            itemCondition: productData.value.condition ? `https://schema.org/${productData.value.condition}` : undefined
          } : undefined
        }
      }
      break

    case 'organization':
      if (organizationData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "Organization",
          name: organizationData.value.name,
          url: organizationData.value.url,
          logo: organizationData.value.logo,
          description: organizationData.value.description,
          telephone: organizationData.value.telephone,
          email: organizationData.value.email
        }
      }
      break

    case 'person':
      if (personData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "Person",
          name: personData.value.name,
          image: personData.value.image,
          jobTitle: personData.value.jobTitle,
          description: personData.value.description,
          telephone: personData.value.telephone,
          email: personData.value.email,
          url: personData.value.url
        }
      }
      break

    case 'howto':
      if (howToData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "HowTo",
          name: howToData.value.name,
          description: howToData.value.description,
          image: howToData.value.image,
          step: howToData.value.steps
            .filter(step => step.name && step.text)
            .map(step => ({
              "@type": "HowToStep",
              name: step.name,
              text: step.text
            }))
        }
      }
      break

    case 'job':
      if (jobData.value.title) {
        schema = {
          "@context": "https://schema.org",
          "@type": "JobPosting",
          title: jobData.value.title,
          description: jobData.value.description,
          hiringOrganization: jobData.value.hiringOrganization ? {
            "@type": "Organization",
            name: jobData.value.hiringOrganization
          } : undefined,
          employmentType: jobData.value.employmentType,
          jobLocation: (jobData.value.addressLocality || jobData.value.addressRegion) ? {
            "@type": "Place",
            address: {
              "@type": "PostalAddress",
              addressLocality: jobData.value.addressLocality,
              addressRegion: jobData.value.addressRegion
            }
          } : undefined,
          validThrough: jobData.value.validThrough,
          baseSalary: jobData.value.salary
        }
      }
      break

    case 'local':
      if (localData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "LocalBusiness",
          name: localData.value.name,
          image: localData.value.image,
          description: localData.value.description,
          telephone: localData.value.telephone,
          email: localData.value.email,
          address: (localData.value.streetAddress || localData.value.addressLocality || localData.value.addressRegion || localData.value.postalCode) ? {
            "@type": "PostalAddress",
            streetAddress: localData.value.streetAddress,
            addressLocality: localData.value.addressLocality,
            addressRegion: localData.value.addressRegion,
            postalCode: localData.value.postalCode
          } : undefined
        }
      }
      break

    case 'recipe':
      if (recipeData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "Recipe",
          name: recipeData.value.name,
          image: recipeData.value.image,
          description: recipeData.value.description,
          prepTime: recipeData.value.prepTime,
          cookTime: recipeData.value.cookTime,
          recipeYield: recipeData.value.recipeYield,
          recipeIngredient: recipeData.value.ingredients.filter(ingredient => ingredient),
          recipeInstructions: recipeData.value.instructions
            .filter(instruction => instruction)
            .map(instruction => ({
              "@type": "HowToStep",
              text: instruction
            }))
        }
      }
      break

    case 'video':
      if (videoData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "VideoObject",
          name: videoData.value.name,
          description: videoData.value.description,
          thumbnailUrl: videoData.value.thumbnailUrl,
          contentUrl: videoData.value.contentUrl,
          embedUrl: videoData.value.embedUrl,
          duration: videoData.value.duration,
          uploadDate: videoData.value.uploadDate
        }
      }
      break

    case 'website':
      if (websiteData.value.name) {
        schema = {
          "@context": "https://schema.org",
          "@type": "WebSite",
          name: websiteData.value.name,
          url: websiteData.value.url,
          description: websiteData.value.description,
          author: websiteData.value.author,
          inLanguage: websiteData.value.inLanguage
        }
      }
      break

    default:
      schema = {
        "@context": "https://schema.org",
        "@type": "Thing",
        name: "Fill in the form to generate JSON-LD"
      }
  }

  // Remove undefined values
  const cleanSchema = JSON.parse(JSON.stringify(schema, (key, value) => {
    return value === undefined ? null : value
  }))

  // Remove null values
  const removeNulls = (obj) => {
    if (Array.isArray(obj)) {
      return obj.map(removeNulls).filter(x => x !== null)
    } else if (obj !== null && typeof obj === 'object') {
      return Object.fromEntries(
        Object.entries(obj)
          .map(([k, v]) => [k, removeNulls(v)])
          .filter(([k, v]) => v !== null && v !== '' && !(Array.isArray(v) && v.length === 0))
      )
    }
    return obj
  }

  return JSON.stringify(removeNulls(cleanSchema), null, 2)
})
</script>

<style scoped>
.form-container {
  margin-top: -100px;
}

.json-output-container {
  margin-top: -100px;
}

.form-input {
  @apply w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500;
}

.clear-button {
  @apply flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 hover:text-gray-800;
}

.add-button {
  @apply w-full px-4 py-2 border border-dashed border-gray-300 rounded-md text-sm text-gray-600 hover:border-gray-400 hover:text-gray-700;
}

.remove-button {
  @apply p-2 text-red-500 hover:text-red-700;
}
</style>