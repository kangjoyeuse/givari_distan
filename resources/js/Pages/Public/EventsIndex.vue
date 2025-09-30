<template>
  <PublicLayout>
    <Head title="Kegiatan Dinas" />
    
    <!-- Full width container that breaks out of PublicLayout's max-width -->
    <div class="bg-white -mx-4 -my-6 min-h-screen">
      <!-- Header Section -->
      <div class="bg-gradient-to-r from-green-600 to-green-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center">
            <h1 class="text-4xl font-bold mb-4">Kegiatan Dinas</h1>
            <p class="text-xl text-green-100">Agenda dan kegiatan yang diselenggarakan oleh dinas</p>
          </div>
        </div>
      </div>

      <!-- Filters Section - Full Width -->
      <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex flex-wrap gap-4 items-center justify-center">
            <!-- Search -->
            <div class="min-w-64 flex-1 max-w-md">
              <input
                v-model="searchQuery"
                @input="search"
                type="text"
                placeholder="Cari kegiatan atau lokasi..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
            </div>
            
            <!-- Period Filter -->
            <div class="min-w-48">
              <select
                v-model="selectedPeriod"
                @change="filterByPeriod"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              >
                <option v-for="(label, value) in periods" :key="value" :value="value">
                  {{ label }}
                </option>
              </select>
            </div>

            <!-- Clear Filters -->
            <button
              v-if="hasActiveFilters"
              @click="clearFilters"
              class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150"
            >
              Reset Filter
            </button>
          </div>
        </div>
      </div>

      <!-- Main Content: Events Grid -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Results Info -->
        <div class="mb-6">
          <p class="text-gray-600">
            Menampilkan {{ events.data.length }} dari {{ events.total }} 
            kegiatan {{ periods[selectedPeriod].toLowerCase() }}
            <span v-if="searchQuery" class="font-medium">untuk "{{ searchQuery }}"</span>
          </p>
        </div>

        <!-- Events Grid -->
        <div v-if="events.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
          <article
            v-for="event in events.data"
            :key="event.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300"
          >
            <div class="p-6">
              <!-- Date Badge -->
              <div class="flex items-center mb-3">
                <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">
                  {{ formatEventDate(event.start_date, event.end_date) }}
                </div>
              </div>

              <!-- Title -->
              <h3 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">
                <Link
                  :href="route('public.events.show', event.slug)"
                  class="hover:text-green-600 transition duration-150"
                >
                  {{ event.title }}
                </Link>
              </h3>

              <!-- Description -->
              <p class="text-gray-600 mb-4 line-clamp-3">
                {{ event.description || 'Tidak ada deskripsi tersedia.' }}
              </p>

              <!-- Location & Date Info -->
              <div class="space-y-2 mb-4">
                <div v-if="event.location" class="flex items-center text-sm text-gray-500">
                  <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  {{ event.location }}
                </div>
                
                <div class="flex items-center text-sm text-gray-500">
                  <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  {{ formatDateRange(event.start_date, event.end_date) }}
                </div>
              </div>

              <!-- Read More -->
              <div class="flex justify-end">
                <Link
                  :href="route('public.events.show', event.slug)"
                  class="text-green-600 hover:text-green-700 font-medium text-sm"
                >
                  Detail Kegiatan →
                </Link>
              </div>
            </div>
          </article>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-16">
          <div class="text-gray-400 text-6xl mb-4">📅</div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada kegiatan ditemukan</h3>
          <p class="text-gray-600 mb-6">
            <span v-if="searchQuery">Coba ubah kata kunci pencarian Anda.</span>
            <span v-else>Belum ada kegiatan untuk periode {{ periods[selectedPeriod].toLowerCase() }}.</span>
          </p>
          <button
            v-if="hasActiveFilters"
            @click="clearFilters"
            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-150"
          >
            Reset Filter
          </button>
        </div>

        <!-- Pagination -->
        <div v-if="events.data.length > 0 && (events.prev_page_url || events.next_page_url)" class="flex justify-center">
          <nav class="flex items-center space-x-2">
            <Link
              v-if="events.prev_page_url"
              :href="events.prev_page_url"
              class="px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150"
            >
              ← Sebelumnya
            </Link>
            
            <span class="px-4 py-2 text-gray-700">
              Halaman {{ events.current_page }} dari {{ events.last_page }}
            </span>
            
            <Link
              v-if="events.next_page_url"
              :href="events.next_page_url"
              class="px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150"
            >
              Selanjutnya →
            </Link>
          </nav>
        </div>
      </div>
    </div>
  </PublicLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'

const props = defineProps({
  events: Object,
  filters: Object,
  periods: Object,
})

const searchQuery = ref(props.filters.search || '')
const selectedPeriod = ref(props.filters.period || 'upcoming')

const hasActiveFilters = computed(() => {
  return searchQuery.value || selectedPeriod.value !== 'upcoming'
})

const search = () => {
  router.get(route('public.events.index'), {
    search: searchQuery.value,
    period: selectedPeriod.value,
  }, {
    preserveState: true,
    replace: true,
  })
}

const filterByPeriod = () => {
  router.get(route('public.events.index'), {
    search: searchQuery.value,
    period: selectedPeriod.value,
  }, {
    preserveState: true,
    replace: true,
  })
}

const clearFilters = () => {
  searchQuery.value = ''
  selectedPeriod.value = 'upcoming'
  router.get(route('public.events.index'))
}

const formatEventDate = (startDate, endDate) => {
  if (!startDate) return ''
  
  const start = new Date(startDate)
  const today = new Date()
  const diffTime = start - today
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
  
  if (diffDays < 0) {
    return 'Sudah berlalu'
  } else if (diffDays === 0) {
    return 'Hari ini'
  } else if (diffDays === 1) {
    return 'Besok'
  } else if (diffDays <= 7) {
    return `${diffDays} hari lagi`
  } else {
    return start.toLocaleDateString('id-ID', { month: 'short', day: 'numeric' })
  }
}

const formatDateRange = (startDate, endDate) => {
  if (!startDate) return ''
  
  const start = new Date(startDate)
  const startFormatted = start.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
  
  if (!endDate || startDate === endDate) {
    return startFormatted
  }
  
  const end = new Date(endDate)
  const endFormatted = end.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
  
  return `${startFormatted} - ${endFormatted}`
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>