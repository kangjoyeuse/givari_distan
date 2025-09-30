<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Card from '@/Components/UI/Card.vue'
import Button from '@/Components/UI/Button.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({ page: Object })

const form = useForm({
  title: props.page.title ?? '',
  content: props.page.content ?? '',
  status: props.page.status ?? 'draft',
})

const submit = () => form.put(route('admin.pages.update', props.page.id))
</script>

<template>
  <AdminLayout>
    <div class="p-4 md:p-6 max-w-3xl">
      <PageHeader>
        <template #title>Ubah Halaman</template>
        <template #actions>
          <Link :href="route('admin.pages.index')"><Button variant="outline">Kembali</Button></Link>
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
            <label class="block text-sm text-slate-700">Konten</label>
            <textarea v-model="form.content" rows="8" class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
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
            <Link :href="route('admin.pages.index')"><Button variant="ghost">Batal</Button></Link>
          </div>
        </div>
      </Card>
    </div>
  </AdminLayout>
</template>
