<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link, router, Head } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

const props = defineProps({ 
  pages: Object,
  filters: Object,
})

const search = ref(props.filters?.search || '')
const status = ref(props.filters?.status || '')

// Debounced search
let searchTimeout = null
watch([search, status], () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    router.get(route('admin.pages.index'), {
      search: search.value,
      status: status.value,
    }, {
      preserveState: true,
      preserveScroll: true,
    })
  }, 300)
})

const clearFilters = () => {
  search.value = ''
  status.value = ''
}

const destroyRow = (id) => { 
  if (confirm('Apakah Anda yakin ingin menghapus halaman ini?')) {
    router.delete(route('admin.pages.destroy', id))
  }
}

const getStatusBadge = (status) => {
  const statusMap = {
    'published': { class: 'bg-green-600', text: 'Publish' },
    'draft': { class: 'bg-yellow-600', text: 'Draft' },
  }
  return statusMap[status] || { class: 'bg-gray-600', text: status }
}

const getTemplateBadge = (template) => {
  const templateMap = {
    'default': { class: 'bg-blue-600', text: 'Default' },
    'wide': { class: 'bg-purple-600', text: 'Lebar' },
    'custom': { class: 'bg-orange-600', text: 'Custom' }
  }
  return templateMap[template] || { class: 'bg-gray-600', text: template }
}
</script>

<template>
  <Head title="Manajemen Halaman" />
  
  <AdminLayout>
    <div class="p-4 md:p-6 space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Halaman Statis</h1>
          <p class="text-gray-600 mt-1">Kelola halaman seperti Profil, Visi Misi, dll</p>
        </div>
        <Link 
          :href="route('admin.pages.create')" 
          class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Buat Halaman Baru
        </Link>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
        <div v-if="search || status" class="mt-4 flex justify-end">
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
        <div v-if="pages.data && pages.data.length > 0" class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Halaman</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="page in pages.data" :key="page.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-3">
                    <div v-if="page.featured_image" class="flex-shrink-0 h-12 w-12">
                      <img 
                        :src="`/storage/${page.featured_image}`" 
                        class="h-12 w-12 rounded object-cover"
                        :alt="page.title"
                      />
                    </div>
                    <div v-else class="flex-shrink-0 h-12 w-12 bg-gray-200 rounded flex items-center justify-center">
                      <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                      </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="text-sm font-medium text-gray-900 truncate">{{ page.title }}</p>
                      <p class="text-xs text-gray-500 truncate">{{ page.excerpt || 'Tidak ada excerpt' }}</p>
                      <p class="text-xs text-gray-400 mt-0.5">/{{ page.slug }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span class="inline-flex px-2 py-1 text-xs font-medium rounded" :class="getTemplateBadge(page.template).class + ' text-white'">
                    {{ getTemplateBadge(page.template).text }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full font-medium">
                    {{ page.order || 0 }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <span 
                    class="inline-flex px-3 py-1 text-xs font-semibold rounded-full" 
                    :class="getStatusBadge(page.status).class + ' text-white'"
                  >
                    {{ getStatusBadge(page.status).text }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <div class="flex items-center justify-end space-x-2">
                    <Link 
                      :href="route('admin.pages.edit', page.id)" 
                      class="text-blue-600 hover:text-blue-900 p-2 hover:bg-blue-50 rounded transition-colors"
                      title="Edit"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                      </svg>
                    </Link>
                    <button 
                      @click="destroyRow(page.id)" 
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
          <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada halaman</h3>
          <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat halaman baru.</p>
          <div class="mt-6">
            <Link 
              :href="route('admin.pages.create')"
              class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Buat Halaman Baru
            </Link>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
