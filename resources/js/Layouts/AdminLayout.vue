<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const open = ref(false)
const userMenuOpen = ref(false)

const logout = () => {
  router.post(route('logout'))
}

const nav = [
  {
    title: 'Dashboard',
    items: [
      { label: 'Beranda', route: 'admin.dashboard', icon: 'home' },
    ],
  },
  {
    title: 'Manajemen Konten',
    items: [
      { label: 'Berita & Artikel', route: 'admin.posts.index', icon: 'newspaper' },
      { label: 'Halaman Statis', route: 'admin.pages.index', icon: 'document' },
      { label: 'Kegiatan Dinas', route: 'admin.events.index', icon: 'calendar' },
      { label: 'Program & Bantuan', route: 'admin.programs.index', icon: 'hand-raised' },
      { label: 'Media Library', route: 'admin.media.index', icon: 'photo' },
    ],
  },
  {
    title: 'Layanan Publik',
    items: [
      { label: 'Pengaduan', route: 'admin.complaints.index', icon: 'megaphone' },
    ],
  },
  {
    title: 'Sistem',
    items: [
      { label: 'Banner Slider', route: 'admin.banners.index', icon: 'photo' },
      { label: 'Menu Builder', route: 'admin.menus.index', icon: 'document-text' },
      { label: 'Manajemen User', route: 'admin.users.index', icon: 'users' },
      { label: 'Pengaturan', route: 'admin.settings.index', icon: 'cog' },
    ],
  },
]

// Heroicons mapping
const iconMap = {
  'home': 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
  'newspaper': 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z',
  'document': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
  'calendar': 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
  'hand-raised': 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z',
  'megaphone': 'M7 4V2a1 1 0 011-1h1a1 1 0 011 1v2h3a1 1 0 011 1v1h1a2 2 0 012 2v6a2 2 0 01-2 2h-1v1a1 1 0 01-1 1H9a1 1 0 01-1-1v-1H7a1 1 0 01-1-1V5a1 1 0 011-1z',
  'photo': 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
  'users': 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
  'chart-bar': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
  'cog': 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
  'document-text': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'
}
</script>

<template>
  <div class="min-h-screen bg-gray-50" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-100 shadow-lg transition-transform duration-300 ease-in-out lg:translate-x-0 flex flex-col" :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
      <!-- Logo Area -->
      <div class="p-4 border-b border-gray-200 flex-shrink-0">
        <Link :href="route('admin.dashboard')" class="flex items-center">
          <div class="flex items-center">
            <svg class="w-8 h-8 text-green-600 mr-3" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
            <div>
              <h4 class="text-lg font-bold text-gray-800 mb-0">Distan Garut</h4>
              <small class="text-gray-600">Sistem Informasi</small>
            </div>
          </div>
        </Link>
      </div>

      <!-- Navigation -->
      <nav class="p-3 overflow-y-auto flex-1">
        <template v-for="group in nav" :key="group.title">
          <div class="mb-4">
            <h6 class="px-2 py-1 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ group.title }}</h6>
            <ul class="mt-2 space-y-1">
              <li v-for="item in group.items" :key="item.route">
                <Link 
                  :href="route(item.route)" 
                  class="flex items-center gap-3 px-5 py-3 text-sm text-gray-700 rounded-lg mx-2 transition-all duration-200 hover:bg-green-600 hover:text-white group"
                  :class="route().current(item.route) ? 'bg-green-600 text-white font-medium' : ''">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="iconMap[item.icon]"/>
                  </svg>
                  <span>{{ item.label }}</span>
                </Link>
              </li>
            </ul>
          </div>
        </template>
      </nav>
    </div>

    <!-- Main Content -->
    <div class="lg:ml-64">
      <!-- Header -->
      <nav class="bg-gradient-to-r from-green-700 to-green-800 text-white shadow-lg rounded-none lg:rounded-lg lg:m-5 lg:mb-6">
        <div class="px-6 py-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <button 
                class="lg:hidden -ml-2 mr-3 inline-flex h-10 w-10 items-center justify-center rounded-md text-white hover:bg-white/10 transition-colors"
                @click="open = !open" 
                aria-label="Toggle sidebar">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
              </button>
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                <span class="font-semibold">Beranda</span>
              </div>
            </div>
            
            <!-- Header Actions -->
            <div class="flex items-center space-x-4">
              <!-- Notifications -->
              <div class="relative">
                <button class="relative p-2 text-white hover:bg-white/10 rounded-lg transition-colors">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM8.5 17L12 13.5 15.5 17H8.5zM3 12h18"/>
                  </svg>
                  <span class="absolute -top-1 -right-1 bg-yellow-500 text-xs text-white rounded-full w-5 h-5 flex items-center justify-center">3</span>
                </button>
              </div>
              
              <!-- User Menu -->
              <div class="relative">
                <button 
                  @click="userMenuOpen = !userMenuOpen"
                  class="flex items-center text-white hover:bg-white/10 rounded-lg px-3 py-2 transition-colors">
                  <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                  </svg>
                  <span class="text-sm font-medium">{{ $page.props.auth?.user?.name || 'Admin' }}</span>
                  <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                  </svg>
                </button>
                
                <!-- Dropdown Menu -->
                <div 
                  v-show="userMenuOpen"
                  @click.away="userMenuOpen = false"
                  class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50">
                  <div class="px-4 py-2 border-b">
                    <p class="text-sm font-medium text-gray-900">{{ $page.props.auth?.user?.name || 'Admin' }}</p>
                    <p class="text-xs text-gray-500">{{ $page.props.auth?.user?.email || '' }}</p>
                  </div>
                  <Link :href="route('profile.edit')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profile
                  </Link>
                  <button 
                    @click="logout"
                    class="w-full text-left px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </nav>

      <!-- Page Content -->
      <main class="px-5 pb-8">
        <slot />
      </main>
    </div>

    <!-- Mobile Overlay -->
    <div v-if="open" class="fixed inset-0 z-40 bg-black/30 lg:hidden" @click="open = false"></div>
  </div>
</template>

<style scoped>
</style>
