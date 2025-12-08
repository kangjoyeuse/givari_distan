<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class EventCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Penyuluhan & Pelatihan', 'description' => 'Kegiatan penyuluhan dan pelatihan pertanian'],
            ['name' => 'Workshop & Seminar', 'description' => 'Workshop dan seminar pertanian'],
            ['name' => 'Pameran Agribisnis', 'description' => 'Pameran produk dan teknologi pertanian'],
            ['name' => 'Monitoring & Evaluasi', 'description' => 'Kegiatan monitoring dan evaluasi program'],
            ['name' => 'Sosialisasi Program', 'description' => 'Sosialisasi program pertanian'],
            ['name' => 'Festival & Lomba', 'description' => 'Festival dan lomba produk pertanian'],
            ['name' => 'Rapat Koordinasi', 'description' => 'Rapat koordinasi kegiatan pertanian'],
            ['name' => 'Kunjungan Kerja', 'description' => 'Kunjungan kerja dan studi banding'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'type' => 'event',
            ]);
        }
    }
}
