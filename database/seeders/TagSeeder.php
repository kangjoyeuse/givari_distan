<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'Padi',
            'Jagung',
            'Kedelai',
            'Sayuran',
            'Buah-buahan',
            'Hortikultura',
            'Pupuk',
            'Pestisida',
            'Pelatihan',
            'Workshop',
            'Bantuan Sosial',
            'Subsidi',
            'Kelompok Tani',
            'UMKM',
            'Panen Raya',
            'Teknologi Pertanian',
            'Organik',
            'Hidroponik',
            'Irigasi',
            'Alat Mesin Pertanian',
        ];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag,
                'slug' => Str::slug($tag),
            ]);
        }
    }
}
