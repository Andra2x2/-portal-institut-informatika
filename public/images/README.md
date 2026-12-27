# Paket Visual Portal Institut Informatika

Paket ini berisi aset visual fotorealistis ilustratif untuk halaman publik Portal Institut Informatika, peta penempatan, dan prompt OpenCode.

## Catatan penting tentang sumber gambar

Gambar-gambar di dalam paket ini merupakan **aset ilustratif AI** yang diekstrak dan dipotong dari lembar visual yang dihasilkan AI, kemudian disiapkan ulang ke rasio 16:9. Gambar tersebut bukan foto dokumentasi kampus, fasilitas, mahasiswa, atau proyek yang benar-benar terjadi. Jangan memberi keterangan seolah-olah gambar merupakan dokumentasi asli institusi. Beberapa crop memiliki resolusi sumber terbatas dan diperbesar untuk pemakaian kartu/thumbnail; untuk hero besar atau cetak, sebaiknya ganti dengan foto asli/berlisensi beresolusi tinggi.

## Cara memasang

1. Ekstrak ZIP.
2. Salin folder `public/images/` dari paket ini ke folder `public/` pada proyek Laravel. Gabungkan folder jika sudah ada; jangan menimpa gambar lain yang masih dipakai.
3. Buka terminal di folder proyek dan jalankan `opencode`.
4. Buka `PROMPT_OPENCODE.md`, salin isinya ke OpenCode.
5. Periksa diff sebelum menerima perubahan.
6. Jalankan `npm.cmd run build`, lalu `php artisan optimize:clear`.
7. Refresh browser dengan Ctrl+F5.

## Peta file

| Area | File | Penempatan yang disarankan |
|---|---|---|
| Hero beranda | `hero/hero-mahasiswa.jpg` | Hero visual di `portal/home.blade.php` |
| Hero alternatif | `hero/hero-teknologi.jpg` | Alternatif visual hero/banner |
| Profil | `profile/profile-kampus-konsep.jpg`, `profile/profile-kolaborasi.jpg` | `portal/profile.blade.php` |
| Program studi | `program-studi/program-ti.jpg`, `program-studi/program-jaringan.jpg` | Kartu `portal/study-programs.blade.php` |
| Fasilitas | `fasilitas/laboratorium-komputer.jpg`, `fasilitas/perpustakaan.jpg`, `fasilitas/ruang-kelas.jpg` | Kartu `portal/facilities.blade.php` dan beranda |
| Berita | `berita/*.jpg` | Gambar artikel di `portal/news.blade.php` dan beranda |
| Pengumuman | `pengumuman/*.jpg` | Gambar/thumbnail pengumuman |
| Portofolio | `projects/*.jpg` | Thumbnail 8 proyek pada `DummyPortalSeeder.php` |

## Nama file proyek untuk seeder

| Slug proyek | thumbnail_path yang disarankan (relatif terhadap `public/`) |
|---|---|
| `sistem-informasi-perpustakaan` | `images/projects/perpustakaan.jpg` |
| `smart-home-berbasis-iot` | `images/projects/smart-home-iot.jpg` |
| `aplikasi-kasir-digital` | `images/projects/kasir-digital.jpg` |
| `sistem-deteksi-sampah` | `images/projects/deteksi-sampah.jpg` |
| `aplikasi-manajemen-tugas` | `images/projects/manajemen-tugas.jpg` |
| `sistem-monitoring-suhu` | `images/projects/monitoring-suhu.jpg` |
| `dashboard-analisis-data` | `images/projects/dashboard-analisis.jpg` |
| `aplikasi-keamanan-pengguna` | `images/projects/keamanan-pengguna.jpg` |

## Jumlah aset

25 gambar JPEG, disusun berdasarkan folder halaman.
