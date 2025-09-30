<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Sosialisasi Program Bantuan Pupuk Bersubsidi 2025',
                'description' => 'Kegiatan sosialisasi program bantuan pupuk bersubsidi untuk petani di seluruh wilayah Kabupaten Garut. Akan dijelaskan mekanisme pendaftaran, jenis pupuk yang tersedia, dan tata cara pengambilan pupuk bersubsidi.',
                'start_date' => Carbon::now()->addDays(7)->setTime(8, 0),
                'end_date' => Carbon::now()->addDays(7)->setTime(15, 0),
                'location' => 'Aula Kantor Dinas Pertanian Kabupaten Garut',
                'status' => 'published',
            ],
            [
                'title' => 'Pelatihan Teknologi Hidroponik untuk Kelompok Tani',
                'description' => 'Pelatihan praktik budidaya tanaman dengan sistem hidroponik untuk meningkatkan produktivitas lahan terbatas. Peserta akan belajar teknik dasar hidroponik, pembuatan nutrisi, dan pengelolaan sistem tanam modern.',
                'start_date' => Carbon::now()->addDays(14)->setTime(9, 0),
                'end_date' => Carbon::now()->addDays(16)->setTime(16, 0),
                'location' => 'Balai Penyuluhan Pertanian Tarogong',
                'status' => 'published',
            ],
            [
                'title' => 'Pameran Hasil Pertanian Kabupaten Garut 2025',
                'description' => 'Pameran produk unggulan pertanian Kabupaten Garut yang menampilkan berbagai komoditas seperti kentang, bawang putih, jeruk, dan produk olahan pertanian. Acara ini juga akan menghadirkan forum diskusi agribisnis.',
                'start_date' => Carbon::now()->addDays(21)->setTime(8, 0),
                'end_date' => Carbon::now()->addDays(23)->setTime(18, 0),
                'location' => 'Lapangan Ciateul, Garut Kota',
                'status' => 'published',
            ],
            [
                'title' => 'Workshop Pengendalian Hama Terpadu (PHT)',
                'description' => 'Workshop tentang teknik pengendalian hama tanaman dengan pendekatan ramah lingkungan. Materi meliputi identifikasi hama, penggunaan musuh alami, dan aplikasi pestisida yang bijaksana.',
                'start_date' => Carbon::now()->addDays(35)->setTime(8, 30),
                'end_date' => Carbon::now()->addDays(35)->setTime(15, 30),
                'location' => 'Balai Penyuluhan Pertanian Cilawu',
                'status' => 'published',
            ],
            [
                'title' => 'Gerakan Tanam Padi Serentak 2025',
                'description' => 'Kegiatan tanam padi serentak dalam rangka mendukung ketahanan pangan nasional. Acara ini akan dipimpin langsung oleh Bupati Garut dan dihadiri oleh petani dari berbagai kecamatan.',
                'start_date' => Carbon::now()->addDays(42)->setTime(7, 0),
                'end_date' => Carbon::now()->addDays(42)->setTime(11, 0),
                'location' => 'Sawah Demonstrasi Kecamatan Tarogong Kidul',
                'status' => 'published',
            ],
            [
                'title' => 'Seminar Nasional Inovasi Pertanian Berkelanjutan',
                'description' => 'Seminar nasional yang menghadirkan pakar pertanian dari berbagai institusi untuk membahas inovasi teknologi pertanian berkelanjutan, climate smart agriculture, dan strategi adaptasi perubahan iklim.',
                'start_date' => Carbon::now()->addDays(56)->setTime(8, 0),
                'end_date' => Carbon::now()->addDays(57)->setTime(17, 0),
                'location' => 'Hotel Santika Garut',
                'status' => 'published',
            ],
            [
                'title' => 'Pelatihan Pengolahan Pangan Lokal',
                'description' => 'Pelatihan pengolahan hasil pertanian menjadi produk pangan olahan bernilai tambah tinggi. Peserta akan belajar teknik pengolahan, pengemasan, dan pemasaran produk olahan.',
                'start_date' => Carbon::now()->addDays(63)->setTime(9, 0),
                'end_date' => Carbon::now()->addDays(65)->setTime(15, 0),
                'location' => 'UPT Laboratorium Pertanian Kabupaten Garut',
                'status' => 'published',
            ],
            [
                'title' => 'Rapat Koordinasi Penyuluh Pertanian Semester I',
                'description' => 'Rapat koordinasi rutin penyuluh pertanian se-Kabupaten Garut untuk evaluasi program semester I dan perencanaan program semester II tahun 2025.',
                'start_date' => Carbon::now()->addDays(70)->setTime(8, 0),
                'end_date' => Carbon::now()->addDays(70)->setTime(16, 0),
                'location' => 'Aula Kantor Dinas Pertanian Kabupaten Garut',
                'status' => 'draft',
            ],
            [
                'title' => 'Festival Kentang Garut 2025',
                'description' => 'Festival tahunan untuk mempromosikan kentang Garut sebagai komoditas unggulan. Acara meliputi lomba masak kentang, pameran varietas kentang, dan seminar pengembangan agribisnis kentang.',
                'start_date' => Carbon::now()->addDays(84)->setTime(8, 0),
                'end_date' => Carbon::now()->addDays(86)->setTime(20, 0),
                'location' => 'Desa Cikajang, Kecamatan Cikajang',
                'status' => 'published',
            ],
            [
                'title' => 'Launching Program Smart Farming Garut',
                'description' => 'Peluncuran program pertanian pintar yang mengintegrasikan teknologi IoT, AI, dan big data untuk monitoring dan optimalisasi produksi pertanian di Kabupaten Garut.',
                'start_date' => Carbon::now()->addDays(98)->setTime(10, 0),
                'end_date' => Carbon::now()->addDays(98)->setTime(14, 0),
                'location' => 'Balai Kota Garut',
                'status' => 'published',
            ],
            // Events yang sudah berlalu (untuk history)
            [
                'title' => 'Pelatihan Budidaya Sayuran Organik',
                'description' => 'Pelatihan teknik budidaya sayuran organik tanpa pestisida kimia, menggunakan pupuk kompos dan pestisida alami untuk menghasilkan sayuran sehat dan ramah lingkungan.',
                'start_date' => Carbon::now()->subDays(30)->setTime(8, 0),
                'end_date' => Carbon::now()->subDays(28)->setTime(16, 0),
                'location' => 'Balai Penyuluhan Pertanian Samarang',
                'status' => 'published',
            ],
            [
                'title' => 'Monitoring Tanaman Padi MT-1 2025',
                'description' => 'Kegiatan monitoring perkembangan tanaman padi pada musim tanam pertama tahun 2025 untuk memantau kondisi pertumbuhan dan prediksi hasil panen.',
                'start_date' => Carbon::now()->subDays(45)->setTime(7, 0),
                'end_date' => Carbon::now()->subDays(45)->setTime(17, 0),
                'location' => 'Sawah Petani se-Kabupaten Garut',
                'status' => 'published',
            ],
        ];

        foreach ($events as $eventData) {
            $eventData['slug'] = Str::slug($eventData['title']);
            $eventData['meta'] = [
                'seo_title' => $eventData['title'],
                'seo_description' => $eventData['description'],
                'contact_person' => 'Dinas Pertanian Kabupaten Garut',
                'contact_phone' => '(0262) 232123',
                'registration_required' => in_array($eventData['title'], [
                    'Pelatihan Teknologi Hidroponik untuk Kelompok Tani',
                    'Workshop Pengendalian Hama Terpadu (PHT)',
                    'Pelatihan Pengolahan Pangan Lokal',
                    'Seminar Nasional Inovasi Pertanian Berkelanjutan'
                ]),
                'max_participants' => rand(50, 200),
                'category' => $this->getEventCategory($eventData['title']),
            ];

            Event::firstOrCreate(
                ['slug' => $eventData['slug']],
                $eventData
            );
        }
    }

    private function getEventCategory($title)
    {
        if (str_contains(strtolower($title), 'pelatihan') || str_contains(strtolower($title), 'workshop')) {
            return 'Pelatihan';
        } elseif (str_contains(strtolower($title), 'sosialisasi')) {
            return 'Sosialisasi';
        } elseif (str_contains(strtolower($title), 'pameran') || str_contains(strtolower($title), 'festival')) {
            return 'Pameran';
        } elseif (str_contains(strtolower($title), 'seminar')) {
            return 'Seminar';
        } elseif (str_contains(strtolower($title), 'rapat') || str_contains(strtolower($title), 'koordinasi')) {
            return 'Rapat';
        } else {
            return 'Kegiatan';
        }
    }
}