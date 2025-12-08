<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  media: Object,
  folders: Array,
  filters: Object,
})

// Filters
const search = ref(props.filters?.search || '')
const type = ref(props.filters?.type || '')
const folder = ref(props.filters?.folder || '')
const status = ref(props.filters?.status || '')

// Upload modal
const showUploadModal = ref(false)
const uploadForm = useForm({
  file: null,
  title: '',
  alt_text: '',
  description: '',
  caption: '',
  credit: '',
  folder: 'uncategorized',
  tags: '',
})

const uploadPreview = ref(null)
const uploadProgress = ref(0)

// Edit modal
const showEditModal = ref(false)
const editingMedia = ref(null)
const editForm = useForm({
  title: '',
  alt_text: '',
  description: '',
  caption: '',
  credit: '',
  folder: '',
  tags: '',
  status: 'active',
})

// Selection
const selectedItems = ref([])

// View mode
const viewMode = ref('grid') // 'grid' or 'list'

// Computed
const isAllSelected = computed(() => {
  return props.media.data.length > 0 && selectedItems.value.length === props.media.data.length
})

// Methods
const applyFilters = () => {
  router.get(route('admin.media.index'), {
    search: search.value,
    type: type.value,
    folder: folder.value,
    status: status.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const clearFilters = () => {
  search.value = ''
  type.value = ''
  folder.value = ''
  status.value = ''
  applyFilters()
}

const handleFileChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    uploadForm.file = file
    uploadForm.title = file.name.replace(/\.[^/.]+$/, '') // Remove extension
    
    if (file.type.startsWith('image/')) {
      uploadPreview.value = URL.createObjectURL(file)
    }
  }
}

const submitUpload = () => {
  uploadForm.post(route('admin.media.store'), {
    preserveScroll: true,
    onSuccess: () => {
      showUploadModal.value = false
      uploadForm.reset()
      uploadPreview.value = null
    },
  })
}

const openEditModal = (media) => {
  editingMedia.value = media
  editForm.title = media.title
  editForm.alt_text = media.alt_text || ''
  editForm.description = media.description || ''
  editForm.caption = media.caption || ''
  editForm.credit = media.credit || ''
  editForm.folder = media.folder
  editForm.tags = media.tags || ''
  editForm.status = media.status
  showEditModal.value = true
}

const submitEdit = () => {
  editForm.put(route('admin.media.update', editingMedia.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      showEditModal.value = false
      editingMedia.value = null
    },
  })
}

const deleteMedia = (media) => {
  if (confirm(`Hapus "${media.title}"?`)) {
    router.delete(route('admin.media.destroy', media.id), {
      preserveScroll: true,
    })
  }
}

const downloadMedia = (media) => {
  window.location.href = route('admin.media.download', media.id)
}

const toggleSelection = (mediaId) => {
  const index = selectedItems.value.indexOf(mediaId)
  if (index > -1) {
    selectedItems.value.splice(index, 1)
  } else {
    selectedItems.value.push(mediaId)
  }
}

const toggleSelectAll = () => {
  if (isAllSelected.value) {
    selectedItems.value = []
  } else {
    selectedItems.value = props.media.data.map(m => m.id)
  }
}

const bulkDelete = () => {
  if (selectedItems.value.length === 0) return
  
  if (confirm(`Hapus ${selectedItems.value.length} media yang dipilih?`)) {
    router.post(route('admin.media.bulk-delete'), {
      ids: selectedItems.value
    }, {
      preserveScroll: true,
      onSuccess: () => {
        selectedItems.value = []
      }
    })
  }
}

const getFileIcon = (mimeType) => {
  if (!mimeType) return 'document'
  
  if (mimeType.startsWith('image/')) return 'image'
  if (mimeType.startsWith('video/')) return 'video'
  if (mimeType.startsWith('audio/')) return 'audio'
  if (mimeType.includes('pdf')) return 'pdf'
  return 'document'
}

const getTypeColor = (type) => {
  const colors = {
    'image': 'bg-blue-100 text-blue-800',
    'video': 'bg-purple-100 text-purple-800',
    'audio': 'bg-pink-100 text-pink-800',
    'document': 'bg-gray-100 text-gray-800',
  }
  return colors[type] || colors.document
}

const formatFileSize = (bytes) => {
  if (!bytes) return '-'
  const units = ['B', 'KB', 'MB', 'GB']
  let size = bytes
  let unit = 0
  while (size >= 1024 && unit < units.length - 1) {
    size /= 1024
    unit++
  }
  return `${size.toFixed(2)} ${units[unit]}`
}

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  })
}
</script>

<template>
  <Head title="Media Library" />
  
  <AdminLayout>
    <div class="p-4 md:p-6 space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Media Library</h1>
          <p class="text-gray-600 mt-1">Kelola file media (gambar, video, dokumen)</p>
        </div>
        <button 
          @click="showUploadModal = true"
          class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
          </svg>
          Upload Media
        </button>
      </div>

      <!-- Filters & Actions -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
          <!-- Search -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
            <input 
              v-model="search"
              @input="applyFilters"
              type="text"
              placeholder="Cari file..."
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
          </div>

          <!-- Type Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
            <select 
              v-model="type"
              @change="applyFilters"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="">Semua Tipe</option>
              <option value="image">Gambar</option>
              <option value="video">Video</option>
              <option value="audio">Audio</option>
              <option value="document">Dokumen</option>
            </select>
          </div>

          <!-- Folder Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Folder</label>
            <select 
              v-model="folder"
              @change="applyFilters"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="">Semua Folder</option>
              <option v-for="f in folders" :key="f" :value="f">{{ f }}</option>
            </select>
          </div>

          <!-- Status Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select 
              v-model="status"
              @change="applyFilters"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="">Semua Status</option>
              <option value="active">Active</option>
              <option value="archived">Archived</option>
            </select>
          </div>
        </div>

        <!-- Actions Bar -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
          <div class="flex items-center gap-4">
            <!-- Bulk Actions -->
            <div v-if="selectedItems.length > 0" class="flex items-center gap-2">
              <span class="text-sm text-gray-600">{{ selectedItems.length }} dipilih</span>
              <button 
                @click="bulkDelete"
                class="text-sm text-red-600 hover:text-red-800 font-medium"
              >
                Hapus Terpilih
              </button>
            </div>

            <!-- Clear Filters -->
            <button 
              v-if="search || type || folder || status"
              @click="clearFilters"
              class="text-sm text-gray-600 hover:text-gray-900 underline"
            >
              Reset Filter
            </button>
          </div>

          <!-- View Mode Toggle -->
          <div class="flex items-center gap-2">
            <button 
              @click="viewMode = 'grid'"
              :class="[
                'p-2 rounded transition-colors',
                viewMode === 'grid' ? 'bg-green-100 text-green-600' : 'text-gray-400 hover:text-gray-600'
              ]"
              title="Grid View"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
              </svg>
            </button>
            <button 
              @click="viewMode = 'list'"
              :class="[
                'p-2 rounded transition-colors',
                viewMode === 'list' ? 'bg-green-100 text-green-600' : 'text-gray-400 hover:text-gray-600'
              ]"
              title="List View"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Media Grid/List -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <!-- Grid View -->
        <div v-if="viewMode === 'grid' && media.data && media.data.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
          <div 
            v-for="item in media.data" 
            :key="item.id"
            class="group relative bg-gray-50 rounded-lg overflow-hidden border-2 transition-all hover:border-green-500"
            :class="selectedItems.includes(item.id) ? 'border-green-500 ring-2 ring-green-200' : 'border-transparent'"
          >
            <!-- Checkbox -->
            <div class="absolute top-2 left-2 z-10">
              <input 
                type="checkbox"
                :checked="selectedItems.includes(item.id)"
                @change="toggleSelection(item.id)"
                class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500"
              />
            </div>

            <!-- Preview -->
            <div class="aspect-square bg-gray-200 flex items-center justify-center overflow-hidden">
              <img 
                v-if="item.type === 'image' && item.file_path"
                :src="`/storage/${item.file_path}`"
                :alt="item.alt_text || item.title"
                class="w-full h-full object-cover"
              />
              <div v-else class="flex flex-col items-center justify-center text-gray-400">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path v-if="item.type === 'video'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                  <path v-else-if="item.type === 'audio'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                  <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="text-xs mt-2">{{ item.type }}</span>
              </div>
            </div>

            <!-- Info -->
            <div class="p-3">
              <p class="text-sm font-medium text-gray-900 truncate" :title="item.title">{{ item.title }}</p>
              <div class="flex items-center justify-between mt-2">
                <span :class="['text-xs px-2 py-1 rounded', getTypeColor(item.type)]">
                  {{ item.type }}
                </span>
                <span class="text-xs text-gray-500">{{ formatFileSize(item.file_size) }}</span>
              </div>
            </div>

            <!-- Actions (hover) -->
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all flex items-center justify-center opacity-0 group-hover:opacity-100">
              <div class="flex items-center gap-2">
                <button 
                  @click="openEditModal(item)"
                  class="p-2 bg-white rounded-full hover:bg-gray-100 transition-colors"
                  title="Edit"
                >
                  <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                </button>
                <button 
                  @click="downloadMedia(item)"
                  class="p-2 bg-white rounded-full hover:bg-gray-100 transition-colors"
                  title="Download"
                >
                  <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                  </svg>
                </button>
                <button 
                  @click="deleteMedia(item)"
                  class="p-2 bg-white rounded-full hover:bg-red-100 transition-colors"
                  title="Delete"
                >
                  <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- List View -->
        <div v-else-if="viewMode === 'list' && media.data && media.data.length > 0" class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-4 py-3 text-left">
                  <input 
                    type="checkbox"
                    :checked="isAllSelected"
                    @change="toggleSelectAll"
                    class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500"
                  />
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Preview</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">File</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ukuran</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Folder</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="item in media.data" :key="item.id" class="hover:bg-gray-50">
                <td class="px-4 py-3">
                  <input 
                    type="checkbox"
                    :checked="selectedItems.includes(item.id)"
                    @change="toggleSelection(item.id)"
                    class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500"
                  />
                </td>
                <td class="px-4 py-3">
                  <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center overflow-hidden">
                    <img 
                      v-if="item.type === 'image' && item.file_path"
                      :src="`/storage/${item.file_path}`"
                      :alt="item.alt_text || item.title"
                      class="w-full h-full object-cover"
                    />
                    <svg v-else class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <div>
                    <p class="text-sm font-medium text-gray-900">{{ item.title }}</p>
                    <p class="text-xs text-gray-500">{{ item.filename }}</p>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <span :class="['text-xs px-2 py-1 rounded', getTypeColor(item.type)]">
                    {{ item.type }}
                  </span>
                </td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ formatFileSize(item.file_size) }}</td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ item.folder }}</td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ formatDate(item.created_at) }}</td>
                <td class="px-4 py-3 text-right">
                  <div class="flex items-center justify-end gap-2">
                    <button 
                      @click="openEditModal(item)"
                      class="text-blue-600 hover:text-blue-800 p-1"
                      title="Edit"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                      </svg>
                    </button>
                    <button 
                      @click="downloadMedia(item)"
                      class="text-green-600 hover:text-green-800 p-1"
                      title="Download"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                      </svg>
                    </button>
                    <button 
                      @click="deleteMedia(item)"
                      class="text-red-600 hover:text-red-800 p-1"
                      title="Delete"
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada media</h3>
          <p class="mt-1 text-sm text-gray-500">Upload file untuk memulai.</p>
        </div>

        <!-- Pagination -->
        <div v-if="media.data && media.data.length > 0 && media.links" class="mt-6 flex items-center justify-between border-t border-gray-200 pt-4">
          <div class="text-sm text-gray-700">
            Menampilkan 
            <span class="font-medium">{{ media.from }}</span>
            sampai 
            <span class="font-medium">{{ media.to }}</span>
            dari 
            <span class="font-medium">{{ media.total }}</span>
            file
          </div>
          <div class="flex space-x-2">
            <a
              v-for="(link, index) in media.links"
              :key="index"
              :href="link.url"
              :class="[
                'px-3 py-2 text-sm border rounded transition-colors',
                link.active 
                  ? 'bg-green-600 text-white border-green-600' 
                  : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50',
                !link.url ? 'opacity-50 cursor-not-allowed' : ''
              ]"
              v-html="link.label"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Upload Modal -->
    <div v-if="showUploadModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Upload Media</h2>
            <button @click="showUploadModal = false" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <form @submit.prevent="submitUpload" class="space-y-4">
            <!-- File Upload -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">File <span class="text-red-500">*</span></label>
              <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
                <label class="flex flex-col items-center cursor-pointer">
                  <div v-if="uploadPreview" class="mb-4">
                    <img :src="uploadPreview" class="max-h-48 rounded" alt="Preview" />
                  </div>
                  <svg v-else class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                  </svg>
                  <span class="text-sm text-gray-600 text-center">
                    {{ uploadForm.file ? uploadForm.file.name : 'Klik untuk upload file' }}<br/>
                    <span class="text-xs text-gray-400">Max 10MB</span>
                  </span>
                  <input 
                    type="file"
                    @change="handleFileChange"
                    class="hidden"
                    required
                  />
                </label>
              </div>
              <div v-if="uploadForm.errors.file" class="text-red-500 text-sm mt-1">{{ uploadForm.errors.file }}</div>
            </div>

            <!-- Title -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
              <input 
                v-model="uploadForm.title"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
              />
            </div>

            <!-- Alt Text -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Alt Text (untuk gambar)</label>
              <input 
                v-model="uploadForm.alt_text"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
              />
            </div>

            <!-- Description -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
              <textarea 
                v-model="uploadForm.description"
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
              ></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <!-- Folder -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Folder</label>
                <input 
                  v-model="uploadForm.folder"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                  placeholder="uncategorized"
                />
              </div>

              <!-- Tags -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                <input 
                  v-model="uploadForm.tags"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                  placeholder="tag1, tag2"
                />
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t">
              <button 
                type="button"
                @click="showUploadModal = false"
                class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
              >
                Batal
              </button>
              <button 
                type="submit"
                :disabled="uploadForm.processing"
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50"
              >
                <span v-if="!uploadForm.processing">Upload</span>
                <span v-else>Uploading...</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Edit Modal -->
    <div v-if="showEditModal && editingMedia" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Edit Media</h2>
            <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <!-- Preview -->
          <div v-if="editingMedia.type === 'image'" class="mb-6">
            <img 
              :src="`/storage/${editingMedia.file_path}`"
              :alt="editingMedia.alt_text || editingMedia.title"
              class="w-full max-h-64 object-contain rounded-lg bg-gray-100"
            />
          </div>

          <form @submit.prevent="submitEdit" class="space-y-4">
            <!-- Title -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Judul <span class="text-red-500">*</span></label>
              <input 
                v-model="editForm.title"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                required
              />
              <div v-if="editForm.errors.title" class="text-red-500 text-sm mt-1">{{ editForm.errors.title }}</div>
            </div>

            <!-- Alt Text -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Alt Text</label>
              <input 
                v-model="editForm.alt_text"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
              />
            </div>

            <!-- Description -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
              <textarea 
                v-model="editForm.description"
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
              ></textarea>
            </div>

            <!-- Caption & Credit -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Caption</label>
                <input 
                  v-model="editForm.caption"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Credit</label>
                <input 
                  v-model="editForm.credit"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                />
              </div>
            </div>

            <!-- Folder & Tags -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Folder</label>
                <input 
                  v-model="editForm.folder"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select 
                  v-model="editForm.status"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                >
                  <option value="active">Active</option>
                  <option value="archived">Archived</option>
                </select>
              </div>
            </div>

            <!-- Tags -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
              <input 
                v-model="editForm.tags"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                placeholder="tag1, tag2"
              />
            </div>

            <!-- File Info -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h4 class="text-sm font-medium text-gray-900 mb-2">Informasi File</h4>
              <div class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                <div><span class="font-medium">Filename:</span> {{ editingMedia.filename }}</div>
                <div><span class="font-medium">Size:</span> {{ formatFileSize(editingMedia.file_size) }}</div>
                <div><span class="font-medium">Type:</span> {{ editingMedia.mime_type }}</div>
                <div v-if="editingMedia.width"><span class="font-medium">Dimensions:</span> {{ editingMedia.width }}x{{ editingMedia.height }}px</div>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t">
              <button 
                type="button"
                @click="showEditModal = false"
                class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
              >
                Batal
              </button>
              <button 
                type="submit"
                :disabled="editForm.processing"
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50"
              >
                <span v-if="!editForm.processing">Simpan</span>
                <span v-else>Menyimpan...</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
