<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Kategori untuk Posts (Berita & Artikel)
            [
                'name' => 'Berita Pertanian',
                'type' => 'post',
            ],
            [
                'name' => 'Artikel Teknis',
                'type' => 'post',
            ],
            [
                'name' => 'Inovasi Teknologi',
                'type' => 'post',
            ],
            [
                'name' => 'Program Pemerintah',
                'type' => 'post',
            ],
            [
                'name' => 'Penyuluhan Pertanian',
                'type' => 'post',
            ],
            [
                'name' => 'Hasil Penelitian',
                'type' => 'post',
            ],
            
            // Kategori untuk Events
            [
                'name' => 'Pelatihan',
                'type' => 'event',
            ],
            [
                'name' => 'Sosialisasi',
                'type' => 'event',
            ],
            [
                'name' => 'Workshop',
                'type' => 'event',
            ],
            [
                'name' => 'Seminar',
                'type' => 'event',
            ],
            [
                'name' => 'Pameran',
                'type' => 'event',
            ],
            [
                'name' => 'Festival',
                'type' => 'event',
            ],
            [
                'name' => 'Rapat Koordinasi',
                'type' => 'event',
            ],
            [
                'name' => 'Monitoring',
                'type' => 'event',
            ],
            
            // Kategori untuk Programs
            [
                'name' => 'Bantuan Saprotan',
                'type' => 'program',
            ],
            [
                'name' => 'Bantuan Alsintan',
                'type' => 'program',
            ],
            [
                'name' => 'Bantuan Modal',
                'type' => 'program',
            ],
            [
                'name' => 'Sertifikasi',
                'type' => 'program',
            ],
            [
                'name' => 'Pengembangan SDM',
                'type' => 'program',
            ],
            [
                'name' => 'Infrastruktur',
                'type' => 'program',
            ],
            [
                'name' => 'Asuransi Pertanian',
                'type' => 'program',
            ],
            [
                'name' => 'Korporasi Petani',
                'type' => 'program',
            ],
            
            // Kategori untuk Complaints
            [
                'name' => 'Sarana Produksi',
                'type' => 'complaint',
            ],
            [
                'name' => 'Perlindungan Tanaman',
                'type' => 'complaint',
            ],
            [
                'name' => 'Alsintan',
                'type' => 'complaint',
            ],
            [
                'name' => 'Layanan Penyuluhan',
                'type' => 'complaint',
            ],
            [
                'name' => 'Infrastruktur',
                'type' => 'complaint',
            ],
            [
                'name' => 'Jalan Tani',
                'type' => 'complaint',
            ],
            [
                'name' => 'Pelayanan',
                'type' => 'complaint',
            ],
            [
                'name' => 'Umum',
                'type' => 'complaint',
            ],
            
            // Kategori untuk komoditas pertanian
            [
                'name' => 'Padi',
                'type' => 'commodity',
            ],
            [
                'name' => 'Jagung',
                'type' => 'commodity',
            ],
            [
                'name' => 'Kentang',
                'type' => 'commodity',
            ],
            [
                'name' => 'Bawang Putih',
                'type' => 'commodity',
            ],
            [
                'name' => 'Sayuran',
                'type' => 'commodity',
            ],
            [
                'name' => 'Buah-buahan',
                'type' => 'commodity',
            ],
            [
                'name' => 'Kacang-kacangan',
                'type' => 'commodity',
            ],
            [
                'name' => 'Tanaman Hias',
                'type' => 'commodity',
            ],
            
            // Kategori untuk teknologi pertanian
            [
                'name' => 'Hidroponik',
                'type' => 'technology',
            ],
            [
                'name' => 'Aeroponik',
                'type' => 'technology',
            ],
            [
                'name' => 'Pertanian Organik',
                'type' => 'technology',
            ],
            [
                'name' => 'Precision Farming',
                'type' => 'technology',
            ],
            [
                'name' => 'Smart Farming',
                'type' => 'technology',
            ],
            [
                'name' => 'Greenhouse',
                'type' => 'technology',
            ],
            [
                'name' => 'Irigasi Tetes',
                'type' => 'technology',
            ],
            [
                'name' => 'Drone Pertanian',
                'type' => 'technology',
            ],
        ];

        foreach ($categories as $categoryData) {
            $categoryData['slug'] = Str::slug($categoryData['name'] . '-' . $categoryData['type']);

            // Use firstOrCreate to avoid duplicates
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']], // Search criteria
                $categoryData // Data to create if not found
            );
        }
    }
}