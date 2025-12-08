
<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, useForm, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

const props = defineProps({ 
  complaints: Object,
  filters: Object,
})

const statusLabel = {
  received: 'Diterima',
  processing: 'Diproses',
  done: 'Selesai',
}

const statusColor = (status) => {
  return status === 'done' ? 'bg-green-100 text-green-700'
    : status === 'processing' ? 'bg-yellow-100 text-yellow-700'
    : 'bg-blue-100 text-blue-700'
}

const search = ref(props.filters?.search || '')
const status = ref(props.filters?.status || '')

// Debounced search
let searchTimeout = null
watch([search, status], () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    router.get(route('admin.complaints.index'), {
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

const showModal = ref(false)
const showResponseModal = ref(false)
const selected = ref(null)

const responseForm = useForm({
  status: '',
  response: '',
})

function openDetail(c) {
  selected.value = c
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  selected.value = null
}

function openResponseModal(complaint) {
  selected.value = complaint
  responseForm.status = complaint.status === 'received' ? 'processing' : complaint.status
  responseForm.response = complaint.response || ''
  showResponseModal.value = true
}

function closeResponseModal() {
  showResponseModal.value = false
  selected.value = null
  responseForm.reset()
}

function submitResponse() {
  responseForm.put(route('admin.complaints.update', selected.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      closeResponseModal()
    }
  })
}

function updateStatus(id, newStatus) {
  useForm({ status: newStatus }).put(route('admin.complaints.update', id), {
    preserveScroll: true,
  })
}
</script>

<template>
  <Head title="Manajemen Pengaduan" />
  
  <AdminLayout>
    <div class="p-4 md:p-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Manajemen Pengaduan</h1>
          <p class="text-gray-600 mt-1">Kelola pengaduan dan saran dari masyarakat</p>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
            <input 
              v-model="search"
              type="text"
              placeholder="Cari nama, subjek..."
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select 
              v-model="status"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="">Semua Status</option>
              <option value="received">Diterima</option>
              <option value="processing">Diproses</option>
              <option value="done">Selesai</option>
            </select>
          </div>
          <div class="flex items-end">
            <button 
              @click="clearFilters"
              class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
            >
              Reset Filter
            </button>
          </div>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-blue-600 text-sm font-medium">Baru Diterima</p>
              <p class="text-2xl font-bold text-blue-700 mt-1">
                {{ complaints.data.filter(c => c.status === 'received').length }}
              </p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </div>
          </div>
        </div>
        <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-yellow-600 text-sm font-medium">Sedang Diproses</p>
              <p class="text-2xl font-bold text-yellow-700 mt-1">
                {{ complaints.data.filter(c => c.status === 'processing').length }}
              </p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
        </div>
        <div class="bg-green-50 rounded-lg p-4 border border-green-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-green-600 text-sm font-medium">Selesai</p>
              <p class="text-2xl font-bold text-green-700 mt-1">
                {{ complaints.data.filter(c => c.status === 'done').length }}
              </p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelapor</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subjek</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="complaint in complaints.data" :key="complaint.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ new Date(complaint.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm font-medium text-gray-900">{{ complaint.name }}</div>
                  <div class="text-sm text-gray-500">
                    {{ complaint.email }}
                    <span v-if="complaint.phone"> • {{ complaint.phone }}</span>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900">{{ complaint.subject }}</div>
                  <div class="text-xs text-gray-500 mt-1">{{ complaint.message.substring(0, 60) }}...</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium', statusColor(complaint.status)]">
                    {{ statusLabel[complaint.status] }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                  <button 
                    @click="openDetail(complaint)"
                    class="text-blue-600 hover:text-blue-900"
                  >
                    Detail
                  </button>
                  <button 
                    @click="openResponseModal(complaint)"
                    class="text-green-600 hover:text-green-900"
                  >
                    {{ complaint.response ? 'Edit Respon' : 'Balas' }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="complaints.links.length > 3" class="bg-gray-50 px-6 py-4 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
              Menampilkan <span class="font-medium">{{ complaints.from || 0 }}</span> 
              sampai <span class="font-medium">{{ complaints.to || 0 }}</span> 
              dari <span class="font-medium">{{ complaints.total }}</span> pengaduan
            </div>
            <div class="flex space-x-2">
              <template v-for="(link, index) in complaints.links" :key="index">
                <component 
                  :is="link.url ? 'Link' : 'span'"
                  :href="link.url"
                  v-html="link.label"
                  :class="[
                    'px-4 py-2 text-sm rounded-lg border',
                    link.active 
                      ? 'bg-green-600 text-white border-green-600' 
                      : link.url 
                        ? 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' 
                        : 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed'
                  ]"
                />
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Detail -->
      <div v-if="showModal && selected" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
          <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Detail Pengaduan</h3>
            <button 
              @click="closeModal"
              class="text-gray-400 hover:text-gray-600"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="text-sm font-medium text-gray-500">Tanggal Laporan</label>
              <p class="text-gray-900 mt-1">
                {{ new Date(selected.created_at).toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) }}
              </p>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="text-sm font-medium text-gray-500">Nama Pelapor</label>
                <p class="text-gray-900 mt-1">{{ selected.name }}</p>
              </div>
              <div>
                <label class="text-sm font-medium text-gray-500">Status</label>
                <p class="mt-1">
                  <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium', statusColor(selected.status)]">
                    {{ statusLabel[selected.status] }}
                  </span>
                </p>
              </div>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500">Email</label>
              <p class="text-gray-900 mt-1">{{ selected.email }}</p>
            </div>
            <div v-if="selected.phone">
              <label class="text-sm font-medium text-gray-500">Telepon</label>
              <p class="text-gray-900 mt-1">{{ selected.phone }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500">Subjek</label>
              <p class="text-gray-900 mt-1 font-medium">{{ selected.subject }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500">Pesan</label>
              <p class="text-gray-900 mt-1 whitespace-pre-line">{{ selected.message }}</p>
            </div>
            <div v-if="selected.response" class="bg-green-50 rounded-lg p-4 border border-green-200">
              <label class="text-sm font-medium text-green-700">Respon Admin</label>
              <p class="text-gray-900 mt-2 whitespace-pre-line">{{ selected.response }}</p>
              <p v-if="selected.responded_at" class="text-xs text-green-600 mt-2">
                Dibalas pada: {{ new Date(selected.responded_at).toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) }}
              </p>
            </div>
          </div>
          <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
            <button 
              @click="closeModal"
              class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
            >
              Tutup
            </button>
            <button 
              @click="closeModal(); openResponseModal(selected)"
              class="px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700"
            >
              {{ selected.response ? 'Edit Respon' : 'Balas Pengaduan' }}
            </button>
          </div>
        </div>
      </div>

      <!-- Modal Response -->
      <div v-if="showResponseModal && selected" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
          <div class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Balas Pengaduan</h3>
            <button 
              @click="closeResponseModal"
              class="text-gray-400 hover:text-gray-600"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          <form @submit.prevent="submitResponse" class="p-6 space-y-4">
            <div class="bg-gray-50 rounded-lg p-4">
              <p class="text-sm text-gray-600"><span class="font-medium">Dari:</span> {{ selected.name }}</p>
              <p class="text-sm text-gray-600"><span class="font-medium">Subjek:</span> {{ selected.subject }}</p>
              <p class="text-sm text-gray-600 mt-2">{{ selected.message.substring(0, 150) }}...</p>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
              <select 
                v-model="responseForm.status"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                required
              >
                <option value="received">Diterima</option>
                <option value="processing">Sedang Diproses</option>
                <option value="done">Selesai</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Respon Admin</label>
              <textarea 
                v-model="responseForm.response"
                rows="6"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Tulis respon untuk pengaduan ini..."
                required
              ></textarea>
              <p v-if="responseForm.errors.response" class="text-red-600 text-sm mt-1">{{ responseForm.errors.response }}</p>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button 
                type="button"
                @click="closeResponseModal"
                class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                :disabled="responseForm.processing"
              >
                Batal
              </button>
              <button 
                type="submit"
                class="px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700 disabled:opacity-50"
                :disabled="responseForm.processing"
              >
                <span v-if="!responseForm.processing">Kirim Respon</span>
                <span v-else>Mengirim...</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
