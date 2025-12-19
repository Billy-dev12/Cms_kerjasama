<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure Admin User exists (fallback)
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Administrator',
                'email' => 'admin@lpkcahayatanu.com',
                'password' => bcrypt('password'),
            ]);
        }

        // 2. Categories
        $categories = [
            'Tips & Karir' => 'Berisi tips dan panduan seputar karir di Jepang.',
            'Berita Utama' => 'Berita terbaru dari LPK Cahaya Tanu Sudrajat.',
            'Kisah Sukses' => 'Inspirasi dari alumni yang sukses berkarir.',
        ];

        foreach ($categories as $name => $desc) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $tipsCat = Category::where('slug', 'tips-karir')->first();
        $newsCat = Category::where('slug', 'berita-utama')->first();
        $successCat = Category::where('slug', 'kisah-sukses')->first();

        // 3. Programs
        $programs = [
            [
                'name' => 'Program Beasiswa Caregiver (Kaigo)',
                'description' => "Program Beasiswa Caregiver (Kaigo) adalah salah satu **program unggulan** LPK Cahaya Tanu Sudrajat yang membuka kesempatan bagi peserta untuk meniti karier di bidang **perawatan lansia (caregiving)** di Jepang melalui jalur resmi dan terstruktur.

Program ini memberikan **beasiswa pelatihan bahasa Jepang, budaya kerja, serta keterampilan caregiving** bagi peserta berprestasi yang berminat bekerja di sektor kesehatan dan kemanusiaan.

Program ini memberikan beasiswa bahasa jepang, budaya kerja, serta pendidikan caregiver setara D3 (SENMON GAKKOU).",
                'benefits' => [
                    'Pelatihan Bahasa Jepang Intensif (Level N5–N3)',
                    'Pelatihan Keterampilan Caregiving sesuai standar Jepang',
                    'Pemahaman Budaya & Etika Kerja Jepang di sektor kesehatan',
                    'Pendampingan ujian sertifikasi dan proses seleksi kerja ke Jepang',
                    'Bimbingan administrasi hingga keberangkatan ke Jepang'
                ],
                'flow' => [
                    'Belajar Bahasa di Nihongo Gakkou Selama 1 Tahun',
                    'Belajar Senmon Gakkou Kaigo (D3 Caregiver) Selama 2 Tahun',
                    'Lulus Ujian Nasional Keperawatan (Kaigofukushishi)',
                    'Memperoleh Status Residance',
                    'Bekerja Diperusahaan Pemberi Beasiswa Selama 5 Tahun'
                ],
            ],
            [
                'name' => 'SSW (Tokutei Ginoi)',
                'description' => "Program Specified Skilled Worker (SSW) atau Tokutei Ginou adalah status residensi baru bagi tenaga kerja asing yang memiliki keahlian khusus di sektor industri tertentu di Jepang.

Program ini dirancang untuk Anda yang sudah memiliki dasar bahasa Jepang dan keterampilan teknis, atau bagi eks-magang yang ingin kembali bekerja di Jepang dengan status yang lebih profesional dan gaji yang lebih tinggi.",
                'benefits' => [
                    'Gaji setara standar pekerja Jepang',
                    'Kontrak kerja hingga 5 tahun',
                    'Bisa membawa keluarga (untuk SSW (ii))',
                    'Kesempatan karir jangka panjang'
                ],
                'flow' => [
                    'Pelatihan Bahasa & Skill (jika diperlukan)',
                    'Ujian JFT-Basic/JLPT & Skill Test',
                    'Wawancara User (Perusahaan Jepang)',
                    'Pengurusan COE & Visa',
                    'Berangkat ke Jepang'
                ],
            ],
            [
                'name' => 'Program Reguler',
                'description' => "Program Reguler adalah program pelatihan bahasa dan budaya Jepang intensif yang ditujukan bagi siapa saja yang ingin menguasai bahasa Jepang untuk tujuan studi, bekerja, atau pengembangan diri.

Kurikulum disusun secara sistematis mulai dari level dasar (N5) hingga tingkat lanjut, didukung dengan pengajar berpengalaman.",
                'benefits' => [
                    'Pembelajaran sistematis dan terstruktur',
                    'Fokus pada 4 aspek: Mendengar, Berbicara, Membaca, Menulis',
                    'Simulasi percakapan sehari-hari',
                    'Sertifikat pelatihan'
                ],
                'flow' => [
                    'Pendaftaran & Placement Test',
                    'Pembelajaran di Kelas',
                    'Evaluasi & Ujian Berkala',
                    'Ujian Akhir & Sertifikasi'
                ],
            ],
            [
                'name' => 'Persiapan Magang',
                'description' => "Program Persiapan Magang (Ginou Jisshuu) mempersiapkan calon peserta magang teknis untuk bekerja dan belajar di perusahaan Jepang.

Fokus program ini adalah pembentukan fisik, mental, disiplin, serta penguasaan bahasa Jepang dasar yang kuat agar peserta siap menghadapi dunia kerja di Jepang yang sesungguhnya.",
                'benefits' => [
                    'Pelatihan fisik dan disiplin (Fisik, Mental, Disiplin)',
                    'Bahasa Jepang dasar untuk komunikasi kerja',
                    'Pemahaman aturan dan keselamatan kerja (K3)',
                    'Seleksi wawancara dengan perusahaan penerima'
                ],
                'flow' => [
                    'Seleksi Masuk LPK',
                    'Pendidikan Dasar (Diksar)',
                    'Pelatihan Bahasa & Budaya',
                    'Wawancara User',
                    'Pemantapan & Keberangkatan'
                ],
            ],
            [
                'name' => 'Kursus Bahasa Jepang',
                'description' => "Kursus Bahasa Jepang terbuka untuk umum (pelajar, mahasiswa, karyawan) yang ingin belajar bahasa Jepang dari nol atau meningkatkan kemampuan yang sudah ada.

Tersedia kelas reguler, privat, dan persiapan JLPT (N5-N3) dengan jadwal yang fleksibel.",
                'benefits' => [
                    'Pengajar ramah dan berpengalaman',
                    'Materi mudah dipahami',
                    'Jadwal fleksibel (Pagi/Sore/Malam/Weekend)',
                    'Biaya terjangkau'
                ],
                'flow' => [
                    'Konsultasi kebutuhan belajar',
                    'Pilihan paket kursus',
                    'Mulai belajar',
                    'Evaluasi kemajuan'
                ],
            ],
        ];

        foreach ($programs as $progData) {
            Program::updateOrCreate(
                ['slug' => Str::slug($progData['name'])],
                [
                    'name' => $progData['name'],
                    'description' => $progData['description'],
                    'benefits' => $progData['benefits'],
                    'flow' => $progData['flow'],
                    // 'featured_image' => 'programs/'.Str::slug($progData['name']).'.jpg' // Placeholder
                ]
            );
        }

        // 4. Posts
        $posts = [
            [
                'title' => '5 Tips Sukses Lolos Interview Kerja ke Jepang',
                'category' => $tipsCat,
                'published_at' => '2024-05-15',
                'excerpt' => 'Mempersiapkan diri untuk interview kerja ke Jepang membutuhkan persiapan khusus. Simak 5 tips sukses dari kami.',
                'content' => 'Mempersiapkan diri untuk interview kerja ke Jepang membutuhkan persiapan khusus... (Isi artikel lengkap)',
            ],
            [
                'title' => 'Perbedaan SSW dan Program Magang Jepang',
                'category' => $tipsCat,
                'published_at' => '2024-05-02',
                'excerpt' => 'Banyak yang masih bingung antara program SSW dan program magang reguler. Artikel ini akan menjelaskan perbedaannya.',
                'content' => 'Banyak yang masih bingung antara program SSW dan program magang reguler... (Isi artikel lengkap)',
            ],
            [
                'title' => 'Pentingnya Menguasai Bahasa Jepang Level N3',
                'category' => $tipsCat,
                'published_at' => '2024-04-20',
                'excerpt' => 'Menguasai bahasa Jepang setidaknya hingga level N3 adalah kunci penting untuk kesuksesan karir Anda di Jepang.',
                'content' => 'Menguasai bahasa Jepang setidaknya hingga level N3 adalah kunci penting... (Isi artikel lengkap)',
            ],
            [
                'title' => 'Kisah Sukses Alumni: Dari Bandung ke Tokyo',
                'category' => $successCat,
                'published_at' => '2024-04-10',
                'excerpt' => 'Bergabunglah dengan perjalanan inspiratif salah satu alumni kami yang berhasil meraih kesuksesan bekerja di Tokyo.',
                'content' => 'Perjalanan inspiratif salah satu alumni kami... (Isi artikel lengkap)',
            ],
            [
                'title' => 'Biaya Hidup dan Gaji di Jepang untuk Pemula',
                'category' => $tipsCat,
                'published_at' => '2024-04-01',
                'excerpt' => 'Ingin tahu estimasi biaya hidup dan standar gaji di Jepang? Kami telah merangkum informasi penting ini.',
                'content' => 'Estimasi biaya hidup dan standar gaji di Jepang... (Isi artikel lengkap)',
            ],
            [
                'title' => 'Budaya Kerja di Jepang yang Harus Anda Tahu',
                'category' => $tipsCat,
                'published_at' => '2024-03-25',
                'excerpt' => 'Bekerja di Jepang berarti harus beradaptasi dengan budaya kerja yang unik. Pelajari etika dan norma yang berlaku.',
                'content' => 'Bekerja di Jepang berarti harus beradaptasi dengan budaya kerja yang unik... (Isi artikel lengkap)',
            ],
        ];

        foreach ($posts as $postData) {
            Post::updateOrCreate(
                ['slug' => Str::slug($postData['title'])],
                [
                    'title' => $postData['title'],
                    'category_id' => $postData['category']->id,
                    'author_id' => $user->id,
                    'excerpt' => $postData['excerpt'],
                    'content' => $postData['content'],
                    'status' => 'published',
                    'published_at' => $postData['published_at'],
                ]
            );
        }

        // 5. Gallery
        $gallery = Gallery::updateOrCreate(
            ['slug' => 'galeri-alumni'],
            [
                'title' => 'Galeri Alumni',
                'description' => 'Menjadi lembaga kerja profesional yang mencetak tenaga kerja terampil'
            ]
        );

        // Top Grid Photos (Portrait) - t1.jpg to t15.jpg
        for ($i = 1; $i <= 15; $i++) {
            Photo::updateOrCreate(
                ['path' => "assets/image/galeri/t{$i}.jpg"],
                [
                    'gallery_id' => $gallery->id,
                    'caption' => "Foto Potret {$i}",
                    'sort' => $i,
                ]
            );
        }

        // Bottom Grid Photos (Landscape) - b1.jpeg to b14.jpeg
        for ($i = 1; $i <= 14; $i++) {
            Photo::updateOrCreate(
                ['path' => "assets/image/galeri/b{$i}.jpeg"],
                [
                    'gallery_id' => $gallery->id,
                    'caption' => "Foto Lanskap {$i}",
                    'sort' => 15 + $i,
                ]
            );
        }
    }
}
