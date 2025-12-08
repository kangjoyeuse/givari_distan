<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import RichTextEditor from '@/Components/RichTextEditor.vue'
import { Head, useForm, Link, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  post: Object,
  categories: Array,
  tags: Array,
})

const form = useForm({
  title: props.post.title,
  slug: props.post.slug,
  excerpt: props.post.excerpt || '',
  content: props.post.content || '',
  type: props.post.type,
  status: props.post.status,
  published_at: props.post.published_at || '',
  category_id: props.post.category_id,
  featured_image: null,
  remove_image: false,
  tags: props.post.tags || [],
  seo_title: props.post.seo_title || '',
  seo_description: props.post.seo_description || '',
  seo_keywords: props.post.seo_keywords || '',
  _method: 'PUT',
})

const previewImage = ref(null)
const showSeoSection = ref(false)
const existingImage = computed(() => props.post.featured_image ? `/storage/${props.post.featured_image}` : null)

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

const deletePost = () => {
  if (confirm('Apakah Anda yakin ingin menghapus post ini?')) {
    router.delete(route('admin.posts.destroy', props.post.id))
  }
}

const submit = () => {
  form.post(route('admin.posts.update', props.post.id), {
    preserveScroll: true,
    forceFormData: true,
  })
}
</script>

<template>
  <Head title="Edit Berita & Artikel" />
  
  <AdminLayout>
    <div class="p-4 md:p-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Edit Berita & Artikel</h1>
          <p class="text-gray-600 mt-1">Update konten berita atau artikel</p>
        </div>
        <div class="flex gap-2">
          <button 
            @click="deletePost"
            type="button"
            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Hapus
          </button>
          <Link :href="route('admin.posts.index')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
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
                placeholder="Masukkan judul berita/artikel"
                required
              />
              <div v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</div>
            </div>

            <!-- Slug -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Slug URL
              </label>
              <input 
                v-model="form.slug"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="url-friendly-slug"
              />
              <div v-if="form.errors.slug" class="text-red-500 text-sm mt-1">{{ form.errors.slug }}</div>
            </div>

            <!-- Excerpt -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Ringkasan/Excerpt
              </label>
              <textarea 
                v-model="form.excerpt"
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Ringkasan singkat artikel (ditampilkan di preview)"
              ></textarea>
              <div v-if="form.errors.excerpt" class="text-red-500 text-sm mt-1">{{ form.errors.excerpt }}</div>
            </div>
          </div>

          <!-- Content Editor Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Konten Artikel</h3>
            <RichTextEditor 
              v-model="form.content"
              placeholder="Tulis konten artikel di sini..."
            />
            <div v-if="form.errors.content" class="text-red-500 text-sm mt-2">{{ form.errors.content }}</div>
          </div>

          <!-- SEO Section -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <button 
              type="button"
              @click="showSeoSection = !showSeoSection"
              class="w-full px-6 py-4 flex items-center justify-between text-left hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center">
                <svg class="w-5 h-5 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900">SEO Settings</h3>
              </div>
              <svg 
                class="w-5 h-5 text-gray-400 transition-transform"
                :class="{ 'rotate-180': showSeoSection }"
                fill="none" stroke="currentColor" viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            
            <div v-show="showSeoSection" class="px-6 pb-6 space-y-4 border-t border-gray-200 pt-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  SEO Title <span class="text-gray-400 text-xs">(Max 60 karakter)</span>
                </label>
                <input 
                  v-model="form.seo_title"
                  type="text"
                  maxlength="60"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  placeholder="Judul untuk mesin pencari"
                />
                <p class="text-xs text-gray-500 mt-1">{{ form.seo_title?.length || 0 }}/60 karakter</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Meta Description <span class="text-gray-400 text-xs">(Max 160 karakter)</span>
                </label>
                <textarea 
                  v-model="form.seo_description"
                  rows="3"
                  maxlength="160"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  placeholder="Deskripsi untuk mesin pencari"
                ></textarea>
                <p class="text-xs text-gray-500 mt-1">{{ form.seo_description?.length || 0 }}/160 karakter</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Keywords <span class="text-gray-400 text-xs">(Pisahkan dengan koma)</span>
                </label>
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
                <option value="archived">Archived</option>
              </select>
            </div>

            <!-- Type -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
              <select 
                v-model="form.type"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              >
                <option value="berita">Berita</option>
                <option value="artikel">Artikel</option>
                <option value="pengumuman">Pengumuman</option>
              </select>
            </div>

            <!-- Published Date -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Tanggal Publikasi
              </label>
              <input 
                v-model="form.published_at"
                type="datetime-local"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
            </div>

            <!-- Submit Buttons -->
            <div class="flex flex-col gap-2 pt-4 border-t border-gray-200">
              <button 
                type="submit"
                :disabled="form.processing"
                class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="!form.processing">Update Post</span>
                <span v-else>Menyimpan...</span>
              </button>
            </div>
          </div>

          <!-- Category Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori</h3>
            <select 
              v-model="form.category_id"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option :value="null">-- Pilih Kategori --</option>
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
            <div v-if="form.errors.category_id" class="text-red-500 text-sm mt-1">{{ form.errors.category_id }}</div>
          </div>

          <!-- Tags Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
            <div class="space-y-2 max-h-64 overflow-y-auto">
              <label v-for="tag in tags" :key="tag.id" class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                <input 
                  type="checkbox"
                  :value="tag.id"
                  v-model="form.tags"
                  class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
                />
                <span class="ml-2 text-sm text-gray-700">{{ tag.name }}</span>
              </label>
            </div>
            <div v-if="form.errors.tags" class="text-red-500 text-sm mt-2">{{ form.errors.tags }}</div>
          </div>

          <!-- Featured Image Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Featured Image</h3>
            
            <!-- Current/Preview Image -->
            <div v-if="previewImage || (existingImage && !form.remove_image)" class="mb-4">
              <div class="relative">
                <img 
                  :src="previewImage || existingImage" 
                  class="w-full h-48 object-cover rounded-lg" 
                  alt="Preview" 
                />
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
