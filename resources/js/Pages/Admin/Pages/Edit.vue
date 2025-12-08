<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import RichTextEditor from '@/Components/RichTextEditor.vue'
import { Head, useForm, Link, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  page: Object,
})

const form = useForm({
  title: props.page.title,
  slug: props.page.slug,
  excerpt: props.page.excerpt || '',
  content: props.page.content || '',
  template: props.page.template || 'default',
  status: props.page.status,
  order: props.page.order || 0,
  featured_image: null,
  remove_image: false,
  seo_title: props.page.seo_title || '',
  seo_description: props.page.seo_description || '',
  seo_keywords: props.page.seo_keywords || '',
  _method: 'PUT',
})

const previewImage = ref(null)
const showSeoSection = ref(false)
const existingImage = computed(() => props.page.featured_image ? `/storage/${props.page.featured_image}` : null)

const handleImageChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.featured_image = file
    form.remove_image = false
    previewImage.value = URL.createObjectURL(file)
  }
}

const removeImage = () => {
  form.featured_image = null
  form.remove_image = true
  previewImage.value = null
}

const deletePage = () => {
  if (confirm('Apakah Anda yakin ingin menghapus halaman ini?')) {
    router.delete(route('admin.pages.destroy', props.page.id))
  }
}

const submit = () => {
  form.post(route('admin.pages.update', props.page.id), {
    preserveScroll: true,
    forceFormData: true,
  })
}
</script>

<template>
  <Head title="Edit Halaman" />
  
  <AdminLayout>
    <div class="p-4 md:p-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Edit Halaman</h1>
          <p class="text-gray-600 mt-1">Ubah halaman statis</p>
        </div>
        <div class="flex items-center gap-2">
          <button 
            type="button"
            @click="deletePage"
            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Hapus
          </button>
          <Link :href="route('admin.pages.index')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
          </Link>
        </div>
      </div>

      <form @submit.prevent="submit" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Basic Info Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h3>
            
            <!-- Title -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Judul <span class="text-red-500">*</span>
              </label>
              <input 
                v-model="form.title"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Masukkan judul halaman"
                required
              />
              <div v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</div>
            </div>

            <!-- Slug -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Slug URL <span class="text-gray-400 text-xs">(Opsional, akan di-generate otomatis)</span>
              </label>
              <input 
                v-model="form.slug"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="contoh-halaman"
              />
              <div v-if="form.errors.slug" class="text-red-500 text-sm mt-1">{{ form.errors.slug }}</div>
            </div>

            <!-- Excerpt -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Excerpt</label>
              <textarea 
                v-model="form.excerpt"
                rows="2"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Ringkasan singkat halaman"
              ></textarea>
              <div v-if="form.errors.excerpt" class="text-red-500 text-sm mt-1">{{ form.errors.excerpt }}</div>
            </div>
          </div>

          <!-- Content Editor Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Konten Halaman</h3>
            <RichTextEditor v-model="form.content" />
            <div v-if="form.errors.content" class="text-red-500 text-sm mt-2">{{ form.errors.content }}</div>
          </div>

          <!-- SEO Section -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-semibold text-gray-900">SEO Settings</h3>
              <button 
                type="button"
                @click="showSeoSection = !showSeoSection"
                class="text-sm text-green-600 hover:text-green-700"
              >
                {{ showSeoSection ? 'Sembunyikan' : 'Tampilkan' }}
              </button>
            </div>
            
            <div v-if="showSeoSection" class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  SEO Title <span class="text-gray-400 text-xs">(Maks 60 karakter)</span>
                </label>
                <input 
                  v-model="form.seo_title"
                  type="text"
                  maxlength="60"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  placeholder="Judul untuk search engine"
                />
                <div class="text-xs text-gray-500 mt-1">{{ form.seo_title?.length || 0 }}/60</div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  SEO Description <span class="text-gray-400 text-xs">(Maks 160 karakter)</span>
                </label>
                <textarea 
                  v-model="form.seo_description"
                  rows="2"
                  maxlength="160"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  placeholder="Deskripsi untuk search engine"
                ></textarea>
                <div class="text-xs text-gray-500 mt-1">{{ form.seo_description?.length || 0 }}/160</div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Keywords</label>
                <input 
                  v-model="form.seo_keywords"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  placeholder="keyword1, keyword2, keyword3"
                />
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Publish Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Publikasi</h3>
            
            <!-- Status -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
              <select 
                v-model="form.status"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              >
                <option value="draft">Draft</option>
                <option value="published">Published</option>
              </select>
            </div>

            <!-- Template -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Template</label>
              <select 
                v-model="form.template"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              >
                <option value="default">Default</option>
                <option value="wide">Lebar</option>
                <option value="custom">Custom</option>
              </select>
            </div>

            <!-- Order -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
              <input 
                v-model.number="form.order"
                type="number"
                min="0"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="0"
              />
              <p class="text-xs text-gray-500 mt-1">Urutan tampilan halaman (0 = paling atas)</p>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-gray-200">
              <button 
                type="submit"
                :disabled="form.processing"
                class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="!form.processing">Update Halaman</span>
                <span v-else>Menyimpan...</span>
              </button>
            </div>
          </div>

          <!-- Featured Image Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Featured Image</h3>
            
            <!-- Preview -->
            <div v-if="previewImage || (existingImage && !form.remove_image)" class="mb-4">
              <div class="relative">
                <img :src="previewImage || existingImage" class="w-full h-48 object-cover rounded-lg" alt="Preview" />
                <button 
                  type="button"
                  @click="removeImage"
                  class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Upload -->
            <div v-else class="border-2 border-dashed border-gray-300 rounded-lg p-4">
              <label class="flex flex-col items-center cursor-pointer">
                <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-sm text-gray-600 text-center">
                  Klik untuk upload gambar<br/>
                  <span class="text-xs text-gray-400">PNG, JPG, JPEG (Max 2MB)</span>
                </span>
                <input 
                  type="file"
                  accept="image/*"
                  @change="handleImageChange"
                  class="hidden"
                />
              </label>
            </div>
            <div v-if="form.errors.featured_image" class="text-red-500 text-sm mt-2">{{ form.errors.featured_image }}</div>
          </div>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>
