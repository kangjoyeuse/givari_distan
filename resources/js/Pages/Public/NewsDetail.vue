<template>
  <PublicLayout>
    <Head :title="post.title" />
    
    <div>
      <!-- Breadcrumb -->
      <nav class="text-sm mb-6 text-gray-600">
        <Link :href="route('public.home')" class="hover:text-green-700">Beranda</Link>
        <span class="mx-2">›</span>
        <Link :href="route('public.news.index')" class="hover:text-green-700">Berita & Artikel</Link>
        <span class="mx-2">›</span>
        <span>{{ post.title }}</span>
      </nav>

      <!-- Article Header -->
      <div class="bg-white rounded-xl shadow-sm border p-8 mb-8">
        <div class="mb-4">
          <span :class="getTypeBadgeClass(post.type)" class="px-3 py-1 rounded-full text-sm font-medium">
            {{ getTypeLabel(post.type) }}
          </span>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
          {{ post.title }}
        </h1>
        <div class="flex flex-wrap items-center gap-4 text-gray-600 text-sm">
          <span class="flex items-center gap-1">
            📅 {{ formatDate(post.published_at) }}
          </span>
          <span class="flex items-center gap-1">
            👤 {{ post.author?.name || 'Admin' }}
          </span>
          <span v-if="post.excerpt" class="flex items-center gap-1">
            📝 {{ post.excerpt.length }} karakter ringkasan
          </span>
        </div>
      </div>

      <!-- Article Content -->
      <div class="bg-white rounded-xl shadow-sm border p-8 mb-8">
        <!-- Excerpt if available -->
        <div v-if="post.excerpt" class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
          <p class="text-green-800 font-medium italic">{{ post.excerpt }}</p>
        </div>
        
        <!-- Main Content -->
        <div class="prose max-w-none" v-html="post.content"></div>
      </div>

      <!-- Related Articles -->
      <div v-if="relatedPosts && relatedPosts.length > 0" class="bg-white rounded-xl shadow-sm border p-8 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Artikel Terkait</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <article 
            v-for="related in relatedPosts" 
            :key="related.id"
            class="group border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow"
          >
            <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg mb-4 flex items-center justify-center">
              <span class="text-3xl opacity-40">📄</span>
            </div>
            <h3 class="font-bold text-gray-900 mb-2 group-hover:text-green-700 transition-colors line-clamp-2">
              <Link :href="route('public.news.show', related.slug)">
                {{ related.title }}
              </Link>
            </h3>
            <p class="text-gray-600 text-sm line-clamp-2 mb-3">{{ related.excerpt }}</p>
            <div class="flex items-center justify-between text-xs text-gray-500">
              <span>{{ formatDate(related.published_at) }}</span>
              <Link 
                :href="route('public.news.show', related.slug)"
                class="text-green-600 hover:text-green-700 font-medium"
              >
                Baca →
              </Link>
            </div>
          </article>
        </div>
      </div>

      <!-- Navigation -->
      <div class="flex items-center justify-between">
        <Link 
          :href="route('public.news.index')" 
          class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
        >
          ← Kembali ke Daftar Berita
        </Link>
        
        <Link 
          :href="route('public.home')" 
          class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
        >
          🏠 Beranda
        </Link>
      </div>
    </div>
  </PublicLayout>
</template>

<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({
  post: Object,
  relatedPosts: Array
})

const getTypeBadgeClass = (type) => {
  const classes = {
    news: 'bg-blue-100 text-blue-800',
    article: 'bg-green-100 text-green-800',
    announcement: 'bg-yellow-100 text-yellow-800',
  }
  return classes[type] || classes.news
}

const getTypeLabel = (type) => {
  const labels = {
    news: '📰 Berita',
    article: '📝 Artikel',
    announcement: '📢 Pengumuman',
  }
  return labels[type] || 'Berita'
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}
</script>

<style scoped>
.prose {
  color: #374151;
  line-height: 1.75;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
  color: #111827;
  font-weight: bold;
  margin-top: 1.5rem;
  margin-bottom: 0.75rem;
}

.prose h1 { 
  font-size: 1.5rem;
}

.prose h2 { 
  font-size: 1.25rem;
}

.prose h3 { 
  font-size: 1.125rem;
}

.prose p {
  margin-bottom: 1rem;
}

.prose ul, .prose ol {
  margin-bottom: 1rem;
  padding-left: 1.5rem;
}

.prose li {
  margin-bottom: 0.5rem;
}

.prose a {
  color: #059669;
  text-decoration: underline;
}

.prose a:hover {
  color: #047857;
}

.prose blockquote {
  border-left: 4px solid #d1fae5;
  padding-left: 1rem;
  font-style: italic;
  color: #6b7280;
  margin: 1rem 0;
}

.prose img {
  border-radius: 0.5rem;
  box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
  margin: 1.5rem 0;
  max-width: 100%;
  height: auto;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>