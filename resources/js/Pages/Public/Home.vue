
<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  posts: { type: Array, default: () => [] },
  events: { type: Array, default: () => [] },
})

const featured = computed(() => props.posts?.[0] || null)
const restPosts = computed(() => (props.posts || []).slice(1, 4))
const recentEvents = computed(() => (props.events || []).slice(0, 3))

// Maps configuration
const dinasLocation = {
  name: 'Dinas Pertanian Kabupaten Garut',
  lat: -7.2035522,
  lng: 107.8867642,
  address: 'Jl. Pembangunan Tarogong No.183, Sukajaya, Kec. Tarogong Kidul, Kabupaten Garut, Jawa Barat 44154',
  phone: '+62 262 123456',
  email: 'info@distan.garut.go.id',
}

const googleMapsUrl = `https://www.google.com/maps/?q=${dinasLocation.lat},${dinasLocation.lng}`
const directionsUrl = `https://www.google.com/maps/dir/?api=1&destination=${dinasLocation.lat},${dinasLocation.lng}`
const googleMapsEmbedUrl = `https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.8273!2d${dinasLocation.lng}!3d${dinasLocation.lat}!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1sDinas%20Pertanian%20Kabupaten%20Garut!2s${dinasLocation.address.replace(/,/g, '%2C').replace(/ /g, '%20')}!5e0!3m2!1sid!2sid!4v$(Date.now())`
</script>



<template>
  <PublicLayout>
    <Head title="Beranda - Portal Dinas Pertanian" />

    <!-- Hero Section with Stats -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-green-600 via-emerald-600 to-teal-700 text-white shadow-2xl mb-12">
      <div class="absolute inset-0 -z-10">
        <div class="absolute -left-32 -bottom-20 w-96 h-96 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -right-20 -top-16 w-80 h-80 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-white/5 blur-xl"></div>
      </div>
      
      <div class="relative px-6 py-16 lg:px-8 lg:py-24">
        <div class="mx-auto max-w-4xl text-center">
          <div class="mb-6">
            <span class="inline-block text-6xl mb-4">🌾</span>
          </div>
          <h1 class="text-4xl md:text-6xl font-bold leading-tight tracking-tight">
            Portal <span class="text-green-200">Dinas Pertanian</span>
          </h1>
          <p class="mt-6 text-xl text-green-100 max-w-2xl mx-auto leading-relaxed">
            Pusat informasi resmi untuk program pertanian, berita terkini, dan layanan masyarakat sektor pertanian daerah.
          </p>
          
          <!-- CTA Buttons -->
          <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
            <Link :href="route('public.programs')" 
                  class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-white text-green-700 font-bold text-lg hover:bg-green-50 hover:scale-105 transition-all duration-200 shadow-lg">
              <span class="mr-2">🎯</span> Lihat Program
            </Link>
            <Link :href="route('public.about')" 
                  class="inline-flex items-center justify-center px-8 py-4 rounded-xl border-2 border-white/70 text-white font-bold text-lg hover:bg-white/10 hover:scale-105 transition-all duration-200">
              <span class="mr-2">📖</span> Tentang Kami
            </Link>
          </div>

          <!-- Quick Stats -->
          <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center">
              <div class="text-3xl font-bold text-white">{{ posts?.length || 0 }}</div>
              <div class="text-green-200 text-sm">Berita & Artikel</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-white">{{ events?.length || 0 }}</div>
              <div class="text-green-200 text-sm">Kegiatan</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-white">24/7</div>
              <div class="text-green-200 text-sm">Layanan Online</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-white">100%</div>
              <div class="text-green-200 text-sm">Transparan</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Main Content Grid -->
    <div class="pb-16">
      <div class="grid lg:grid-cols-3 gap-12">
        
        <!-- Left Column: Featured & News -->
        <div class="lg:col-span-2 space-y-10">
          
          <!-- Featured Post -->
          <div v-if="featured" class="group">
            <div class="flex items-center gap-3 mb-6">
              <h2 class="text-2xl font-bold text-gray-900">🔥 Berita Utama</h2>
              <div class="flex-1 h-0.5 bg-gradient-to-r from-green-500 to-transparent"></div>
            </div>
            
            <div class="relative overflow-hidden rounded-2xl bg-white border border-gray-200 shadow-lg hover:shadow-xl transition-all duration-300 group-hover:scale-[1.02]">
              <!-- Featured Image or Placeholder -->
              <div v-if="featured.cover?.url || featured.featured_image" class="aspect-video bg-gray-100 overflow-hidden">
                <img :src="featured.cover?.url || featured.featured_image" 
                     :alt="featured.title" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
              </div>
              <div v-else class="aspect-video bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center">
                <span class="text-6xl opacity-50">📰</span>
              </div>
              
              <div class="p-8">
                <div class="flex items-center gap-2 text-sm mb-3">
                  <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold uppercase text-xs">
                    {{ featured.type === 'berita' ? 'Berita' : featured.type === 'artikel' ? 'Artikel' : 'Pengumuman' }}
                  </span>
                  <span v-if="featured.category" class="text-gray-500">• {{ featured.category.name }}</span>
                  <span class="text-gray-500">• {{ new Date(featured.published_at).toLocaleDateString('id-ID', { 
                    day: 'numeric',
                    month: 'long', 
                    year: 'numeric' 
                  }) }}</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-green-700 transition-colors">
                  {{ featured.title }}
                </h3>
                <p class="text-gray-600 leading-relaxed mb-6">{{ featured.excerpt }}</p>
                <Link :href="route('public.news.show', featured.slug)" 
                      class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition-colors">
                  Baca Selengkapnya
                  <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                  </svg>
                </Link>
              </div>
            </div>
          </div>

          <!-- Recent Posts -->
          <div>
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-2xl font-bold text-gray-900">📚 Berita & Artikel Terbaru</h2>
              <Link :href="route('public.news.index')" class="text-green-600 hover:text-green-700 font-medium">Lihat Semua →</Link>
            </div>
            
            <div v-if="restPosts.length > 0" class="grid md:grid-cols-2 gap-6">
              <article v-for="post in restPosts" :key="post.id" 
                       class="group bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-green-200 transition-all duration-200">
                <!-- Post Image -->
                <div v-if="post.cover?.url || post.featured_image" class="aspect-video bg-gray-100 overflow-hidden">
                  <img :src="post.cover?.url || post.featured_image" 
                       :alt="post.title" 
                       class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                </div>
                <div v-else class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                  <span class="text-4xl opacity-40">📄</span>
                </div>
                
                <div class="p-6">
                  <div class="flex items-center gap-2 text-xs mb-2">
                    <span :class="post.type === 'berita' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700'" 
                          class="px-2 py-1 rounded font-semibold uppercase">
                      {{ post.type === 'berita' ? 'Berita' : post.type === 'artikel' ? 'Artikel' : 'Pengumuman' }}
                    </span>
                    <span class="text-gray-500">
                      {{ new Date(post.published_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                    </span>
                  </div>
                  <h3 class="font-bold text-gray-900 mb-3 group-hover:text-green-700 transition-colors line-clamp-2">
                    {{ post.title }}
                  </h3>
                  <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ post.excerpt }}</p>
                  <Link :href="route('public.news.show', post.slug)" 
                        class="text-green-600 hover:text-green-700 font-medium text-sm">
                    Baca selengkapnya →
                  </Link>
                </div>
              </article>
            </div>
            
            <div v-else-if="!featured" class="text-center py-16 bg-gray-50 rounded-2xl">
              <div class="text-6xl mb-4">📰</div>
              <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Berita</h3>
              <p class="text-gray-500">Berita dan artikel akan tampil di sini setelah dipublikasikan.</p>
            </div>
          </div>
        </div>

        <!-- Right Sidebar -->
        <aside class="space-y-8">
          
          <!-- Events -->
          <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center gap-2 mb-6">
              <h3 class="text-xl font-bold text-gray-900">📅 Agenda Kegiatan</h3>
            </div>
            
            <div v-if="recentEvents.length > 0" class="space-y-4">
              <div v-for="event in recentEvents" :key="event.id" 
                   class="group border-l-4 border-green-500 pl-4 py-3 hover:bg-green-50 rounded-r-lg transition-colors">
                <div class="text-xs text-green-700 font-semibold mb-1">
                  {{ new Date(event.start_date).toLocaleDateString('id-ID', { 
                    month: 'short', 
                    day: 'numeric' 
                  }) }}
                  <span v-if="event.end_date && event.end_date !== event.start_date">
                    - {{ new Date(event.end_date).toLocaleDateString('id-ID', { 
                      month: 'short', 
                      day: 'numeric' 
                    }) }}
                  </span>
                </div>
                <h4 class="font-semibold text-gray-900 mb-2 group-hover:text-green-700 transition-colors">
                  {{ event.title }}
                </h4>
                <p class="text-gray-600 text-sm line-clamp-2 mb-2">{{ event.description }}</p>
                <Link :href="route('public.events.show', event.slug)" 
                      class="text-green-600 hover:text-green-700 text-xs font-medium">
                  Detail kegiatan →
                </Link>
              </div>
              <div class="pt-4 border-t">
                <Link :href="route('public.events.index')" class="block text-center text-green-600 hover:text-green-700 font-medium text-sm">
                  Lihat Semua Kegiatan →
                </Link>
              </div>
            </div>
            
            <div v-else class="text-center py-8">
              <div class="text-4xl mb-3">📅</div>
              <p class="text-gray-500 text-sm">Belum ada kegiatan terjadwal</p>
            </div>
          </div>

          <!-- Quick Services -->
          <div class="bg-gradient-to-br from-green-600 to-emerald-700 rounded-2xl p-6 text-white shadow-lg">
            <h3 class="text-xl font-bold mb-6">⚡ Layanan Cepat</h3>
            <div class="space-y-3">
              <Link :href="route('public.programs')" 
                    class="flex items-center p-4 bg-white/15 hover:bg-white/25 rounded-xl transition-all duration-200 group">
                <span class="text-2xl mr-3">🎯</span>
                <div>
                  <div class="font-semibold">Program & Bantuan</div>
                  <div class="text-green-100 text-xs">Akses program pertanian</div>
                </div>
                <svg class="w-5 h-5 ml-auto opacity-70 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
              </Link>
              
              <Link :href="route('public.complaints.create')" 
                 class="flex items-center p-4 bg-white/15 hover:bg-white/25 rounded-xl transition-all duration-200 group">
                <span class="text-2xl mr-3">📝</span>
                <div>
                  <div class="font-semibold">Pengaduan Online</div>
                  <div class="text-green-100 text-xs">Sampaikan keluhan Anda</div>
                </div>
                <svg class="w-5 h-5 ml-auto opacity-70 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
              </Link>
              
              <a :href="googleMapsUrl" target="_blank" rel="noopener noreferrer"
                 class="flex items-center p-4 bg-white/15 hover:bg-white/25 rounded-xl transition-all duration-200 group">
                <span class="text-2xl mr-3">📍</span>
                <div>
                  <div class="font-semibold">Lokasi Kami</div>
                  <div class="text-green-100 text-xs">Lihat lokasi kantor</div>
                </div>
                <svg class="w-5 h-5 ml-auto opacity-70 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
              </a>
            </div>
          </div>

          <!-- Maps Widget -->
          <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-lg">
            <div class="h-64 rounded-t-2xl overflow-hidden">
              <iframe
                :src="googleMapsEmbedUrl"
                width="100%"
                height="100%"
                style="border: 0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
            </div>
            <div class="p-4">
              <h3 class="font-bold text-gray-900 mb-2">📍 Lokasi Kantor</h3>
              <p class="text-sm text-gray-600 mb-3">{{ dinasLocation.address }}</p>
              <div class="flex gap-2">
                <a :href="googleMapsUrl" target="_blank" rel="noopener noreferrer"
                   class="flex-1 text-center text-sm bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition font-medium">
                  Buka Peta
                </a>
                <a :href="directionsUrl" target="_blank" rel="noopener noreferrer"
                   class="flex-1 text-center text-sm border border-green-600 text-green-600 py-2 rounded-lg hover:bg-green-50 transition font-medium">
                  Rute
                </a>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </PublicLayout>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  line-clamp: 2;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  line-clamp: 3;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
