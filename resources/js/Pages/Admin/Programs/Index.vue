<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Card from '@/Components/UI/Card.vue'
import Button from '@/Components/UI/Button.vue'
import { Link, router } from '@inertiajs/vue3'

const props = defineProps({ programs: Object })
const destroyRow = (id) => { if (confirm('Hapus?')) router.delete(route('admin.programs.destroy', id)) }
</script>

<template>
  <AdminLayout>
    <div class="p-4 md:p-6">
      <PageHeader>
        <template #title>Program &amp; Bantuan</template>
        <template #actions>
          <Link :href="route('admin.programs.create')"><Button>Tambah</Button></Link>
        </template>
      </PageHeader>
      <Card>
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="text-left border-b">
                <th class="p-3">Judul</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Status</th>
                <th class="p-3 w-40">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="p in programs.data" :key="p.id" class="border-b">
                <td class="p-3">{{ p.title }}</td>
                <td class="p-3">{{ p.start_date }} - {{ p.end_date }}</td>
                <td class="p-3">
                  <span :class="[
                      'inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1',
                      p.status === 'published' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-50 text-slate-700 ring-slate-600/20'
                    ]">
                    {{ p.status }}
                  </span>
                </td>
                <td class="p-3 space-x-3">
                  <Link :href="route('admin.programs.edit', p.id)" class="text-indigo-600 hover:text-indigo-700">Ubah</Link>
                  <button @click="destroyRow(p.id)" class="text-rose-600 hover:text-rose-700">Hapus</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </Card>
    </div>
  </AdminLayout>
</template>
