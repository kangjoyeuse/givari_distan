<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Complaint;
use App\Models\User;
use Carbon\Carbon;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $complaints = [
            [
                'name' => 'Ahmad Sutisna',
                'email' => 'ahmad.sutisna@email.com',
                'phone' => '081234567890',
                'subject' => 'Keluhan Distribusi Pupuk Bersubsidi Terlambat',
                'message' => 'Yang terhormat Bapak/Ibu,

Saya Ahmad Sutisna, petani dari Desa Sukamulya, Kecamatan Tarogong Kidul. Saya ingin menyampaikan keluhan mengenai keterlambatan distribusi pupuk bersubsidi yang seharusnya sudah tersedia sejak awal bulan ini.

Kami para petani sudah mendaftarkan diri sesuai prosedur dan telah menunggu hampir 3 minggu, namun pupuk belum juga tersedia di kios resmi. Padahal musim tanam sudah dimulai dan sangat membutuhkan pupuk untuk pemupukan dasar.

Mohon segera ditindaklanjuti agar distribusi pupuk dapat berjalan lancar sesuai jadwal. Terima kasih atas perhatiannya.',
                'status' => 'received',
                'responded_at' => null,
                'response' => null,
            ],
            [
                'name' => 'Siti Nurhalimah',
                'email' => 'siti.nurhalimah@email.com',
                'phone' => '081345678901',
                'subject' => 'Permintaan Bantuan Pengendalian Hama Wereng',
                'message' => 'Kepada Dinas Pertanian Kabupaten Garut,

Perkenalkan saya Siti Nurhalimah dari Kelompok Tani Maju Bersama, Desa Cibatu, Kecamatan Cilawu. Saat ini wilayah kami mengalami serangan hama wereng yang cukup parah pada tanaman padi.

Serangan sudah menyebar ke sekitar 15 hektar lahan padi dan dikhawatirkan akan meluas ke area lain. Kami sudah mencoba pengendalian mandiri namun belum berhasil optimal.

Mohon bantuan tim penyuluh dan ahli hama untuk turun langsung ke lapangan guna memberikan solusi pengendalian yang tepat. Kami sangat berharap ada tindakan segera sebelum kerusakan semakin meluas.

Terima kasih atas perhatian dan bantuannya.',
                'status' => 'processing',
                'responded_at' => Carbon::now()->subDays(2),
                'response' => 'Terima kasih atas laporan Ibu Siti. Tim kami akan segera mengirim penyuluh dan ahli hama ke lokasi untuk melakukan assessment dan memberikan bantuan teknis pengendalian hama wereng. Diperkirakan tim akan tiba dalam 2 hari ke depan.',
            ],
            [
                'name' => 'Dedi Hermawan',
                'email' => 'dedi.hermawan@email.com',
                'phone' => '081456789012',
                'subject' => 'Saran Pembangunan Jalan Tani di Desa Mekarjaya',
                'message' => 'Yth. Dinas Pertanian Kabupaten Garut,

Saya Dedi Hermawan, Ketua Kelompok Tani Harapan Jaya dari Desa Mekarjaya, Kecamatan Garut Kota. Kami ingin menyampaikan saran untuk pembangunan jalan tani di wilayah kami.

Saat ini akses menuju lahan pertanian sangat sulit terutama saat musim hujan. Jalan existing hanya berupa tanah yang berlumpur dan sulit dilalui kendaraan pengangkut hasil panen.

Kami mengusulkan pembangunan jalan tani sepanjang 2 km dari jalan utama menuju area persawahan. Hal ini akan sangat membantu dalam transportasi saprotan dan hasil panen.

Kami siap berpartisipasi dalam pembangunan baik tenaga maupun swadaya material. Mohon bisa dipertimbangkan dalam program pembangunan tahun depan.

Terima kasih atas perhatiannya.',
                'status' => 'done',
                'responded_at' => Carbon::now()->subDays(5),
                'response' => 'Terima kasih atas saran yang sangat baik dari Bapak Dedi. Usulan pembangunan jalan tani telah kami catat dan akan dimasukkan dalam proposal APBD tahun depan. Tim kami akan melakukan survey lokasi untuk mengetahui kebutuhan teknis dan anggaran yang diperlukan.',
            ],
            [
                'name' => 'Endang Suryadi',
                'email' => 'endang.suryadi@email.com',
                'phone' => '081567890123',
                'subject' => 'Keluhan Kualitas Benih Padi yang Diterima',
                'message' => 'Kepada Yth. Kepala Dinas Pertanian,

Saya Endang Suryadi, petani dari Desa Sukajadi, Kecamatan Samarang. Saya menerima bantuan benih padi varietas IR64 sebanyak 50 kg minggu lalu.

Namun setelah disemai, daya tumbuh benih tersebut sangat rendah, hanya sekitar 60%. Hal ini jauh dari standar yang seharusnya minimal 85%. Akibatnya, lahan saya tidak dapat ditanami secara optimal.

Saya khawatir hal serupa juga dialami petani lain yang menerima benih dari batch yang sama. Mohon dilakukan pengecekan kualitas benih dan jika memang bermasalah, kami meminta penggantian benih yang berkualitas baik.

Saya sudah menyiapkan dokumentasi foto dan siap menunjukkan kondisi persemaian kepada petugas yang akan melakukan verifikasi.

Demikian keluhan ini saya sampaikan, terima kasih.',
                'status' => 'received',
                'responded_at' => null,
                'response' => null,
            ],
            [
                'name' => 'Yayan Suryadi',
                'email' => 'yayan.suryadi@email.com',
                'phone' => '081678901234',
                'subject' => 'Permintaan Pelatihan Budidaya Hidroponik',
                'message' => 'Assalamualaikum,

Perkenalkan saya Yayan Suryadi dari Kelompok Tani Muda Harapan, Desa Jayaraga, Kecamatan Tarogong Kaler. Kami adalah kelompok tani yang beranggotakan 25 pemuda dengan usia rata-rata 25-30 tahun.

Kami sangat tertarik untuk mengembangkan usaha pertanian modern khususnya budidaya hidroponik untuk sayuran. Namun kami masih minim pengetahuan dan pengalaman di bidang tersebut.

Mohon bisa difasilitasi pelatihan budidaya hidroponik untuk kelompok kami. Kami sudah menyiapkan lokasi untuk praktek dan bersedia mengikuti semua prosedur yang ditetapkan.

Selain itu, jika memungkinkan, kami juga mengharapkan bantuan starter kit untuk memulai usaha hidroponik skala kecil.

Terima kasih atas perhatian dan dukungannya untuk pemuda tani.',
                'status' => 'processing',
                'responded_at' => Carbon::now()->subDays(1),
                'response' => 'Wa\'alaikumsalam. Terima kasih atas antusiasme Bapak Yayan dan kelompok tani muda. Kami akan menjadwalkan pelatihan hidroponik dalam program bulan depan. Tim akan menghubungi untuk koordinasi lebih lanjut.',
            ],
            [
                'name' => 'Asep Saepudin',
                'email' => 'asep.saepudin@email.com',
                'phone' => '081789012345',
                'subject' => 'Keluhan Penyuluh Jarang Berkunjung ke Desa',
                'message' => 'Yang terhormat,

Saya Asep Saepudin, petani dari Desa Pasirwangi, Kecamatan Cikajang. Saya ingin menyampaikan keluhan bahwa penyuluh pertanian di wilayah kami jarang melakukan kunjungan rutin.

Dalam 6 bulan terakhir, penyuluh hanya datang 2 kali dan itu pun hanya sebentar. Padahal kami sangat membutuhkan bimbingan teknis, terutama dalam penanganan penyakit blast pada tanaman padi.

Banyak petani di desa kami yang mengalami masalah serupa namun tidak tahu cara penanganan yang tepat. Kami berharap ada peningkatan intensitas kunjungan penyuluh untuk memberikan pendampingan yang lebih optimal.

Selain itu, jika memungkinkan, mohon dapat diselenggarakan pertemuan rutin kelompok tani dengan penyuluh minimal sebulan sekali.

Demikian keluhan ini kami sampaikan, terima kasih.',
                'status' => 'done',
                'responded_at' => Carbon::now()->subDays(7),
                'response' => 'Terima kasih atas masukan Bapak Asep. Kami akan melakukan evaluasi kinerja penyuluh dan memperbaiki jadwal kunjungan rutin. Mulai bulan depan akan ada program kunjungan mingguan dan pertemuan bulanan kelompok tani.',
            ],
            [
                'name' => 'Rina Marlina',
                'email' => 'rina.marlina@email.com',
                'phone' => '081890123456',
                'subject' => 'Pertanyaan Syarat Bantuan Alat Pertanian',
                'message' => 'Selamat pagi,

Saya Rina Marlina dari Kelompok Wanita Tani Srikandi, Desa Margahayu, Kecamatan Bayongbong. Kami ingin menanyakan syarat dan prosedur untuk mendapatkan bantuan alat pertanian.

Kelompok kami beranggotakan 30 orang dan sudah memiliki legalitas lengkap. Kami membutuhkan bantuan mesin perontok padi dan hand sprayer untuk efisiensi kerja.

Mohon informasi detail mengenai:
1. Syarat dan dokumen yang diperlukan
2. Prosedur pengajuan proposal
3. Timeline proses pengajuan
4. Jenis alat yang tersedia untuk bantuan

Kami siap melengkapi semua persyaratan yang dibutuhkan. Terima kasih atas informasinya.',
                'status' => 'done',
                'responded_at' => Carbon::now()->subDays(3),
                'response' => 'Selamat pagi Ibu Rina. Untuk bantuan alat pertanian, silakan menyiapkan: 1) Surat pengesahan kelompok, 2) RDKK, 3) Proposal kebutuhan alat, 4) KTP pengurus. Silakan datang ke kantor untuk konsultasi lebih detail.',
            ],
            [
                'name' => 'Ujang Komarudin',
                'email' => 'ujang.komarudin@email.com',
                'phone' => '081901234567',
                'subject' => 'Laporan Kerusakan Irigasi Desa',
                'message' => 'Kepada Dinas Pertanian Kabupaten Garut,

Saya Ujang Komarudin, Ketua P3A (Perkumpulan Petani Pemakai Air) Desa Cigedug, Kecamatan Cilawu. Kami melaporkan kerusakan saluran irigasi primer di wilayah kami.

Kerusakan terjadi akibat hujan deras minggu lalu yang menyebabkan longsor di beberapa titik. Akibatnya, aliran air ke persawahan terganggu dan mengancam tanaman padi yang sedang fase vegetatif.

Lokasi kerusakan:
- Saluran primer km 2+300 (longsor 20 meter)
- Saluran sekunder di RT 05 (amblas 15 meter)
- Pintu air di RT 07 (rusak berat)

Kami mohon bantuan perbaikan segera sebelum tanaman padi mengalami stress air yang dapat mengurangi produktivitas. P3A siap berpartisipasi dalam perbaikan dengan tenaga dan material lokal.

Terima kasih atas perhatian dan bantuannya.',
                'status' => 'processing',
                'responded_at' => Carbon::now()->subHours(6),
                'response' => 'Terima kasih atas laporan Bapak Ujang. Tim teknis kami akan segera turun ke lokasi untuk assessment kerusakan. Perbaikan darurat akan dilakukan dalam 48 jam untuk memastikan aliran air tidak terganggu lebih lama.',
            ],
        ];

        // Tambahkan beberapa user dummy jika diperlukan untuk user_id
        $users = User::all();
        
        foreach ($complaints as $complaintData) {
            // Random assign user_id untuk beberapa complaints (simulasi user yang login)
            if (rand(0, 1) && $users->count() > 0) {
                $complaintData['user_id'] = $users->random()->id;
            }

            $complaintData['meta'] = [
                'source' => rand(0, 1) ? 'website' : 'offline',
                'priority' => $this->getPriority($complaintData['subject']),
                'category' => $this->getCategory($complaintData['subject']),
                'location' => $this->getLocation($complaintData['message']),
                'follow_up_required' => in_array($complaintData['status'], ['received', 'processing']),
            ];

            // Use firstOrCreate with email and subject as unique identifiers
            Complaint::firstOrCreate(
                [
                    'email' => $complaintData['email'],
                    'subject' => $complaintData['subject']
                ],
                $complaintData
            );
        }
    }

    private function getPriority($subject)
    {
        $highPriorityKeywords = ['kerusakan', 'rusak', 'hama', 'gagal', 'terlambat'];
        $mediumPriorityKeywords = ['keluhan', 'kualitas', 'bantuan'];
        
        $subject = strtolower($subject);
        
        foreach ($highPriorityKeywords as $keyword) {
            if (str_contains($subject, $keyword)) {
                return 'high';
            }
        }
        
        foreach ($mediumPriorityKeywords as $keyword) {
            if (str_contains($subject, $keyword)) {
                return 'medium';
            }
        }
        
        return 'low';
    }

    private function getCategory($subject)
    {
        $subject = strtolower($subject);
        
        if (str_contains($subject, 'pupuk') || str_contains($subject, 'benih')) {
            return 'Sarana Produksi';
        } elseif (str_contains($subject, 'hama') || str_contains($subject, 'penyakit')) {
            return 'Perlindungan Tanaman';
        } elseif (str_contains($subject, 'alat') || str_contains($subject, 'mesin')) {
            return 'Alsintan';
        } elseif (str_contains($subject, 'pelatihan') || str_contains($subject, 'bimbingan')) {
            return 'Penyuluhan';
        } elseif (str_contains($subject, 'irigasi') || str_contains($subject, 'air')) {
            return 'Infrastruktur';
        } elseif (str_contains($subject, 'jalan')) {
            return 'Jalan Tani';
        } else {
            return 'Umum';
        }
    }

    private function getLocation($message)
    {
        // Extract location from message content
        $patterns = [
            '/Desa\s+([A-Za-z\s]+),?\s+Kecamatan\s+([A-Za-z\s]+)/i',
            '/Kecamatan\s+([A-Za-z\s]+)/i',
            '/Desa\s+([A-Za-z\s]+)/i'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $message, $matches)) {
                return trim($matches[0]);
            }
        }
        
        return 'Tidak disebutkan';
    }
}
