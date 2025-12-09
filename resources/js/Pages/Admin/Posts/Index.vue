<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link, router, Head } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

const props = defineProps({ 
  posts: Object,
  categories: Array,
  filters: Object,
})

const search = ref(props.filters.search || '')
const category = ref(props.filters.category || '')
const status = ref(props.filters.status || '')
const type = ref(props.filters.type || '')
const showPreview = ref(false)
const previewPost = ref(null)

// Debounced search
let searchTimeout = null
watch([search, category, status, type], () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    router.get(route('admin.posts.index'), {
      search: search.value,
      category: category.value,
      status: status.value,
      type: type.value,
    }, {
      preserveState: true,
      preserveScroll: true,
    })
  }, 300)
})

const clearFilters = () => {
  search.value = ''
  category.value = ''
  status.value = ''
  type.value = ''
}

const destroyRow = (id) => { 
  if (confirm('Apakah Anda yakin ingin menghapus post ini?')) {
    router.delete(route('admin.posts.destroy', id))
  }
}

const openPreview = (post) => {
  previewPost.value = post
  showPreview.value = true
}

const closePreview = () => {
  showPreview.value = false
  previewPost.value = null
}

const getStatusBadge = (status) => {
  const statusMap = {
    'published': { class: 'bg-green-600', text: 'Publish' },
    'draft': { class: 'bg-yellow-600', text: 'Draft' },
    'archived': { class: 'bg-gray-600', text: 'Arsip' }
  }
  return statusMap[status] || { class: 'bg-gray-600', text: status }
}

const getTypeBadge = (type) => {
  const typeMap = {
    'berita': { class: 'bg-blue-600', text: 'Berita' },
    'artikel': { class: 'bg-purple-600', text: 'Artikel' },
    'pengumuman': { class: 'bg-orange-600', text: 'Pengumuman' }
  }
  return typeMap[type] || { class: 'bg-gray-600', text: type }
}
</script>

<template>
  <Head title="Manajemen Berita & Artikel" />
  
  <AdminLayout>
    <div class="p-4 md:p-6 space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Berita & Artikel</h1>
          <p class="text-gray-600 mt-1">Kelola semua berita dan artikel</p>
        </div>
        <Link 
          :href="route('admin.posts.create')" 
          class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Buat Berita Baru
        </Link>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <!-- Search -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
            <div class="relative">
              <input 
                v-model="search"
                type="text"
                placeholder="Cari judul atau excerpt..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
              <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </div>
          </div>

          <!-- Category Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
            <select 
              v-model="category"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="">Semua Kategori</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                {{ cat.name }}
              </option>
            </select>
          </div>

          <!-- Status Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select 
              v-model="status"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="">Semua Status</option>
              <option value="published">Terbit</option>
              <option value="draft">Draft</option>
            </select>
          </div>
        </div>

        <!-- Clear Filters Button -->
        <div v-if="search || category || status || type" class="mt-4 flex justify-end">
          <button 
            @click="clearFilters"
            class="text-sm text-gray-600 hover:text-gray-900 underline"
          >
            Reset Filter
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div v-if="posts.data.length > 0" class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Post</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori & Tags</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="post in posts.data" :key="post.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-3">
                    <div v-if="post.featured_image" class="flex-shrink-0 h-12 w-12">
                      <img 
                        :src="`/storage/${post.featured_image}`" 
                        class="h-12 w-12 rounded object-cover"
                        :alt="post.title"
                      />
                    </div>
                    <div v-else class="flex-shrink-0 h-12 w-12 bg-gray-200 rounded flex items-center justify-center">
                      <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                      </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="text-sm font-medium text-gray-900 truncate">{{ post.title }}</p>
                      <p class="text-xs text-gray-500 truncate">{{ post.excerpt || 'Tidak ada excerpt' }}</p>
                      <div class="mt-1">
                        <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded" :class="getTypeBadge(post.type).class + ' text-white'">
                          {{ getTypeBadge(post.type).text }}
                        </span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="space-y-1">
                    <div v-if="post.category">
                      <span class="inline-flex px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded">
                        {{ post.category.name }}
                      </span>
                    </div>
                    <div v-if="post.tags && post.tags.length > 0" class="flex flex-wrap gap-1">
                      <span 
                        v-for="tag in post.tags.slice(0, 3)" 
                        :key="tag.id"
                        class="inline-flex px-2 py-0.5 text-xs bg-gray-100 text-gray-700 rounded"
                      >
                        {{ tag.name }}
                      </span>
                      <span v-if="post.tags.length > 3" class="inline-flex px-2 py-0.5 text-xs bg-gray-100 text-gray-500 rounded">
                        +{{ post.tags.length - 3 }}
                      </span>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span 
                    class="inline-flex px-3 py-1 text-xs font-semibold rounded-full" 
                    :class="getStatusBadge(post.status).class + ' text-white'"
                  >
                    {{ getStatusBadge(post.status).text }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ new Date(post.created_at).toLocaleDateString('id-ID', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric' 
                  }) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <div class="flex items-center justify-end space-x-2">
                    <button 
                      @click="openPreview(post)"
                      class="text-purple-600 hover:text-purple-900 p-2 hover:bg-purple-50 rounded transition-colors"
                      title="Preview"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                      </svg>
                    </button>
                    <Link 
                      :href="route('admin.posts.edit', post.id)" 
                      class="text-blue-600 hover:text-blue-900 p-2 hover:bg-blue-50 rounded transition-colors"
                      title="Edit"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                      </svg>
                    </Link>
                    <button 
                      @click="destroyRow(post.id)" 
                      class="text-red-600 hover:text-red-900 p-2 hover:bg-red-50 rounded transition-colors"
                      title="Hapus"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada post</h3>
          <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat post baru.</p>
          <div class="mt-6">
            <Link 
              :href="route('admin.posts.create')"
              class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Buat Post Baru
            </Link>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="posts.data.length > 0" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
          <div class="flex items-center justify-between">
            <div class="flex-1 flex justify-between sm:hidden">
              <Link 
                v-if="posts.prev_page_url"
                :href="posts.prev_page_url"
                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
              >
                Previous
              </Link>
              <Link 
                v-if="posts.next_page_url"
                :href="posts.next_page_url"
                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
              >
                Next
              </Link>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
              <div>
                <p class="text-sm text-gray-700">
                  Menampilkan
                  <span class="font-medium">{{ posts.from }}</span>
                  sampai
                  <span class="font-medium">{{ posts.to }}</span>
                  dari
                  <span class="font-medium">{{ posts.total }}</span>
                  hasil
                </p>
              </div>
              <div>
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                  <Link 
                    v-if="posts.prev_page_url"
                    :href="posts.prev_page_url"
                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
                  >
                    <span class="sr-only">Previous</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                  </Link>
                  
                  <Link 
                    v-for="link in posts.links.slice(1, -1)" 
                    :key="link.label"
                    :href="link.url"
                    :class="link.active ? 'z-10 bg-green-50 border-green-500 text-green-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'"
                    class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                    v-html="link.label"
                  />
                  
                  <Link 
                    v-if="posts.next_page_url"
                    :href="posts.next_page_url"
                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
                  >
                    <span class="sr-only">Next</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                  </Link>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Preview Modal -->
      <div v-if="showPreview" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-96 overflow-y-auto">
          <!-- Modal Header -->
          <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">Preview Artikel</h2>
            <button 
              @click="closePreview"
              class="text-gray-500 hover:text-gray-700 transition-colors"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <!-- Modal Content -->
          <div v-if="previewPost" class="p-6 space-y-6">
            <!-- Title -->
            <div>
              <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ previewPost.title }}</h1>
              <div class="flex items-center gap-4 text-sm text-gray-600">
                <span>{{ new Date(previewPost.published_at || previewPost.created_at).toLocaleDateString('id-ID', { 
                  weekday: 'long', 
                  year: 'numeric', 
                  month: 'long', 
                  day: 'numeric' 
                }) }}</span>
                <span v-if="previewPost.category" class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">
                  {{ previewPost.category.name }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-medium" :class="getStatusBadge(previewPost.status).class + ' text-white'">
                  {{ getStatusBadge(previewPost.status).text }}
                </span>
              </div>
            </div>

            <!-- Featured Image -->
            <div v-if="previewPost.featured_image" class="rounded-lg overflow-hidden">
              <img 
                :src="`/storage/${previewPost.featured_image}`" 
                :alt="previewPost.title"
                class="w-full h-80 object-cover"
              />
            </div>

            <!-- Excerpt -->
            <div v-if="previewPost.excerpt" class="border-l-4 border-green-500 pl-4">
              <p class="text-lg text-gray-700 italic">{{ previewPost.excerpt }}</p>
            </div>

            <!-- Content -->
            <div v-if="previewPost.content" class="prose prose-sm max-w-none">
              <div v-html="previewPost.content" class="text-gray-700 leading-relaxed"></div>
            </div>

            <!-- Tags -->
            <div v-if="previewPost.tags && previewPost.tags.length > 0" class="flex flex-wrap gap-2">
              <span 
                v-for="tag in previewPost.tags" 
                :key="tag.id"
                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800"
              >
                #{{ tag.name }}
              </span>
            </div>

            <!-- Actions -->
            <div class="flex gap-3 pt-4 border-t border-gray-200">
              <Link 
                :href="route('admin.posts.edit', previewPost.id)"
                class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-center font-medium"
              >
                Edit Artikel
              </Link>
              <button 
                @click="closePreview"
                class="flex-1 px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors font-medium"
              >
                Tutup
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
