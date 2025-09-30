<template>
  <GuestLayout>
    <Head title="Daftar Kegiatan" />
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-green-50">
      <!-- Header -->
      <header class="bg-white shadow-lg border-b-4 border-blue-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
          <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Daftar Kegiatan</h1>
            <p class="text-lg text-gray-600">Temukan berbagai kegiatan menarik yang akan datang</p>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
          <div class="bg-white rounded-xl shadow-lg p-6 text-center transform hover:scale-105 transition-all duration-300">
            <div class="text-3xl font-bold text-blue-600 mb-2">{{ events.total }}</div>
            <div class="text-gray-600">Total Kegiatan</div>
          </div>
          <div class="bg-white rounded-xl shadow-lg p-6 text-center transform hover:scale-105 transition-all duration-300">
            <div class="text-3xl font-bold text-green-600 mb-2">{{ thisMonthCount }}</div>
            <div class="text-gray-600">Bulan Ini</div>
          </div>
          <div class="bg-white rounded-xl shadow-lg p-6 text-center transform hover:scale-105 transition-all duration-300">
            <div class="text-3xl font-bold text-purple-600 mb-2">150+</div>
            <div class="text-gray-600">Peserta Terdaftar</div>
          </div>
        </div>

        <!-- Activities Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div
            v-for="event in events.data"
            :key="event.id"
            class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300"
          >
            <div class="h-48 overflow-hidden bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
              <img
                v-if="event.image"
                :src="event.image"
                :alt="event.title"
                class="w-full h-full object-cover hover:scale-110 transition-transform duration-500"
              />
              <span v-else class="text-5xl opacity-30">📅</span>
            </div>
            <div class="p-6">
              <div class="flex items-center justify-between mb-3">
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                  {{ formatDate(event.start_date) }}
                </span>
              </div>
              <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">{{ event.title }}</h3>
              <div class="flex items-center mb-3">
                <svg class="w-5 h-5 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-gray-600 text-sm">{{ event.location }}</span>
              </div>
              <p class="text-gray-700 mb-4 line-clamp-3">{{ event.description }}</p>
              <Link
                :href="route('public.events.show', event.slug)"
                class="w-full block bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 text-center"
              >
                Detail Kegiatan
              </Link>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="events.last_page > 1" class="text-center mt-12">
          <button
            v-if="events.next_page_url"
            @click="loadMore"
            class="bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-semibold py-3 px-8 rounded-lg transition-all duration-300 transform hover:scale-105"
          >
            Muat Lebih Banyak
          </button>
        </div>
      </main>

      <!-- Footer -->
      <footer class="bg-gray-800 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <div class="text-center">
            <p>© {{ new Date().getFullYear() }} Dinas Pertanian. Semua hak dilindungi.</p>
            <p class="mt-2 text-gray-400">Tetap terhubung dengan kegiatan terbaru di komunitas Anda</p>
          </div>
        </div>
      </footer>
    </div>
  </GuestLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { computed } from 'vue'

const props = defineProps({
  events: Object
})

const thisMonthCount = computed(() => {
  const now = new Date()
  return props.events.data.filter(e => {
    const d = new Date(e.start_date)
    return d.getMonth() === now.getMonth() && d.getFullYear() === now.getFullYear()
  }).length
})

function formatDate(date) {
  if (!date) return ''
  return new Date(date).toLocaleDateString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

function loadMore() {
  if (props.events.next_page_url) {
    router.get(props.events.next_page_url, {}, { preserveState: true, preserveScroll: true })
  }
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