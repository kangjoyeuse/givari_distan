<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import VueApexCharts from 'vue3-apexcharts'

const props = defineProps({
  stats: Object,
  recentActivities: Array,
  weeklyStats: Object,
  monthlyData: Array,
  statusDistribution: Object,
})

// Chart Options - Monthly Trend
const monthlyChartOptions = computed(() => ({
  chart: {
    type: 'line',
    height: 350,
    toolbar: { show: false },
    zoom: { enabled: false }
  },
  colors: ['#10b981', '#3b82f6', '#f59e0b'],
  dataLabels: { enabled: false },
  stroke: {
    curve: 'smooth',
    width: 3
  },
  grid: {
    borderColor: '#f1f5f9',
    strokeDashArray: 4,
  },
  xaxis: {
    categories: props.monthlyData?.map(d => d.month) || [],
    labels: {
      style: { colors: '#64748b', fontSize: '12px' }
    }
  },
  yaxis: {
    labels: {
      style: { colors: '#64748b', fontSize: '12px' }
    }
  },
  legend: {
    position: 'top',
    horizontalAlign: 'right',
    labels: { colors: '#64748b' }
  },
  tooltip: {
    theme: 'light',
    y: {
      formatter: (value) => `${value} items`
    }
  }
}))

const monthlySeries = computed(() => [
  {
    name: 'Berita & Artikel',
    data: props.monthlyData?.map(d => d.posts) || []
  },
  {
    name: 'Kegiatan',
    data: props.monthlyData?.map(d => d.events) || []
  },
  {
    name: 'Pengaduan',
    data: props.monthlyData?.map(d => d.complaints) || []
  }
])

// Chart Options - Status Distribution (Donut)
const statusChartOptions = computed(() => ({
  chart: {
    type: 'donut',
    height: 300
  },
  labels: ['Pending', 'Diproses', 'Selesai', 'Ditolak'],
  colors: ['#fbbf24', '#3b82f6', '#10b981', '#ef4444'],
  legend: {
    position: 'bottom',
    labels: { colors: '#64748b' }
  },
  plotOptions: {
    pie: {
      donut: {
        size: '70%',
        labels: {
          show: true,
          total: {
            show: true,
            label: 'Total Pengaduan',
            fontSize: '14px',
            color: '#64748b'
          }
        }
      }
    }
  },
  dataLabels: {
    enabled: true,
    formatter: (val) => `${Math.round(val)}%`
  }
}))

const statusSeries = computed(() => [
  props.statusDistribution?.complaints?.pending || 0,
  props.statusDistribution?.complaints?.processed || 0,
  props.statusDistribution?.complaints?.resolved || 0,
  props.statusDistribution?.complaints?.rejected || 0,
])

const getStatusText = (status) => {
  const statusMap = {
    'pending': 'Pending',
    'processed': 'Diproses',
    'resolved': 'Selesai',
    'rejected': 'Ditolak',
    'published': 'Terbit',
    'draft': 'Draft'
  }
  return statusMap[status] || status
}

const refreshData = () => {
  router.reload({ only: ['stats', 'recentActivities', 'weeklyStats', 'monthlyData', 'statusDistribution'] })
}
</script>

<template>
  <Head title="Dashboard Administrator" />
  
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
          <p class="text-gray-600 mt-1">Sistem Informasi Dinas Pertanian Kabupaten Garut</p>
        </div>
        <button @click="refreshData" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Refresh Data
        </button>
      </div>
      
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Berita & Artikel -->
        <Link :href="route('admin.posts.index')" class="group">
          <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1">
            <div class="flex items-center justify-between text-white">
              <div>
                <p class="text-green-100 text-sm font-medium mb-1">Berita & Artikel</p>
                <h3 class="text-3xl font-bold">{{ stats?.posts || 0 }}</h3>
                <p class="text-green-100 text-xs mt-2">Total publikasi</p>
              </div>
              <div class="bg-white/20 p-3 rounded-lg">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
              </div>
            </div>
          </div>
        </Link>

        <!-- Kegiatan -->
        <Link :href="route('admin.events.index')" class="group">
          <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1">
            <div class="flex items-center justify-between text-white">
              <div>
                <p class="text-blue-100 text-sm font-medium mb-1">Kegiatan Dinas</p>
                <h3 class="text-3xl font-bold">{{ stats?.events || 0 }}</h3>
                <p class="text-blue-100 text-xs mt-2">Total kegiatan</p>
              </div>
              <div class="bg-white/20 p-3 rounded-lg">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
              </div>
            </div>
          </div>
        </Link>

        <!-- Program & Bantuan -->
        <Link :href="route('admin.programs.index')" class="group">
          <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1">
            <div class="flex items-center justify-between text-white">
              <div>
                <p class="text-purple-100 text-sm font-medium mb-1">Program & Bantuan</p>
                <h3 class="text-3xl font-bold">{{ stats?.programs || 0 }}</h3>
                <p class="text-purple-100 text-xs mt-2">Total program</p>
              </div>
              <div class="bg-white/20 p-3 rounded-lg">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2a5 5 0 00-5 5c0 1.5.7 2.9 1.8 3.8L12 22l3.2-11.2c1.1-.9 1.8-2.3 1.8-3.8a5 5 0 00-5-5z"/>
                </svg>
              </div>
            </div>
          </div>
        </Link>

        <!-- Pengaduan -->
        <Link :href="route('admin.complaints.index')" class="group">
          <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1">
            <div class="flex items-center justify-between text-white">
              <div>
                <p class="text-orange-100 text-sm font-medium mb-1">Pengaduan</p>
                <h3 class="text-3xl font-bold">{{ stats?.complaints || 0 }}</h3>
                <p class="text-orange-100 text-xs mt-2">
                  <span class="font-semibold">{{ stats?.complaintsPending || 0 }}</span> pending
                </p>
              </div>
              <div class="bg-white/20 p-3 rounded-lg">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
            </div>
          </div>
        </Link>
      </div>

      <!-- Quick Actions -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <Link :href="route('admin.posts.create')" class="flex flex-col items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors group">
            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
            </div>
            <span class="text-sm font-medium text-gray-700">Buat Berita</span>
          </Link>

          <Link :href="route('admin.events.create')" class="flex flex-col items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group">
            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </div>
            <span class="text-sm font-medium text-gray-700">Buat Kegiatan</span>
          </Link>

          <Link :href="route('admin.programs.create')" class="flex flex-col items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors group">
            <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
              </svg>
            </div>
            <span class="text-sm font-medium text-gray-700">Buat Program</span>
          </Link>

          <Link :href="route('admin.pages.create')" class="flex flex-col items-center p-4 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors group">
            <div class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
            </div>
            <span class="text-sm font-medium text-gray-700">Buat Halaman</span>
          </Link>
        </div>
      </div>

      <!-- Charts Row -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Monthly Trend Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Tren Bulanan (6 Bulan Terakhir)</h3>
          <VueApexCharts 
            type="line" 
            height="350" 
            :options="monthlyChartOptions" 
            :series="monthlySeries"
          />
        </div>

        <!-- Status Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Pengaduan</h3>
          <VueApexCharts 
            type="donut" 
            height="300" 
            :options="statusChartOptions" 
            :series="statusSeries"
          />
        </div>
      </div>

      <!-- Recent Activities and Weekly Stats -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activities -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
              <h3 class="text-lg font-semibold text-gray-900">Aktivitas Terkini</h3>
            </div>
            <div class="p-6">
              <div v-if="recentActivities && recentActivities.length > 0" class="space-y-4">
                <div v-for="(activity, index) in recentActivities" :key="index" class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center" :class="activity.badge">
                      <svg v-if="activity.type === 'post'" class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                      </svg>
                      <svg v-else class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900">{{ activity.activity }}</p>
                    <div class="flex items-center mt-1 space-x-2">
                      <p class="text-xs text-gray-500">{{ activity.user }}</p>
                      <span class="text-gray-300">•</span>
                      <p class="text-xs text-gray-500">{{ activity.time }}</p>
                    </div>
                  </div>
                  <div class="flex-shrink-0">
                    <span class="inline-flex px-2.5 py-1 text-xs font-medium text-white rounded-full" :class="activity.badge">
                      {{ getStatusText(activity.status) }}
                    </span>
                  </div>
                </div>
              </div>
              <div v-else class="text-center py-8 text-gray-500">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-sm">Belum ada aktivitas terkini</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Weekly Stats -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
          <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Statistik Minggu Ini</h3>
          </div>
          <div class="p-6 space-y-5">
            <!-- Berita & Artikel -->
            <div>
              <div class="flex justify-between items-center mb-2">
                <div class="flex items-center">
                  <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                  <span class="text-sm font-medium text-gray-700">Berita & Artikel</span>
                </div>
                <span class="text-sm font-bold text-gray-900">{{ weeklyStats?.posts?.count || 0 }}</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-green-500 h-2.5 rounded-full transition-all duration-500" :style="`width: ${weeklyStats?.posts?.percentage || 0}%`"></div>
              </div>
            </div>

            <!-- Kegiatan -->
            <div>
              <div class="flex justify-between items-center mb-2">
                <div class="flex items-center">
                  <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                  <span class="text-sm font-medium text-gray-700">Kegiatan</span>
                </div>
                <span class="text-sm font-bold text-gray-900">{{ weeklyStats?.events?.count || 0 }}</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-blue-500 h-2.5 rounded-full transition-all duration-500" :style="`width: ${weeklyStats?.events?.percentage || 0}%`"></div>
              </div>
            </div>

            <!-- Program & Bantuan -->
            <div>
              <div class="flex justify-between items-center mb-2">
                <div class="flex items-center">
                  <div class="w-3 h-3 bg-purple-500 rounded-full mr-2"></div>
                  <span class="text-sm font-medium text-gray-700">Program & Bantuan</span>
                </div>
                <span class="text-sm font-bold text-gray-900">{{ weeklyStats?.programs?.count || 0 }}</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-purple-500 h-2.5 rounded-full transition-all duration-500" :style="`width: ${weeklyStats?.programs?.percentage || 0}%`"></div>
              </div>
            </div>

            <!-- Pengaduan -->
            <div>
              <div class="flex justify-between items-center mb-2">
                <div class="flex items-center">
                  <div class="w-3 h-3 bg-orange-500 rounded-full mr-2"></div>
                  <span class="text-sm font-medium text-gray-700">Pengaduan</span>
                </div>
                <span class="text-sm font-bold text-gray-900">{{ weeklyStats?.complaints?.count || 0 }}</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-orange-500 h-2.5 rounded-full transition-all duration-500" :style="`width: ${weeklyStats?.complaints?.percentage || 0}%`"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
