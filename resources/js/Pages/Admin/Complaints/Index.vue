
<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Card from '@/Components/UI/Card.vue'
import Button from '@/Components/UI/Button.vue'
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({ complaints: Object })

const statusLabel = {
  received: 'Diterima',
  processing: 'Diproses',
  done: 'Selesai',
}

function statusColor(status) {
  return status === 'done' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
    : status === 'processing' ? 'bg-yellow-50 text-yellow-700 ring-yellow-600/20'
    : 'bg-slate-50 text-slate-700 ring-slate-600/20'
}

function updateStatus(id, newStatus) {
  useForm({ status: newStatus }).put(route('admin.complaints.update', id))
}

const showModal = ref(false)
const selected = ref(null)
function openDetail(c) {
  selected.value = c
  showModal.value = true
}
function closeModal() {
  showModal.value = false
  selected.value = null
}
</script>

<template>
  <AdminLayout>
    <div class="p-4 md:p-6">
      <PageHeader>
        <template #title>Manajemen Pengaduan</template>
      </PageHeader>
      <Card>
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="text-left border-b">
                <th class="p-3">Tanggal</th>
                <th class="p-3">Nama</th>
                <th class="p-3">Subjek</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="c in complaints.data" :key="c.id" class="border-b">
                <td class="p-3 whitespace-nowrap">{{ new Date(c.created_at).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' }) }}</td>
                <td class="p-3">
                  <div class="font-medium">{{ c.name }}</div>
                  <div class="text-xs text-slate-500">{{ c.email }}<span v-if="c.phone"> &bull; {{ c.phone }}</span></div>
                </td>
                <td class="p-3">{{ c.subject }}</td>
                <td class="p-3">
                  <span :class="['inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1', statusColor(c.status)]">
                    {{ statusLabel[c.status] }}
                  </span>
                </td>
                <td class="p-3 space-x-2">
                  <Button size="xs" variant="outline" @click="openDetail(c)">Lihat Detail</Button>
                  <template v-if="c.status !== 'done'">
                    <Button v-if="c.status !== 'processing'" size="xs" @click="updateStatus(c.id, 'processing')">Proses</Button>
                    <Button v-if="c.status !== 'done'" size="xs" @click="updateStatus(c.id, 'done')">Selesai</Button>
                  </template>
                </td>
              </tr>
            </tbody>
          </table>
          <!-- Modal Detail Pengaduan -->
          <div v-if="showModal && selected" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6 relative">
              <button class="absolute top-2 right-2 text-slate-400 hover:text-slate-600" @click="closeModal" aria-label="Tutup">&times;</button>
              <h2 class="text-lg font-semibold mb-2">Detail Pengaduan</h2>
              <div class="mb-2 text-sm text-slate-600">Dilaporkan pada: <b>{{ new Date(selected.created_at).toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) }}</b></div>
              <div class="mb-2"><b>Nama:</b> {{ selected.name }}</div>
              <div class="mb-2"><b>Email:</b> {{ selected.email }}<span v-if="selected.phone"> &bull; {{ selected.phone }}</span></div>
              <div class="mb-2"><b>Subjek:</b> {{ selected.subject }}</div>
              <div class="mb-2"><b>Status:</b> <span :class="['inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1', statusColor(selected.status)]">{{ statusLabel[selected.status] }}</span></div>
              <div class="mb-4"><b>Pesan:</b><br><span class="whitespace-pre-line">{{ selected.message }}</span></div>
              <div v-if="selected.response" class="mb-2"><b>Respon Admin:</b><br><span class="whitespace-pre-line">{{ selected.response }}</span></div>
              <div class="flex justify-end">
                <Button variant="outline" @click="closeModal">Tutup</Button>
              </div>
            </div>
          </div>
        </div>
      </Card>
    </div>
  </AdminLayout>
</template>
