<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
  banners: Array,
})

const draggedIndex = ref(null)
const banners = ref([...props.banners])

const handleDragStart = (index) => {
  draggedIndex.value = index
}

const handleDragOver = (event, index) => {
  event.preventDefault()
  if (draggedIndex.value === null || draggedIndex.value === index) return

  const items = [...banners.value]
  const draggedItem = items[draggedIndex.value]
  items.splice(draggedIndex.value, 1)
  items.splice(index, 0, draggedItem)
  
  banners.value = items
  draggedIndex.value = index
}

const handleDragEnd = () => {
  const orderedBanners = banners.value.map((banner, index) => ({
    id: banner.id,
    order: index,
  }))

  useForm({ banners: orderedBanners }).post(route('admin.banners.update-order'), {
    preserveScroll: true,
  })

  draggedIndex.value = null
}

const toggleStatus = (bannerId) => {
  useForm({}).post(route('admin.banners.toggle-status', bannerId), {
    preserveScroll: true,
  })
}

const deleteBanner = (bannerId) => {
  if (confirm('Yakin ingin menghapus banner ini?')) {
    useForm({}).delete(route('admin.banners.destroy', bannerId))
  }
}

const getStatusBadge = (banner) => {
  if (!banner.is_active) return { text: 'Nonaktif', class: 'bg-gray-100 text-gray-800' }
  
  const now = new Date()
  const start = banner.start_date ? new Date(banner.start_date) : null
  const end = banner.end_date ? new Date(banner.end_date) : null
  
  if (start && now < start) return { text: 'Terjadwal', class: 'bg-blue-100 text-blue-800' }
  if (end && now > end) return { text: 'Berakhir', class: 'bg-red-100 text-red-800' }
  
  return { text: 'Aktif', class: 'bg-green-100 text-green-800' }
}
</script>

<template>
  <Head title="Kelola Banner" />
  
  <AdminLayout>
    <div class="p-4 md:p-6">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Kelola Banner</h1>
          <p class="text-gray-600 mt-1">Atur slider banner untuk homepage</p>
        </div>
        <Link 
          :href="route('admin.banners.create')"
          class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors flex items-center"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Tambah Banner
        </Link>
      </div>

      <div v-if="$page.props.flash?.success" class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
        {{ $page.props.flash.success }}
      </div>

      <!-- Banner List -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div v-if="banners.length === 0" class="p-12 text-center">
          <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
          <p class="text-gray-600 mb-4">Belum ada banner</p>
          <Link 
            :href="route('admin.banners.create')"
            class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors"
          >
            Tambah Banner Pertama
          </Link>
        </div>

        <div v-else class="divide-y divide-gray-200">
          <div class="p-4 bg-gray-50 text-sm text-gray-600">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Seret dan lepas untuk mengubah urutan banner
          </div>

          <div
            v-for="(banner, index) in banners"
            :key="banner.id"
            draggable="true"
            @dragstart="handleDragStart(index)"
            @dragover="(e) => handleDragOver(e, index)"
            @dragend="handleDragEnd"
            :class="[
              'p-4 flex items-center gap-4 cursor-move transition-colors hover:bg-gray-50',
              draggedIndex === index ? 'opacity-50' : ''
            ]"
          >
            <!-- Drag Handle -->
            <div class="flex-shrink-0">
              <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
              </svg>
            </div>

            <!-- Image -->
            <img 
              :src="`/storage/${banner.image}`"
              :alt="banner.title"
              class="w-32 h-20 object-cover rounded-lg"
            />

            <!-- Info -->
            <div class="flex-1 min-w-0">
              <h3 class="font-semibold text-gray-900 truncate">{{ banner.title }}</h3>
              <p v-if="banner.subtitle" class="text-sm text-gray-600 truncate mt-1">{{ banner.subtitle }}</p>
              <div class="flex items-center gap-3 mt-2">
                <span :class="['px-2 py-1 text-xs font-medium rounded-full', getStatusBadge(banner).class]">
                  {{ getStatusBadge(banner).text }}
                </span>
                <span v-if="banner.start_date" class="text-xs text-gray-500">
                  {{ new Date(banner.start_date).toLocaleDateString('id-ID') }}
                  <span v-if="banner.end_date"> - {{ new Date(banner.end_date).toLocaleDateString('id-ID') }}</span>
                </span>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2">
              <button
                @click="toggleStatus(banner.id)"
                :class="[
                  'px-3 py-2 text-sm font-medium rounded-lg transition-colors',
                  banner.is_active
                    ? 'bg-green-100 text-green-700 hover:bg-green-200'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                ]"
              >
                {{ banner.is_active ? 'Aktif' : 'Nonaktif' }}
              </button>
              <Link
                :href="route('admin.banners.edit', banner.id)"
                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
              </Link>
              <button
                @click="deleteBanner(banner.id)"
                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
