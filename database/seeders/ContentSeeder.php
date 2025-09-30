<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Page;
use App\Models\Event;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        // Get admin user
        $admin = User::where('email', 'admin@example.com')->first();
        if (!$admin) {
            $admin = User::first();
        }

        // Sample Posts (Berita & Artikel)
        $posts = [
            [
                'title' => 'Peluncuran Program Bantuan Sosial Tahun 2025',
                'slug' => 'peluncuran-program-bantuan-sosial-tahun-2025',
                'excerpt' => 'Dinas mengumumkan peluncuran program bantuan sosial baru untuk membantu masyarakat kurang mampu.',
                'content' => 'Jakarta - Dinas Sosial mengumumkan peluncuran program bantuan sosial yang akan dimulai pada awal tahun 2025. Program ini bertujuan untuk membantu masyarakat kurang mampu dalam memenuhi kebutuhan dasar sehari-hari.

Kepala Dinas menyatakan bahwa program ini merupakan bagian dari komitmen pemerintah untuk meningkatkan kesejahteraan masyarakat. "Kami berharap program ini dapat memberikan dampak positif bagi masyarakat yang membutuhkan," ujarnya.

Program bantuan sosial ini akan mencakup bantuan pangan, kesehatan, dan pendidikan. Pendaftaran akan dibuka mulai 1 Januari 2025 melalui kantor dinas setempat.',
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(2),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Workshop Pengembangan UMKM Digital',
                'slug' => 'workshop-pengembangan-umkm-digital',
                'excerpt' => 'Dinas menyelenggarakan workshop untuk membantu UMKM beradaptasi dengan era digital.',
                'content' => 'Surabaya - Dalam rangka mendorong transformasi digital UMKM, Dinas Koperasi dan UKM mengadakan workshop "Pengembangan UMKM Digital" yang diikuti oleh 200 peserta dari berbagai sektor usaha.

Workshop ini menghadirkan narasumber dari praktisi e-commerce dan digital marketing yang berpengalaman. Materi yang disampaikan meliputi strategi pemasaran digital, penggunaan media sosial untuk bisnis, dan platform e-commerce.

"Era digital memberikan peluang besar bagi UMKM untuk memperluas jangkauan pasar. Kami berkomitmen mendampingi UMKM dalam proses transformasi ini," kata Kepala Dinas.

Peserta mendapat sertifikat dan akan mendapat pendampingan lanjutan selama 3 bulan.',
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(5),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Rencana Pembangunan Infrastruktur 2025',
                'slug' => 'rencana-pembangunan-infrastruktur-2025',
                'excerpt' => 'Dinas memaparkan rencana pembangunan infrastruktur yang akan dilaksanakan tahun depan.',
                'content' => 'Bandung - Dinas Pekerjaan Umum memaparkan rencana pembangunan infrastruktur tahun 2025 yang mencakup perbaikan jalan, jembatan, dan fasilitas publik lainnya.

Anggaran yang dialokasikan mencapai Rp 50 miliar untuk berbagai proyek strategis. Prioritas utama adalah perbaikan jalan yang menghubungkan daerah terpencil dengan pusat kota.

Selain itu, akan dibangun 10 jembatan baru dan renovasi 25 fasilitas publik termasuk pasar tradisional dan terminal. Proyek ini diharapkan dapat meningkatkan konektivitas dan mendorong pertumbuhan ekonomi daerah.

Pelaksanaan proyek akan dimulai pada kuartal kedua 2025 dengan melibatkan kontraktor lokal untuk mendukung ekonomi masyarakat.',
                'status' => 'draft',
                'published_at' => null,
                'author_id' => $admin->id,
            ],
        ];

        foreach ($posts as $postData) {
            Post::create($postData);
        }

        // Sample Pages (Halaman Statis)
        $pages = [
            [
                'title' => 'Tentang Kami',
                'slug' => 'tentang-kami',
                'content' => 'Dinas ini didirikan dengan tujuan untuk memberikan pelayanan terbaik kepada masyarakat. Kami berkomitmen untuk transparansi, akuntabilitas, dan profesionalisme dalam setiap layanan yang diberikan.

## Visi
Menjadi dinas yang terdepan dalam memberikan pelayanan publik yang berkualitas dan inovatif.

## Misi
1. Memberikan pelayanan publik yang cepat, tepat, dan terpercaya
2. Meningkatkan kualitas sumber daya manusia secara berkelanjutan
3. Mengembangkan sistem pelayanan berbasis teknologi informasi
4. Membangun kemitraan strategis dengan berbagai pihak

## Struktur Organisasi
Dinas dipimpin oleh seorang Kepala Dinas yang membawahi beberapa bidang sesuai dengan tugas dan fungsinya.',
                'status' => 'published',
            ],
            [
                'title' => 'Layanan Publik',
                'slug' => 'layanan-publik',
                'content' => 'Kami menyediakan berbagai layanan publik untuk memudahkan masyarakat dalam mengurus berbagai keperluan administratif.

## Jenis Layanan
1. **Perizinan Usaha** - Pengurusan izin usaha mikro, kecil, dan menengah
2. **Bantuan Sosial** - Program bantuan untuk masyarakat kurang mampu
3. **Pengaduan Masyarakat** - Layanan pengaduan dan keluhan masyarakat
4. **Informasi Publik** - Akses informasi publik sesuai UU Keterbukaan Informasi Publik

## Jam Operasional
- Senin - Jumat: 08.00 - 16.00 WIB
- Sabtu: 08.00 - 12.00 WIB
- Minggu: Tutup

## Persyaratan
Setiap layanan memiliki persyaratan khusus yang dapat dilihat pada halaman detail masing-masing layanan.',
                'status' => 'published',
            ],
            [
                'title' => 'Kontak',
                'slug' => 'kontak',
                'content' => '## Informasi Kontak

**Alamat Kantor:**
Jl. Sudirman No. 123, Jakarta Pusat 10110

**Telepon:**
(021) 1234-5678

**Email:**
info@dinas.go.id

**Website:**
www.dinas.go.id

## Jam Pelayanan
- Senin - Jumat: 08.00 - 16.00 WIB
- Sabtu: 08.00 - 12.00 WIB

## Media Sosial
- Facebook: @DinasOfficial
- Twitter: @dinas_official
- Instagram: @dinas.official

Untuk pengaduan dan saran, silakan hubungi hotline kami di 14045 (24 jam).',
                'status' => 'published',
            ],
        ];

        foreach ($pages as $pageData) {
            Page::create($pageData);
        }

        // Sample Events (Kegiatan Dinas)
        $events = [
            [
                'title' => 'Sosialisasi Peraturan Baru Bidang Kesehatan',
                'slug' => 'sosialisasi-peraturan-baru-bidang-kesehatan',
                'description' => 'Sosialisasi mengenai peraturan terbaru di bidang kesehatan yang akan berlaku mulai tahun 2025. Acara ini wajib diikuti oleh seluruh tenaga kesehatan dan pengelola fasilitas kesehatan.',
                'start_date' => Carbon::now()->addDays(7)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(7)->format('Y-m-d'),
                'location' => 'Auditorium Dinas Kesehatan, Lantai 3',
                'status' => 'published',
            ],
            [
                'title' => 'Rapat Koordinasi Lintas Sektor',
                'slug' => 'rapat-koordinasi-lintas-sektor',
                'description' => 'Rapat koordinasi dengan berbagai instansi terkait untuk membahas program kerja tahun 2025 dan sinkronisasi kegiatan antar sektor.',
                'start_date' => Carbon::now()->addDays(14)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'location' => 'Hotel Grand Indonesia, Ruang Ballroom',
                'status' => 'published',
            ],
            [
                'title' => 'Pelatihan Penggunaan Sistem Informasi Baru',
                'slug' => 'pelatihan-penggunaan-sistem-informasi-baru',
                'description' => 'Pelatihan untuk seluruh pegawai mengenai penggunaan sistem informasi manajemen yang baru. Pelatihan mencakup tutorial penggunaan dan troubleshooting dasar.',
                'start_date' => Carbon::now()->addDays(21)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(23)->format('Y-m-d'),
                'location' => 'Ruang Training Center, Gedung B Lantai 2',
                'status' => 'draft',
            ],
            [
                'title' => 'Dialog Publik: Evaluasi Kinerja 2024',
                'slug' => 'dialog-publik-evaluasi-kinerja-2024',
                'description' => 'Dialog publik untuk memaparkan capaian kinerja dinas selama tahun 2024 dan menerima masukan dari masyarakat untuk perbaikan di tahun 2025.',
                'start_date' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'end_date' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'location' => 'Balai Kota, Ruang Serbaguna',
                'status' => 'published',
            ],
        ];

        foreach ($events as $eventData) {
            Event::create($eventData);
        }

        // Sample Programs (Program & Bantuan)
        $programs = [
            [
                'title' => 'Program Bantuan Modal Usaha UMKM',
                'slug' => 'program-bantuan-modal-usaha-umkm',
                'description' => 'Program bantuan modal usaha untuk UMKM yang terdampak pandemi. Bantuan berupa dana hibah tanpa bunga untuk memulihkan dan mengembangkan usaha.

**Kriteria Penerima:**
- UMKM yang terdaftar dan memiliki izin usaha
- Omzet menurun minimal 30% selama pandemi
- Memiliki rencana usaha yang jelas
- Tidak sedang menerima bantuan serupa dari instansi lain

**Besaran Bantuan:**
- Mikro: Rp 5-15 juta
- Kecil: Rp 15-50 juta
- Menengah: Rp 50-200 juta',
                'start_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(90)->format('Y-m-d'),
                'registration_link' => 'https://bantuan-umkm.dinas.go.id/daftar',
                'status' => 'published',
            ],
            [
                'title' => 'Beasiswa Pendidikan Anak Berprestasi',
                'slug' => 'beasiswa-pendidikan-anak-berprestasi',
                'description' => 'Program beasiswa untuk anak-anak berprestasi dari keluarga kurang mampu. Beasiswa mencakup biaya pendidikan, buku, dan tunjangan hidup.

**Persyaratan:**
- Anak usia 6-18 tahun
- Berprestasi akademik atau non-akademik
- Orang tua berpenghasilan di bawah UMR
- Surat keterangan tidak mampu dari kelurahan

**Fasilitas:**
- Biaya pendidikan 100%
- Tunjangan buku dan alat tulis
- Tunjangan transportasi
- Pembinaan khusus untuk pengembangan bakat',
                'start_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
                'registration_link' => 'https://beasiswa.dinas.go.id/pendaftaran',
                'status' => 'published',
            ],
            [
                'title' => 'Program Pelatihan Keterampilan Kerja',
                'slug' => 'program-pelatihan-keterampilan-kerja',
                'description' => 'Program pelatihan keterampilan kerja untuk meningkatkan employability masyarakat. Pelatihan meliputi berbagai bidang sesuai kebutuhan industri.

**Bidang Pelatihan:**
- Teknologi Informasi (Web Development, Data Analysis)
- Otomotif (Mekanik Motor, Mobil)
- Kuliner (Cooking, Baking, Food Processing)
- Fashion (Menjahit, Desain Busana)
- Elektronik (Service HP, Komputer)

**Fasilitas:**
- Pelatihan gratis selama 3-6 bulan
- Sertifikat kompetensi
- Job placement assistance
- Starter kit peralatan kerja',
                'start_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(120)->format('Y-m-d'),
                'registration_link' => null,
                'status' => 'draft',
            ],
        ];

        foreach ($programs as $programData) {
            Program::create($programData);
        }

        $this->command->info('Content seeded successfully!');
        $this->command->info('Created:');
        $this->command->info('- ' . count($posts) . ' Posts (Berita & Artikel)');
        $this->command->info('- ' . count($pages) . ' Pages (Halaman Statis)');
        $this->command->info('- ' . count($events) . ' Events (Kegiatan Dinas)');
        $this->command->info('- ' . count($programs) . ' Programs (Program & Bantuan)');
    }
}