<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
const props = defineProps({ about: Object })
</script>
<template>
  <PublicLayout>
    <h1 class="text-2xl font-bold mb-6 text-green-700">Tentang Dinas</h1>
    <div class="bg-white rounded shadow p-6 border mb-6">
      <h2 class="font-semibold text-lg mb-2">Profil Dinas</h2>
      <div class="prose max-w-none" v-html="about.profile"></div>
    </div>
    <div class="bg-white rounded shadow p-6 border mb-6">
      <h2 class="font-semibold text-lg mb-2">Visi & Misi</h2>
      <div class="prose max-w-none" v-html="about.visimisi"></div>
    </div>
    <div class="bg-white rounded shadow p-6 border">
      <h2 class="font-semibold text-lg mb-2">Struktur Organisasi</h2>
      <div class="prose max-w-none" v-html="about.structure"></div>
    </div>
  </PublicLayout>
</template>
