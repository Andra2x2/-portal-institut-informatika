<?php

namespace Database\Seeders;

use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Database\Seeder;

/**
 * Data demonstrasi portofolio untuk keperluan akademik (UAS Praktik IMK).
 *
 * Seluruh proyek dan tim pada seeder ini adalah data demonstrasi, bukan
 * karya mahasiswa nyata. Seeder bersifat idempotent: tag dicari berdasarkan
 * slug dan proyek berdasarkan slug melalui updateOrCreate, kemudian relasi
 * tag disinkronkan ulang, sehingga menjalankannya berkali-kali tidak membuat
 * data duplikat dan tidak menghapus data lain yang sudah ada.
 *
 * Cara menjalankan (basis data lokal):
 *   php artisan db:seed --class=DummyPortalSeeder
 */
class DummyPortalSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'web-development' => 'Web Development',
            'internet-of-things' => 'Internet of Things',
            'artificial-intelligence' => 'Artificial Intelligence',
            'database' => 'Database',
            'mobile-application' => 'Mobile Application',
            'ui-ux-design' => 'UI/UX Design',
            'cybersecurity' => 'Cybersecurity',
            'networking' => 'Networking',
        ];

        foreach ($tags as $slug => $name) {
            Tag::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        $projects = [
            [
                'slug' => 'sistem-informasi-perpustakaan',
                'title' => 'Sistem Informasi Perpustakaan',
                'student_name' => 'Tim Demonstrasi A',
                'study_program' => null,
                'year' => 2026,
                'description' => 'Proyek demonstrasi berupa sistem informasi perpustakaan untuk mengelola data buku, anggota, peminjaman, dan pengembalian. Sistem ini dirancang dengan basis data relasional dan antarmuka web yang memudahkan pustakawan melakukan pencarian koleksi secara cepat.',
                'thumbnail_path' => 'images/projects/perpustakaan.jpg',
                'repository_url' => null,
                'demo_url' => null,
                'status' => 'published',
                'tags' => ['web-development', 'database'],
            ],
            [
                'slug' => 'smart-home-berbasis-iot',
                'title' => 'Smart Home Berbasis IoT',
                'student_name' => 'Tim Demonstrasi B',
                'study_program' => null,
                'year' => 2026,
                'description' => 'Proyek demonstrasi smart home berbasis Internet of Things yang memungkinkan pengguna memantau dan mengendalikan perangkat rumah dari jarak jauh. Konsepnya mencakup sensor suhu dan cahaya, aktuator lampu, serta dasbor sederhana untuk menampilkan kondisi rumah secara waktu nyata.',
                'thumbnail_path' => 'images/projects/smart-home-iot.jpg',
                'repository_url' => null,
                'demo_url' => null,
                'status' => 'published',
                'tags' => ['internet-of-things', 'networking'],
            ],
            [
                'slug' => 'aplikasi-kasir-digital',
                'title' => 'Aplikasi Kasir Digital',
                'student_name' => 'Tim Demonstrasi C',
                'study_program' => null,
                'year' => 2025,
                'description' => 'Proyek demonstrasi aplikasi kasir digital untuk mencatat transaksi penjualan pada usaha kecil. Fitur yang dirancang meliputi katalog produk, pencatatan pembayaran, struk digital, dan rekap penjualan harian yang tersimpan dalam basis data.',
                // kasir-digital.jpg tidak tersedia pada paket aset yang disalin,
                // sehingga ilustrasi lokal kasir digital dipakai sebagai thumbnail.
                'thumbnail_path' => 'images/projects/pos-digital.svg',
                'repository_url' => null,
                'demo_url' => null,
                'status' => 'published',
                'tags' => ['mobile-application', 'database'],
            ],
            [
                'slug' => 'sistem-deteksi-sampah',
                'title' => 'Sistem Deteksi Sampah',
                'student_name' => 'Tim Demonstrasi D',
                'study_program' => null,
                'year' => 2026,
                'description' => 'Proyek demonstrasi sistem deteksi sampah berbasis visi komputer dan sensor jarak yang dapat membantu memilah jenis sampah pada titik pembuangan. Kamera digunakan untuk mengenali objek, sedangkan sensor jarak membantu mengetahui tingkat kepenuhan tempat sampah.',
                'thumbnail_path' => 'images/projects/deteksi-sampah.jpg',
                'repository_url' => null,
                'demo_url' => null,
                'status' => 'published',
                'tags' => ['artificial-intelligence', 'internet-of-things'],
            ],
            [
                'slug' => 'aplikasi-manajemen-tugas',
                'title' => 'Aplikasi Manajemen Tugas',
                'student_name' => 'Tim Demonstrasi E',
                'study_program' => null,
                'year' => 2025,
                'description' => 'Proyek demonstrasi aplikasi mobile untuk mengelola tugas harian dengan daftar prioritas, pengingat, dan penanda kemajuan. Perancangan antarmukanya menekankan kesederhanaan alur penggunaan agar tugas dapat dicatat dan diselesaikan dengan cepat.',
                'thumbnail_path' => 'images/projects/manajemen-tugas.jpg',
                'repository_url' => null,
                'demo_url' => null,
                'status' => 'published',
                'tags' => ['mobile-application', 'ui-ux-design'],
            ],
            [
                'slug' => 'sistem-monitoring-suhu',
                'title' => 'Sistem Monitoring Suhu',
                'student_name' => 'Tim Demonstrasi F',
                'study_program' => null,
                'year' => 2026,
                'description' => 'Proyek demonstrasi sistem monitoring suhu menggunakan sensor yang terhubung ke jaringan untuk mencatat perubahan temperatur secara berkala. Data hasil pembacaan ditampilkan sebagai grafik tren dan disimpan agar dapat dianalisis lebih lanjut.',
                'thumbnail_path' => 'images/projects/monitoring-suhu.jpg',
                'repository_url' => null,
                'demo_url' => null,
                'status' => 'published',
                'tags' => ['internet-of-things', 'database'],
            ],
            [
                'slug' => 'dashboard-analisis-data',
                'title' => 'Dashboard Analisis Data',
                'student_name' => 'Tim Demonstrasi G',
                'study_program' => null,
                'year' => 2025,
                'description' => 'Proyek demonstrasi dashboard analisis data yang menyajikan data dalam bentuk grafik interaktif dan ringkasan statistik. Dashboard ini membantu pengguna memahami pola pada data melalui visualisasi batang, garis, serta indikator kinerja utama.',
                'thumbnail_path' => 'images/projects/dashboard-analisis.jpg',
                'repository_url' => null,
                'demo_url' => null,
                'status' => 'published',
                'tags' => ['database', 'ui-ux-design', 'artificial-intelligence'],
            ],
            [
                'slug' => 'aplikasi-keamanan-pengguna',
                'title' => 'Aplikasi Keamanan Pengguna',
                'student_name' => 'Tim Demonstrasi H',
                'study_program' => null,
                'year' => 2026,
                'description' => 'Proyek demonstrasi aplikasi keamanan pengguna yang membantu memeriksa kekuatan kata sandi dan mengenali praktik autentikasi yang aman. Aplikasi ini juga menyajikan panduan langkah demi langkah untuk melindungi akun dari akses tidak sah.',
                'thumbnail_path' => 'images/projects/keamanan-pengguna.jpg',
                'repository_url' => null,
                'demo_url' => null,
                'status' => 'published',
                'tags' => ['cybersecurity', 'web-development'],
            ],
        ];

        foreach ($projects as $data) {
            $tagSlugs = $data['tags'];
            unset($data['tags']);

            $project = StudentProject::updateOrCreate(['slug' => $data['slug']], $data);
            $project->tags()->sync(Tag::whereIn('slug', $tagSlugs)->pluck('id')->all());
        }
    }
}
