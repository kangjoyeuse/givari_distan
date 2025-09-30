<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Program Bantuan Benih Padi Unggul',
                'description' => 'Program bantuan benih padi varietas unggul untuk meningkatkan produktivitas petani. Setiap petani akan mendapatkan bantuan benih padi berkualitas tinggi dengan daya tumbuh minimal 85% dan tahan terhadap hama penyakit utama.',
                'start_date' => Carbon::now()->subMonths(2),
                'end_date' => Carbon::now()->addMonths(10),
                'registration_link' => 'https://forms.gle/bantuan-benih-padi-2025',
                'status' => 'published',
            ],
            [
                'title' => 'Program Alat Mesin Pertanian (Alsintan) Bersubsidi',
                'description' => 'Bantuan alat dan mesin pertanian bersubsidi untuk kelompok tani dan gapoktan. Program ini menyediakan traktor, rice transplanter, combine harvester, dan peralatan pertanian modern lainnya dengan subsidi hingga 75% dari harga normal.',
                'start_date' => Carbon::now()->subMonths(1),
                'end_date' => Carbon::now()->addYear(),
                'registration_link' => 'https://forms.gle/alsintan-bersubsidi-2025',
                'status' => 'published',
            ],
            [
                'title' => 'Program Pengembangan Desa Wisata Agro',
                'description' => 'Program pengembangan desa wisata berbasis pertanian untuk meningkatkan ekonomi masyarakat desa. Meliputi pembangunan infrastruktur wisata, pelatihan guide lokal, dan pengembangan paket wisata agro yang menarik.',
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addMonths(18),
                'registration_link' => 'https://forms.gle/desa-wisata-agro-2025',
                'status' => 'published',
            ],
            [
                'title' => 'Bantuan Modal Usaha Tani Muda',
                'description' => 'Program bantuan modal usaha untuk pemuda tani usia 18-35 tahun yang ingin mengembangkan usaha pertanian. Bantuan berupa modal bergulir tanpa bunga dengan pembayaran fleksibel sesuai masa panen.',
                'start_date' => Carbon::now()->addDays(15),
                'end_date' => Carbon::now()->addMonths(8),
                'registration_link' => 'https://forms.gle/modal-usaha-tani-muda',
                'status' => 'published',
            ],
            [
                'title' => 'Program Sertifikasi Organik untuk Petani',
                'description' => 'Program bantuan sertifikasi produk organik untuk petani yang telah menerapkan sistem pertanian organik. Dinas akan memfasilitasi proses sertifikasi mulai dari pendampingan teknis hingga biaya sertifikasi.',
                'start_date' => Carbon::now()->addDays(30),
                'end_date' => Carbon::now()->addMonths(12),
                'registration_link' => 'https://forms.gle/sertifikasi-organik-2025',
                'status' => 'published',
            ],
            [
                'title' => 'Program Peningkatan Mutu Benih Lokal',
                'description' => 'Program untuk meningkatkan kualitas benih lokal melalui seleksi, perbanyakan, dan sertifikasi. Melibatkan penangkar benih untuk menghasilkan benih bermutu yang sesuai dengan kondisi agroekosistem lokal.',
                'start_date' => Carbon::now()->addMonths(1),
                'end_date' => Carbon::now()->addMonths(15),
                'registration_link' => 'https://forms.gle/mutu-benih-lokal-2025',
                'status' => 'published',
            ],
            [
                'title' => 'Program Jaminan Kredit Usaha Pertanian',
                'description' => 'Program jaminan kredit untuk memudahkan petani mengakses modal dari perbankan. Dinas akan menjadi penjamin kredit untuk usaha pertanian yang layak dan produktif dengan bunga rendah.',
                'start_date' => Carbon::now()->addMonths(2),
                'end_date' => Carbon::now()->addMonths(14),
                'registration_link' => 'https://forms.gle/jaminan-kredit-petani',
                'status' => 'published',
            ],
            [
                'title' => 'Bantuan Sarana Produksi Pertanian (Saprotan)',
                'description' => 'Program bantuan sarana produksi pertanian meliputi pupuk, pestisida, herbisida, dan fungisida berkualitas dengan harga bersubsidi untuk meningkatkan produktivitas tanaman.',
                'start_date' => Carbon::now()->subMonths(3),
                'end_date' => Carbon::now()->addMonths(9),
                'registration_link' => 'https://forms.gle/bantuan-saprotan-2025',
                'status' => 'published',
            ],
            [
                'title' => 'Program Pengembangan Korporasi Petani',
                'description' => 'Program pembinaan kelompok tani untuk berkembang menjadi korporasi petani yang profesional dan mandiri. Meliputi pendampingan manajemen, akses pasar, dan pengembangan jaringan bisnis.',
                'start_date' => Carbon::now()->addDays(45),
                'end_date' => Carbon::now()->addMonths(20),
                'registration_link' => 'https://forms.gle/korporasi-petani-2025',
                'status' => 'published',
            ],
            [
                'title' => 'Program Asuransi Usaha Tani Padi (AUTP)',
                'description' => 'Program asuransi untuk melindungi usaha tani padi dari risiko gagal panen akibat bencana alam. Premi ditanggung pemerintah 80% dan petani hanya membayar 20% dari total premi.',
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->addMonths(11),
                'registration_link' => 'https://forms.gle/asuransi-usaha-tani-padi',
                'status' => 'published',
            ],
            [
                'title' => 'Program Sekolah Lapang Pengendalian Hama Terpadu',
                'description' => 'Program pelatihan petani melalui sekolah lapang untuk menerapkan teknik pengendalian hama terpadu yang ramah lingkungan dan ekonomis.',
                'start_date' => Carbon::now()->addDays(60),
                'end_date' => Carbon::now()->addMonths(6),
                'registration_link' => 'https://forms.gle/sekolah-lapang-pht',
                'status' => 'draft',
            ],
            [
                'title' => 'Bantuan Bibit Tanaman Buah Unggul',
                'description' => 'Program bantuan bibit tanaman buah varietas unggul untuk diversifikasi usaha tani dan peningkatan pendapatan petani. Bibit yang disediakan telah tersertifikasi dan bebas dari hama penyakit.',
                'start_date' => Carbon::now()->addMonths(3),
                'end_date' => Carbon::now()->addMonths(9),
                'registration_link' => 'https://forms.gle/bibit-buah-unggul-2025',
                'status' => 'draft',
            ],
            // Program yang sudah berakhir
            [
                'title' => 'Program Bantuan Pupuk Bersubsidi 2024',
                'description' => 'Program bantuan pupuk bersubsidi untuk petani tahun 2024 yang telah berhasil dilaksanakan dan memberikan manfaat signifikan bagi peningkatan produktivitas pertanian.',
                'start_date' => Carbon::now()->subYear()->subMonths(2),
                'end_date' => Carbon::now()->subMonths(2),
                'registration_link' => null,
                'status' => 'published',
            ],
            [
                'title' => 'Program Modernisasi Alat Pertanian 2024',
                'description' => 'Program bantuan alat pertanian modern yang telah berhasil mendistribusikan 150 unit traktor dan 75 unit rice transplanter kepada kelompok tani di seluruh Kabupaten Garut.',
                'start_date' => Carbon::now()->subYear(),
                'end_date' => Carbon::now()->subMonths(3),
                'registration_link' => null,
                'status' => 'published',
            ],
        ];

        foreach ($programs as $programData) {
            $programData['slug'] = Str::slug($programData['title']);
            $programData['meta'] = [
                'seo_title' => $programData['title'],
                'seo_description' => $programData['description'],
                'target_beneficiary' => $this->getTargetBeneficiary($programData['title']),
                'budget_source' => $this->getBudgetSource($programData['title']),
                'contact_person' => 'Dinas Pertanian Kabupaten Garut',
                'contact_phone' => '(0262) 232123',
                'requirements' => $this->getRequirements($programData['title']),
                'benefits' => $this->getBenefits($programData['title']),
            ];

            Program::firstOrCreate(
                ['slug' => $programData['slug']],
                $programData
            );
        }
    }

    private function getTargetBeneficiary($title)
    {
        if (str_contains(strtolower($title), 'muda') || str_contains(strtolower($title), 'pemuda')) {
            return 'Petani Muda (18-35 tahun)';
        } elseif (str_contains(strtolower($title), 'kelompok') || str_contains(strtolower($title), 'korporasi')) {
            return 'Kelompok Tani/Gapoktan';
        } elseif (str_contains(strtolower($title), 'wisata')) {
            return 'Masyarakat Desa';
        } else {
            return 'Petani Individual';
        }
    }

    private function getBudgetSource($title)
    {
        $sources = ['APBD Kabupaten', 'APBN', 'APBD Provinsi', 'Dana Desa'];
        return $sources[array_rand($sources)];
    }

    private function getRequirements($title)
    {
        $baseRequirements = [
            'KTP Kabupaten Garut',
            'Kartu Keluarga',
            'Surat Keterangan Usaha Tani',
        ];

        if (str_contains(strtolower($title), 'kelompok') || str_contains(strtolower($title), 'korporasi')) {
            $baseRequirements[] = 'Surat Pengesahan Kelompok Tani';
            $baseRequirements[] = 'RDKK (Rencana Definitif Kebutuhan Kelompok)';
        }

        if (str_contains(strtolower($title), 'kredit') || str_contains(strtolower($title), 'modal')) {
            $baseRequirements[] = 'NPWP';
            $baseRequirements[] = 'Proposal Usaha';
        }

        if (str_contains(strtolower($title), 'sertifikasi')) {
            $baseRequirements[] = 'Sertifikat Lahan';
            $baseRequirements[] = 'Bukti Penerapan Pertanian Organik minimal 2 tahun';
        }

        return $baseRequirements;
    }

    private function getBenefits($title)
    {
        if (str_contains(strtolower($title), 'benih')) {
            return [
                'Benih berkualitas tinggi',
                'Gratis biaya pengiriman',
                'Pendampingan teknis',
                'Jaminan daya tumbuh'
            ];
        } elseif (str_contains(strtolower($title), 'alsintan') || str_contains(strtolower($title), 'alat')) {
            return [
                'Subsidi hingga 75%',
                'Pelatihan operasional',
                'Garansi resmi',
                'Service berkala'
            ];
        } elseif (str_contains(strtolower($title), 'modal') || str_contains(strtolower($title), 'kredit')) {
            return [
                'Bunga rendah/tanpa bunga',
                'Pembayaran fleksibel',
                'Pendampingan usaha',
                'Akses ke pasar'
            ];
        } else {
            return [
                'Bantuan sesuai kebutuhan',
                'Pendampingan teknis',
                'Pelatihan berkelanjutan',
                'Monitoring dan evaluasi'
            ];
        }
    }
}