<?php

namespace App\Data;

/**
 * Konten statis halaman informasi portal.
 *
 * Karena data resmi institusi (pimpinan, berita, pengumuman, dan
 * program studi) belum diterbitkan melalui sistem, kelas ini hanya
 * memuat teks umum yang bersifat deskriptif. Artikel berita dan
 * pengumuman pada kelas ini adalah konten demonstrasi bertema
 * teknologi informasi untuk keperluan akademik — bukan pemberitaan
 * atau pengumuman resmi institusi, dan tidak memuat tanggal kegiatan.
 */
class PortalContent
{
    public static function welcome(): array
    {
        return [
            'quote' => '"Teknologi hanya bermakna ketika ia memecahkan persoalan nyata di tengah masyarakat."',
            'body' => 'Selamat datang di Portal Institut Informatika. Portal ini dihadirkan sebagai media informasi institusi untuk memperkenalkan profil, program studi, fasilitas kampus, serta karya mahasiswa di bidang teknologi informasi. Melalui portal ini, masyarakat dapat mengikuti perkembangan institusi dan menelusuri portofolio proyek yang dihasilkan mahasiswa.',
            'leader' => '',
            'position' => '',
        ];
    }

    public static function vision(): string
    {
        return 'Institut Informatika diarahkan menjadi institusi pendidikan tinggi yang unggul dalam bidang informatika, berkarakter, dan berkontribusi nyata bagi masyarakat melalui pendidikan, riset terapan, dan pengabdian. Rumusan visi dan misi institusi masih dalam tahap penyusunan.';
    }

    public static function missions(): array
    {
        return [
            ['code' => 'MISI 01', 'title' => 'Pendidikan berbasis proyek', 'description' => 'Menyelenggarakan pembelajaran yang menekankan praktik, penyelesaian masalah nyata, dan pengembangan portofolio karya mahasiswa.'],
            ['code' => 'MISI 02', 'title' => 'Riset terapan dan pengabdian', 'description' => 'Mengembangkan riset terapan serta kegiatan pengabdian yang memberi manfaat langsung bagi masyarakat dan dunia industri.'],
            ['code' => 'MISI 03', 'title' => 'Etika dan keamanan digital', 'description' => 'Menanamkan tanggung jawab etika, keamanan, dan keberlanjutan dalam setiap pemanfaatan teknologi informasi.'],
            ['code' => 'MISI 04', 'title' => 'Kolaborasi terbuka', 'description' => 'Membangun kolaborasi dengan mitra akademik, industri, dan masyarakat untuk memperluas dampak kegiatan institusi.'],
        ];
    }

    public static function news(): array
    {
        return [
            [
                'date' => '',
                'title' => 'Perkembangan Teknologi Web Modern',
                'summary' => 'Teknologi web terus berkembang melalui peningkatan kecepatan akses, keamanan, dan pengalaman pengguna. Pendekatan modern seperti arsitektur berbasis komponen, rendering di sisi server, serta perhatian pada kinerja dan aksesibilitas membuat aplikasi web lebih cepat dibuka dan lebih mudah digunakan di berbagai perangkat, termasuk ponsel.',
                'category' => 'Teknologi Web',
                'image' => 'images/berita/berita-web.jpg',
                'image_alt' => 'Ilustrasi laptop menampilkan kode program',
            ],
            [
                'date' => '',
                'title' => 'Pemanfaatan Internet of Things dalam Kehidupan Sehari-hari',
                'summary' => 'Internet of Things menghubungkan perangkat fisik seperti sensor, lampu, dan peralatan rumah tangga ke jaringan internet. Dengan koneksi tersebut, perangkat dapat saling bertukar data sehingga pengguna dapat memantau kondisi lingkungan dan mengendalikan peralatan dari jarak jauh melalui ponsel.',
                'category' => 'Internet of Things',
                'image' => 'images/berita/berita-iot.jpg',
                'image_alt' => 'Ilustrasi rangkaian sensor dan papan mikrokontroler',
            ],
            [
                'date' => '',
                'title' => 'Pengenalan Artificial Intelligence dan Peranannya',
                'summary' => 'Artificial Intelligence adalah cabang ilmu komputer yang memungkinkan sistem meniru kemampuan berpikir manusia, seperti mengenali pola pada data, memahami bahasa, dan mengambil keputusan sederhana. Penerapannya kini membantu berbagai pekerjaan, mulai dari rekomendasi layanan hingga pendeteksian objek pada gambar.',
                'category' => 'Artificial Intelligence',
                // File berita-ai.jpg pada paket aset berisi ilustrasi tempat sampah
                // pilah, sehingga tidak digunakan untuk artikel ini; gambar seminar
                // dipakai sebagai ilustrasi pemaparan materi pengenalan teknologi.
                'image' => 'images/berita/berita-seminar.jpg',
                'image_alt' => 'Ilustrasi pemaparan materi teknologi di hadapan peserta',
            ],
            [
                'date' => '',
                'title' => 'Pentingnya Keamanan Data bagi Pengguna Digital',
                'summary' => 'Data pribadi seperti kata sandi, alamat email, dan riwayat aktivitas memiliki nilai yang besar sehingga harus dilindungi. Langkah sederhana seperti menggunakan kata sandi yang kuat dan berbeda untuk setiap akun, mengaktifkan autentikasi dua langkah, serta berhati-hati terhadap tautan mencurigakan dapat mengurangi risiko kebocoran data.',
                'category' => 'Keamanan Siber',
                'image' => 'images/berita/berita-keamanan.jpg',
                'image_alt' => 'Ilustrasi perisai dan gembok digital pada layar',
            ],
            [
                'date' => '',
                'title' => 'Pengembangan Aplikasi Mobile yang Berorientasi Pengguna',
                'summary' => 'Aplikasi mobile yang baik dirancang berdasarkan kebutuhan penggunanya. Proses pengembangan yang berorientasi pengguna dimulai dari memahami persoalan yang ingin diselesaikan, menyusun rancangan awal antarmuka, mengujinya kepada pengguna, lalu memperbaiki desain berdasarkan masukan yang diperoleh sebelum aplikasi dirilis secara luas.',
                'category' => 'Aplikasi Mobile',
                // Folder berita tidak memiliki ilustrasi ponsel, sehingga
                // ilustrasi aplikasi mobile pada gambar proyek terkait dipakai.
                'image' => 'images/projects/manajemen-tugas.jpg',
                'image_alt' => 'Ilustrasi aplikasi mobile pada ponsel yang dipegang pengguna',
            ],
            [
                'date' => '',
                'title' => 'Mengolah dan Memvisualisasikan Data dengan Lebih Baik',
                'summary' => 'Data mentah hanya bermanfaat apabila diolah dan disajikan dengan cara yang mudah dipahami. Pengolahan data meliputi pembersihan, pengelompokan, dan peringkasan, sedangkan visualisasi melalui grafik dan dashboard membantu menunjukkan pola serta tren sehingga keputusan dapat diambil berdasarkan bukti yang jelas.',
                'category' => 'Data dan Analitik',
                'image' => 'images/berita/berita-data.jpg',
                'image_alt' => 'Ilustrasi grafik dan bagan pada layar dashboard',
            ],
        ];
    }

    public static function announcements(): array
    {
        return [
            [
                'label' => 'Panduan Portal',
                'title' => 'Panduan Melihat Portofolio Proyek',
                'summary' => 'Buka menu Portofolio pada navigasi utama untuk melihat daftar proyek mahasiswa. Klik kartu proyek untuk membaca deskripsi lengkap, nama tim, tahun pengerjaan, serta kategori yang melekat pada proyek tersebut.',
                'image' => 'images/pengumuman/informasi-layanan.jpg',
                'image_alt' => 'Ilustrasi corong pengeras suara sebagai simbol informasi',
            ],
            [
                'label' => 'Panduan Portal',
                'title' => 'Informasi Penggunaan Filter Kategori',
                'summary' => 'Pada halaman portofolio tersedia tombol filter berdasarkan kategori. Pilih salah satu kategori untuk menampilkan proyek yang sesuai, atau pilih Semua Proyek untuk kembali menampilkan seluruh daftar tanpa penyaringan.',
                'image' => 'images/pengumuman/papan-informasi.jpg',
                'image_alt' => 'Ilustrasi papan informasi dengan lembar pengumuman',
            ],
            [
                'label' => 'Panduan Portal',
                'title' => 'Panduan Navigasi Portal',
                'summary' => 'Navigasi utama memuat halaman Beranda, Profil, Berita, Pengumuman, Program Studi, Fasilitas, dan Portofolio. Tautan yang sama juga tersedia pada bagian footer untuk memudahkan berpindah antarhalaman.',
            ],
        ];
    }

    public static function studyPrograms(): array
    {
        return [
            ['code' => 'Bidang 01', 'name' => 'Ilmu Komputer dan Teknologi Informasi', 'description' => 'Fondasi komputasi, sistem informasi, pemrograman, dan pemanfaatan teknologi dalam berbagai bidang kehidupan.', 'image' => 'images/hero/hero-teknologi.jpg', 'image_alt' => 'Ilustrasi layar komputer yang menampilkan kode program'],
            ['code' => 'Bidang 02', 'name' => 'Rekayasa Perangkat Lunak', 'description' => 'Perancangan, pengembangan, pengujian, dan pengelolaan perangkat lunak yang andal untuk kebutuhan nyata.', 'image' => 'images/program-studi/program-ti.jpg', 'image_alt' => 'Ilustrasi meja kerja dengan laptop dan layar yang menampilkan kode program'],
            ['code' => 'Bidang 03', 'name' => 'Data dan Kecerdasan Buatan', 'description' => 'Pengolahan data, analisis informasi, dan penerapan metode cerdas untuk mendukung pengambilan keputusan.', 'image' => 'images/projects/dashboard-analisis.jpg', 'image_alt' => 'Ilustrasi grafik analisis data pada layar'],
            ['code' => 'Bidang 04', 'name' => 'Jaringan dan Keamanan Sistem', 'description' => 'Infrastruktur jaringan, administrasi sistem, serta perlindungan keamanan informasi pada lingkungan digital.', 'image' => 'images/program-studi/program-jaringan.jpg', 'image_alt' => 'Ilustrasi rak server jaringan dengan kabel biru'],
        ];
    }

    public static function facilities(): array
    {
        return [
            ['icon' => 'library', 'name' => 'Perpustakaan dan Sumber Belajar', 'description' => 'Akses terhadap koleksi literatur, referensi, dan sumber belajar untuk mendukung kegiatan akademik.', 'image' => 'images/fasilitas/perpustakaan.jpg', 'image_alt' => 'Ilustrasi ruang perpustakaan dengan rak buku dan meja belajar'],
            ['icon' => 'laboratory', 'name' => 'Laboratorium Komputasi', 'description' => 'Sarana praktik komputasi untuk menunjang perkuliahan, praktikum, dan pengembangan proyek mahasiswa.', 'image' => 'images/fasilitas/laboratorium-komputer.jpg', 'image_alt' => 'Ilustrasi laboratorium komputer dengan deretan komputer'],
            ['icon' => 'learning', 'name' => 'Ruang Belajar dan Diskusi', 'description' => 'Ruang interaksi akademik untuk diskusi, kerja kelompok, dan pengembangan gagasan mahasiswa.', 'image' => 'images/fasilitas/ruang-kelas.jpg', 'image_alt' => 'Ilustrasi ruang kelas dengan deretan meja dan kursi'],
            ['icon' => 'services', 'name' => 'Layanan Akademik dan Kemahasiswaan', 'description' => 'Layanan pendukung kegiatan administrasi akademik dan pembinaan kemahasiswaan.'],
        ];
    }
}
