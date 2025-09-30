<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Tentang Kami',
                'content' => '<h2>Dinas Pertanian Kabupaten Garut</h2>

<p>Dinas Pertanian Kabupaten Garut adalah salah satu Organisasi Perangkat Daerah (OPD) yang bertugas melaksanakan urusan pemerintahan di bidang pertanian. Kami berkomitmen untuk memajukan sektor pertanian di Kabupaten Garut melalui berbagai program dan inovasi.</p>

<h3>Visi</h3>
<p><em>"Terwujudnya Pertanian Modern, Berkelanjutan, dan Berdaya Saing untuk Kesejahteraan Petani Garut"</em></p>

<h3>Misi</h3>
<ol>
<li>Meningkatkan produktivitas dan kualitas hasil pertanian melalui penerapan teknologi modern</li>
<li>Mengembangkan sumber daya manusia pertanian yang profesional dan berdaya saing</li>
<li>Memperkuat kelembagaan petani dan kemitraan agribisnis</li>
<li>Melestarikan sumber daya alam dan lingkungan hidup</li>
<li>Meningkatkan akses pasar dan nilai tambah produk pertanian</li>
</ol>

<h3>Tugas Pokok dan Fungsi</h3>
<p>Dinas Pertanian Kabupaten Garut memiliki tugas pokok melaksanakan urusan pemerintahan daerah di bidang pertanian berdasarkan asas otonomi dan tugas pembantuan.</p>

<h4>Fungsi Dinas Pertanian:</h4>
<ul>
<li>Perumusan kebijakan teknis di bidang pertanian</li>
<li>Penyelenggaraan urusan pemerintahan dan pelayanan umum</li>
<li>Pembinaan dan pelaksanaan tugas di bidang pertanian</li>
<li>Pelaksanaan tugas lain yang diberikan oleh Bupati</li>
</ul>

<h3>Struktur Organisasi</h3>
<p>Dinas Pertanian Kabupaten Garut dipimpin oleh seorang Kepala Dinas yang dibantu oleh:</p>
<ul>
<li>Sekretaris</li>
<li>Bidang Tanaman Pangan dan Hortikultura</li>
<li>Bidang Perkebunan dan Peternakan</li>
<li>Bidang Prasarana dan Sarana Pertanian</li>
<li>Unit Pelaksana Teknis Daerah (UPTD)</li>
</ul>',
                'status' => 'published',
            ],
            [
                'title' => 'Kontak',
                'content' => '<h2>Hubungi Kami</h2>

<p>Untuk informasi lebih lanjut atau konsultasi terkait pertanian, Anda dapat menghubungi kami melalui:</p>

<h3>Alamat Kantor</h3>
<p>Jl. Pembangunan No. 71<br>
Tarogong Kidul, Kabupaten Garut<br>
Jawa Barat 44151</p>

<h3>Kontak</h3>
<ul>
<li><strong>Telepon:</strong> (0262) 232123</li>
<li><strong>Fax:</strong> (0262) 232124</li>
<li><strong>Email:</strong> dispertan@garutkab.go.id</li>
<li><strong>Website:</strong> www.garutkab.go.id</li>
</ul>

<h3>Jam Pelayanan</h3>
<p><strong>Senin - Kamis:</strong> 07.30 - 16.00 WIB<br>
<strong>Jumat:</strong> 07.30 - 11.30 WIB<br>
<strong>Sabtu - Minggu:</strong> Tutup</p>

<h3>Pelayanan Online</h3>
<p>Kami juga menyediakan layanan konsultasi online melalui:</p>
<ul>
<li><strong>WhatsApp:</strong> 0812-3456-7890</li>
<li><strong>Instagram:</strong> @dispertangarut</li>
<li><strong>Facebook:</strong> Dinas Pertanian Kabupaten Garut</li>
</ul>

<h3>Lokasi</h3>
<p>Kantor Dinas Pertanian Kabupaten Garut terletak di pusat kota Garut, mudah diakses dengan kendaraan umum maupun pribadi. Tersedia area parkir yang luas untuk kenyamanan pengunjung.</p>

<div style="margin-top: 20px; padding: 15px; background-color: #f0f9ff; border-left: 4px solid #0ea5e9;">
<p><strong>Catatan:</strong> Untuk pelayanan yang memerlukan dokumen, harap bawa persyaratan yang lengkap sesuai dengan jenis layanan yang dibutuhkan.</p>
</div>',
                'status' => 'published',
            ],
            [
                'title' => 'Sejarah',
                'content' => '<h2>Sejarah Dinas Pertanian Kabupaten Garut</h2>

<p>Dinas Pertanian Kabupaten Garut memiliki sejarah panjang dalam mendukung pembangunan sektor pertanian di wilayah Garut. Perjalanan organisasi ini mencerminkan dinamika pembangunan pertanian dari masa ke masa.</p>

<h3>Era Awal (1950-1970)</h3>
<p>Pada awal kemerdekaan Indonesia, urusan pertanian di Kabupaten Garut ditangani oleh Jawatan Pertanian yang merupakan bagian dari Pemerintah Daerah Tingkat II Garut. Fokus utama pada masa ini adalah rehabilitasi lahan pertanian pasca kemerdekaan dan peningkatan produksi pangan untuk swasembada.</p>

<h3>Periode Pembangunan (1970-1990)</h3>
<p>Seiring dengan program Revolusi Hijau nasional, Jawatan Pertanian berkembang menjadi Dinas Pertanian dengan struktur organisasi yang lebih kompleks. Periode ini ditandai dengan:</p>
<ul>
<li>Introduksi varietas unggul padi</li>
<li>Program intensifikasi pertanian</li>
<li>Pembangunan jaringan irigasi</li>
<li>Pengembangan sistem penyuluhan pertanian</li>
</ul>

<h3>Era Reformasi (1990-2000)</h3>
<p>Pada era ini, Dinas Pertanian mulai mengembangkan diversifikasi pertanian dengan fokus pada tanaman hortikultura dan perkebunan. Kabupaten Garut mulai dikenal sebagai sentra produksi kentang, bawang putih, dan jeruk.</p>

<h3>Modernisasi (2000-sekarang)</h3>
<p>Memasuki abad ke-21, Dinas Pertanian Kabupaten Garut terus bertransformasi dengan menerapkan teknologi modern dan pendekatan berkelanjutan. Program-program unggulan meliputi:</p>
<ul>
<li>Pertanian presisi dengan teknologi GPS</li>
<li>Sistem informasi pertanian berbasis digital</li>
<li>Pengembangan agribisnis dan agrowisata</li>
<li>Program sertifikasi produk organik</li>
<li>Kemitraan dengan perguruan tinggi dan lembaga penelitian</li>
</ul>

<h3>Pencapaian Bersejarah</h3>
<ul>
<li><strong>1985:</strong> Garut mencapai swasembada beras pertama kali</li>
<li><strong>1995:</strong> Pengembangan kentang Garut sebagai komoditas unggulan</li>
<li><strong>2005:</strong> Sertifikasi Indikasi Geografis Dodol Garut</li>
<li><strong>2015:</strong> Penghargaan Kabupaten Terbaik dalam Pengembangan Agribisnis</li>
<li><strong>2020:</strong> Implementasi sistem digital farming</li>
</ul>

<p>Hingga saat ini, Dinas Pertanian Kabupaten Garut terus berkomitmen untuk menjadi garda terdepan dalam pembangunan pertanian yang modern, berkelanjutan, dan berdaya saing.</p>',
                'status' => 'published',
            ],
            [
                'title' => 'Layanan',
                'content' => '<h2>Layanan Dinas Pertanian Kabupaten Garut</h2>

<p>Dinas Pertanian Kabupaten Garut menyediakan berbagai layanan untuk mendukung pengembangan sektor pertanian. Berikut adalah layanan yang tersedia:</p>

<h3>1. Pelayanan Penyuluhan Pertanian</h3>
<ul>
<li>Bimbingan teknis budidaya tanaman</li>
<li>Konsultasi pemecahan masalah pertanian</li>
<li>Pelatihan teknologi pertanian modern</li>
<li>Pendampingan kelompok tani</li>
</ul>

<h3>2. Pelayanan Sarana Produksi</h3>
<ul>
<li>Distribusi benih bersertifikat</li>
<li>Penyaluran pupuk bersubsidi</li>
<li>Bantuan alat dan mesin pertanian</li>
<li>Pengadaan pestisida dan fungisida</li>
</ul>

<h3>3. Pelayanan Sertifikasi</h3>
<ul>
<li>Sertifikasi benih</li>
<li>Sertifikasi produk organik</li>
<li>Sertifikasi Indikasi Geografis</li>
<li>Sertifikasi Good Agricultural Practices (GAP)</li>
</ul>

<h3>4. Pelayanan Laboratorium</h3>
<ul>
<li>Uji kualitas tanah</li>
<li>Analisis hama dan penyakit tanaman</li>
<li>Uji residu pestisida</li>
<li>Analisis kualitas produk pertanian</li>
</ul>

<h3>5. Pelayanan Informasi</h3>
<ul>
<li>Informasi cuaca dan iklim pertanian</li>
<li>Data harga komoditas pertanian</li>
<li>Informasi teknologi pertanian terbaru</li>
<li>Database petani dan kelompok tani</li>
</ul>

<h3>6. Pelayanan Kemitraan</h3>
<ul>
<li>Fasilitasi kerjasama dengan investor</li>
<li>Bantuan akses pasar</li>
<li>Pengembangan agribisnis</li>
<li>Kemitraan dengan lembaga penelitian</li>
</ul>

<h3>Persyaratan Umum Pelayanan</h3>
<ol>
<li>Mengisi formulir permohonan</li>
<li>Menyerahkan fotokopi KTP</li>
<li>Menyerahkan dokumen pendukung sesuai jenis layanan</li>
<li>Membayar retribusi sesuai peraturan yang berlaku (jika ada)</li>
</ol>

<h3>Standar Pelayanan</h3>
<ul>
<li>Pelayanan dilakukan dengan ramah dan profesional</li>
<li>Waktu penyelesaian sesuai standar yang ditetapkan</li>
<li>Tidak ada pungutan di luar ketentuan resmi</li>
<li>Memberikan kepastian dan transparansi proses</li>
</ul>

<div style="margin-top: 20px; padding: 15px; background-color: #fef3c7; border-left: 4px solid #f59e0b;">
<p><strong>Informasi:</strong> Untuk informasi lebih detail tentang masing-masing layanan, silakan hubungi kantor kami atau kunjungi website resmi.</p>
</div>',
                'status' => 'published',
            ],
            [
                'title' => 'Struktur Organisasi',
                'content' => '<h2>Struktur Organisasi Dinas Pertanian Kabupaten Garut</h2>

<p>Dinas Pertanian Kabupaten Garut memiliki struktur organisasi yang terorganisir untuk menjalankan tugas dan fungsinya secara efektif dan efisien.</p>

<h3>Kepala Dinas</h3>
<p><strong>Ir. Ahmad Subarno, M.Si.</strong><br>
Memimpin dan mengkoordinasikan seluruh kegiatan Dinas Pertanian</p>

<h3>Sekretariat</h3>
<p><strong>Sekretaris:</strong> Drs. Bambang Hermawan, M.AP.</p>
<h4>Sub Bagian:</h4>
<ul>
<li><strong>Sub Bagian Umum dan Kepegawaian</strong><br>Kasubbag: Endang Suryani, S.Sos.</li>
<li><strong>Sub Bagian Keuangan</strong><br>Kasubbag: Dedi Kurniawan, S.E.</li>
<li><strong>Sub Bagian Program</strong><br>Kasubbag: Siti Nurhasanah, S.P.</li>
</ul>

<h3>Bidang Tanaman Pangan dan Hortikultura</h3>
<p><strong>Kabid:</strong> Ir. Dedi Supriadi, M.Si.</p>
<h4>Seksi:</h4>
<ul>
<li><strong>Seksi Tanaman Pangan</strong><br>Kasi: Asep Ridwan, S.P., M.P.</li>
<li><strong>Seksi Hortikultura</strong><br>Kasi: Dr. Rina Susanti, S.P., M.Si.</li>
<li><strong>Seksi Perlindungan Tanaman</strong><br>Kasi: Ir. Ujang Komarudin</li>
</ul>

<h3>Bidang Perkebunan dan Peternakan</h3>
<p><strong>Kabid:</strong> drh. Hendra Gunawan, M.P.</p>
<h4>Seksi:</h4>
<ul>
<li><strong>Seksi Perkebunan</strong><br>Kasi: Yudi Hermawan, S.P.</li>
<li><strong>Seksi Peternakan</strong><br>Kasi: drh. Sari Indrawati</li>
<li><strong>Seksi Kesehatan Hewan</strong><br>Kasi: drh. Agus Salim, M.P.</li>
</ul>

<h3>Bidang Prasarana dan Sarana Pertanian</h3>
<p><strong>Kabid:</strong> Ir. Tono Supriatna, M.T.</p>
<h4>Seksi:</h4>
<ul>
<li><strong>Seksi Pupuk dan Pestisida</strong><br>Kasi: Dadang Rohandi, S.P.</li>
<li><strong>Seksi Alat dan Mesin Pertanian</strong><br>Kasi: Engkus Kusmana, S.T.</li>
<li><strong>Seksi Pengolahan dan Pemasaran</strong><br>Kasi: Nunung Nurhayati, S.E.</li>
</ul>

<h3>Unit Pelaksana Teknis Daerah (UPTD)</h3>
<h4>UPTD Balai Penyuluhan Pertanian (5 Unit)</h4>
<ul>
<li>BPP Garut Kota - Kepala: Cecep Rustandi, S.P.</li>
<li>BPP Tarogong - Kepala: Yayan Suryadi, S.P.</li>
<li>BPP Samarang - Kepala: Ade Koswara, S.P.</li>
<li>BPP Cilawu - Kepala: Eri Kurniawan, S.P.</li>
<li>BPP Cikajang - Kepala: Dewi Sartika, S.P.</li>
</ul>

<h4>UPTD Laboratorium Pertanian</h4>
<p>Kepala: Dr. Retno Widiastuti, S.P., M.Si.</p>

<h4>UPTD Balai Benih</h4>
<p>Kepala: Ir. Wawan Setiawan</p>

<h3>Kelompok Jabatan Fungsional</h3>
<ul>
<li><strong>Penyuluh Pertanian:</strong> 45 orang</li>
<li><strong>Medik Veteriner:</strong> 8 orang</li>
<li><strong>Paramedik Veteriner:</strong> 12 orang</li>
<li><strong>Analis Laboratorium:</strong> 6 orang</li>
</ul>

<p><em>Struktur organisasi ini dapat berubah sesuai dengan perkembangan organisasi dan kebutuhan pelayanan.</em></p>',
                'status' => 'published',
            ],
            [
                'title' => 'Kebijakan Privasi',
                'content' => '<h2>Kebijakan Privasi</h2>

<p>Dinas Pertanian Kabupaten Garut berkomitmen untuk melindungi privasi dan keamanan data pribadi pengunjung website dan pengguna layanan kami. Kebijakan privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda.</p>

<h3>Informasi yang Kami Kumpulkan</h3>
<h4>1. Informasi Pribadi</h4>
<ul>
<li>Nama lengkap</li>
<li>Alamat email</li>
<li>Nomor telepon</li>
<li>Alamat tempat tinggal</li>
<li>NIK/KTP</li>
</ul>

<h4>2. Informasi Teknis</h4>
<ul>
<li>Alamat IP</li>
<li>Jenis browser dan perangkat</li>
<li>Halaman yang dikunjungi</li>
<li>Waktu kunjungan</li>
<li>Data cookies</li>
</ul>

<h3>Tujuan Pengumpulan Data</h3>
<p>Informasi yang dikumpulkan digunakan untuk:</p>
<ul>
<li>Memberikan layanan pertanian yang diminta</li>
<li>Komunikasi terkait program dan kegiatan</li>
<li>Peningkatan kualitas layanan</li>
<li>Analisis statistik penggunaan website</li>
<li>Kepatuhan terhadap peraturan perundang-undangan</li>
</ul>

<h3>Perlindungan Data</h3>
<p>Kami menerapkan langkah-langkah keamanan untuk melindungi data pribadi:</p>
<ul>
<li>Enkripsi data sensitif</li>
<li>Akses terbatas hanya untuk petugas yang berwenang</li>
<li>Backup data secara berkala</li>
<li>Monitoring sistem keamanan</li>
<li>Pelatihan keamanan data untuk pegawai</li>
</ul>

<h3>Pembagian Informasi</h3>
<p>Kami tidak akan membagikan informasi pribadi Anda kepada pihak ketiga, kecuali:</p>
<ul>
<li>Atas persetujuan eksplisit dari Anda</li>
<li>Untuk memenuhi kewajiban hukum</li>
<li>Dalam rangka kerja sama dengan instansi pemerintah lain</li>
<li>Untuk melindungi keamanan dan keselamatan</li>
</ul>

<h3>Hak Pengguna</h3>
<p>Anda memiliki hak untuk:</p>
<ul>
<li>Mengakses data pribadi yang kami miliki</li>
<li>Meminta koreksi data yang tidak akurat</li>
<li>Meminta penghapusan data pribadi</li>
<li>Membatasi penggunaan data pribadi</li>
<li>Memperoleh salinan data pribadi</li>
</ul>

<h3>Cookies</h3>
<p>Website kami menggunakan cookies untuk:</p>
<ul>
<li>Menyimpan preferensi pengguna</li>
<li>Menganalisis traffic website</li>
<li>Meningkatkan pengalaman pengguna</li>
</ul>
<p>Anda dapat mengatur browser untuk menolak cookies, namun hal ini mungkin mempengaruhi fungsionalitas website.</p>

<h3>Retensi Data</h3>
<p>Data pribadi akan disimpan selama:</p>
<ul>
<li>Diperlukan untuk tujuan yang telah ditetapkan</li>
<li>Diwajibkan oleh peraturan perundang-undangan</li>
<li>Tidak ada permintaan penghapusan dari pengguna</li>
</ul>

<h3>Perubahan Kebijakan</h3>
<p>Kebijakan privasi ini dapat diperbarui sewaktu-waktu. Perubahan akan diinformasikan melalui website resmi kami.</p>

<h3>Kontak</h3>
<p>Untuk pertanyaan tentang kebijakan privasi, hubungi:</p>
<ul>
<li>Email: privacy@garutkab.go.id</li>
<li>Telepon: (0262) 232123</li>
<li>Alamat: Jl. Pembangunan No. 71, Tarogong Kidul, Garut</li>
</ul>

<p><em>Kebijakan privasi ini berlaku sejak tanggal 1 Januari 2025.</em></p>',
                'status' => 'published',
            ],
        ];

        foreach ($pages as $pageData) {
            $pageData['slug'] = Str::slug($pageData['title']);
            $pageData['meta'] = [
                'seo_title' => $pageData['title'] . ' - Dinas Pertanian Kabupaten Garut',
                'seo_description' => 'Informasi ' . strtolower($pageData['title']) . ' Dinas Pertanian Kabupaten Garut',
                'show_in_menu' => in_array($pageData['title'], ['Tentang Kami', 'Kontak', 'Layanan']),
            ];

            Page::firstOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }
    }
}