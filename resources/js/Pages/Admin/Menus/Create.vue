<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  location: 'header',
})

const submit = () => {
  form.post(route('admin.menus.store'))
}
</script>

<template>
  <Head title="Buat Menu Baru" />
  
  <AdminLayout>
    <div class="p-4 md:p-6 max-w-2xl">
      <div class="mb-6">
        <div class="flex items-center gap-3 mb-2">
          <Link 
            :href="route('admin.menus.index')"
            class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
          </Link>
          <h1 class="text-2xl font-bold text-gray-900">Buat Menu Baru</h1>
        </div>
      </div>

      <form @submit.prevent="submit" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 space-y-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Nama Menu <span class="text-red-500">*</span>
          </label>
          <input 
            v-model="form.name"
            type="text"
            placeholder="Contoh: Menu Utama"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            required
          />
          <p v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Lokasi <span class="text-red-500">*</span>
          </label>
          <select 
            v-model="form.location"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
          >
            <option value="header">Header</option>
            <option value="footer">Footer</option>
            <option value="sidebar">Sidebar</option>
          </select>
          <p class="text-xs text-gray-500 mt-1">Tentukan dimana menu ini akan ditampilkan</p>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
          <Link 
            :href="route('admin.menus.index')"
            class="px-6 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors"
          >
            Batal
          </Link>
          <button 
            type="submit"
            :disabled="form.processing"
            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50"
          >
            <span v-if="!form.processing">Buat Menu</span>
            <span v-else>Membuat...</span>
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>
