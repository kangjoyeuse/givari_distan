<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

const props = defineProps({
  users: Object,
  filters: Object,
  roles: Array,
})

const search = ref(props.filters?.search || '')
const role = ref(props.filters?.role || '')

let searchTimeout = null
watch([search, role], () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    router.get(route('admin.users.index'), {
      search: search.value,
      role: role.value,
    }, {
      preserveState: true,
      preserveScroll: true,
    })
  }, 300)
})

const clearFilters = () => {
  search.value = ''
  role.value = ''
}

const deleteUser = (id) => {
  if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
    router.delete(route('admin.users.destroy', id))
  }
}

const getRoleBadge = (roles) => {
  if (!roles || roles.length === 0) return 'bg-gray-100 text-gray-700'
  const role = roles[0]
  if (role === 'Super Admin') return 'bg-purple-100 text-purple-700'
  if (role === 'Admin') return 'bg-blue-100 text-blue-700'
  if (role === 'Editor') return 'bg-green-100 text-green-700'
  return 'bg-gray-100 text-gray-700'
}
</script>

<template>
  <Head title="Kelola User" />
  
  <AdminLayout>
    <div class="p-4 md:p-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Kelola User</h1>
          <p class="text-gray-600 mt-1">Manajemen pengguna dan hak akses sistem</p>
        </div>
        <Link 
          :href="route('admin.users.create')" 
          class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Tambah User
        </Link>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
            <input 
              v-model="search"
              type="text"
              placeholder="Cari nama atau email..."
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
            <select 
              v-model="role"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="">Semua Role</option>
              <option v-for="r in roles" :key="r" :value="r">{{ r }}</option>
            </select>
          </div>
          <div class="flex items-end">
            <button 
              @click="clearFilters"
              class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
            >
              Reset Filter
            </button>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Terdaftar</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50">
                <td class="px-6 py-4">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10 bg-green-100 rounded-full flex items-center justify-center">
                      <span class="text-green-600 font-semibold text-sm">{{ user.name.charAt(0).toUpperCase() }}</span>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                      <div class="text-sm text-gray-500">{{ user.email }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span 
                    v-for="r in user.roles" 
                    :key="r" 
                    :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mr-1', getRoleBadge(user.roles)]"
                  >
                    {{ r }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ new Date(user.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                  <Link 
                    :href="route('admin.users.edit', user.id)"
                    class="text-blue-600 hover:text-blue-900"
                  >
                    Edit
                  </Link>
                  <button 
                    @click="deleteUser(user.id)"
                    class="text-red-600 hover:text-red-900"
                  >
                    Hapus
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="users.links.length > 3" class="bg-gray-50 px-6 py-4 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
              Menampilkan <span class="font-medium">{{ users.from || 0 }}</span> 
              sampai <span class="font-medium">{{ users.to || 0 }}</span> 
              dari <span class="font-medium">{{ users.total }}</span> users
            </div>
            <div class="flex space-x-2">
              <template v-for="(link, index) in users.links" :key="index">
                <component 
                  :is="link.url ? 'Link' : 'span'"
                  :href="link.url"
                  v-html="link.label"
                  :class="[
                    'px-4 py-2 text-sm rounded-lg border',
                    link.active 
                      ? 'bg-green-600 text-white border-green-600' 
                      : link.url 
                        ? 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' 
                        : 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed'
                  ]"
                />
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
