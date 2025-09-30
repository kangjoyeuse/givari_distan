<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link, router, Head } from '@inertiajs/vue3'

const props = defineProps({ posts: Object })

const destroyRow = (id) => { if (confirm('Hapus data ini?')) router.delete(route('admin.posts.destroy', id)) }

const getStatusBadge = (status) => {
  const statusMap = {
    'published': { class: 'bg-green-500', text: 'Terbit' },
    'draft': { class: 'bg-yellow-500', text: 'Draft' },
    'archived': { class: 'bg-gray-500', text: 'Arsip' }
  }
  return statusMap[status] || { class: 'bg-gray-500', text: status }
}

const getCategoryBadge = (type) => {
  const typeMap = {
    'news': { class: 'bg-green-500', text: 'Berita' },
    'article': { class: 'bg-blue-500', text: 'Artikel' },
    'announcement': { class: 'bg-purple-500', text: 'Pengumuman' }
  }
  return typeMap[type] || { class: 'bg-gray-500', text: type }
}
</script>

<template>
  <Head title="Manajemen Berita & Artikel" />
  
  <AdminLayout>
    <div class="space-y-6">
      <h2 class="text-2xl font-bold text-gray-900">Manajemen Berita & Artikel</h2>
      
      <!-- Action Bar -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
          <h5 class="text-lg font-semibold text-gray-900">Daftar Berita & Artikel</h5>
          <Link :href="route('admin.posts.create')" 
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Berita
          </Link>
        </div>
        
        <!-- Table Content -->
        <div class="p-6">
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead>
                <tr class="bg-green-600 text-white">
                  <th class="px-4 py-3 text-left text-sm font-medium rounded-l-lg">No</th>
                  <th class="px-4 py-3 text-left text-sm font-medium">Judul</th>
                  <th class="px-4 py-3 text-left text-sm font-medium">Kategori</th>
                  <th class="px-4 py-3 text-left text-sm font-medium">Tanggal</th>
                  <th class="px-4 py-3 text-left text-sm font-medium">Status</th>
                  <th class="px-4 py-3 text-left text-sm font-medium rounded-r-lg">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                <tr v-for="(post, index) in posts.data" :key="post.id" class="hover:bg-gray-50 transition-colors">
                  <td class="px-4 py-3 text-sm text-gray-900">{{ index + 1 }}</td>
                  <td class="px-4 py-3">
                    <div class="max-w-xs">
                      <h4 class="text-sm font-medium text-gray-900 truncate">{{ post.title }}</h4>
                      <p class="text-xs text-gray-500 mt-1">{{ post.excerpt || 'Tidak ada ringkasan' }}</p>
                    </div>
                  </td>
                  <td class="px-4 py-3">
                    <span class="inline-flex px-2 py-1 text-xs font-medium text-white rounded-full" :class="getCategoryBadge(post.type).class">
                      {{ getCategoryBadge(post.type).text }}
                    </span>
                  </td>
                  <td class="px-4 py-3 text-sm text-gray-600">
                    {{ new Date(post.created_at).toLocaleDateString('id-ID', { 
                      year: 'numeric', 
                      month: 'short', 
                      day: 'numeric' 
                    }) }}
                  </td>
                  <td class="px-4 py-3">
                    <span class="inline-flex px-2 py-1 text-xs font-medium text-white rounded-full" :class="getStatusBadge(post.status).class">
                      {{ getStatusBadge(post.status).text }}
                    </span>
                  </td>
                  <td class="px-4 py-3">
                    <div class="flex items-center space-x-2">
                      <Link :href="route('admin.posts.edit', post.id)" 
                            class="inline-flex items-center px-3 py-1 border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white rounded transition-colors text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                      </Link>
                      <button @click="destroyRow(post.id)" 
                              class="inline-flex items-center px-3 py-1 border border-red-500 text-red-500 hover:bg-red-500 hover:text-white rounded transition-colors text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="!posts.data || posts.data.length === 0">
                  <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                    <div class="flex flex-col items-center">
                      <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                      </svg>
                      <p class="text-sm font-medium">Belum ada berita atau artikel</p>
                      <p class="text-xs text-gray-400 mt-1">Mulai dengan membuat berita pertama Anda</p>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
