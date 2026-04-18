<!-- CitationCreateModal.vue -->
<template>
    <Teleport to="body">
        <Transition name="modal">
            <div v-if="open" class="fixed inset-0 z-50">
                <!-- Backdrop -->
                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="close"></div>

                <!-- Centering wrapper (fills viewport) -->
                <div class="relative z-10 flex h-full items-center justify-center p-4">
                    <!-- Panel: vertical flex, header + scrollable content + footer -->
                    <div
                        class="relative w-full max-w-[900px] rounded-2xl bg-[#1A1A2E] shadow-2xl ring-1 ring-white/10 flex flex-col max-h-[90vh]">

                        <!-- Close button -->
                        <button @click="close"
                            class="absolute right-6 top-6 text-white/60 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <!-- Header (non-scrollable) -->
                        <div class="px-8 pt-8 pb-4">
                            <h2 class="text-2xl font-semibold text-white mb-2">Citation Details</h2>
                            <p class="text-[#8E8EA1] text-sm">
                                Make sure your are correct, what you enter here is what shows up everywhere.
                            </p>
                        </div>

                        <!-- CONTENT ROW: Sidebar fixed, only form column scrolls -->
                        <div class="px-8 pb-0 flex-1 min-h-0">
                            <!-- added min-h-0 so children can shrink/scroll -->
                            <div class="flex gap-8 h-full min-h-0">
                                <!-- Steps sidebar (fixed) -->
                                <div class="w-48 flex-shrink-0 self-start">
                                    <div class="space-y-1">
                                        <button @click="currentStep = 1" :class="[
                                            'w-full text-left px-4 py-3 rounded-lg transition-all text-sm',
                                            currentStep === 1
                                                ? 'bg-[#252539] text-white'
                                                : 'text-[#8E8EA1] hover:text-white hover:bg-[#252539]/50'
                                        ]">
                                            <div class="text-[11px] text-[#8E8EA1] mb-0.5">Step 1</div>
                                            <div class="font-medium">Business Information</div>
                                        </button>

                                        <button @click="currentStep = 2" :class="[
                                            'w-full text-left px-4 py-3 rounded-lg transition-all text-sm',
                                            currentStep === 2
                                                ? 'bg-[#252539] text-white'
                                                : 'text-[#8E8EA1] hover:text-white hover:bg-[#252539]/50'
                                        ]">
                                            <div class="text-[11px] text-[#8E8EA1] mb-0.5">Step 2</div>
                                            <div class="font-medium">Social Links</div>
                                        </button>

                                        <button @click="currentStep = 3" :class="[
                                            'w-full text-left px-4 py-3 rounded-lg transition-all text-sm',
                                            currentStep === 3
                                                ? 'bg-[#252539] text-white'
                                                : 'text-[#8E8EA1] hover:text-white hover:bg-[#252539]/50'
                                        ]">
                                            <div class="text-[11px] text-[#8E8EA1] mb-0.5">Step 3</div>
                                            <div class="font-medium">Images & Videos</div>
                                        </button>
                                    </div>
                                </div>

                                <!-- FORM COLUMN (only scroller) -->
                                <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain pr-5
                         max-h-[calc(90vh-152px)] pb-32">
                                    <!-- Increased bottom padding so photo grid never overlaps footer -->
                                    <!-- Give each step the same min height so UI doesn't jump -->
                                    <div class="min-h-[560px]">
                                        <!-- Step 1 -->
                                        <div v-if="currentStep === 1" class="space-y-4">
                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">Business
                                                    Name <span class="text-red-500">*</span></label>
                                                <div class="flex-1">
                                                    <input v-model="formData.businessName" type="text"
                                                        @input="clearFieldError('businessName')"
                                                        placeholder="Enter business name" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.businessName ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.businessName" class="mt-1 text-xs text-red-400">{{
                                                        errors.businessName }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">Business
                                                    Address <span class="text-red-500">*</span></label>
                                                <div class="flex-1">
                                                    <input v-model="formData.businessAddress" type="text"
                                                        @input="clearFieldError('businessAddress')"
                                                        placeholder="Enter business address" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.businessAddress ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.businessAddress" class="mt-1 text-xs text-red-400">
                                                        {{ errors.businessAddress }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">Phone
                                                    Number <span class="text-red-500">*</span></label>
                                                <div class="flex-1">
                                                    <input v-model="formData.phoneNumber" type="text"
                                                        @input="clearFieldError('phoneNumber')"
                                                        placeholder="Enter phone number" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.phoneNumber ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.phoneNumber" class="mt-1 text-xs text-red-400">{{
                                                        errors.phoneNumber }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">Website
                                                    Link <span class="text-red-500">*</span></label>
                                                <div class="flex-1">
                                                    <input v-model="formData.websiteLink" type="text"
                                                        @input="clearFieldError('websiteLink')"
                                                        placeholder="https://example.com" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.websiteLink ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.websiteLink" class="mt-1 text-xs text-red-400">{{
                                                        errors.websiteLink }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-4">
                                                <label
                                                    class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0 pt-2">Keywords
                                                    <span class="text-red-500">*</span></label>
                                                <div class="flex-1">
                                                    <!-- Buttons indicate selection by border color; no chips at top -->
                                                    <div class="grid grid-cols-3 w-full gap-2">
                                                        <div v-for="kw in keywordOptions" :key="kw" :title="kw" :class="[
                                                            'w-full px-4 py-2 bg-[#252539] border-1 rounded-lg text-sm text-white transition-colors truncate text-center',
                                                            formData.keywords.includes(kw) ? 'border-[#2B82F7]' : (errors.keywords ? 'border-red-500' : 'border-[#515151]')
                                                        ]">
                                                            {{ kw }}
                                                        </div>
                                                    </div>
                                                    <p v-if="errors.keywords" class="mt-1 text-xs text-red-400">{{
                                                        errors.keywords }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-4">
                                                <label
                                                    class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0 pt-2.5">Description
                                                    <span class="text-red-500">*</span></label>
                                                <div class="flex-1">
                                                    <textarea v-model="formData.description"
                                                        @input="clearFieldError('description')"
                                                        placeholder="Describe your business (services, value, etc.)"
                                                        rows="4" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm resize-none',
                                                            errors.description ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]"></textarea>
                                                    <p v-if="errors.description" class="mt-1 text-xs text-red-400">{{
                                                        errors.description }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">Business
                                                    Hours <span class="text-red-500">*</span></label>
                                                <div class="flex-1 space-y-2">
                                                    <div v-for="day in days" :key="day"
                                                        class="flex items-center justify-between">
                                                        <span class="text-sm text-[#B0B0B0] w-20 lg:w-24">{{ day
                                                        }}</span>
                                                        <div class="flex items-center gap-2">
                                                            <select :value="formData.businessHours[day].open"
                                                                @change="updateBusinessHours(day, 'open', $event.target.value)"
                                                                :class="[
                                                                    'w-28 h-9 bg-[#252539] border-1 rounded px-3 py-1.5 text-white text-sm focus:outline-none',
                                                                    errors.businessHours?.[day]?.open ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                                ]">
                                                                <option value="">Select</option>
                                                                <option v-for="time in timeOptions" :key="time"
                                                                    :value="time">{{ time }}</option>
                                                            </select>
                                                            <span class="text-[#5A5A6E]">-</span>
                                                            <select :value="formData.businessHours[day].close"
                                                                @change="updateBusinessHours(day, 'close', $event.target.value)"
                                                                :class="[
                                                                    'w-28 h-9 bg-[#252539] border-1 rounded px-3 py-1.5 text-white text-sm focus:outline-none',
                                                                    errors.businessHours?.[day]?.close ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                                ]">
                                                                <option value="">Select</option>
                                                                <option v-for="time in timeOptions" :key="time"
                                                                    :value="time">{{ time }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <p v-if="errors.businessHours && typeof errors.businessHours === 'string'"
                                                        class="mt-1 text-xs text-red-400">
                                                        {{ errors.businessHours }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 2 -->
                                        <div v-if="currentStep === 2" class="space-y-4">
                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">Facebook
                                                    URL</label>
                                                <div class="flex-1">
                                                    <input v-model="formData.facebookUrl" type="text"
                                                        @input="clearFieldError('facebookUrl')"
                                                        placeholder="https://facebook.com/yourbusiness" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.facebookUrl ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.facebookUrl" class="mt-1 text-xs text-red-400">{{
                                                        errors.facebookUrl }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">Twitter
                                                    URL</label>
                                                <div class="flex-1">
                                                    <input v-model="formData.twitterUrl" type="text"
                                                        @input="clearFieldError('twitterUrl')"
                                                        placeholder="https://twitter.com/yourbusiness" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.twitterUrl ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.twitterUrl" class="mt-1 text-xs text-red-400">{{
                                                        errors.twitterUrl }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">Instagram
                                                    URL</label>
                                                <div class="flex-1">
                                                    <input v-model="formData.instagramUrl" type="text"
                                                        @input="clearFieldError('instagramUrl')"
                                                        placeholder="https://instagram.com/yourbusiness" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.instagramUrl ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.instagramUrl" class="mt-1 text-xs text-red-400">{{
                                                        errors.instagramUrl }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">LinkedIn
                                                    URL</label>
                                                <div class="flex-1">
                                                    <input v-model="formData.linkedinUrl" type="text"
                                                        @input="clearFieldError('linkedinUrl')"
                                                        placeholder="https://linkedin.com/company/yourbusiness" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.linkedinUrl ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.linkedinUrl" class="mt-1 text-xs text-red-400">{{
                                                        errors.linkedinUrl }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-4">
                                                <label class="text-[13px] text-[#B0B0B0] w-32 flex-shrink-0">YouTube
                                                    URL</label>
                                                <div class="flex-1">
                                                    <input v-model="formData.youtubeUrl" type="text"
                                                        @input="clearFieldError('youtubeUrl')"
                                                        placeholder="https://youtube.com/c/yourbusiness" :class="[
                                                            'w-full bg-[#252539] border-1 rounded-lg px-4 py-2.5 text-white placeholder:text-[#5A5A6E] focus:outline-none transition-colors text-sm',
                                                            errors.youtubeUrl ? 'border-red-500 focus:border-red-500' : 'border-[#515151] focus:border-[#2B82F7]/50'
                                                        ]" />
                                                    <p v-if="errors.youtubeUrl" class="mt-1 text-xs text-red-400">{{
                                                        errors.youtubeUrl }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 3 -->
                                        <div v-if="currentStep === 3" class="space-y-6">
                                            <!-- Logo -->
                                            <div>
                                                <label class="text-sm font-medium text-white mb-3 block">Logo</label>

                                                <!-- Loading state while checking GBP media -->
                                                <div v-if="loadingLogo"
                                                    class="border-2 border-dashed border-[#3A3A4E] rounded-lg p-6 flex flex-col items-center justify-center text-[#8E8EA1]">
                                                    <svg class="w-6 h-6 animate-spin mb-2" viewBox="0 0 24 24"
                                                        fill="none">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                                            stroke="currentColor" stroke-width="4" />
                                                        <path class="opacity-75" fill="currentColor"
                                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                                    </svg>
                                                    Checking existing logo…
                                                </div>

                                                <!-- Uploader hidden if logoPreview exists (existing or uploaded) -->
                                                <div v-else-if="!logoPreview"
                                                    class="border-2 border-dashed border-[#3A3A4E] rounded-lg p-6 flex flex-col items-center">
                                                    <template v-if="isUploadingLogo">
                                                        <div
                                                            class="w-28 h-28 bg-[#0F1224] rounded-lg flex items-center justify-center">
                                                            <svg class="w-6 h-6 animate-spin text-white"
                                                                viewBox="0 0 24 24" fill="none">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                                    stroke="currentColor" stroke-width="4" />
                                                                <path class="opacity-75" fill="currentColor"
                                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                                            </svg>
                                                        </div>
                                                    </template>
                                                    <template v-else>
                                                        <input type="file" @change="handleLogoUpload" accept="image/*"
                                                            :disabled="isUploadingLogo" class="hidden"
                                                            id="logo-upload" />
                                                        <label for="logo-upload"
                                                            class="cursor-pointer flex flex-col items-center">
                                                            <svg class="w-8 h-8 text-[#5A5A6E] mb-2" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                            <p class="text-sm text-[#8E8EA1]">Drop or upload Logo</p>
                                                            <p class="text-xs text-[#5A5A6E] mt-1">Up to 2MB</p>
                                                        </label>
                                                    </template>
                                                </div>

                                                <!-- Show preview for existing or uploaded logo -->
                                                <div v-else
                                                    class="mt-3 border-2 border-dashed border-[#3A3A4E] rounded-lg p-6 flex items-center justify-center">
                                                    <div class="relative inline-block">

                                                        <img :src="logoPreview" alt="Logo preview"
                                                            class="w-full h-full object-contain  p-1" />

                                                        <!-- Allow remove only for uploaded (not remote existing) logo -->
                                                        <button v-if="formData.logo" @click="removeLogo"
                                                            class="absolute -top-2 -right-2 w-7 h-7 bg-[#1A1A2E] border-1 border-[#515151] rounded-full flex items-center justify-center hover:bg-[#252539] transition-colors">
                                                            <svg class="w-4 h-4 text-white" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Photos -->
                                            <div>
                                                <label class="text-sm font-medium text-white mb-3 block">Photos
                                                    (maximum: 10)</label>

                                                <!-- Uploader (always visible) -->
                                                <div
                                                    class="border-2 border-dashed border-[#3A3A4E] rounded-lg p-6 flex flex-col items-center">
                                                    <input type="file" @change="handlePhotoUpload" accept="image/*"
                                                        multiple class="hidden" id="photos-upload" />
                                                    <label for="photos-upload" class="cursor-pointer flex flex-col items-center">
                                                        <svg class="w-8 h-8 text-[#5A5A6E] mb-2" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M12 4v16m8-8H4" />
                                                        </svg>
                                                        <p class="text-sm text-[#8E8EA1]">Drop or upload Photos</p>
                                                        <p class="text-xs text-[#5A5A6E] mt-1">Up to 2MB</p>
                                                    </label>
                                                </div>

                                                <!-- Newly uploaded previews -->
                                                <div v-if="formData.photos.length > 0" class="mt-3 rounded-lg">
                                                    <div class="grid grid-cols-4 gap-3">
                                                        <div v-for="(photo, index) in formData.photos" :key="index"
                                                            class="relative group overflow-hidden rounded-lg">
                                                            <template v-if="!photo.uploading && photo.preview">
                                                                <img :src="photo.preview" alt="Photo"
                                                                    class="w-full h-32 object-cover" />
                                                            </template>
                                                            <template v-else>
                                                                <div
                                                                    class="w-full h-32 bg-[#0F1224] flex items-center justify-center">
                                                                    <svg class="w-5 h-5 animate-spin text-white"
                                                                        viewBox="0 0 24 24" fill="none">
                                                                        <circle class="opacity-25" cx="12" cy="12"
                                                                            r="10" stroke="currentColor"
                                                                            stroke-width="4" />
                                                                        <path class="opacity-75" fill="currentColor"
                                                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                                                    </svg>
                                                                </div>
                                                            </template>
                                                            <button @click="removePhoto(index)"
                                                                class="absolute -top-2 -right-2 w-7 h-7 bg-[#1A1A2E] border-1 border-[#515151] rounded-full flex items-center justify-center hover:bg-[#252539] transition-colors">
                                                                <svg class="w-4 h-4 text-white" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Existing photos from GBP (excluding profile/logo) -->
                                                <div v-if="loadingLogo" class="text-[#8E8EA1] text-sm mt-3">Loading
                                                    photos…</div>
                                                <div v-if="existingPhotos.length > 0" class="mt-3 rounded-lg">
                                                    <div class="grid grid-cols-4 gap-3 z-10">
                                                        <div v-for="(url, idx) in existingPhotos" :key="idx"
                                                            class="relative group overflow-hidden rounded-lg cursor-pointer"
                                                            :class="{ 'ring-2 ring-[#2B82F7]': isSelectedUrl(url) }"
                                                            @click="toggleSelectExisting(url)">
                                                            <img :src="url" alt="Existing photo"
                                                                class="w-full h-32 object-cover" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /Step 3 -->
                                    </div>
                                </div>
                                <!-- /FORM COLUMN -->
                            </div>
                        </div>

                        <!-- Footer (non-scrollable, full-width background bar) -->
                        <div class="px-8 py-4 bg-[#151529] border-t border-white/10 rounded-b-2xl z-20">
                            <div class="flex items-end justify-end gap-3">
                                <button v-if="currentStep > 1" @click="currentStep--"
                                    class="px-6 py-2.5 rounded-lg bg-[#232334] hover:bg-[#2A2A3E] text-white transition-colors text-sm font-medium">
                                    Back
                                </button>

                                <div class="flex gap-3">
                                    <button v-if="currentStep < 3" @click="onContinue"
                                        class="px-6 py-2.5 rounded-lg bg-[#2B82F7] hover:bg-[#266dcf] text-white transition-colors text-sm font-medium">
                                        Continue
                                    </button>
                                    <button v-if="currentStep === 3" @click="submit"
                                        class="px-6 py-2.5 rounded-lg bg-[#2B82F7] hover:bg-[#266dcf] text-white transition-colors text-sm font-medium">
                                        Create
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </Transition>
        <Notification :show="notifShow" :message="notifMessage" :type="notifType" :duration="3000"
            @close="notifShow = false" />
    </Teleport>
</template>

<script setup>
import { ref, reactive, watch, computed } from 'vue'
import { useAuthStore } from '../../../store/auth'
import { useBusinessStore } from '../../../store/useBusinessStore'
import Notification from '../../common/Notification.vue'

const props = defineProps({
    open: { type: Boolean, default: false }
})

const emit = defineEmits(['update:open', 'submit'])
const currentStep = ref(1)
const authStore = useAuthStore()
const businessStore = useBusinessStore()

const notifShow = ref(false)
const notifMessage = ref('')
const notifType = ref('error')

function notify(message, type = 'error') {
    notifMessage.value = message
    notifType.value = type
    notifShow.value = true
}

// ensure we have stored businesses when this modal is used from other modules
try { businessStore.loadFromCache && businessStore.loadFromCache() } catch (e) { }

const keywordOptions = computed(() => {
    const raw = authStore?.user?.keywords?.local_keywords
    let arr = []
    if (Array.isArray(raw)) arr = raw
    else if (typeof raw === 'string') arr = raw.split(',').map(s => s.trim()).filter(Boolean)
    // dedupe and keep order
    const seen = new Set()
    return arr.filter(k => {
        const key = k.toLowerCase()
        if (seen.has(key)) return false
        seen.add(key)
        return true
    })
})

const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']


const timeOptions = [
    '00:00',
    '12:00 AM', '01:00 AM', '02:00 AM', '03:00 AM', '04:00 AM', '05:00 AM',
    '06:00 AM', '07:00 AM', '08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM',
    '12:00 PM', '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM', '05:00 PM',
    '06:00 PM', '07:00 PM', '08:00 PM', '09:00 PM', '10:00 PM', '11:00 PM'
]

const formData = reactive({
    businessName: '',
    businessAddress: '',
    phoneNumber: '',
    websiteLink: '',
    keywords: [],
    description: '',
    businessHours: {
        Monday: { open: '', close: '' },
        Tuesday: { open: '', close: '' },
        Wednesday: { open: '', close: '' },
        Thursday: { open: '', close: '' },
        Friday: { open: '', close: '' },
        Saturday: { open: '', close: '' },
        Sunday: { open: '', close: '' }
    },
    facebookUrl: '',
    twitterUrl: '',
    instagramUrl: '',
    linkedinUrl: '',
    youtubeUrl: '',
    logo: null,
    photos: []
})

const logoPreview = ref('')
const loadingLogo = ref(false)
const existingLogoUrl = ref('')
const existingPhotos = ref([])
const isUploadingLogo = ref(false)

/* ---------------------- VALIDATION STATE & HELPERS ---------------------- */
const errors = reactive({
    businessName: '',
    businessAddress: '',
    phoneNumber: '',
    websiteLink: '',
    keywords: '',
    description: '',
    businessHours: {}, // or string for general message
    facebookUrl: '',
    twitterUrl: '',
    instagramUrl: '',
    linkedinUrl: '',
    youtubeUrl: ''
})

function clearErrors() {
    Object.keys(errors).forEach(k => {
        if (k === 'businessHours') errors[k] = {}
        else errors[k] = ''
    })
}

function clearFieldError(fieldName) {
    if (fieldName === 'businessHours') {
        errors[fieldName] = {}
    } else {
        errors[fieldName] = ''
    }
}

function clearBusinessHourError(day, type) {
    if (!errors.businessHours || typeof errors.businessHours !== 'object') {
        errors.businessHours = {}
    }
    if (errors.businessHours[day]) {
        errors.businessHours[day][type] = ''
        // If both open and close are clear, remove the day object
        if (!errors.businessHours[day].open && !errors.businessHours[day].close) {
            delete errors.businessHours[day]
        }
    }
}

function setBHError(day, key, msg) {
    if (typeof errors.businessHours !== 'object' || !errors.businessHours) errors.businessHours = {}
    if (!errors.businessHours[day]) errors.businessHours[day] = {}
    errors.businessHours[day][key] = msg
}

function isNonEmpty(v) {
    return typeof v === 'string' && v.trim().length > 0
}

function isValidUrl(v, { requireProtocol = true } = {}) {
    if (!isNonEmpty(v)) return false
    try {
        const u = new URL(v)
        if (requireProtocol && !(u.protocol === 'http:' || u.protocol === 'https:')) return false
        return true
    } catch {
        return false
    }
}

function isValidPhoneNumber(v) {
    if (!isNonEmpty(v)) return false
    // Remove all non-digit characters for validation
    const digits = v.replace(/\D/g, '')
    // Phone number should have at least 10 digits
    return digits.length >= 10
}

function isValidTimeFormat(v) {
    if (!isNonEmpty(v)) return false
    if (v.trim() === '00:00') {
    return true;
    }
    // Validate format like "09:00 AM" or "9:00 pm"-
    const timeRegex = /^(0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM|am|pm)$/
    return timeRegex.test(v.trim())
}

/** Step 1: all business fields required + each day's open/close required + website must be URL */
function validateStep1() {
    let ok = true

    // Business Name validation
    if (!isNonEmpty(formData.businessName)) {
        errors.businessName = 'Business name is required.'
        ok = false
    } else {
        errors.businessName = ''
    }

    // Business Address validation
    if (!isNonEmpty(formData.businessAddress)) {
        errors.businessAddress = 'Business address is required.'
        ok = false
    } else {
        errors.businessAddress = ''
    }

    // Phone Number validation
    if (!isNonEmpty(formData.phoneNumber)) {
        errors.phoneNumber = 'Phone number is required.'
        ok = false
    } else if (!isValidPhoneNumber(formData.phoneNumber)) {
        errors.phoneNumber = 'Enter a valid phone number (minimum 10 digits).'
        ok = false
    } else {
        errors.phoneNumber = ''
    }

    // Website Link validation
    if (!isNonEmpty(formData.websiteLink)) {
        errors.websiteLink = 'Website link is required.'
        ok = false
    } else if (!isValidUrl(formData.websiteLink)) {
        errors.websiteLink = 'Enter a valid URL (http/https).'
        ok = false
    } else {
        errors.websiteLink = ''
    }

    // Keywords validation - at least one keyword must be selected
    if (!formData.keywords || formData.keywords.length === 0) {
        errors.keywords = 'Please select at least one keyword.'
        ok = false
    } else {
        errors.keywords = ''
    }

    // Description validation
    if (!isNonEmpty(formData.description)) {
        errors.description = 'Description is required.'
        ok = false
    } else if (formData.description.trim().length < 20) {
        errors.description = 'Description must be at least 20 characters.'
        ok = false
    } else {
        errors.description = ''
    }

    // Business hours required for each day (both open & close)
    errors.businessHours = {}
    for (const day of days) {
        const open = formData.businessHours?.[day]?.open
        const close = formData.businessHours?.[day]?.close

        if (!isNonEmpty(open)) {
            setBHError(day, 'open', 'Required')
            ok = false
        } else if (!isValidTimeFormat(open)) {
            setBHError(day, 'open', 'Invalid format (e.g., 09:00 AM)')
            ok = false
        }

        if (!isNonEmpty(close)) {
            setBHError(day, 'close', 'Required')
            ok = false
        } else if (!isValidTimeFormat(close)) {
            setBHError(day, 'close', 'Invalid format (e.g., 05:00 PM)')
            ok = false
        }
    }

    return ok
}

/** Check if URL belongs to a specific platform */
function isValidPlatformUrl(url, platform) {
    if (!isValidUrl(url)) return false
    try {
        const hostname = new URL(url).hostname.toLowerCase()
        const patterns = {
            facebook: ['facebook.com', 'fb.com', 'fb.me', 'www.facebook.com', 'www.fb.com'],
            twitter: ['twitter.com', 'x.com', 'www.twitter.com', 'www.x.com'],
            instagram: ['instagram.com', 'www.instagram.com', 'instagr.am'],
            linkedin: ['linkedin.com', 'www.linkedin.com', 'lnkd.in'],
            youtube: ['youtube.com', 'www.youtube.com', 'youtu.be', 'm.youtube.com']
        }
        const allowed = patterns[platform] || []
        return allowed.some(domain => hostname === domain || hostname.endsWith('.' + domain))
    } catch {
        return false
    }
}

/** Step 2: URL fields are OPTIONAL but must be valid platform URLs if provided */
function validateStep2() {
    let ok = true
    const urlFields = [
        { key: 'facebookUrl', label: 'Facebook', platform: 'facebook' },
        { key: 'twitterUrl', label: 'Twitter', platform: 'twitter' },
        { key: 'instagramUrl', label: 'Instagram', platform: 'instagram' },
        { key: 'linkedinUrl', label: 'LinkedIn', platform: 'linkedin' },
        { key: 'youtubeUrl', label: 'YouTube', platform: 'youtube' }
    ]

    urlFields.forEach(({ key, label, platform }) => {
        const v = formData[key]

        // Skip validation if empty (optional)
        if (!isNonEmpty(v)) {
            errors[key] = ''
            return
        }

        if (!isValidUrl(v)) {
            errors[key] = 'Enter a valid URL (http/https).'
            ok = false
        } else if (!isValidPlatformUrl(v, platform)) {
            errors[key] = `Please enter a valid ${label} URL.`
            ok = false
        } else {
            errors[key] = ''
        }
    })

    return ok
}

function onContinue() {
    clearErrors()
    if (currentStep.value === 1) {
        if (!validateStep1()) return
    } else if (currentStep.value === 2) {
        if (!validateStep2()) return
    }
    currentStep.value++
}
/* -------------------- END VALIDATION -------------------- */

function formatTime(t) {
    // Default for empty/{} -> empty string so user must select
    if (!t || (Object.keys(t).length === 0 && t.constructor === Object)) return ''
    let h = Number(t.hours ?? 0)
    let m = Number(t.minutes ?? 0)

    // Special case: Google returns closeTime.hours = 24 for full-day; display as 12:00 PM
    if (h === 24) return '12:00 PM'

    const isPM = h >= 12
    const displayH = h % 12 === 0 ? 12 : h % 12
    const mm = m.toString().padStart(2, '0')
    const ampm = isPM ? 'PM' : 'AM'
    return `${displayH.toString().padStart(2, '0')}:${mm} ${ampm}`
}

function formatAddress(addr) {
    if (!addr) return ''
    const { addressLines, address_lines, locality, administrativeArea, administrative_area, postalCode, postal_code, regionCode, region_code } = addr
    const parts = []
    const lines = addressLines || address_lines
    if (Array.isArray(lines)) parts.push(...lines)
    if (locality) parts.push(locality)
    if (administrativeArea || administrative_area) parts.push(administrativeArea || administrative_area)
    if (postalCode || postal_code) parts.push(postalCode || postal_code)
    if (regionCode || region_code) parts.push(regionCode || region_code)
    return parts.filter(Boolean).join(', ')
}


function toBackendHours(hoursObj) {
    // Convert { Monday: {open, close}, ... } -> { monday: "OPEN - CLOSE", ... }
    const map = {
        Monday: 'monday', Tuesday: 'tuesday', Wednesday: 'wednesday',
        Thursday: 'thursday', Friday: 'friday', Saturday: 'saturday', Sunday: 'sunday'
    }
    const out = {}
    Object.entries(map).forEach(([from, to]) => {
        const h = hoursObj[from] || { open: '', close: '' }
        const open = String(h.open || '').trim()
        const close = String(h.close || '').trim()
        out[to] = open && close ? `${open} - ${close}` : ''
    })
    return out
}

function prefillFromStore() {
    const biz = businessStore.currentBusiness || businessStore.businesses?.[0]
    if (!biz) return
    const src = biz.originalData || biz
    formData.businessName = src.title || authStore?.user?.business_name || ''
    formData.businessAddress = formatAddress(src.storefrontAddress || src.storefront_address) || (authStore?.user?.business_address || '')
    formData.phoneNumber = src.phoneNumbers?.primaryPhone || src.phone_numbers?.primary_phone || authStore?.user?.phone || ''
    formData.websiteLink = src.websiteUri || src.website_uri || authStore?.user?.project_url || ''
    formData.description = src.profile?.description || ''

    // Hours mapping (API uses SUNDAY..SATURDAY)
    const toMap = src.regularHours?.periods || src.regular_hours?.periods || []
    const byDay = {}
    toMap.forEach(p => { if (p && p.openDay) byDay[p.openDay] = p })
    const map = {
        Monday: 'MONDAY',
        Tuesday: 'TUESDAY',
        Wednesday: 'WEDNESDAY',
        Thursday: 'THURSDAY',
        Friday: 'FRIDAY',
        Saturday: 'SATURDAY',
        Sunday: 'SUNDAY'
    }
    Object.entries(map).forEach(([label, key]) => {
        const p = byDay[key]
        if (p) {
            const open = formatTime(p.openTime)
            const close = formatTime(p.closeTime)
            formData.businessHours[label] = { open, close }
        }
    })
}

watch(() => props.open, async (v) => {
    if (v) {
        currentStep.value = 1
        clearErrors()
        try { businessStore.loadFromCache && businessStore.loadFromCache() } catch (e) { }
        prefillFromStore()
        formData.keywords = [...keywordOptions.value]
    } else {
        // Clear selected photos when modal closes (hide photos)
        formData.photos = []
    }
})

function close() { emit('update:open', false) }
function toggleKeyword(k) {
    const i = formData.keywords.indexOf(k)
    if (i === -1) formData.keywords.push(k)
    else formData.keywords.splice(i, 1)
    // Clear error when user selects/deselects a keyword
    clearFieldError('keywords')
}

function updateBusinessHours(day, type, val) {
    formData.businessHours[day][type] = val
    // Clear error when user types
    clearBusinessHourError(day, type)
}

async function uploadToMyAio(file) {
    const fd = new FormData()
    fd.append('image', file)
    const headers = { Accept: 'application/json' }
    const t = authStore?.token
    if (t) headers['Authorization'] = `Bearer ${t}`
    const res = await fetch('https://app.myaio.com/api/upload-image', { method: 'POST', headers, body: fd })
    if (!res.ok) throw new Error(`Upload failed HTTP ${res.status}`)
    const data = await res.json().catch(() => ({}))
    return (
        data?.image_url ||
        data?.url ||
        data?.data?.url ||
        data?.path ||
        data?.location ||
        null
    )
}

async function handleLogoUpload(e) {
    const file = e.target.files[0]
    if (file && file.size <= 2 * 1024 * 1024) {
        formData.logo = file
        isUploadingLogo.value = true
        try {
            const uploadedUrl = await uploadToMyAio(file)
            if (uploadedUrl) {
                logoPreview.value = uploadedUrl
            } else {
                const r = new FileReader()
                r.onload = (ev) => (logoPreview.value = ev.target.result)
                r.readAsDataURL(file)
            }
        } catch (err) {
            const r = new FileReader()
            r.onload = (ev) => (logoPreview.value = ev.target.result)
            r.readAsDataURL(file)
        } finally {
            isUploadingLogo.value = false
        }
    } else if (file) { notify('Logo file size must be less than 2MB.', 'error') }
}
function removeLogo() { formData.logo = null; logoPreview.value = '' }

function getActiveBusiness() {
    const biz = businessStore.currentBusiness || businessStore.businesses?.[0]
    if (!biz) return null
    return biz.originalData || biz
}

function extractIds(src) {
    if (!src) return {}
    let accountId = src._gbpAccountId || src._gbpAccount?.name || ''
    // ensure format accounts/123
    accountId = String(accountId || '').replace(/\\\//g, '/').replace(/^\/*/, '')
    if (!/^accounts\//.test(accountId) && accountId) accountId = `accounts/${accountId}`

    let locationName = src.name || ''
    locationName = String(locationName || '').replace(/\\\//g, '/')
    // supports 'locations/ID' or 'accounts/.../locations/ID'
    let locationId = ''
    const m = locationName.match(/locations\/(\d+)/)
    if (m) locationId = m[1]
    return { accountId, locationId }
}

async function checkExistingLogo() {
    try {
        const token = localStorage.getItem('gbp_access_token')
        if (!token) return
        const src = getActiveBusiness()
        const { accountId, locationId } = extractIds(src)
        if (!accountId || !locationId) return
        loadingLogo.value = true

        const url = `https://mybusiness.googleapis.com/v4/${accountId}/locations/${locationId}/media`
        const res = await fetch(url, { headers: { Authorization: `Bearer ${token}` } })
        if (!res.ok) throw new Error(`HTTP ${res.status}`)
        const data = await res.json()

        // Handle both list and single-object responses
        if (data && (data.sourceUrl || data.googleUrl || data.thumbnailUrl)) {
            // single object response (e.g., profile)
            const urlCandidate = data.sourceUrl || data.googleUrl || data.thumbnailUrl
            if (data?.locationAssociation?.category === 'PROFILE') {
                if (urlCandidate) { existingLogoUrl.value = urlCandidate; logoPreview.value = urlCandidate }
            } else if (urlCandidate) {
                existingPhotos.value = [urlCandidate]
            }
        } else {
            const items = data.mediaItems || data.media || []
            const isProfile = (it) => it?.locationAssociation?.category === 'PROFILE'
            const isLogo = (it) => it?.category === 'LOGO' || /logo/i.test(it?.category || '')
            const preferred = items.find(isProfile) || items.find(isLogo)
            const logoUrl = preferred?.sourceUrl || preferred?.googleUrl || preferred?.thumbnailUrl
            if (logoUrl) { existingLogoUrl.value = logoUrl; logoPreview.value = logoUrl }
            // collect remaining image URLs excluding the profile/logo
            const rest = items.filter(it => it !== preferred)
                .map(it => it?.sourceUrl || it?.googleUrl || it?.thumbnailUrl)
                .filter(Boolean)
            // dedupe
            existingPhotos.value = Array.from(new Set(rest))
        }
    } catch (e) {
        // silent fail
    } finally {
        loadingLogo.value = false
    }
}
async function handlePhotoUpload(e) {
    const files = Array.from(e.target.files)
    const remaining = 10 - formData.photos.length
    if (files.length > remaining) {
        notify('You can select up to 10 photos maximum.', 'error')
    }
    for (const file of files.slice(0, remaining)) {
        if (file.size > 2 * 1024 * 1024) {
            notify(`Photo "${file.name}" exceeds 2MB limit.`, 'error')
            continue
        }
        const placeholder = { file, preview: '', url: '', uploading: true }
        formData.photos.push(placeholder)
        const idx = formData.photos.length - 1
        try {
            const uploadedUrl = await uploadToMyAio(file)
            if (uploadedUrl) {
                formData.photos.splice(idx, 1, { ...placeholder, preview: uploadedUrl, url: uploadedUrl, uploading: false })
            } else {
                const r = new FileReader()
                await new Promise((resolve) => {
                    r.onload = (ev) => { formData.photos.splice(idx, 1, { ...placeholder, preview: ev.target.result, uploading: false }); resolve() }
                    r.readAsDataURL(file)
                })
            }
        } catch (err) {
            const r = new FileReader()
            await new Promise((resolve) => {
                r.onload = (ev) => { formData.photos.splice(idx, 1, { ...placeholder, preview: ev.target.result, uploading: false }); resolve() }
                r.readAsDataURL(file)
            })
        }
    }
}
function removePhoto(i) { formData.photos.splice(i, 1) }
function isSelectedUrl(url) { return formData.photos.some(p => (p.url || p.preview) === url) }
function toggleSelectExisting(url) {
    const idx = formData.photos.findIndex(p => (p.url || p.preview) === url)
    if (idx !== -1) {
        formData.photos.splice(idx, 1)
    } else if (formData.photos.length < 10) {
        formData.photos.push({ file: null, preview: url, url })
    } else {
        notify('You can select up to 10 photos maximum.', 'error')
    }
}

function submit() {
    // Final validation before submit
    clearErrors()
    const ok1 = validateStep1()
    const ok2 = validateStep2()
    if (!ok1 || !ok2) {
        // jump to the first invalid step
        currentStep.value = !ok1 ? 1 : 2
        return
    }

    const uploaded = (formData.photos || [])
        .filter(p => !p.uploading && (p.url || p.preview))
        .map(p => p.url || p.preview)
    const seen = new Set()
    const photo_urls = []
    for (const u of uploaded) if (!seen.has(u)) { seen.add(u); photo_urls.push(u) }

    const payload = {
        business_details: {
            business_name: formData.businessName || '',
            business_address: formData.businessAddress || '',
            phone_number: formData.phoneNumber || '',
            website_link: formData.websiteLink || '',
            keywords: [...formData.keywords],
            description: formData.description || '',
            business_hours: toBackendHours(formData.businessHours),
        },
        social_links: [
            { platform: 'facebook', url: formData.facebookUrl },
            { platform: 'twitter', url: formData.twitterUrl },
            { platform: 'linkedin', url: formData.linkedinUrl },
            { platform: 'instagram', url: formData.instagramUrl },
            { platform: 'youtube', url: formData.youtubeUrl },
        ].filter(s => !!s.url && String(s.url).trim().length > 0),
        media: {
            logo_url: (typeof logoPreview.value === 'string' && logoPreview.value.length > 0)
                ? logoPreview.value
                : (existingLogoUrl.value || null),
            photo_urls,
        },
    }

    console.log('Citation payload:', payload)
    emit('submit', payload)
    close()
}

async function fetchGbpAccessToken() {
    const userId = authStore.user?.id
    const appToken = authStore.token
    if (!userId || !appToken) return null

    try {
        const res = await fetch(`/api/gbp/get-access/${userId}`, {
            method: 'GET',
            headers: {
                Authorization: `Bearer ${appToken}`,
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
        })
        if (!res.ok) throw new Error(await res.text())
        const data = await res.json()
        const accessToken = data?.access_token || ''
        if (accessToken) {
            localStorage.setItem('gbp_access_token', accessToken)
        }
        return accessToken
    } catch (e) {
        console.error('Failed to fetch GBP access token:', e)
        return null
    }
}

// When navigating to Step 3, check for existing logo via GBP API
watch(currentStep, async (val) => {
    if (val === 3) {
        try { businessStore.loadFromCache && businessStore.loadFromCache() } catch (e) { }
        await fetchGbpAccessToken()
        await checkExistingLogo()
    }
})
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-active .relative,
.modal-leave-active .relative {
    transition: transform 0.3s ease;
}

.modal-enter-from .relative {
    transform: scale(0.95);
}

.modal-leave-to .relative {
    transform: scale(0.95);
}
</style>