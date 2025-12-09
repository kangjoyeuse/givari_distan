<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        
        $posts = [
            [
                'title' => 'Sosialisasi Program Bantuan Pupuk Bersubsidi untuk Petani Garut',
                'type' => 'berita',
                'excerpt' => 'Dinas Pertanian Kabupaten Garut mengadakan sosialisasi program bantuan pupuk bersubsidi untuk mendukung produktivitas petani lokal.',
                'content' => '<p>Dinas Pertanian Kabupaten Garut mengadakan program sosialisasi bantuan pupuk bersubsidi yang bertujuan untuk meningkatkan produktivitas petani di wilayah Garut. Program ini merupakan bagian dari komitmen pemerintah daerah dalam mendukung sektor pertanian.</p>

<p>Kepala Dinas Pertanian, Bapak Ahmad Subarno, menjelaskan bahwa program ini akan memberikan akses yang lebih mudah bagi petani untuk mendapatkan pupuk dengan harga terjangkau. "Kami berharap dengan adanya program ini, petani dapat meningkatkan hasil panen dan kesejahteraan keluarga," ujarnya.</p>

<p>Sosialisasi ini dihadiri oleh lebih dari 200 petani dari berbagai kecamatan di Kabupaten Garut. Para peserta mendapat penjelasan mengenai:</p>
<ul>
<li>Mekanisme pendaftaran dan pengambilan pupuk bersubsidi</li>
<li>Jenis-jenis pupuk yang tersedia</li>
<li>Jadwal distribusi pupuk</li>
<li>Teknik penggunaan pupuk yang efektif</li>
</ul>

<p>Program bantuan pupuk bersubsidi ini diharapkan dapat meningkatkan produktivitas pertanian di Kabupaten Garut hingga 15% dalam satu tahun ke depan.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Panen Raya Padi di Kecamatan Tarogong Kidul Capai Target',
                'type' => 'berita',
                'excerpt' => 'Panen raya padi di Kecamatan Tarogong Kidul berhasil mencapai target produksi dengan kualitas gabah yang sangat baik.',
                'content' => '<p>Kecamatan Tarogong Kidul kembali mencatatkan prestasi gemilang dalam sektor pertanian dengan berhasilnya panen raya padi yang mencapai target produksi. Panen yang berlangsung selama dua minggu ini menghasilkan gabah dengan kualitas premium.</p>

<p>Camat Tarogong Kidul, Ibu Siti Nurhalimah, menyampaikan bahwa hasil panen kali ini mencapai 6,5 ton per hektar, melampaui target awal sebesar 6 ton per hektar. "Ini adalah hasil kerja keras petani dan dukungan penuh dari Dinas Pertanian," ungkapnya.</p>

<p>Faktor-faktor yang mendukung keberhasilan panen raya ini antara lain:</p>
<ul>
<li>Penggunaan bibit unggul varietas IR64 dan Ciherang</li>
<li>Penerapan sistem tanam jajar legowo</li>
<li>Penggunaan pupuk berimbang</li>
<li>Pengendalian hama terpadu</li>
<li>Dukungan irigasi yang memadai</li>
</ul>

<p>Kepala Dinas Pertanian berencana untuk mereplikasi model pertanian sukses di Tarogong Kidul ke kecamatan lainnya di Kabupaten Garut.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Workshop Teknologi Pertanian Modern untuk Generasi Muda',
                'type' => 'berita',
                'excerpt' => 'Dinas Pertanian menggelar workshop teknologi pertanian modern untuk menarik minat generasi muda dalam bidang pertanian.',
                'content' => '<p>Dalam upaya menarik minat generasi muda terhadap sektor pertanian, Dinas Pertanian Kabupaten Garut menggelar workshop teknologi pertanian modern. Acara ini dihadiri oleh 150 peserta dari kalangan siswa SMA, mahasiswa, dan pemuda desa.</p>

<p>Workshop yang berlangsung selama dua hari ini memperkenalkan berbagai teknologi modern dalam pertanian, seperti:</p>
<ul>
<li>Sistem irigasi tetes (drip irrigation)</li>
<li>Penggunaan drone untuk monitoring tanaman</li>
<li>Aplikasi mobile untuk petani</li>
<li>Teknologi greenhouse dan hidroponik</li>
<li>Sistem informasi cuaca untuk pertanian</li>
</ul>

<p>Dr. Bambang Hernawan, narasumber dari Institut Pertanian Bogor, menekankan pentingnya modernisasi pertanian. "Pertanian masa depan harus memanfaatkan teknologi untuk meningkatkan efisiensi dan produktivitas," jelasnya.</p>

<p>Para peserta juga berkesempatan untuk praktek langsung menggunakan alat-alat pertanian modern dan mengunjungi demonstration plot yang telah disiapkan. Antusiasme peserta terlihat tinggi, dengan banyaknya pertanyaan dan diskusi yang muncul.</p>

<p>Kepala Dinas berharap workshop ini dapat melahirkan young agripreneur yang akan memajukan sektor pertanian di Kabupaten Garut.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Program Sertifikasi Lahan Pertanian Dipercepat',
                'type' => 'berita',
                'excerpt' => 'Dinas Pertanian mempercepat program sertifikasi lahan pertanian untuk memberikan kepastian hukum kepada petani.',
                'content' => '<p>Dinas Pertanian Kabupaten Garut mempercepat program sertifikasi lahan pertanian dalam rangka memberikan kepastian hukum kepada para petani. Program ini merupakan kerjasama dengan Badan Pertanahan Nasional (BPN) Kabupaten Garut.</p>

<p>Hingga saat ini, telah berhasil diselesaikan sertifikasi untuk 2.500 bidang lahan pertanian di 15 kecamatan. Target tahun ini adalah menyelesaikan 5.000 bidang lahan.</p>

<p>Manfaat sertifikasi lahan bagi petani antara lain:</p>
<ul>
<li>Kepastian hukum kepemilikan lahan</li>
<li>Kemudahan akses kredit perbankan</li>
<li>Perlindungan dari sengketa lahan</li>
<li>Meningkatkan nilai investasi lahan</li>
<li>Memudahkan dalam perencanaan usaha tani</li>
</ul>

<p>Kepala BPN Garut, Bapak Drs. Asep Kurnia, menjelaskan bahwa proses sertifikasi dipermudah dengan adanya pelayanan jemput bola. "Tim kami akan datang langsung ke desa-desa untuk melakukan pengukuran dan pendataan," katanya.</p>

<p>Para petani yang ingin mengurus sertifikat dapat mendatangi kantor kecamatan atau menghubungi penyuluh pertanian setempat untuk mendapatkan informasi lebih lanjut.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Inovasi Pupuk Organik dari Limbah Ternak Sapi',
                'type' => 'artikel',
                'excerpt' => 'Kelompok tani di Desa Sukamulya berhasil mengembangkan inovasi pupuk organik berkualitas tinggi dari limbah ternak sapi.',
                'content' => '<p>Kelompok Tani "Maju Bersama" di Desa Sukamulya, Kecamatan Garut Kota, berhasil mengembangkan inovasi pupuk organik berkualitas tinggi dari limbah ternak sapi. Inovasi ini tidak hanya mengurangi limbah, tetapi juga menciptakan nilai ekonomi tambahan bagi peternak.</p>

<p>Ketua Kelompok Tani, Bapak Endang Suryadi, menjelaskan bahwa proses pembuatan pupuk organik ini menggunakan teknologi fermentasi dengan bantuan mikroorganisme efektif (EM4). "Dalam 21 hari, kotoran sapi bisa menjadi pupuk organik berkualitas," ungkapnya.</p>

<p>Keunggulan pupuk organik hasil inovasi ini:</p>
<ul>
<li>Kandungan unsur hara lengkap</li>
<li>Memperbaiki struktur tanah</li>
<li>Ramah lingkungan</li>
<li>Harga lebih ekonomis</li>
<li>Meningkatkan kesuburan tanah jangka panjang</li>
</ul>

<p>Dinas Pertanian memberikan dukungan penuh terhadap inovasi ini dengan menyediakan bantuan peralatan dan pelatihan teknis. Saat ini, kelompok tani sudah memproduksi 2 ton pupuk organik per bulan.</p>

<p>Hasil uji coba di lahan padi menunjukkan peningkatan produktivitas hingga 20% dibandingkan penggunaan pupuk kimia semata. Rencana ke depan, produksi akan ditingkatkan untuk memenuhi kebutuhan daerah lain.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Strategi Menghadapi Musim Kemarau 2025',
                'type' => 'artikel',
                'excerpt' => 'Dinas Pertanian menyusun strategi komprehensif untuk menghadapi tantangan musim kemarau yang diprediksi akan berlangsung lebih panjang.',
                'content' => '<p>Menghadapi prediksi musim kemarau yang akan berlangsung lebih panjang pada tahun 2025, Dinas Pertanian Kabupaten Garut telah menyusun strategi komprehensif untuk meminimalkan dampak terhadap sektor pertanian.</p>

<p>Kepala Dinas Pertanian, Ir. Dedi Supriadi, M.Si., menjelaskan bahwa strategi ini disusun berdasarkan analisis data cuaca dari BMKG dan pengalaman musim kemarau sebelumnya. "Kami harus proaktif dalam mengantisipasi dampak kemarau terhadap produksi pertanian," tegas nya.</p>

<p>Strategi yang telah disiapkan meliputi:</p>

<h3>1. Manajemen Air dan Irigasi</h3>
<ul>
<li>Optimalisasi jaringan irigasi yang ada</li>
<li>Pembangunan embung dan bozem baru</li>
<li>Penerapan sistem irigasi hemat air</li>
<li>Penjadwalan pemberian air secara bergilir</li>
</ul>

<h3>2. Diversifikasi Tanaman</h3>
<ul>
<li>Promosi tanaman tahan kering</li>
<li>Pengembangan tanaman hortikultura</li>
<li>Introduksi varietas padi hemat air</li>
<li>Pengembangan tanaman palawija</li>
</ul>

<h3>3. Teknologi Pertanian</h3>
<ul>
<li>Penerapan mulsa plastik dan organik</li>
<li>Sistem tanam biopori</li>
<li>Penggunaan pompa air tenaga surya</li>
<li>Teknologi greenhouse untuk sayuran</li>
</ul>

<p>Anggaran sebesar Rp 15 miliar telah dialokasikan untuk mendukung program ini. Dinas juga menjalin kerjasama dengan perguruan tinggi untuk penelitian dan pengembangan teknologi pertanian yang adaptif terhadap perubahan iklim.</p>',
                'status' => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($posts as $postData) {
            $postData['slug'] = Str::slug($postData['title']);
            $postData['author_id'] = $admin->id;
            $postData['views'] = rand(50, 500);
            $postData['meta'] = [
                'seo_title' => $postData['title'],
                'seo_description' => $postData['excerpt'],
                'featured' => rand(0, 1) == 1,
            ];

            Post::firstOrCreate(
                ['slug' => $postData['slug']],
                $postData
            );
        }
    }
}