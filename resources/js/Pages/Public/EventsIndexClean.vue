<template>
  <PublicLayout>
    <Head title="Kegiatan Dinas" />
    
    <div>
      <!-- Header Section -->
      <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white py-12 -mx-4 -mt-6">
        <div class="max-w-6xl mx-auto px-4">
          <div class="text-center">
            <h1 class="text-3xl font-bold mb-2">Kegiatan Dinas Pertanian</h1>
            <p class="text-blue-100">Agenda kegiatan dan program dinas pertanian</p>
          </div>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="py-8 bg-gray-50 -mx-4">
        <div class="max-w-6xl mx-auto px-4">
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div class="bg-white rounded-lg p-4 shadow-sm">
              <div class="text-2xl font-bold text-blue-600">{{ stats?.total || events?.total || 0 }}</div>
              <div class="text-sm text-gray-600">Total Kegiatan</div>
            </div>
            <div class="bg-white rounded-lg p-4 shadow-sm">
              <div class="text-2xl font-bold text-green-600">{{ stats?.thisMonth || thisMonthCount }}</div>
              <div class="text-sm text-gray-600">Bulan Ini</div>
            </div>
            <div class="bg-white rounded-lg p-4 shadow-sm">
              <div class="text-2xl font-bold text-orange-600">{{ stats?.upcoming || upcomingCount }}</div>
              <div class="text-sm text-gray-600">Akan Datang</div>
            </div>
            <div class="bg-white rounded-lg p-4 shadow-sm">
              <div class="text-2xl font-bold text-purple-600">{{ stats?.past || pastCount }}</div>
              <div class="text-sm text-gray-600">Selesai</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="py-6 bg-white border-b -mx-4">
        <div class="max-w-6xl mx-auto px-4">
          <div class="flex flex-wrap gap-4 items-center justify-between">
            <!-- Period Filter -->
            <div class="flex gap-2">
              <button
                v-for="(label, key) in periods"
                :key="key"
                @click="filterByPeriod(key)"
                :class="[
                  'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                  filters?.period === key
                    ? 'bg-blue-600 text-white'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                ]"
              >
                {{ label }}
              </button>
            </div>

            <!-- Search -->
            <div class="flex-1 max-w-md">
              <input
                v-model="searchQuery"
                @input="search"
                type="text"
                placeholder="Cari kegiatan..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
          </div>
        </div>
      </div>

      <!-- Events List -->
      <div class="py-8">
        <div v-if="events?.data && events.data.length > 0" class="space-y-4">
          <!-- Upcoming Events (Prioritized) -->
          <div v-if="upcomingEvents.length > 0 && filters?.period === 'upcoming'" class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
              🔥 Kegiatan Mendatang
              <span class="ml-2 bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">{{ upcomingEvents.length }}</span>
            </h2>
            <div class="grid gap-4">
              <div
                v-for="event in upcomingEvents"
                :key="'upcoming-' + event.id"
                class="bg-gradient-to-r from-blue-50 to-green-50 border border-blue-200 rounded-lg p-6 hover:shadow-md transition-shadow"
              >
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                      <span class="bg-blue-600 text-white text-xs px-3 py-1 rounded-full font-medium">
                        AKAN DATANG
                      </span>
                      <span class="text-sm text-gray-600">
                        {{ formatDateRange(event.start_date, event.end_date) }}
                      </span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ event.title }}</h3>
                    <div class="flex items-center gap-4 text-sm text-gray-600 mb-3">
                      <span class="flex items-center gap-1">
                        📍 {{ event.location || 'Lokasi TBA' }}
                      </span>
                      <span class="flex items-center gap-1">
                        ⏰ {{ formatTime(event.start_date) }}
                      </span>
                    </div>
                    <p class="text-gray-700 line-clamp-2">{{ event.description }}</p>
                  </div>
                  <div class="text-right ml-4">
                    <div class="text-2xl font-bold text-blue-600">{{ getDaysUntil(event.start_date) }}</div>
                    <div class="text-xs text-gray-500">hari lagi</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- All Events List -->
          <div v-if="displayEvents.length > 0">
            <h2 v-if="filters?.period !== 'upcoming'" class="text-xl font-bold text-gray-900 mb-4">
              {{ getPeriodTitle() }}
            </h2>
            <div class="grid gap-3">
              <div
                v-for="event in displayEvents"
                :key="event.id"
                :class="[
                  'border rounded-lg p-4 hover:shadow-sm transition-all',
                  getEventStatusClass(event)
                ]"
              >
                <div class="flex items-center justify-between">
                  <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                      <span :class="getStatusBadgeClass(event)" class="text-xs px-2 py-1 rounded-full font-medium">
                        {{ getEventStatus(event) }}
                      </span>
                      <span class="text-sm font-medium text-gray-900">
                        {{ formatDateRange(event.start_date, event.end_date) }}
                      </span>
                    </div>
                    
                    <h3 class="font-bold text-gray-900 mb-2">{{ event.title }}</h3>
                    
                    <div class="flex items-center gap-4 text-sm text-gray-600 mb-2">
                      <span class="flex items-center gap-1">
                        📍 {{ event.location || 'Lokasi TBA' }}
                      </span>
                      <span class="flex items-center gap-1">
                        ⏰ {{ formatTime(event.start_date) }}
                      </span>
                    </div>
                    
                    <p class="text-gray-700 text-sm line-clamp-2">{{ event.description }}</p>
                  </div>
                  
                  <!-- Quick Info -->
                  <div class="text-right ml-4">
                    <div v-if="isUpcoming(event)" class="text-lg font-bold text-blue-600">
                      {{ getDaysUntil(event.start_date) }}
                    </div>
                    <div v-else-if="isOngoing(event)" class="text-lg font-bold text-green-600">
                      BERLANGSUNG
                    </div>
                    <div v-else class="text-lg font-bold text-gray-400">
                      SELESAI
                    </div>
                    <div class="text-xs text-gray-500">
                      {{ isUpcoming(event) ? 'hari lagi' : isOngoing(event) ? 'sedang berlangsung' : 'telah selesai' }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-16">
          <div class="text-gray-400 text-6xl mb-4">📅</div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada kegiatan ditemukan</h3>
          <p class="text-gray-600 mb-6">
            <span v-if="searchQuery">Coba ubah kata kunci pencarian Anda.</span>
            <span v-else>Belum ada kegiatan untuk periode ini.</span>
          </p>
          <button
            v-if="hasActiveFilters"
            @click="clearFilters"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-150"
          >
            Reset Filter
          </button>
        </div>

        <!-- Pagination -->
        <div v-if="events?.data && events.data.length > 0 && (events.prev_page_url || events.next_page_url)" class="flex justify-center mt-8">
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
  stats: Object,
})

const searchQuery = ref(props.filters?.search || '')

const hasActiveFilters = computed(() => {
  return searchQuery.value || (props.filters?.period && props.filters.period !== 'upcoming')
})

const upcomingEvents = computed(() => {
  if (!props.events?.data) return []
  return props.events.data.filter(event => isUpcoming(event)).slice(0, 3)
})

const displayEvents = computed(() => {
  if (!props.events?.data) return []
  if (props.filters?.period === 'upcoming') {
    return props.events.data.filter(event => !isUpcoming(event) || upcomingEvents.value.length === 0)
  }
  return props.events.data
})

// Computed stats for backward compatibility
const thisMonthCount = computed(() => {
  if (!props.events?.data) return 0
  const now = new Date()
  return props.events.data.filter(e => {
    const d = new Date(e.start_date)
    return d.getMonth() === now.getMonth() && d.getFullYear() === now.getFullYear()
  }).length
})

const upcomingCount = computed(() => {
  if (!props.events?.data) return 0
  return props.events.data.filter(event => isUpcoming(event)).length
})

const pastCount = computed(() => {
  if (!props.events?.data) return 0
  return props.events.data.filter(event => !isUpcoming(event) && !isOngoing(event)).length
})

const search = () => {
  router.get(route('public.events.index'), {
    search: searchQuery.value,
    period: props.filters?.period || 'upcoming',
  }, {
    preserveState: true,
    replace: true,
  })
}

const filterByPeriod = (period) => {
  router.get(route('public.events.index'), {
    search: searchQuery.value,
    period: period,
  }, {
    preserveState: true,
    replace: true,
  })
}

const clearFilters = () => {
  searchQuery.value = ''
  router.get(route('public.events.index'))
}

const isUpcoming = (event) => {
  return new Date(event.start_date) > new Date()
}

const isOngoing = (event) => {
  const now = new Date()
  const start = new Date(event.start_date)
  const end = new Date(event.end_date || event.start_date)
  return start <= now && now <= end
}

const getDaysUntil = (date) => {
  const diff = new Date(date) - new Date()
  return Math.ceil(diff / (1000 * 60 * 60 * 24))
}

const formatDateRange = (startDate, endDate) => {
  if (!startDate) return ''
  
  const start = new Date(startDate)
  const end = endDate ? new Date(endDate) : null
  
  const options = { day: 'numeric', month: 'short', year: 'numeric' }
  
  if (!end || start.toDateString() === end.toDateString()) {
    return start.toLocaleDateString('id-ID', options)
  }
  
  return `${start.toLocaleDateString('id-ID', options)} - ${end.toLocaleDateString('id-ID', options)}`
}

const formatTime = (date) => {
  if (!date) return ''
  return new Date(date).toLocaleTimeString('id-ID', { 
    hour: '2-digit', 
    minute: '2-digit' 
  })
}

const getEventStatus = (event) => {
  if (isOngoing(event)) return 'BERLANGSUNG'
  if (isUpcoming(event)) return 'AKAN DATANG'
  return 'SELESAI'
}

const getStatusBadgeClass = (event) => {
  if (isOngoing(event)) return 'bg-green-100 text-green-800'
  if (isUpcoming(event)) return 'bg-blue-100 text-blue-800'
  return 'bg-gray-100 text-gray-800'
}

const getEventStatusClass = (event) => {
  if (isOngoing(event)) return 'bg-green-50 border-green-200'
  if (isUpcoming(event)) return 'bg-blue-50 border-blue-200'
  return 'bg-gray-50 border-gray-200'
}

const getPeriodTitle = () => {
  const periodMap = {
    upcoming: '🔜 Kegiatan Mendatang',
    this_month: '📅 Kegiatan Bulan Ini',
    past: '📋 Kegiatan Sebelumnya',
    ongoing: '🟢 Kegiatan Berlangsung',
    all: '📊 Semua Kegiatan'
  }
  return periodMap[props.filters?.period] || 'Kegiatan'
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
</style>