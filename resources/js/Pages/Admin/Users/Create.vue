<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
  roles: Array,
})

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  roles: [],
})

const submit = () => {
  form.post(route('admin.users.store'), {
    preserveScroll: true,
  })
}
</script>

<template>
  <Head title="Tambah User" />
  
  <AdminLayout>
    <div class="p-4 md:p-6">
      <!-- Header -->
      <div class="flex items-center gap-4 mb-6">
        <Link 
          :href="route('admin.users.index')"
          class="text-gray-600 hover:text-gray-900"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </Link>
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Tambah User Baru</h1>
          <p class="text-gray-600 mt-1">Buat akun user dan assign role</p>
        </div>
      </div>

      <!-- Form -->
      <div class="max-w-2xl">
        <form @submit.prevent="submit" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 space-y-6">
          <!-- Name -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input 
              v-model="form.name"
              type="text"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              placeholder="Nama lengkap user"
              required
            />
            <p v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</p>
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Email <span class="text-red-500">*</span>
            </label>
            <input 
              v-model="form.email"
              type="email"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              placeholder="email@example.com"
              required
            />
            <p v-if="form.errors.email" class="text-red-600 text-sm mt-1">{{ form.errors.email }}</p>
          </div>

          <!-- Password -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Password <span class="text-red-500">*</span>
            </label>
            <input 
              v-model="form.password"
              type="password"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              placeholder="Minimal 8 karakter"
              required
            />
            <p v-if="form.errors.password" class="text-red-600 text-sm mt-1">{{ form.errors.password }}</p>
          </div>

          <!-- Password Confirmation -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Konfirmasi Password <span class="text-red-500">*</span>
            </label>
            <input 
              v-model="form.password_confirmation"
              type="password"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
              placeholder="Ulangi password"
              required
            />
          </div>

          <!-- Roles -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Role <span class="text-red-500">*</span>
            </label>
            <div class="space-y-2">
              <label v-for="role in roles" :key="role.id" class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                <input 
                  type="checkbox"
                  :value="role.name"
                  v-model="form.roles"
                  class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
                />
                <div class="ml-3">
                  <span class="text-sm font-medium text-gray-900">{{ role.name }}</span>
                  <p class="text-xs text-gray-500 mt-0.5">
                    <template v-if="role.name === 'Super Admin'">Akses penuh ke semua fitur</template>
                    <template v-else-if="role.name === 'Admin'">Kelola konten dan user terbatas</template>
                    <template v-else-if="role.name === 'Editor'">Buat dan edit konten</template>
                    <template v-else-if="role.name === 'Viewer'">Hanya bisa melihat</template>
                  </p>
                </div>
              </label>
            </div>
            <p v-if="form.errors.roles" class="text-red-600 text-sm mt-1">{{ form.errors.roles }}</p>
          </div>

          <!-- Submit Button -->
          <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
            <Link 
              :href="route('admin.users.index')"
              class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
            >
              Batal
            </Link>
            <button 
              type="submit"
              :disabled="form.processing"
              class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50"
            >
              <span v-if="!form.processing">Simpan User</span>
              <span v-else>Menyimpan...</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
