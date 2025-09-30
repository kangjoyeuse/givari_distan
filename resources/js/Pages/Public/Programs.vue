<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
const props = defineProps({ programs: Array })
</script>
<template>
  <PublicLayout>
    <h1 class="text-2xl font-bold mb-6 text-green-700">Program & Bantuan Pertanian</h1>
    <div class="grid md:grid-cols-2 gap-6">
      <div v-for="program in programs" :key="program.id" class="bg-white rounded shadow p-4 border">
        <div class="text-xs text-slate-500 mb-1">{{ program.start_date }} - {{ program.end_date }}</div>
        <h2 class="font-semibold text-lg mb-1">{{ program.title }}</h2>
        <div class="text-slate-700 mb-2">{{ program.description }}</div>
        <div v-if="program.registration_link">
          <a :href="program.registration_link" target="_blank" class="text-green-700 hover:underline text-sm">Daftar Program</a>
        </div>
      </div>
    </div>
  </PublicLayout>
</template>
