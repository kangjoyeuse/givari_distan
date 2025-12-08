<template>
  <div class="min-h-screen bg-gradient-to-b from-green-50 to-slate-50 flex flex-col">
    <header class="bg-white/90 backdrop-blur-sm border-b shadow-sm sticky top-0 z-10">
      <nav class="mx-auto max-w-6xl flex items-center justify-between px-4 h-16">
        <div class="flex items-center gap-3">
          <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-green-600 to-green-700 text-white font-bold text-lg shadow-md">🌾</div>
          <div>
            <div class="font-bold text-green-700 text-lg">Dinas Pertanian</div>
            <div class="text-xs text-green-600">Kabupaten Contoh</div>
          </div>
        </div>
        <ul class="flex gap-1 text-sm font-medium">
          <li><Link :href="route('public.home')" :class="navClass('public.home')">Beranda</Link></li>
          <li><Link :href="route('public.programs')" :class="navClass('public.programs')">Program & Bantuan</Link></li>
          <li><Link :href="route('public.complaints.create')" :class="navClass('public.complaints.create')">Pengaduan</Link></li>
          <li><Link :href="route('public.about')" :class="navClass('public.about')">Tentang Kami</Link></li>
        </ul>
      </nav>
    </header>
    <main class="flex-1 mx-auto w-full max-w-6xl px-4 py-6">
      <slot />
    </main>
    <footer class="bg-green-800 text-green-100">
      <div class="mx-auto max-w-6xl px-4 py-8">
        <div class="grid md:grid-cols-3 gap-6 text-sm">
          <div>
            <h3 class="font-semibold mb-2">Dinas Pertanian</h3>
            <p class="text-green-200 text-xs">Melayani masyarakat dalam bidang pertanian dan ketahanan pangan.</p>
          </div>
          <div>
            <h3 class="font-semibold mb-2">Kontak</h3>
            <p class="text-green-200 text-xs">📍 Jl. Pertanian No. 123</p>
            <p class="text-green-200 text-xs">📞 (021) 12345678</p>
            <p class="text-green-200 text-xs">✉️ info@pertanian.go.id</p>
          </div>
          <div>
            <h3 class="font-semibold mb-2">Jam Pelayanan</h3>
            <p class="text-green-200 text-xs">Senin - Jumat: 08:00 - 16:00</p>
            <p class="text-green-200 text-xs">Sabtu: 08:00 - 12:00</p>
          </div>
        </div>
        <div class="border-t border-green-700 mt-6 pt-4 text-center text-xs text-green-300">
          &copy; {{ new Date().getFullYear() }} Dinas Pertanian. Semua hak dilindungi.
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'
const page = usePage()
function navClass(name) {
  const isActive = page.url === route(name)
  return isActive 
    ? 'px-4 py-2 bg-green-100 text-green-700 rounded-lg font-semibold' 
    : 'px-4 py-2 text-slate-700 hover:text-green-700 hover:bg-green-50 rounded-lg transition-colors'
}
</script>
