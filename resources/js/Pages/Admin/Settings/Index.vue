<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
  settings: Object,
})

const activeTab = ref('general')

const form = useForm({
  site_name: props.settings.site_name,
  site_tagline: props.settings.site_tagline,
  site_description: props.settings.site_description,
  contact_email: props.settings.contact_email,
  contact_phone: props.settings.contact_phone,
  contact_address: props.settings.contact_address,
  social_facebook: props.settings.social_facebook,
  social_twitter: props.settings.social_twitter,
  social_instagram: props.settings.social_instagram,
  social_youtube: props.settings.social_youtube,
  meta_keywords: props.settings.meta_keywords,
  meta_description: props.settings.meta_description,
  logo: null,
  favicon: null,
  _method: 'PUT',
})

const logoPreview = ref(props.settings.logo ? `/storage/${props.settings.logo}` : null)
const faviconPreview = ref(props.settings.favicon ? `/storage/${props.settings.favicon}` : null)

const handleLogoChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.logo = file
    logoPreview.value = URL.createObjectURL(file)
  }
}

const handleFaviconChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.favicon = file
    faviconPreview.value = URL.createObjectURL(file)
  }
}

const submit = () => {
  form.post(route('admin.settings.update'), {
    preserveScroll: true,
    forceFormData: true,
  })
}

const tabs = [
  { key: 'general', label: 'Umum', icon: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z' },
  { key: 'contact', label: 'Kontak', icon: 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' },
  { key: 'social', label: 'Sosial Media', icon: 'M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z' },
  { key: 'seo', label: 'SEO', icon: 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z' },
]
</script>

<template>
  <Head title="Pengaturan Situs" />
  
  <AdminLayout>
    <div class="p-4 md:p-6">
      <!-- Header -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Pengaturan Situs</h1>
        <p class="text-gray-600 mt-1">Kelola konfigurasi website dan informasi kontak</p>
      </div>

      <div v-if="$page.props.flash?.success" class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
        {{ $page.props.flash.success }}
      </div>

      <!-- Tabs -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="border-b border-gray-200">
          <div class="flex space-x-1 p-2">
            <button
              v-for="tab in tabs"
              :key="tab.key"
              @click="activeTab = tab.key"
              :class="[
                'flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                activeTab === tab.key
                  ? 'bg-green-50 text-green-700'
                  : 'text-gray-600 hover:bg-gray-50'
              ]"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="tab.icon"/>
              </svg>
              {{ tab.label }}
            </button>
          </div>
        </div>

        <form @submit.prevent="submit" class="p-6">
          <!-- General Tab -->
          <div v-show="activeTab === 'general'" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Situs</label>
                <input 
                  v-model="form.site_name"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  required
                />
                <p v-if="form.errors.site_name" class="text-red-600 text-sm mt-1">{{ form.errors.site_name }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tagline</label>
                <input 
                  v-model="form.site_tagline"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                />
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Situs</label>
              <textarea 
                v-model="form.site_description"
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              ></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                <input 
                  @change="handleLogoChange"
                  type="file"
                  accept="image/*"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                />
                <div v-if="logoPreview" class="mt-3">
                  <img :src="logoPreview" alt="Logo Preview" class="h-16 object-contain">
                </div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Favicon</label>
                <input 
                  @change="handleFaviconChange"
                  type="file"
                  accept="image/*"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                />
                <div v-if="faviconPreview" class="mt-3">
                  <img :src="faviconPreview" alt="Favicon Preview" class="h-8 w-8 object-contain">
                </div>
              </div>
            </div>
          </div>

          <!-- Contact Tab -->
          <div v-show="activeTab === 'contact'" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input 
                  v-model="form.contact_email"
                  type="email"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                <input 
                  v-model="form.contact_phone"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                />
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
              <textarea 
                v-model="form.contact_address"
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              ></textarea>
            </div>
          </div>

          <!-- Social Tab -->
          <div v-show="activeTab === 'social'" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
              <input 
                v-model="form.social_facebook"
                type="url"
                placeholder="https://facebook.com/..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Twitter</label>
              <input 
                v-model="form.social_twitter"
                type="url"
                placeholder="https://twitter.com/..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
              <input 
                v-model="form.social_instagram"
                type="url"
                placeholder="https://instagram.com/..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">YouTube</label>
              <input 
                v-model="form.social_youtube"
                type="url"
                placeholder="https://youtube.com/..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
            </div>
          </div>

          <!-- SEO Tab -->
          <div v-show="activeTab === 'seo'" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords</label>
              <input 
                v-model="form.meta_keywords"
                type="text"
                placeholder="pertanian, garut, dinas"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
              <p class="text-xs text-gray-500 mt-1">Pisahkan dengan koma</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
              <textarea 
                v-model="form.meta_description"
                rows="3"
                maxlength="160"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Deskripsi singkat untuk search engine (max 160 karakter)"
              ></textarea>
              <p class="text-xs text-gray-500 mt-1">{{ (form.meta_description || '').length }}/160 karakter</p>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="flex justify-end pt-6 border-t border-gray-200 mt-6">
            <button 
              type="submit"
              :disabled="form.processing"
              class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50"
            >
              <span v-if="!form.processing">Simpan Pengaturan</span>
              <span v-else>Menyimpan...</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
