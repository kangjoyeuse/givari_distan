<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
  banner: Object,
})

const form = useForm({
  title: props.banner.title,
  subtitle: props.banner.subtitle,
  image: null,
  link: props.banner.link,
  button_text: props.banner.button_text,
  is_active: props.banner.is_active,
  start_date: props.banner.start_date,
  end_date: props.banner.end_date,
  _method: 'PUT',
})

const imagePreview = ref(props.banner.image ? `/storage/${props.banner.image}` : null)

const handleImageChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.image = file
    imagePreview.value = URL.createObjectURL(file)
  }
}

const submit = () => {
  form.post(route('admin.banners.update', props.banner.id), {
    forceFormData: true,
  })
}

const deleteBanner = () => {
  if (confirm('Yakin ingin menghapus banner ini?')) {
    useForm({}).delete(route('admin.banners.destroy', props.banner.id))
  }
}
</script>

<template>
  <Head :title="`Edit Banner: ${banner.title}`" />
  
  <AdminLayout>
    <div class="p-4 md:p-6 max-w-4xl">
      <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
          <div class="flex items-center gap-3">
            <Link 
              :href="route('admin.banners.index')"
              class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
              </svg>
            </Link>
            <h1 class="text-2xl font-bold text-gray-900">Edit Banner</h1>
          </div>
          <button
            @click="deleteBanner"
            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors flex items-center"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Hapus Banner
          </button>
        </div>
      </div>

      <div v-if="$page.props.flash?.success" class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
        {{ $page.props.flash.success }}
      </div>

      <form @submit.prevent="submit" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 space-y-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Judul <span class="text-red-500">*</span>
          </label>
          <input 
            v-model="form.title"
            type="text"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            required
          />
          <p v-if="form.errors.title" class="text-red-600 text-sm mt-1">{{ form.errors.title }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Subtitle</label>
          <textarea 
            v-model="form.subtitle"
            rows="2"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
          ></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Banner</label>
          <input 
            @change="handleImageChange"
            type="file"
            accept="image/*"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
          />
          <p class="text-xs text-gray-500 mt-1">Ukuran ideal: 1920x600px, max 2MB. Kosongkan jika tidak ingin mengubah gambar.</p>
          <div v-if="imagePreview" class="mt-4">
            <img :src="imagePreview" alt="Preview" class="max-w-full h-48 object-cover rounded-lg">
          </div>
          <p v-if="form.errors.image" class="text-red-600 text-sm mt-1">{{ form.errors.image }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
            <input 
              v-model="form.link"
              type="url"
              placeholder="https://..."
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Teks Tombol</label>
            <input 
              v-model="form.button_text"
              type="text"
              placeholder="Selengkapnya"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
            <input 
              v-model="form.start_date"
              type="date"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Berakhir</label>
            <input 
              v-model="form.end_date"
              type="date"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
          </div>
        </div>

        <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
          <input 
            v-model="form.is_active"
            type="checkbox"
            id="is_active"
            class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
          />
          <label for="is_active" class="text-sm font-medium text-gray-700">
            Banner aktif
          </label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
          <Link 
            :href="route('admin.banners.index')"
            class="px-6 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors"
          >
            Batal
          </Link>
          <button 
            type="submit"
            :disabled="form.processing"
            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50"
          >
            <span v-if="!form.processing">Perbarui Banner</span>
            <span v-else>Menyimpan...</span>
          </button>
        </div>
      </form>

      <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
        <p class="text-sm text-gray-600">
          <strong>Dibuat:</strong> {{ new Date(banner.created_at).toLocaleDateString('id-ID', { dateStyle: 'long' }) }}
        </p>
      </div>
    </div>
  </AdminLayout>
</template>
