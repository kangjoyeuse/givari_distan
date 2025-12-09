<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
import { ref } from 'vue'

const showDirections = ref(false)

// Koordinat Dinas Pertanian Kabupaten Garut
// Ganti dengan koordinat sebenarnya sesuai lokasi Anda
const dinasLocation = {
  name: 'Dinas Pertanian Kabupaten Garut',
  lat: -7.2245,
  lng: 107.6372,
  address: 'Jl. Pendidikan No. 123, Garut, Jawa Barat, Indonesia',
  phone: '+62 262 123456',
  email: 'info@distan.garut.go.id',
  hours: 'Senin - Jumat, 08:00 - 17:00'
}

// Embedded Google Maps URL (harus ada API Key untuk custom styling)
// Ganti API_KEY dengan API key Google Maps Anda
const googleMapsEmbedUrl = `https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.6512345!2d${dinasLocation.lng}!3d${dinasLocation.lat}!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e418d5c3b5c3b5b%3A0x1234567890abcdef!2sDinas%20Pertanian%20Kabupaten%20Garut!5e0!3m2!1sid!2sid!4v1234567890`

// URL untuk buka di Google Maps
const googleMapsUrl = `https://www.google.com/maps/?q=${dinasLocation.lat},${dinasLocation.lng}`
const directionsUrl = `https://www.google.com/maps/dir/?api=1&destination=${dinasLocation.lat},${dinasLocation.lng}`
</script>

<template>
  <PublicLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold mb-2 text-green-700">📍 Lokasi Kami</h1>
        <p class="text-gray-600">Temukan lokasi kantor Dinas Pertanian Kabupaten Garut</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Maps Section -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Embedded Google Maps -->
            <div class="w-full h-96 lg:h-full min-h-96">
              <iframe
                :src="googleMapsEmbedUrl"
                width="100%"
                height="100%"
                style="border: 0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
            </div>
          </div>
        </div>

        <!-- Info Section -->
        <div class="space-y-6">
          <!-- Contact Card -->
          <div class="bg-gradient-to-br from-green-700 to-green-900 rounded-lg shadow-lg p-6 text-white">
            <h2 class="text-xl font-bold mb-4">Informasi Kontak</h2>
            
            <!-- Location -->
            <div class="mb-4 pb-4 border-b border-green-600">
              <div class="flex items-start">
                <svg class="w-5 h-5 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
                <div>
                  <p class="font-semibold text-sm">Alamat</p>
                  <p class="text-green-50 text-sm">{{ dinasLocation.address }}</p>
                </div>
              </div>
            </div>

            <!-- Phone -->
            <div class="mb-4 pb-4 border-b border-green-600">
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773c.26.559.738 1.382 1.555 2.198.817.817 1.64 1.295 2.199 1.555l.773-1.548a1 1 0 011.06-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2.57c-8.835 0-16-7.165-16-16V3z"/>
                </svg>
                <div>
                  <p class="font-semibold text-sm">Telepon</p>
                  <a :href="`tel:${dinasLocation.phone}`" class="text-green-50 text-sm hover:underline">{{ dinasLocation.phone }}</a>
                </div>
              </div>
            </div>

            <!-- Email -->
            <div class="mb-4 pb-4 border-b border-green-600">
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                  <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                </svg>
                <div>
                  <p class="font-semibold text-sm">Email</p>
                  <a :href="`mailto:${dinasLocation.email}`" class="text-green-50 text-sm hover:underline break-all">{{ dinasLocation.email }}</a>
                </div>
              </div>
            </div>

            <!-- Hours -->
            <div>
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00-.293.707l-.707.707a1 1 0 101.414 1.414L9 9.414V6z" clip-rule="evenodd"/>
                </svg>
                <div>
                  <p class="font-semibold text-sm">Jam Kerja</p>
                  <p class="text-green-50 text-sm">{{ dinasLocation.hours }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="space-y-3">
            <!-- Open in Maps -->
            <a
              :href="googleMapsUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="flex items-center justify-center w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition"
            >
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5.365-1.78 5.762 1.905c.5.149 1.045-.155 1.408-.77l7-14a1 1 0 00-1.079-1.502l-5.364 1.78L6.736 2.38z"/>
              </svg>
              Buka di Google Maps
            </a>

            <!-- Get Directions -->
            <a
              :href="directionsUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="flex items-center justify-center w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 rounded-lg transition"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
              Dapatkan Rute
            </a>

            <!-- Copy Address -->
            <button
              @click="showDirections = !showDirections"
              class="flex items-center justify-center w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 rounded-lg transition"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
              </svg>
              Salin Alamat
            </button>
          </div>

          <!-- Facilities -->
          <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold text-lg mb-4 text-gray-800">Fasilitas</h3>
            <ul class="space-y-2 text-sm text-gray-600">
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Parkir Luas
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Kantor Ber-AC
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                WiFi Gratis
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Toilet Bersih
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Directions Section -->
      <div v-if="showDirections" class="bg-blue-50 rounded-lg p-6 border border-blue-200">
        <h3 class="font-bold text-lg mb-4 text-gray-800">Cara Menuju Ke Kantor</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-gray-700">
          <div>
            <h4 class="font-semibold mb-2 text-green-700">Dari Pusat Kota Garut</h4>
            <ol class="list-decimal list-inside space-y-1 text-gray-600">
              <li>Keluar dari pusat kota menuju Jl. Pendidikan</li>
              <li>Lurus terus hingga 2 km</li>
              <li>Kantor Dinas Pertanian berada di sebelah kanan</li>
              <li>Masuk ke area parkir</li>
            </ol>
          </div>
          <div>
            <h4 class="font-semibold mb-2 text-green-700">Dari Stasiun Garut</h4>
            <ol class="list-decimal list-inside space-y-1 text-gray-600">
              <li>Dari stasiun ambil jalan ke timur</li>
              <li>Lanjut menuju Jl. Pendidikan</li>
              <li>Ikuti petunjuk arah hingga sampai</li>
              <li>Waktu tempuh ± 15 menit</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
  </PublicLayout>
</template>

<style scoped>
/* Custom styling for maps */
iframe {
  transition: box-shadow 0.3s ease;
}

:hover iframe {
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}
</style>
