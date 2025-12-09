<template>
  <PublicLayout>
    <Head title="Berita & Artikel" />
    
    <div>
      <!-- Header Section -->
      <div class="bg-gradient-to-r from-green-600 to-emerald-700 text-white py-16">
        <div class="text-center">
          <div class="text-5xl mb-4">📚</div>
          <h1 class="text-4xl font-bold mb-4">Berita & Artikel Terbaru</h1>
          <p class="text-xl text-green-100">Informasi terkini dan artikel seputar kegiatan pertanian</p>
        </div>
      </div>

      <!-- Filters Section -->
      <div class="py-8">
        <div class="bg-gray-50 rounded-lg p-6 mb-8">
          <div class="flex flex-wrap gap-4 items-center">
            <!-- Search -->
            <div class="flex-1 min-w-64">
              <input
                v-model="searchQuery"
                @input="search"
                type="text"
                placeholder="Cari berita atau artikel..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              />
            </div>
            
            <!-- Type Filter -->
            <div class="min-w-48">
              <select
                v-model="selectedType"
                @change="filterByType"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              >
                <option value="">Semua Jenis</option>
                <option v-for="(label, value) in types" :key="value" :value="value">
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

        <!-- Results Info -->
        <div class="mb-6">
          <p class="text-gray-600">
            Menampilkan {{ posts.data.length }} dari {{ posts.total }} 
            {{ selectedType ? types[selectedType].toLowerCase() : 'berita & artikel' }}
            <span v-if="searchQuery" class="font-medium">untuk "{{ searchQuery }}"</span>
          </p>
        </div>

        <!-- Posts Grid -->
        <div v-if="posts.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
          <article
            v-for="post in posts.data"
            :key="post.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group"
          >
            <!-- Featured Image -->
            <div v-if="post.cover?.url || post.featured_image" class="aspect-video overflow-hidden bg-gray-100">
              <img 
                :src="post.cover?.url || post.featured_image" 
                :alt="post.title"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
              />
            </div>
            <div v-else class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
              <span class="text-5xl opacity-30">📰</span>
            </div>

            <div class="p-6">
              <!-- Type Badge & Category -->
              <div class="flex items-center gap-2 mb-3 flex-wrap">
                <span
                  :class="getTypeBadgeClass(post.type)"
                  class="px-3 py-1 rounded-full text-xs font-semibold uppercase"
                >
                  {{ types[post.type] || 'Berita' }}
                </span>
                <span v-if="post.category" class="text-xs text-gray-500">
                  • {{ post.category.name }}
                </span>
              </div>

              <!-- Title -->
              <h3 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">
                <Link
                  :href="route('public.news.show', post.slug)"
                  class="hover:text-green-600 transition duration-150"
                >
                  {{ post.title }}
                </Link>
              </h3>

              <!-- Excerpt -->
              <p class="text-gray-600 mb-4 line-clamp-3 text-sm">
                {{ post.excerpt || 'Tidak ada ringkasan tersedia.' }}
              </p>

              <!-- Meta Info -->
              <div class="flex items-center justify-between text-sm text-gray-500 pt-4 border-t border-gray-100">
                <time :datetime="post.published_at" class="flex items-center gap-1">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  {{ formatDate(post.published_at) }}
                </time>
                <Link
                  :href="route('public.news.show', post.slug)"
                  class="text-green-600 hover:text-green-700 font-medium flex items-center gap-1"
                >
                  Baca 
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </Link>
              </div>
            </div>
          </article>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-16">
          <div class="text-gray-400 text-6xl mb-4">📰</div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada berita ditemukan</h3>
          <p class="text-gray-600 mb-6">
            <span v-if="searchQuery">Coba ubah kata kunci pencarian Anda.</span>
            <span v-else>Belum ada berita yang dipublikasikan saat ini.</span>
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
        <div v-if="posts.data.length > 0 && (posts.prev_page_url || posts.next_page_url)" class="flex justify-center">
          <nav class="flex items-center space-x-2">
            <Link
              v-if="posts.prev_page_url"
              :href="posts.prev_page_url"
              class="px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150"
            >
              ← Sebelumnya
            </Link>
            
            <span class="px-4 py-2 text-gray-700">
              Halaman {{ posts.current_page }} dari {{ posts.last_page }}
            </span>
            
            <Link
              v-if="posts.next_page_url"
              :href="posts.next_page_url"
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
  posts: Object,
  filters: Object,
  types: Object,
})

const searchQuery = ref(props.filters.search || '')
const selectedType = ref(props.filters.type || '')

const hasActiveFilters = computed(() => {
  return searchQuery.value || selectedType.value
})

const search = () => {
  router.get(route('public.news.index'), {
    search: searchQuery.value,
    type: selectedType.value,
  }, {
    preserveState: true,
    replace: true,
  })
}

const filterByType = () => {
  router.get(route('public.news.index'), {
    search: searchQuery.value,
    type: selectedType.value,
  }, {
    preserveState: true,
    replace: true,
  })
}

const clearFilters = () => {
  searchQuery.value = ''
  selectedType.value = ''
  router.get(route('public.news.index'))
}

const getTypeBadgeClass = (type) => {
  const classes = {
    berita: 'bg-blue-100 text-blue-800',
    artikel: 'bg-purple-100 text-purple-800',
    pengumuman: 'bg-yellow-100 text-yellow-800',
  }
  return classes[type] || classes.berita
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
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
