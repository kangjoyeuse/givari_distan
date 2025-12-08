<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link, router, Head } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

const props = defineProps({ 
  events: Object,
  categories: Array,
  filters: Object,
})

const search = ref(props.filters?.search || '')
const category = ref(props.filters?.category || '')
const status = ref(props.filters?.status || '')

// Debounced search
let searchTimeout = null
watch([search, category, status], () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    router.get(route('admin.events.index'), {
      search: search.value,
      category: category.value,
      status: status.value,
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
}

const destroyRow = (id) => { 
  if (confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')) {
    router.delete(route('admin.events.destroy', id)) 
  }
}

const getStatusBadge = (status) => {
  const statusMap = {
    'published': { class: 'bg-green-600', text: 'Terbit' },
    'draft': { class: 'bg-yellow-600', text: 'Draft' },
    'scheduled': { class: 'bg-blue-600', text: 'Terjadwal' },
    'cancelled': { class: 'bg-red-600', text: 'Dibatalkan' }
  }
  return statusMap[status] || { class: 'bg-gray-600', text: status }
}

const formatDateRange = (startDate, endDate) => {
  const start = new Date(startDate).toLocaleDateString('id-ID', { 
    day: 'numeric', 
    month: 'short',
    year: 'numeric'
  })
  
  if (!endDate || startDate === endDate) {
    return start
  }
  
  const end = new Date(endDate).toLocaleDateString('id-ID', { 
    day: 'numeric', 
    month: 'short',
    year: 'numeric'
  })
  
  return `${start} - ${end}`
}
</script>

<template>
  <Head title="Manajemen Kegiatan" />
  
  <AdminLayout>
    <div class="p-4 md:p-6 space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Kegiatan Dinas</h1>
          <p class="text-gray-600 mt-1">Kelola agenda dan kegiatan dinas</p>
        </div>
        <Link 
          :href="route('admin.events.create')" 
          class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Buat Kegiatan Baru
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
                placeholder="Cari judul atau deskripsi..."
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
              <option value="scheduled">Terjadwal</option>
              <option value="cancelled">Dibatalkan</option>
            </select>
          </div>
        </div>

        <!-- Clear Filters Button -->
        <div v-if="search || category || status" class="mt-4 flex justify-end">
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
        <div v-if="events.data && events.data.length > 0" class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal & Lokasi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peserta</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="event in events.data" :key="event.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-3">
                    <div v-if="event.featured_image" class="flex-shrink-0 h-12 w-12">
                      <img 
                        :src="`/storage/${event.featured_image}`" 
                        class="h-12 w-12 rounded object-cover"
                        :alt="event.title"
                      />
                    </div>
                    <div v-else class="flex-shrink-0 h-12 w-12 bg-gray-200 rounded flex items-center justify-center">
                      <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                      </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="text-sm font-medium text-gray-900 truncate">{{ event.title }}</p>
                      <p class="text-xs text-gray-500 truncate">{{ event.description || 'Tidak ada deskripsi' }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span v-if="event.category" class="inline-flex px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded">
                    {{ event.category.name }}
                  </span>
                  <span v-else class="text-xs text-gray-400">Tidak ada kategori</span>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900">
                    <div class="flex items-center mb-1">
                      <svg class="w-4 h-4 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                      </svg>
                      <span class="text-xs">{{ formatDateRange(event.start_date, event.end_date) }}</span>
                    </div>
                    <div class="flex items-center">
                      <svg class="w-4 h-4 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                      </svg>
                      <span class="text-xs text-gray-600 truncate">{{ event.location || 'Lokasi belum ditentukan' }}</span>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  <div v-if="event.max_participants" class="text-xs">
                    <span class="font-medium">{{ event.registered_count || 0 }}</span> / {{ event.max_participants }}
                  </div>
                  <div v-else class="text-xs text-gray-400">Tidak dibatasi</div>
                </td>
                <td class="px-6 py-4">
                  <span 
                    class="inline-flex px-3 py-1 text-xs font-semibold rounded-full" 
                    :class="getStatusBadge(event.status).class + ' text-white'"
                  >
                    {{ getStatusBadge(event.status).text }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <div class="flex items-center justify-end space-x-2">
                    <Link 
                      :href="route('admin.events.edit', event.id)" 
                      class="text-blue-600 hover:text-blue-900 p-2 hover:bg-blue-50 rounded transition-colors"
                      title="Edit"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                      </svg>
                    </Link>
                    <button 
                      @click="destroyRow(event.id)" 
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada kegiatan</h3>
          <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat kegiatan baru.</p>
          <div class="mt-6">
            <Link 
              :href="route('admin.events.create')"
              class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Buat Kegiatan Baru
            </Link>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
