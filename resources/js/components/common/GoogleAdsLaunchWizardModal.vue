<template>
    <!-- Modal Overlay -->
    <div v-if="internalVisible" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Background overlay -->
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                @click="closeModal"></div>

            <!-- This element is to trick the browser into centering the modal contents. -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal Content -->
            <div 
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:w-full"
                :class="currentStep > 0 ? 'sm:max-w-7xl' : 'sm:max-w-3xl'"
                @click.stop
            >
                <div class="bg-white px-6 pt-5 pb-4 sm:p-6">
                    <div class="google-ads-wizard">
                        <!-- Close button -->
                        <div class="absolute top-0 right-0 pt-4 pr-4">
                            <button @click="closeModal"
                                class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Steps Navigation -->
                        <div class="mb-4">
                            <h2 class="text-sm font-medium text-gray-500 mb-3 text-left">Steps</h2>
                            <div class="flex items-center space-x-3">
                                <div v-for="(step, index) in steps" :key="index" :class="[
                                    'w-8 h-8 rounded-full flex items-center justify-center',
                                    index <= currentStep ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-400'
                                ]">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path :d="step.iconPath" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Main Content -->
                        <div class="mb-6">
                            <h1 class="text-2xl font-bold text-gray-900 mb-1">
                                {{ currentStep === 0 
                                ? 'Google Ads Launch Wizard' 
                                : currentStep === 1
                                ? 'Approve Campaigns'
                                : currentStep === 2
                                ? 'Approve Ad Groups'
                                : currentStep === 3
                                ? 'Approve Ads'
                                : 'Your Campaigns Are Ready to be Built'
                                }}
                            </h1>
                            <p class="text-gray-600 text-sm mb-6">
                                {{ currentStep === 0 
                                ? 'Provide your website, business location, and a brief description. This helps the AI tailor campaigns that reflect your brand and audience.'
                                : currentStep === 1
                                ? `We've analyzed your website and identified these products and services. You can add more using "Add New Product." Once approved, campaigns will follow the STAGS framework to boost CTR and effectively target different traffic stages.`
                                : currentStep === 2
                                ? `Here are suggested keyword clusters targeting different traffic stages (including branded campaigns). Select the ad groups matching your strategy based on Search Volume, CPC, Competition, Relevancy, and Intent.`
                                : currentStep === 3
                                ? `Select up to 3 ads per ad group that best reflect your brand and strategy.`
                                : 'Review your campaign overview and confirm everything matches your preferences. Once built, you can seamlessly activate your ads. The suggested budget will help maximize your performance.'
                                }}
                            </p>
                        </div>

                        <!-- Form Content -->
                        <div v-if="currentStep === 0" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <!-- Google Ads Account -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Google Ads</label>
                                    <CustomDropdown
                                        :triggerText="selectedGoogleAdsAccount || 'Select Google Ads Account'">
                                        <template #content="{ close }">
                                            <div class="max-h-60 overflow-y-auto">
                                                <div v-for="account in googleAdsAccounts" :key="account.id"
                                                    @click="selectGoogleAdsAccount(account, close)"
                                                    class="flex items-center px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0">
                                                    <div class="flex items-center space-x-3">
                                                        <div
                                                            class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                                            <svg class="w-4 h-4 text-blue-600" fill="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path
                                                                    d="M11.572 0c-.176 0-.31.001-.358.007a19.76 19.76 0 0 1-.364.033C7.443.346 4.25 2.185 2.228 5.012a11.875 11.875 0 0 0-2.119 5.243c-.096.659-.108.854-.108 1.747s.012 1.089.108 1.748c.652 4.506 3.86 8.292 8.209 9.695.779.251 1.6.422 2.534.525.363.04 1.935.04 2.299 0 1.611-.178 2.977-.577 4.323-1.264.207-.106.247-.134.219-.158-.02-.013-.9-1.193-1.955-2.62l-1.919-2.592-2.404-3.558a338.739 338.739 0 0 0-2.422-3.556c-.009-.002-.018 1.579-.023 3.51-.007 3.38-.01 3.515-.052 3.595a.426.426 0 0 1-.206.214c-.075.037-.14.044-.495.044H7.81l-.108-.068a.438.438 0 0 1-.157-.171l-.05-.106.006-4.703.007-4.705.072-.092a.645.645 0 0 1 .174-.143c.096-.047.134-.051.54-.051.478 0 .558.018.682.154.035.038 1.337 1.999 2.895 4.361a10760.433 10760.433 0 0 0 4.735 7.17l1.9 2.879.096-.063a12.317 12.317 0 0 0 2.466-2.163 11.944 11.944 0 0 0 2.824-6.134c.096-.66.108-.854.108-1.748 0-.893-.012-1.088-.108-1.747-.652-4.506-3.859-8.292-8.208-9.695a12.597 12.597 0 0 0-2.499-.523A33.119 33.119 0 0 0 11.573 0zm4.069 7.217c.347 0 .408.005.486.047a.473.473 0 0 1 .237.277c.018.06.023 1.365.018 4.304l-.006 4.218-.744-1.14-.746-1.14v-3.066c0-1.982.01-3.097.023-3.15a.478.478 0 0 1 .233-.296c.096-.05.13-.054.5-.054z" />
                                                            </svg>
                                                        </div>
                                                        <div>
                                                            <div class="font-medium text-gray-900">{{ account.name }}
                                                            </div>
                                                            <div class="text-sm text-gray-500">ID: {{ account.id }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                </div>

                                <!-- Website URL -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Website URL <span class="text-red-500">*</span>
                                    </label>
                                    <input v-model="formData.websiteUrl" type="url" placeholder="Enter a website URL"
                                        :class="[
                                            'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm',
                                            errors.websiteUrl ? 'border-red-500' : 'border-gray-300'
                                        ]" />
                                    <p v-if="errors.websiteUrl" class="text-red-500 text-sm mt-1">Website URL is
                                        required</p>
                                </div>

                                <!-- Business Name -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Business name <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input v-model="formData.businessName" type="text"
                                            placeholder="Enter a business name" maxlength="50" :class="[
                                                'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm',
                                                errors.businessName ? 'border-red-500' : 'border-gray-300'
                                            ]" />
                                        <div class="absolute top-0 right-0 pt-2 pr-3 text-xs text-gray-500">
                                            {{ formData.businessName.length }}/50
                                        </div>
                                    </div>
                                    <p v-if="errors.businessName" class="text-red-500 text-sm mt-1">Business name is
                                        required</p>
                                </div>

                                <!-- Geo-targeting Locations -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Geo-targeting
                                        Locations</label>
                                    <div class="relative">
                                        <input v-model="formData.location" type="text"
                                            placeholder="Enter a location to include"
                                            class="w-full pr-3 py-2 pl-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" />
                                        <div class="absolute inset-y-0 left-0 pl-2 flex items-center">
                                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm">Advanced
                                            search</a>
                                    </div>
                                    <div class="text-gray-600 text-xs">For example a country, city, region or postal
                                        code</div>
                                    <p v-if="errors.location" class="text-red-500 text-sm mt-1">At least one location is
                                        required</p>
                                </div>
                                <!-- Business Revenue -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        How does this business make money?
                                    </label>
                                    <div class="relative">
                                        <input v-model="formData.businessRevenue" type="text" placeholder=" "
                                            maxlength="50" :class="[
                                                'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm',
                                                errors.businessRevenue ? 'border-red-500' : 'border-gray-300'
                                            ]" />
                                    </div>
                                </div>
                                <!-- Business Brand Identity -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        What is the business's brand identity?
                                    </label>
                                    <div class="relative">
                                        <input v-model="formData.brandIdentity" type="text" placeholder=" "
                                            maxlength="50" :class="[
                                                'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm',
                                                errors.brandIdentity ? 'border-red-500' : 'border-gray-300'
                                            ]" />
                                    </div>
                                </div>
                                <!-- Business Unique Value Proposition -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        What do you provide for the user and what makes your business unique (UVP)?
                                    </label>
                                    <div class="relative">
                                        <input v-model="formData.uniqueValueProposition" type="text" placeholder=" "
                                            maxlength="50" :class="[
                                                'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm',
                                                errors.uniqueValueProposition ? 'border-red-500' : 'border-gray-300'
                                            ]" />
                                    </div>
                                </div>
                                <!-- Business Description -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Business description <span class="text-red-500">*</span>
                                    </label>
                                    <textarea v-model="formData.businessDescription" rows="5" :class="[
                                        'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none text-sm placeholder-gray-400',
                                        errors.businessDescription ? 'border-red-500' : 'border-gray-300'
                                    ]"
                                        placeholder="Describe your business so the AI can find the products better..."></textarea>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-4">
                                <!-- Business Logo Upload -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Business logo</label>
                                    <div
                                        class="border-2 border-dashed border-gray-300 rounded-md p-6 text-center hover:border-gray-400 transition-colors">
                                        <div
                                            class="mx-auto w-12 h-12 bg-blue-100 rounded-md flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <p class="text-gray-600 mb-2 text-sm">
                                            Drop your file here, or
                                            <button type="button" class="text-blue-600 hover:text-blue-800">click to
                                                browse</button>
                                        </p>
                                        <p class="text-gray-400 text-xs">PNG or JPG (max. 1200×1200px)</p>
                                    </div>
                                </div>

                                <!-- Target Audience Language -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Target audience
                                        language</label>
                                    <CustomDropdown :triggerText="selectedLanguage || 'English'">
                                        <template #content="{ close }">
                                            <div class="max-h-48 overflow-y-auto">
                                                <div v-for="language in languages" :key="language.code"
                                                    @click="selectLanguage(language, close)"
                                                    class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer">
                                                    <span class="font-medium text-gray-900">{{ language.name }}</span>
                                                </div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Approve Campaigns -->
                        <div v-if="currentStep === 1" class="space-y-6">
                            <!-- Search and Actions -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex-1 max-w-lg">
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <input
                                            v-model="searchQuery"
                                            type="text"
                                            placeholder="Search by product"
                                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                        />
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 min-width[150px]">
                                    <CustomDropdown
                                        :options="[
                                            { value: 'approve_all', label: 'Approve All' },
                                            { value: 'delete_all', label: 'Delete All' },
                                            { value: 'export', label: 'Export to CSV' }
                                        ]"
                                        :selectedOption="bulkAction"
                                        @update:selectedOption="bulkAction = $event"
                                        placeholder="Bulk Actions"
                                        class="min-w-[240px]"
                                    />
                                    <Button 
                                        buttonText="Add new product" 
                                        variant="primary"
                                        @click="addNewProduct"
                                        :buttonClass="'whitespace-nowrap'"
                                    >
                                        <template #icon>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </template>
                                    </Button>
                                </div>
                            </div>

                            <!-- Products Table -->
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 table-auto">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[150px]">
                                                    Product Name
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-[150px]">
                                                    Landing Page URL
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[400px]">
                                                    Description
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-[100px]">
                                                    Actions
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <tr v-for="product in filteredProducts" :key="product.id" class="hover:bg-gray-50 transition-colors">
                                                <td class="px-4 py-2 whitespace-nowrap min-w-[150px]">
                                                    <div class="flex items-center">
                                                        <button @click="editProduct(product)" class="mr-4 text-gray-400 hover:text-gray-600 transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </button>
                                                        <span class="text-sm font-medium text-gray-900">{{ product.name }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-2 w-[150px]">
                                                    <div class="flex">
                                                        <button @click="editProductUrl(product)" class="mr-4 text-gray-400 hover:text-gray-600 transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </button>
                                                        <a :href="product.landingPageUrl" target="_blank" class="text-sm text-blue-600 hover:text-blue-800 break-words text-left">
                                                            {{ product.landingPageUrl }}
                                                        </a>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-2 min-w-[400px]">
                                                    <div class="flex items-start">
                                                        <button @click="editProductDescription(product)" class="mr-4 mt-1 text-gray-400 hover:text-gray-600 flex-shrink-0 transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </button>
                                                        <span class="text-sm text-gray-700 leading-relaxed text-left">{{ product.description }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-2 whitespace-nowrap text-right w-[100px]">
                                                    <div class="flex items-center justify-end space-x-3">
                                                        <button @click="deleteProduct(product)" class="inline-flex items-center px-3 py-2 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-md transition-colors">
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                            </svg>
                                                        </button>
                                                        <Button 
                                                            :buttonText="product.approved ? 'Approved' : 'Approve'" 
                                                            :variant="product.approved ? 'success' : 'primary'" 
                                                            size="sm"
                                                            :disabled="product.approved"
                                                            @click="approveProduct(product)"
                                                            :buttonClass="product.approved ? '!bg-green-600 !border-green-600 !cursor-default !text-white' : ''"
                                                        >
                                                            <template v-if="product.approved" #icon>
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                                </svg>
                                                            </template>
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Table footer with pagination info -->
                                <div class="bg-white px-8 py-4 border-t border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm text-gray-700">
                                            Showing {{ filteredProducts.length }} of {{ products.length }} products
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Scroll horizontally to view all columns
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Approve Ad Groups -->
                        <div v-if="currentStep === 2" class="space-y-6">
                            <!-- Search and Filters -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex-1 max-w-md">
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <input
                                            v-model="keywordSearchQuery"
                                            type="text"
                                            placeholder="Search by keyword"
                                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md text-sm bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                        />
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <CustomDropdown>
                                        <template #trigger>
                                            <button class="min-w-[140px] px-3 py-2 text-left border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                {{ selectedSearchIntent ? selectedSearchIntent.label : 'Search Intent' }}
                                                <svg class="w-4 h-4 ml-2 inline float-right mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template #content="{ close }">
                                            <div class="py-1">
                                                <div v-for="option in searchIntentOptions" :key="option.value" 
                                                     @click="selectedSearchIntent = option; close()" 
                                                     class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">
                                                    {{ option.label }}
                                                </div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                    
                                    <CustomDropdown>
                                        <template #trigger>
                                            <button class="min-w-[120px] px-3 py-2 text-left border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                {{ selectedMatchType ? selectedMatchType.label : 'Match Type' }}
                                                <svg class="w-4 h-4 ml-2 inline float-right mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template #content="{ close }">
                                            <div class="py-1">
                                                <div v-for="option in matchTypeOptions" :key="option.value" 
                                                     @click="selectedMatchType = option; close()" 
                                                     class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">
                                                    {{ option.label }}
                                                </div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                    
                                    <CustomDropdown>
                                        <template #trigger>
                                            <button class="min-w-[150px] px-3 py-2 text-left border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                {{ selectedApprovalStatus ? selectedApprovalStatus.label : 'Approval Status' }}
                                                <svg class="w-4 h-4 ml-2 inline float-right mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template #content="{ close }">
                                            <div class="py-1">
                                                <div v-for="option in approvalStatusOptions" :key="option.value" 
                                                     @click="selectedApprovalStatus = option; close()" 
                                                     class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">
                                                    {{ option.label }}
                                                </div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                    
                                    <CustomDropdown>
                                        <template #trigger>
                                            <button class="min-w-[140px] px-3 py-2 text-left border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                {{ adGroupBulkAction ? adGroupBulkAction.label : 'Bulk Actions' }}
                                                <svg class="w-4 h-4 ml-2 inline float-right mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template #content="{ close }">
                                            <div class="py-1">
                                                <div @click="adGroupBulkAction = { value: 'approve_all', label: 'Approve All' }; bulkApproveAdGroups(); close()" 
                                                     class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">
                                                    Approve All
                                                </div>
                                                <div @click="adGroupBulkAction = { value: 'delete_all', label: 'Delete All' }; bulkDeleteAdGroups(); close()" 
                                                     class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">
                                                    Delete All
                                                </div>
                                                <div @click="adGroupBulkAction = { value: 'export', label: 'Export Selected' }; exportSelectedAdGroups(); close()" 
                                                     class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">
                                                    Export Selected
                                                </div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                </div>
                            </div>

                            <!-- Ad Groups Table -->
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[200px]">
                                                    Single Themed Ad Group
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[300px]">
                                                    Keywords
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[120px]">
                                                    Monthly Search Volume
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[100px]">
                                                    Average CPC
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[80px]">
                                                    Comp
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[100px]">
                                                    Relevancy Score
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[120px]">
                                                    Search Intent
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[100px]">
                                                    Match Type
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[150px]">
                                                    Actions
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <tr v-for="adGroup in filteredAdGroups" :key="adGroup.id" class="hover:bg-gray-50 transition-colors">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">{{ adGroup.name }}</div>
                                                    <div class="text-xs text-gray-500">{{ adGroup.groupsCreated }} Ad Groups Created</div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="flex flex-wrap gap-1">
                                                        <span v-for="keyword in adGroup.keywords" :key="keyword" 
                                                              class="inline-flex items-center px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded-md">
                                                            {{ keyword }}
                                                            <button @click="removeKeyword(adGroup.id, keyword)" class="ml-1 text-gray-400 hover:text-gray-600">
                                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                                </svg>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                                                    {{ adGroup.monthlySearchVolume.toLocaleString() }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                                                    ${{ adGroup.averageCPC.toFixed(2) }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                                    <div class="flex items-center justify-center">
                                                        <div class="w-3 h-3 rounded-full" :class="getCompetitionColor(adGroup.competition)"></div>
                                                        <span class="ml-2 text-sm text-gray-900">{{ adGroup.competition.toFixed(2) }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                                    <div class="flex items-center justify-center">
                                                        <div class="w-3 h-3 rounded-full" :class="getRelevancyColor(adGroup.relevancyScore)"></div>
                                                        <span class="ml-2 text-sm text-gray-900">{{ adGroup.relevancyScore.toFixed(1) }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-700">
                                                    {{ adGroup.searchIntent }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                                    <CustomDropdown>
                                                        <template #trigger>
                                                            <button class="min-w-[100px] px-3 py-2 text-left border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                                {{ adGroup.matchType }}
                                                                <svg class="w-4 h-4 ml-2 inline float-right mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                                </svg>
                                                            </button>
                                                        </template>
                                                        <template #content="{ close }">
                                                            <div class="py-1">
                                                                <div v-for="option in matchTypeOptions" :key="option.value" 
                                                                     @click="updateMatchType(adGroup.id, option); close()" 
                                                                     class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">
                                                                    {{ option.label }}
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </CustomDropdown>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                                    <div class="flex items-center justify-end space-x-3">
                                                        <button @click="deleteAdGroup(adGroup)" class="inline-flex items-center px-3 py-2 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-md transition-colors">
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                            </svg>
                                                        </button>
                                                        <Button 
                                                            :buttonText="adGroup.approved ? 'Approved' : 'Approve'" 
                                                            :variant="adGroup.approved ? 'success' : 'primary'" 
                                                            size="sm"
                                                            :disabled="adGroup.approved"
                                                            @click="approveAdGroup(adGroup)"
                                                            :buttonClass="adGroup.approved ? '!bg-green-600 !border-green-600 !cursor-default !text-white' : ''"
                                                        >
                                                            <template v-if="adGroup.approved" #icon>
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                                </svg>
                                                            </template>
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Table footer -->
                                <div class="bg-white px-6 py-4 border-t border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm text-gray-700">
                                            Showing {{ filteredAdGroups.length }} of {{ adGroups.length }} ad groups
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Scroll horizontally to view all columns
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Approve Ads -->
                        <div v-if="currentStep === 3" class="space-y-6">
                            <!-- Info and Actions -->
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-4">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                    <p class="text-sm font-medium text-gray-700 mb-0">3 Ads Created</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <CustomDropdown>
                                        <template #trigger>
                                            <button class="min-w-[140px] px-3 py-2 text-left border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                Bulk Actions
                                                <svg class="w-4 h-4 ml-2 inline float-right mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template #content="{ close }">
                                            <div class="py-1">
                                                <div @click="bulkApproveAds(); close()" class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">Approve All</div>
                                                <div @click="bulkDeleteAds(); close()" class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">Delete All</div>
                                                <div @click="exportSelectedAds(); close()" class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">Export Selected</div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                </div>
                            </div>

                            <!-- Ads Preview Table -->
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[250px]">
                                                    Ad Preview
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[120px]">
                                                    Ad Group
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[200px]">
                                                    Headlines
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[200px]">
                                                    Descriptions
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[180px]">
                                                    Sitelinks
                                                    <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[120px]">
                                                    Actions
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <tr v-for="ad in ads" :key="ad.id" class="hover:bg-gray-50 transition-colors">
                                                <!-- Ad Preview Column -->
                                                <td class="px-6 py-4 w-[250px]">
                                                    <div class="space-y-2">
                                                        <div class="text-lg font-bold text-blue-600">{{ ad.title }}</div>
                                                        <div class="text-sm text-green-700">{{ ad.url }}</div>
                                                        <div class="text-sm text-gray-700 leading-relaxed">{{ ad.description }}</div>
                                                        <button @click="editAd(ad)" class="text-gray-400 hover:text-gray-600 mt-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </td>

                                                <!-- Ad Group Column -->
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <span class="text-sm text-gray-900">{{ ad.adGroup }}</span>
                                                        <button @click="editAdGroup(ad)" class="ml-2 text-gray-400 hover:text-gray-600">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </td>

                                                <!-- Headlines Column -->
                                                <td class="px-6 py-4">
                                                    <div class="space-y-1">
                                                        <div class="flex items-start">
                                                            <div class="flex-1">
                                                                <div v-for="(headline, index) in ad.headlines" :key="index" class="text-sm text-gray-900">
                                                                    • {{ headline }}
                                                                </div>
                                                            </div>
                                                            <button @click="editHeadlines(ad)" class="ml-2 text-gray-400 hover:text-gray-600 flex-shrink-0">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>

                                                <!-- Descriptions Column -->
                                                <td class="px-6 py-4">
                                                    <div class="space-y-1">
                                                        <div class="flex items-start">
                                                            <div class="flex-1">
                                                                <ul class="list-disc">
                                                                    <li v-for="(desc, index) in ad.descriptions" :key="index" class="text-sm text-gray-700 leading-relaxed">
                                                                        {{ desc }}
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <button @click="editDescriptions(ad)" class="ml-2 text-gray-400 hover:text-gray-600 flex-shrink-0">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>

                                                <!-- Sitelinks Column -->
                                                <td class="px-6 py-4">
                                                    <div class="space-y-1">
                                                        <div class="flex items-start">
                                                            <div class="flex-1">
                                                                <ul class="list-disc">
                                                                    <li v-for="(sitelink, index) in ad.sitelinks" :key="index" class="text-sm text-blue-600 hover:underline">
                                                                        {{ sitelink.text }}
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <button @click="editSitelinks(ad)" class="ml-2 text-gray-400 hover:text-gray-600 flex-shrink-0">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>

                                                <!-- Actions Column -->
                                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                                    <div class="flex items-center justify-end space-x-3">
                                                        <button @click="deleteAd(ad)" class="inline-flex items-center px-3 py-2 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-md transition-colors">
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                            </svg>
                                                        </button>
                                                        <Button 
                                                            :buttonText="ad.approved ? 'Approved' : 'Approve'" 
                                                            :variant="ad.approved ? 'success' : 'primary'" 
                                                            size="sm"
                                                            :disabled="ad.approved"
                                                            @click="approveAd(ad)"
                                                            :buttonClass="ad.approved ? '!bg-green-600 !border-green-600 !cursor-default !text-white' : ''"
                                                        >
                                                            <template v-if="ad.approved" #icon>
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                                </svg>
                                                            </template>
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Table footer -->
                                <div class="bg-white px-6 py-4 border-t border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm text-gray-700">
                                            Showing {{ ads.length }} ads
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 5: Campaign Summary -->
                        <div v-if="currentStep === 4" class="space-y-6">
                            <!-- Header Actions -->
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-4">
                                <div class="flex items-center gap-1">
                                </div>
                                <div class="flex items-center gap-3">
                                    <CustomDropdown>
                                        <template #trigger>
                                            <button class="min-w-[140px] px-3 py-2 text-left border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                Bulk Actions
                                                <svg class="w-4 h-4 ml-2 inline float-right mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template #content="{ close }">
                                            <div class="py-1">
                                                <div @click="exportAllCampaigns(); close()" class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">Export to CSV</div>
                                                <div @click="printSummary(); close()" class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer">Print Summary</div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                </div>
                            </div>

                            <!-- Campaign Summary Table -->
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[200px]">
                                                    Campaign / Product
                                                </th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[200px]">
                                                    Landing Page URL
                                                </th>
                                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[120px]">
                                                    Approved ads
                                                </th>
                                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[180px]">
                                                    Campaign budget
                                                </th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[80px]">
                                                    Actions
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <tr v-for="campaign in campaignSummary" :key="campaign.id" class="hover:bg-gray-50 transition-colors">
                                                <td class="px-6 py-4 min-w-[150px]">
                                                    <div class="text-sm font-medium text-gray-900">{{ campaign.name }}</div>
                                                </td>
                                                <td class="px-6 py-4 min-w-[150px]">
                                                    <div class="flex items-center">
                                                        <button @click="editCampaignUrl(campaign)" class="mr-2 text-gray-400 hover:text-gray-600 transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </button>
                                                        <a :href="campaign.landingPageUrl" target="_blank" class="text-sm text-blue-600 hover:text-blue-800 break-words">
                                                            {{ campaign.landingPageUrl }}
                                                        </a>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 text-center text-sm text-gray-900 min-w-[60px]">
                                                    {{ campaign.approvedAds }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center min-w-[200px]">
                                                    <div class="flex items-center justify-center">
                                                        <div class="flex items-center text-gray-400 mr-2">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                            </svg>
                                                        </div>
                                                        <span class="text-black-400 font-bold mr-2">$</span>
                                                        <input 
                                                            v-model="campaign.budget" 
                                                            type="number"
                                                            placeholder="$ Enter Budget"
                                                            class="w-full text-center border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                                        />
                                                       
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    <button @click="deleteCampaign(campaign)" class="ml-2 text-red-500 hover:text-red-700 transition-colors">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                            </svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Actions -->
                        <div class="mt-6 flex flex-1 justify-between">
                            <Button buttonText="Quit" variant="secondary" size="sm" @click="closeModal" />
                            <Button :buttonText="currentStep === steps.length - 1 ? 'Build 1 Campaigns' : currentStep === 3 ? 'Create Campaign' : 'Continue'"
                                variant="primary" size="sm" show-icon="true" @click="handleContinue" />
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <GoogleAdsLaunchWizardSuccessModal 
        :visible="showSuccessModal"
        @close="showSuccessModal = false"
        @activate-campaign="handleActivateCampaign"
        @do-later="handleDoLater"
    />
</template>

<script>
import Button from './Button.vue'
import CustomDropdown from './CustomDropdown.vue'
import GoogleAdsLaunchWizardSuccessModal from './GoogleAdsLaunchWizardSuccessModal.vue'

export default {
    name: 'GoogleAdsLaunchWizardModal',
    components: {
        Button,
        CustomDropdown,
        GoogleAdsLaunchWizardSuccessModal
    },
    props: {
        visible: {
            type: Boolean,
            default: false
        }
    },
    data() {
        return {
            internalVisible: this.visible,
            showSuccessModal: false,
            currentStep: 0,
            formData: {
                googleAdsAccount: '',
                websiteUrl: '',
                businessName: '',
                location: '',
                targetLanguage: '',
                businessDescription: '',
                howMakesMoney: '',
                brandIdentity: '',
                uniqueValueProp: ''
            },
            errors: {},
            steps: [
                { iconPath: 'M11 11V7a1 1 0 112 0v4h4a1 1 0 110 2h-4v4a1 1 0 11-2 0v-4H7a1 1 0 110-2h4z' }, // Plus icon for fill
                { iconPath: 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z M6 6h.008v.008H6V6z' }, // Tag icon
                { iconPath: 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z' }, // Folder icon
                { iconPath: 'M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3' }, // Document icon
                { iconPath: 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z' } // Checkmark icon
            ],
            googleAdsAccounts: [
                {
                    id: '1176532427',
                    name: 'Speedy Garage'
                },
                {
                    id: '1234567890',
                    name: 'Digital Marketing Co'
                }
            ],
            languages: [
                { code: 'en', name: 'English' },
                { code: 'es', name: 'Spanish' },
                { code: 'fr', name: 'French' },
                { code: 'de', name: 'German' },
                { code: 'it', name: 'Italian' },
                { code: 'pt', name: 'Portuguese' },
                { code: 'ru', name: 'Russian' },
                { code: 'ja', name: 'Japanese' },
                { code: 'ko', name: 'Korean' },
                { code: 'zh', name: 'Chinese' }
            ],
            selectedGoogleAdsAccount: 'Speedy Garage',
            selectedLanguage: 'English',
            searchQuery: '',
            bulkAction: null,
            products: [
                {
                    id: 1,
                    name: 'Gmail Email Service',
                    landingPageUrl: 'https://www.google.com/about/products/?sca_esv=4c7d959afae51832',
                    description: 'A robust and secure email platform offering streamlined communication and organization tools for both personal and business use.',
                    approved: false
                },
                {
                    id: 2,
                    name: 'Image Search Solution',
                    landingPageUrl: 'https://www.google.com/about/products/?sca_esv=4c7d959afae51832',
                    description: 'An advanced image search functionality that allows users to find images quickly and effectively using visual recognition technologies.',
                    approved: false
                },
                {
                    id: 3,
                    name: 'Advanced Search Solutions',
                    landingPageUrl: 'https://www.google.com/about/products/?sca_esv=4c7d959afae51832',
                    description: 'Comprehensive search capabilities powered by cutting-edge algorithms to deliver accurate and relevant information to users.',
                    approved: false
                },
                {
                    id: 4,
                    name: 'Digital Advertising Solutions',
                    landingPageUrl: 'https://www.google.com/intl/en/ads',
                    description: 'Data-driven advertising services designed to help businesses reach and engage with their target audiences effectively online.',
                    approved: false
                },
                {
                    id: 5,
                    name: 'Business Solutions Suite',
                    landingPageUrl: 'https://www.google.com/intl/en/services',
                    description: 'A collection of tools and resources tailored for businesses to enhance productivity and streamline their digital operations.',
                    approved: false
                },
                {
                    id: 6,
                    name: 'Privacy-Focused Online Tools',
                    landingPageUrl: 'https://www.google.com',
                    description: 'Innovative online tools that prioritize user privacy while providing a seamless digital experience.',
                    approved: false
                },
                {
                    id: 7,
                    name: 'Market Insights and Analytics',
                    landingPageUrl: 'https://www.google.com/intl/en/services',
                    description: 'A platform offering analytical tools and insights to help businesses make informed decisions based on market data.',
                    approved: false
                },
                {
                    id: 8,
                    name: 'Cloud Services for Enterprises',
                    landingPageUrl: 'https://www.google.com/intl/en/services',
                    description: 'Scalable cloud-based solutions enabling businesses to store, manage, and analyze their data securely.',
                    approved: false
                },
                {
                    id: 9,
                    name: 'Google Ads Branded Campaign',
                    landingPageUrl: 'https://www.google.com',
                    description: 'Drive brand awareness and protect Google Ads searches.',
                    approved: false
                }
            ],
            adGroups: [
                {
                    id: 1,
                    name: 'Brand Awareness Ad Group',
                    keywords: ['Speedy Garage', 'Auto Repair', 'Car Maintenance', 'Fast Service'],
                    monthlySearchVolume: 12000,
                    averageCPC: 1.50,
                    competition: 0.8,
                    relevancyScore: 95.5,
                    searchIntent: 'Awareness',
                    matchType: 'Broad',
                    approved: false,
                    groupsCreated: 1
                },
                {
                    id: 2,
                    name: 'Performance Ad Group',
                    keywords: ['Speedy Garage', 'Engine Repair', 'Brake Service', 'Oil Change'],
                    monthlySearchVolume: 8000,
                    averageCPC: 2.00,
                    competition: 0.9,
                    relevancyScore: 92.0,
                    searchIntent: 'Performance',
                    matchType: 'Phrase',
                    approved: false,
                    groupsCreated: 1
                },
                {
                    id: 3,
                    name: 'Conversion Ad Group',
                    keywords: ['Speedy Garage', 'Tire Replacement', 'Battery Service', 'Windshield Repair'],
                    monthlySearchVolume: 5000,
                    averageCPC: 3.00,
                    competition: 0.7,
                    relevancyScore: 90.0,
                    searchIntent: 'Conversion',
                    matchType: 'Exact',
                    approved: false,
                    groupsCreated: 1
                },
                {
                    id: 4,
                    name: 'Brand Protection Ad Group',
                    keywords: ['Speedy Garage', 'Google Ads', 'Brand Protection', 'Trademark'],
                    monthlySearchVolume: 3000,
                    averageCPC: 1.00,
                    competition: 0.6,
                    relevancyScore: 98.0,
                    searchIntent: 'Awareness',
                    matchType: 'Broad',
                    approved: false,
                    groupsCreated: 1
                }
            ],
            keywordSearchQuery: '',
            searchIntentOptions: [
                { value: 'awareness', label: 'Awareness' },
                { value: 'consideration', label: 'Consideration' },
                { value: 'conversion', label: 'Conversion' }
            ],
            selectedSearchIntent: { value: 'awareness', label: 'Awareness' },
            matchTypeOptions: [
                { value: 'broad', label: 'Broad' },
                { value: 'phrase', label: 'Phrase' },
                { value: 'exact', label: 'Exact' }
            ],
            selectedMatchType: { value: 'broad', label: 'Broad' },
            approvalStatusOptions: [
                { value: 'all', label: 'All Statuses' },
                { value: 'approved', label: 'Approved' },
                { value: 'pending', label: 'Pending Approval' },
                { value: 'rejected', label: 'Rejected' }
            ],
            selectedApprovalStatus: { value: 'all', label: 'All Statuses' },
            adGroupBulkAction: null,
            ads: [
                {
                    id: 1,
                    title: 'Ad Title 1',
                    url: 'www.example.com',
                    description: 'This is the description for Ad 1. It should be concise and engaging.',
                    adGroup: 'Brand Awareness Ad Group',
                    headlines: ['Headline 1', 'Headline 2'],
                    descriptions: ['Description 1', 'Description 2'],
                    sitelinks: [{ text: 'www.example.com', url: 'www.example.com' }, { text: 'www.example.com', url: 'www.example.com' }],
                    approved: false
                },
                {
                    id: 2,
                    title: 'Ad Title 2',
                    url: 'www.example.com',
                    description: 'This is the description for Ad 2. It should be concise and engaging.',
                    adGroup: 'Performance Ad Group',
                    headlines: ['Headline 1', 'Headline 2'],
                    descriptions: ['Description 1', 'Description 2'],
                    sitelinks: [{ text: 'www.example.com', url: 'www.example.com' }, { text: 'www.example.com', url: 'www.example.com' }],
                    approved: false
                },
                {
                    id: 3,
                    title: 'Ad Title 3',
                    url: 'www.example.com',
                    description: 'This is the description for Ad 3. It should be concise and engaging.',
                    adGroup: 'Conversion Ad Group',
                    headlines: ['Headline 1', 'Headline 2'],
                    descriptions: ['Description 1', 'Description 2'],
                    sitelinks: [{ text: 'www.example.com', url: 'www.example.com' }, { text: 'www.example.com', url: 'www.example.com' }],
                    approved: false
                },
                {
                    id: 4,
                    title: 'Ad Title 4',
                    url: 'www.example.com',
                    description: 'This is the description for Ad 4. It should be concise and engaging.',
                    adGroup: 'Brand Protection Ad Group',
                    headlines: ['Headline 1', 'Headline 2'],
                    descriptions: ['Description 1', 'Description 2'],
                    sitelinks: [{ text: 'www.example.com', url: 'www.example.com' }, { text: 'www.example.com', url: 'www.example.com' }],
                    approved: false
                }
            ],
            adBulkAction: null,
            campaignSummary: [
                {
                    id: 1,
                    name: 'Cloud-Based Messaging Integration',
                    landingPageUrl: 'https://www.podiums.com',
                    approvedAds: 1,
                    budget: ''
                }
            ]
        }
    },
    watch: {
        visible(newVal) {
            this.internalVisible = newVal
        },
        show(newVal) {
            this.internalVisible = newVal
        }
    },

    computed: {
        filteredProducts() {
            return this.products.filter(product => {
                const searchTerm = this.searchQuery.toLowerCase();
                return (
                    product.name.toLowerCase().includes(searchTerm) ||
                    product.landingPageUrl.toLowerCase().includes(searchTerm) ||
                    product.description.toLowerCase().includes(searchTerm)
                );
            });
        },
        filteredAdGroups() {
            return this.adGroups.filter(adGroup => {
                const searchTerm = this.keywordSearchQuery.toLowerCase();
                
                // Search filter
                const matchesSearch = !searchTerm || (
                    adGroup.name.toLowerCase().includes(searchTerm) ||
                    adGroup.keywords.some(keyword => keyword.toLowerCase().includes(searchTerm)) ||
                    adGroup.searchIntent.toLowerCase().includes(searchTerm) ||
                    adGroup.matchType.toLowerCase().includes(searchTerm)
                );
                
                // Search Intent filter
                const matchesSearchIntent = !this.selectedSearchIntent || 
                    adGroup.searchIntent.toLowerCase() === this.selectedSearchIntent.value.toLowerCase();
                
                // Match Type filter
                const matchesMatchType = !this.selectedMatchType || 
                    adGroup.matchType.toLowerCase() === this.selectedMatchType.value.toLowerCase();
                
                // Approval Status filter
                const matchesApprovalStatus = !this.selectedApprovalStatus || 
                    this.selectedApprovalStatus.value === 'all' || 
                    (this.selectedApprovalStatus.value === 'approved' && adGroup.approved) ||
                    (this.selectedApprovalStatus.value === 'pending' && !adGroup.approved) ||
                    (this.selectedApprovalStatus.value === 'rejected' && adGroup.rejected);
                
                return matchesSearch && matchesSearchIntent && matchesMatchType && matchesApprovalStatus;
            });
        }
    },
    methods: {
        closeModal() {
            this.internalVisible = false
            this.$emit('close')
        },
        validateCurrentStep() {
            if (this.currentStep === 0) {
                this.errors = {
                    websiteUrl: !this.formData.websiteUrl.trim(),
                    businessName: !this.formData.businessName.trim(),
                    location: !this.formData.location.trim(),
                    businessDescription: false
                }
                return !this.errors.websiteUrl && !this.errors.businessName && !this.errors.location
            } else if (this.currentStep === 1) {
                this.errors = {
                    websiteUrl: false,
                    businessName: false,
                    location: false,
                    businessDescription: !this.formData.businessDescription.trim()
                }
                return !this.errors.businessDescription
            }
            return true
        },
        handleContinue() {
            if (this.validateCurrentStep()) {
                if (this.currentStep < this.steps.length - 1) {
                    this.currentStep++
                } else {
                    // Last step - show success modal
                    this.internalVisible = false
                    this.showSuccessModal = true
                }
            }
        },
        fillWithAI() {
            // Simulate AI filling the form fields
            if (this.formData.websiteUrl || this.formData.businessName) {
                this.formData.businessRevenue = "We generate revenue through automotive repair services, including engine repairs, brake services, oil changes, and general maintenance. We also sell automotive parts and accessories."
                this.formData.brandIdentity = "Speedy Garage is known for fast, reliable, and affordable automotive services. We pride ourselves on quick turnaround times without compromising quality, making car maintenance convenient for busy customers."
                this.formData.uniqueValueProposition = "Our unique value proposition is providing high-quality automotive repairs with industry-leading speed. We offer same-day service for most repairs, transparent pricing, and a satisfaction guarantee that sets us apart from competitors."
                this.formData.businessDescription = "Speedy Garage is a full-service automotive repair shop specializing in quick, reliable vehicle maintenance and repairs. We serve customers who value their time and need fast, trustworthy automotive services without the typical wait times of traditional auto shops."
            }
        },
        selectGoogleAdsAccount(account, close) {
            this.formData.googleAdsAccount = account.id;
            this.selectedGoogleAdsAccount = account.name;
            close();
        },
        selectLanguage(language, close) {
            this.formData.targetLanguage = language.code;
            this.selectedLanguage = language.name;
            close();
        },
        addNewProduct() {
            // Add new product functionality
            console.log('Adding new product...');
        },
        editProduct(product) {
            console.log('Editing product:', product.name);
        },
        editProductUrl(product) {
            console.log('Editing URL for product:', product.name);
        },
        editProductDescription(product) {
            console.log('Editing description for product:', product.name);
        },
        deleteProduct(product) {
            const index = this.products.findIndex(p => p.id === product.id);
            if (index > -1) {
                this.products.splice(index, 1);
            }
        },
        approveProduct(product) {
            if (!product.approved) {
                product.approved = true;
                console.log('Product approved:', product.name);
            }
        },
        bulkApprove() {
            this.products.forEach(product => {
                product.approved = true;
            });
        },
        bulkDelete() {
            this.products = this.products.filter(product => !product.approved);
        },
        removeKeyword(adGroupId, keyword) {
            const index = this.adGroups.find(ag => ag.id === adGroupId).keywords.indexOf(keyword);
            if (index > -1) {
                this.adGroups.find(ag => ag.id === adGroupId).keywords.splice(index, 1);
            }
        },
        updateMatchType(adGroupId, matchTypeOption) {
            const adGroup = this.adGroups.find(ag => ag.id === adGroupId);
            if (adGroup && matchTypeOption && matchTypeOption.value) {
                adGroup.matchType = matchTypeOption.value;
            }
        },
        deleteAdGroup(adGroup) {
            const index = this.adGroups.findIndex(ag => ag.id === adGroup.id);
            if (index > -1) {
                this.adGroups.splice(index, 1);
            }
        },
        approveAdGroup(adGroup) {
            if (!adGroup.approved) {
                adGroup.approved = true;
                console.log('Ad Group approved:', adGroup.name);
            }
        },
        getCompetitionColor(competition) {
            if (competition < 0.5) return 'bg-green-500';
            if (competition < 0.7) return 'bg-yellow-500';
            return 'bg-red-500';
        },
        getRelevancyColor(score) {
            if (score >= 90) return 'bg-green-500';
            if (score >= 80) return 'bg-yellow-500';
            return 'bg-red-500';
        },
        getMatchTypeOption(value) {
            return this.matchTypeOptions.find(option => option.value === value) || { value: value, label: value };
        },
        bulkApproveAdGroups() {
            this.adGroups.forEach(adGroup => {
                adGroup.approved = true;
            });
        },
        bulkDeleteAdGroups() {
            this.adGroups = this.adGroups.filter(adGroup => !adGroup.approved);
        },
        exportSelectedAdGroups() {
            const approved = this.adGroups.filter(adGroup => adGroup.approved);
            console.log('Exporting ad groups:', approved);
        },
        editAd(ad) {
            console.log('Editing ad:', ad.title);
        },
        editHeadlines(ad) {
            console.log('Editing headlines for ad:', ad.title);
        },
        editDescriptions(ad) {
            console.log('Editing descriptions for ad:', ad.title);
        },
        editSitelinks(ad) {
            console.log('Editing sitelinks for ad:', ad.title);
        },
        editAdGroup(ad) {
            console.log('Editing ad group for ad:', ad.title);
        },
        approveAd(ad) {
            if (!ad.approved) {
                ad.approved = true;
                console.log('Ad approved:', ad.title);
            }
        },
        deleteAd(ad) {
            const index = this.ads.findIndex(a => a.id === ad.id);
            if (index > -1) {
                this.ads.splice(index, 1);
            }
        },
        bulkApproveAds() {
            this.ads.forEach(ad => {
                ad.approved = true;
            });
        },
        bulkDeleteAds() {
            this.ads = this.ads.filter(ad => !ad.approved);
        },
        exportSelectedAds() {
            const approved = this.ads.filter(ad => ad.approved);
            console.log('Exporting ads:', approved);
        },
        exportAllCampaigns() {
            console.log('Exporting all campaigns:', this.campaignSummary);
        },
        printSummary() {
            console.log('Printing campaign summary');
            window.print();
        },
        editCampaignUrl(campaign) {
            console.log('Editing URL for campaign:', campaign.name);
        },
        editCampaign(campaign) {
            console.log('Editing campaign:', campaign.name);
        },
        deleteCampaign(campaign) {
            const index = this.campaignSummary.findIndex(c => c.id === campaign.id);
            if (index > -1) {
                this.campaignSummary.splice(index, 1);
            }
        },
        handleActivateCampaign() {
            console.log('Activating campaign...');
            // Emit event to parent or handle campaign activation logic
            this.$emit('campaign-activated', this.formData);
            this.showSuccessModal = false;
        },
        handleDoLater() {
            console.log('Campaign saved for later activation');
            // Emit event to parent or handle save for later logic
            this.$emit('campaign-saved', this.formData);
            this.showSuccessModal = false;
        }
    }
}
</script>

<style scoped>
.google-ads-wizard {
    position: relative;
}
</style>