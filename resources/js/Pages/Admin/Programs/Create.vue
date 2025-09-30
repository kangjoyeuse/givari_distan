<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Card from '@/Components/UI/Card.vue'
import Button from '@/Components/UI/Button.vue'
import { useForm, Link } from '@inertiajs/vue3'

const form = useForm({
  title: '',
  description: '',
  start_date: '',
  end_date: '',
  registration_link: '',
  status: 'draft',
})

const submit = () => form.post(route('admin.programs.store'))
</script>

<template>
  <AdminLayout>
    <div class="p-4 md:p-6 max-w-3xl">
      <PageHeader>
        <template #title>Tambah Program</template>
        <template #actions>
          <Link :href="route('admin.programs.index')"><Button variant="outline">Kembali</Button></Link>
        </template>
      </PageHeader>
      <Card>
        <div class="space-y-4 p-4">
          <div>
            <label class="block text-sm text-slate-700">Judul</label>
            <input v-model="form.title" class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            <div v-if="form.errors.title" class="text-rose-600 text-sm mt-1">{{ form.errors.title }}</div>
          </div>
          <div>
            <label class="block text-sm text-slate-700">Deskripsi</label>
            <textarea v-model="form.description" rows="6" class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
          </div>
          <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
              <label class="block text-sm text-slate-700">Mulai</label>
              <input type="date" v-model="form.start_date" class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            </div>
            <div>
              <label class="block text-sm text-slate-700">Selesai</label>
              <input type="date" v-model="form.end_date" class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            </div>
          </div>
          <div>
            <label class="block text-sm text-slate-700">Link Pendaftaran</label>
            <input v-model="form.registration_link" class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
          </div>
          <div>
            <label class="block text-sm text-slate-700">Status</label>
            <select v-model="form.status" class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              <option value="draft">Draft</option>
              <option value="published">Published</option>
            </select>
          </div>
          <div class="flex items-center gap-2">
            <Button @click="submit" :disabled="form.processing">Simpan</Button>
            <Link :href="route('admin.programs.index')"><Button variant="ghost">Batal</Button></Link>
          </div>
        </div>
      </Card>
    </div>
  </AdminLayout>
</template>
