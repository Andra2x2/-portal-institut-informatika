# PROMPT OPENCODE — PASANG FOTO UNTUK SELURUH PORTAL

Saya sudah menyalin folder `public/images/` dari paket aset visual ke proyek Laravel. Tolong integrasikan gambar-gambar yang tersedia ke seluruh halaman publik Portal Institut Informatika.

## Konteks proyek
- Laravel 13, Blade, Tailwind CSS 3.4, Alpine.js, Supabase PostgreSQL.
- Halaman publik: beranda, profil, berita, pengumuman, program studi, fasilitas, daftar portofolio, detail proyek.
- Seeder portofolio: `database/seeders/DummyPortalSeeder.php`.
- Layout: `resources/views/layouts/portal.blade.php`.

## Peta aset
- Hero: `images/hero/hero-mahasiswa.jpg` (alternatif: `images/hero/hero-teknologi.jpg`).
- Profil: `images/profile/profile-kampus-konsep.jpg`, `images/profile/profile-kolaborasi.jpg`.
- Program studi: `images/program-studi/program-ti.jpg`, `images/program-studi/program-jaringan.jpg`.
- Fasilitas: `images/fasilitas/laboratorium-komputer.jpg`, `images/fasilitas/perpustakaan.jpg`, `images/fasilitas/ruang-kelas.jpg`.
- Berita: semua file di `images/berita/`.
- Pengumuman: semua file di `images/pengumuman/`.
- Proyek: lihat pemetaan slug di bawah.

## Tugas integrasi
1. Periksa semua view dan komponen sebelum mengubah kode. Identifikasi lokasi gambar/placeholder yang sudah ada.
2. Pasang hero di beranda menggunakan `asset('images/hero/hero-mahasiswa.jpg')`. Pertahankan layout, warna, font, spacing, dan responsive behavior yang saat ini sudah disetujui.
3. Pasang gambar pada halaman profil, program studi, fasilitas, berita, pengumuman, daftar proyek, dan detail proyek sesuai peta aset.
4. Gunakan `loading="lazy"` untuk gambar di bawah fold, `alt` yang menjelaskan isi visual, dan `class="w-full h-full object-cover"` atau kelas setara agar rasio kartu konsisten. Jangan lazy-load gambar hero jika menyebabkan tampilan awal terlambat.
5. Update `thumbnail_path` di `DummyPortalSeeder.php` untuk 8 slug ini tanpa mengubah slug, judul, deskripsi, status, relasi tag, atau jumlah proyek:
   - `sistem-informasi-perpustakaan` → `images/projects/perpustakaan.jpg`
   - `smart-home-berbasis-iot` → `images/projects/smart-home-iot.jpg`
   - `aplikasi-kasir-digital` → `images/projects/kasir-digital.jpg`
   - `sistem-deteksi-sampah` → `images/projects/deteksi-sampah.jpg`
   - `aplikasi-manajemen-tugas` → `images/projects/manajemen-tugas.jpg`
   - `sistem-monitoring-suhu` → `images/projects/monitoring-suhu.jpg`
   - `dashboard-analisis-data` → `images/projects/dashboard-analisis.jpg`
   - `aplikasi-keamanan-pengguna` → `images/projects/keamanan-pengguna.jpg`
6. Periksa cara `project-card` dan detail proyek menampilkan `thumbnail_path`. Gunakan helper `asset()` atau mekanisme yang sudah dipakai proyek; jangan membuat pola URL baru jika tidak diperlukan.
7. Jika data `PortalContent` belum memiliki field gambar untuk berita, pengumuman, program studi, atau fasilitas, tambahkan field path gambar secara konsisten dan tampilkan di view terkait. Jangan menambah migration.
8. Pastikan berita/pengumuman yang kontennya masih kosong ditangani dengan empty state; jangan membuat klaim kegiatan kampus, tanggal, narasumber, prestasi, atau pengumuman resmi palsu. Artikel edukasi teknologi boleh ditambahkan sebagai artikel informatif umum dan harus dibedakan dari berita kegiatan institusi.
9. Tampilkan satu keterangan ringkas bahwa sebagian visual adalah ilustrasi AI untuk keperluan akademik. Jangan menyebut gambar tersebut foto dokumentasi asli kampus/mahasiswa.
10. Jangan menghapus atau mengganti foto lain yang tidak terkait.

## Batasan wajib
- Jangan ubah `.env`, `APP_KEY`, koneksi Supabase, konfigurasi database, migration, route, autentikasi, middleware, hak akses, atau CRUD.
- Jangan menjalankan `migrate:fresh`.
- Jangan jalankan seeder ke database online tanpa persetujuan. Jika thumbnail database perlu diperbarui, jelaskan bahwa perubahan akan diterapkan melalui seeder dan tunggu persetujuan sebelum menjalankannya.
- Jangan upgrade Tailwind ke v4. Pertahankan Tailwind 3.4.
- Jangan merombak desain halaman yang sudah disetujui.

## Pemeriksaan setelah perubahan
- Periksa semua path gambar dengan memastikan file benar-benar ada di `public/images/`.
- Pastikan gambar tidak rusak dan tidak menyebabkan overflow pada 360px dan 1366px.
- Pastikan portofolio, filter tag, detail proyek, login admin, dan CRUD tetap ada.
- Jalankan `npm.cmd run build`.
- Jalankan `php artisan optimize:clear`.
- Jalankan `composer test` jika lingkungan pengujian tersedia.
- Laporkan file yang berubah, hasil build/test, serta halaman yang sudah diperiksa. Jangan menyatakan tes berhasil jika belum dijalankan.
