<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class ProgramCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Subsidi Pertanian',
                'slug' => 'subsidi-pertanian',
                'description' => 'Program subsidi untuk petani meliputi pupuk, benih, dan alat pertanian',
                'type' => 'program',
            ],
            [
                'name' => 'Bantuan Modal Usaha',
                'slug' => 'bantuan-modal-usaha',
                'description' => 'Bantuan modal untuk pengembangan usaha pertanian dan agribisnis',
                'type' => 'program',
            ],
            [
                'name' => 'Pelatihan & Pendampingan',
                'slug' => 'pelatihan-pendampingan',
                'description' => 'Program pelatihan teknis dan pendampingan bagi petani',
                'type' => 'program',
            ],
            [
                'name' => 'Asuransi Pertanian',
                'slug' => 'asuransi-pertanian',
                'description' => 'Program asuransi untuk melindungi hasil panen dan usaha tani',
                'type' => 'program',
            ],
            [
                'name' => 'Alat & Mesin Pertanian',
                'slug' => 'alat-mesin-pertanian',
                'description' => 'Bantuan alat dan mesin pertanian modern',
                'type' => 'program',
            ],
            [
                'name' => 'Bantuan Benih & Bibit',
                'slug' => 'bantuan-benih-bibit',
                'description' => 'Program distribusi benih dan bibit unggul',
                'type' => 'program',
            ],
            [
                'name' => 'Irigasi & Infrastruktur',
                'slug' => 'irigasi-infrastruktur',
                'description' => 'Program pembangunan dan perbaikan infrastruktur pertanian',
                'type' => 'program',
            ],
            [
                'name' => 'Sertifikasi & Legalitas',
                'slug' => 'sertifikasi-legalitas',
                'description' => 'Program bantuan sertifikasi produk dan legalitas usaha',
                'type' => 'program',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
