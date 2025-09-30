<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head } from '@inertiajs/vue3'

const props = defineProps({
  stats: { 
    type: Object, 
    default: () => ({
      posts: 48,
      events: 24,
      complaints: 8,
      visitors: 12540
    }) 
  },
  recentActivities: {
    type: Array,
    default: () => [
      {
        activity: 'Pengajuan bantuan pupuk',
        user: 'Petani Sukatani',
        time: '2 menit lalu',
        status: 'pending',
        badge: 'bg-yellow-500'
      },
      {
        activity: 'Pendaftaran kelompok tani baru',
        user: 'Kelompok Tani Maju',
        time: '15 menit lalu',
        status: 'approved',
        badge: 'bg-green-500'
      },
      {
        activity: 'Pengajuan izin pertanian',
        user: 'Petani Widya',
        time: '1 jam lalu',
        status: 'processing',
        badge: 'bg-blue-500'
      },
      {
        activity: 'Posting berita baru',
        user: 'Admin Kominfo',
        time: '2 jam lalu',
        status: 'published',
        badge: 'bg-green-500'
      },
    ]
  },
  weeklyStats: {
    type: Object,
    default: () => ({
      bantuan: { count: 42, percentage: 75 },
      petani: { count: 18, percentage: 45 },
      berita: { count: 5, percentage: 30 },
      keluhan: { count: 8, percentage: 20 }
    })
  }
})

const getStatusText = (status) => {
  const statusMap = {
    'pending': 'Pending',
    'approved': 'Disetujui',
    'processing': 'Diproses',
    'published': 'Terbit'
  }
  return statusMap[status] || status
}
</script>

<template>
  <Head title="Dashboard Administrator" />
  
  <AdminLayout>
    <!-- Dashboard Content -->
    <div class="space-y-6">
      <h2 class="text-2xl font-bold text-gray-900 mb-6">Dashboard Administrator</h2>
      
      <!-- User Info Card -->
      <div class="bg-gradient-to-r from-green-500 to-green-700 text-white p-6 rounded-xl shadow-lg">
        <div class="flex items-center justify-between">
          <div>
            <h4 class="text-xl font-semibold mb-2">Selamat Datang, Administrator</h4>
            <p class="text-green-100">Sistem Informasi Dinas Pertanian Kabupaten Garut</p>
          </div>
          <div class="text-right">
            <button class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
              </svg>
              Refresh Data
            </button>
          </div>
        </div>
      </div>
      
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Petani Terdaftar -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
          <div class="text-center">
            <div class="flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mx-auto mb-4">
              <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ stats.visitors?.toLocaleString() || '12,540' }}</h3>
            <p class="text-gray-600 text-sm">Petani Terdaftar</p>
          </div>
        </div>

        <!-- Komoditas -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
          <div class="text-center">
            <div class="flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mx-auto mb-4">
              <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2a5 5 0 00-5 5c0 1.5.7 2.9 1.8 3.8L12 22l3.2-11.2c1.1-.9 1.8-2.3 1.8-3.8a5 5 0 00-5-5z"/>
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ stats.events || '24' }}</h3>
            <p class="text-gray-600 text-sm">Komoditas</p>
          </div>
        </div>

        <!-- Kelompok Tani -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
          <div class="text-center">
            <div class="flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mx-auto mb-4">
              <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">156</h3>
            <p class="text-gray-600 text-sm">Kelompok Tani</p>
          </div>
        </div>

        <!-- Berita Terbit -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
          <div class="text-center">
            <div class="flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mx-auto mb-4">
              <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ stats.posts || '48' }}</h3>
            <p class="text-gray-600 text-sm">Berita Terbit</p>
          </div>
        </div>
      </div>

      <!-- Recent Activities and Weekly Stats -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activities -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
              <h5 class="text-lg font-semibold text-gray-900">Aktivitas Terkini</h5>
            </div>
            <div class="p-6">
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="bg-green-600 text-white">
                      <th class="px-4 py-3 text-left text-sm font-medium rounded-l-lg">Aktivitas</th>
                      <th class="px-4 py-3 text-left text-sm font-medium">Pengguna</th>
                      <th class="px-4 py-3 text-left text-sm font-medium">Waktu</th>
                      <th class="px-4 py-3 text-left text-sm font-medium rounded-r-lg">Status</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="activity in recentActivities" :key="activity.activity" class="hover:bg-gray-50">
                      <td class="px-4 py-3 text-sm text-gray-900">{{ activity.activity }}</td>
                      <td class="px-4 py-3 text-sm text-gray-600">{{ activity.user }}</td>
                      <td class="px-4 py-3 text-sm text-gray-600">{{ activity.time }}</td>
                      <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-1 text-xs font-medium text-white rounded-full" :class="activity.badge">
                          {{ getStatusText(activity.status) }}
                        </span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Weekly Stats -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
          <div class="p-6 border-b border-gray-100">
            <h5 class="text-lg font-semibold text-gray-900">Statistik Minggu Ini</h5>
          </div>
          <div class="p-6 space-y-4">
            <!-- Pengajuan Bantuan -->
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm text-gray-600">Pengajuan Bantuan</span>
                <span class="text-sm font-semibold text-gray-900">{{ weeklyStats.bantuan.count }}</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-green-500 h-2 rounded-full transition-all duration-300" :style="`width: ${weeklyStats.bantuan.percentage}%`"></div>
              </div>
            </div>

            <!-- Pendaftaran Petani -->
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm text-gray-600">Pendaftaran Petani</span>
                <span class="text-sm font-semibold text-gray-900">{{ weeklyStats.petani.count }}</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-500 h-2 rounded-full transition-all duration-300" :style="`width: ${weeklyStats.petani.percentage}%`"></div>
              </div>
            </div>

            <!-- Berita Terbit -->
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm text-gray-600">Berita Terbit</span>
                <span class="text-sm font-semibold text-gray-900">{{ weeklyStats.berita.count }}</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-yellow-500 h-2 rounded-full transition-all duration-300" :style="`width: ${weeklyStats.berita.percentage}%`"></div>
              </div>
            </div>

            <!-- Keluhan Masuk -->
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm text-gray-600">Keluhan Masuk</span>
                <span class="text-sm font-semibold text-gray-900">{{ weeklyStats.keluhan.count }}</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-red-500 h-2 rounded-full transition-all duration-300" :style="`width: ${weeklyStats.keluhan.percentage}%`"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<style scoped>
</style>
