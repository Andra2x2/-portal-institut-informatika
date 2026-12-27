# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Portal Institut Informatika – Portofolio Proyek Mahasiswa

**Versi:** 1.0  
**Status:** Dokumen kebutuhan proyek UAS Praktik IMK  
**Project:** 14 – Institut Informatika  
**Teknologi utama:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase (online)

---

## 1. Ringkasan Proyek

Portal Institut Informatika merupakan website institusi pendidikan tinggi yang menyediakan informasi umum kampus serta menampilkan portofolio proyek mahasiswa. Pengunjung dapat melihat informasi institusi, berita, pengumuman, program studi, fasilitas, dan karya mahasiswa yang telah dipublikasikan.

Fitur pembeda proyek ini adalah **Portofolio Proyek Mahasiswa dengan Tag**. Pengunjung dapat menelusuri proyek dan menyaring daftar proyek berdasarkan tag atau kategori. Admin yang telah terautentikasi dapat mengelola data proyek mahasiswa dan tag melalui halaman administrasi.

## 2. Latar Belakang

Hasil karya mahasiswa perlu didokumentasikan dan ditampilkan agar dapat menjadi media informasi, apresiasi, serta referensi bagi pengunjung. Portal ini dirancang untuk menyatukan informasi institusi dengan katalog proyek mahasiswa yang mudah ditelusuri.

## 3. Tujuan

1. Menyediakan portal informasi Institut Informatika yang mudah diakses.
2. Menampilkan proyek mahasiswa dalam bentuk katalog portofolio.
3. Memudahkan pengunjung menemukan proyek berdasarkan tag.
4. Memudahkan admin memperbarui data proyek dan tag.
5. Menghasilkan website responsif yang dapat dijalankan secara lokal dan dipublikasikan secara online.

## 4. Pengguna dan Hak Akses

| Pengguna | Hak akses |
|---|---|
| Pengunjung | Membuka halaman publik, melihat informasi institusi, melihat daftar dan detail proyek, serta menggunakan filter tag. |
| Admin | Login, membuka dashboard, membuat/melihat/mengubah/menghapus data proyek, dan mengelola tag. |

Halaman administrasi wajib dilindungi autentikasi. Pengunjung yang belum login tidak boleh mengakses operasi pengelolaan data.

## 5. Ruang Lingkup Fitur

### 5.1 Halaman Publik

| Fitur | Kebutuhan |
|---|---|
| Beranda | Menampilkan hero, pengantar/sambutan institusi, ringkasan informasi, dan tautan menuju bagian penting. |
| Berita | Menampilkan daftar atau ringkasan berita institusi. Untuk ruang lingkup minimum, konten dapat bersifat statis. |
| Pengumuman | Menampilkan informasi pengumuman institusi. Untuk ruang lingkup minimum, konten dapat bersifat statis. |
| Profil | Menampilkan gambaran umum, visi, dan misi institusi. |
| Program studi | Menampilkan informasi program studi yang tersedia. |
| Fasilitas | Menampilkan informasi fasilitas kampus. |
| Portofolio proyek | Menampilkan proyek mahasiswa yang berstatus dipublikasikan. |
| Filter tag | Menyaring proyek berdasarkan tag yang dipilih. Sediakan pilihan untuk menampilkan seluruh proyek. |
| Detail proyek | Menampilkan informasi lengkap proyek yang dipilih. |
| Footer | Menampilkan identitas dan informasi kontak institusi. |

### 5.2 Modul Khusus: Portofolio Proyek Mahasiswa dengan Tag

Setiap proyek sekurang-kurangnya memiliki informasi berikut:

- Judul proyek.
- Slug atau alamat halaman yang ramah dibaca.
- Nama mahasiswa atau tim.
- Program studi (bila tersedia).
- Tahun proyek.
- Deskripsi proyek.
- Gambar/thumbnail proyek (bila tersedia).
- Tautan repository atau demo (opsional).
- Status publikasi.
- Satu atau lebih tag.

Ketentuan tampilan publik:

1. Hanya proyek dengan status `published` yang ditampilkan pada halaman publik.
2. Kartu proyek menampilkan informasi ringkas, minimal judul, nama mahasiswa, dan tag.
3. Pengunjung dapat membuka halaman detail proyek.
4. Pengunjung dapat memilih tag untuk menyaring proyek.
5. Jika tidak ada proyek yang cocok, tampilkan pesan bahwa proyek tidak ditemukan.

### 5.3 Halaman Admin

| Fitur | Kebutuhan |
|---|---|
| Login | Admin masuk menggunakan akun yang sah. |
| Dashboard | Menampilkan ringkasan jumlah proyek dan tag serta tautan ke pengelolaan data. |
| Daftar proyek | Menampilkan data proyek dalam tabel atau daftar, termasuk status publikasi. |
| Tambah proyek | Menyediakan formulir untuk memasukkan data proyek dan memilih beberapa tag. |
| Edit proyek | Memungkinkan admin memperbarui informasi proyek dan relasi tag. |
| Hapus proyek | Memungkinkan admin menghapus proyek setelah tindakan dikonfirmasi. |
| Daftar tag | Menampilkan seluruh tag yang tersedia. |
| Tambah tag | Memungkinkan admin membuat tag baru. |
| Edit tag | Memungkinkan admin memperbarui nama atau slug tag. |
| Hapus tag | Memungkinkan admin menghapus tag dengan penanganan relasi yang konsisten. |
| Logout | Mengakhiri sesi admin. |

## 6. Kebutuhan Fungsional

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-01 | Sistem menampilkan halaman beranda portal. | Wajib |
| FR-02 | Sistem menampilkan informasi berita dan pengumuman. | Wajib |
| FR-03 | Sistem menampilkan profil, visi-misi, program studi, dan fasilitas. | Wajib |
| FR-04 | Sistem menampilkan daftar proyek yang dipublikasikan. | Wajib |
| FR-05 | Sistem menyediakan filter proyek berdasarkan tag. | Wajib |
| FR-06 | Sistem menyediakan halaman detail proyek. | Wajib |
| FR-07 | Sistem menyediakan autentikasi admin. | Wajib |
| FR-08 | Admin dapat melakukan CRUD data proyek. | Wajib |
| FR-09 | Admin dapat melakukan CRUD data tag. | Wajib |
| FR-10 | Admin dapat menghubungkan satu proyek dengan beberapa tag dan satu tag dengan beberapa proyek. | Wajib |
| FR-11 | Sistem memvalidasi masukan formulir dan menampilkan pesan kesalahan yang sesuai. | Wajib |
| FR-12 | Sistem membatasi halaman dan aksi administrasi untuk admin yang telah login. | Wajib |

## 7. Kebutuhan Nonfungsional

1. **Responsif:** tampilan dapat digunakan pada lebar layar 360 px dan 1366 px.
2. **Keamanan:** kredensial dan kunci rahasia tidak boleh ditulis langsung di source code atau diunggah ke repository.
3. **Validasi:** data yang diterima harus divalidasi di sisi server.
4. **Kemudahan penggunaan:** navigasi, label, tombol, dan pesan sistem harus mudah dipahami.
5. **Konsistensi:** komponen visual seperti warna, tipografi, tombol, dan jarak antarelemen digunakan secara konsisten.
6. **Kompatibilitas database:** aplikasi dikembangkan dengan MySQL untuk lokal dan disiapkan untuk PostgreSQL pada Supabase.
7. **Pemeliharaan:** struktur kode mengikuti pola Laravel, menggunakan route, controller, model, migration, dan Blade secara terorganisasi.

## 8. Rancangan Data

### 8.1 Tabel `student_projects`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| id | BIGINT, primary key | Identitas proyek |
| title | VARCHAR(200) | Judul proyek |
| slug | VARCHAR(220), unique | Identitas URL |
| student_name | VARCHAR(150) | Nama mahasiswa/tim |
| study_program | VARCHAR(150), nullable | Program studi |
| year | SMALLINT, nullable | Tahun proyek |
| description | TEXT | Deskripsi proyek |
| thumbnail_path | VARCHAR(255), nullable | Lokasi file gambar |
| repository_url | VARCHAR(255), nullable | Tautan repository |
| demo_url | VARCHAR(255), nullable | Tautan demo |
| status | VARCHAR(20) | `draft` atau `published` |
| created_at, updated_at | TIMESTAMP | Waktu pencatatan |

### 8.2 Tabel `tags`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| id | BIGINT, primary key | Identitas tag |
| name | VARCHAR(100), unique | Nama tag |
| slug | VARCHAR(120), unique | Identitas URL tag |
| created_at, updated_at | TIMESTAMP | Waktu pencatatan |

### 8.3 Tabel Pivot `project_tag`

| Kolom | Tipe yang disarankan | Keterangan |
|---|---|---|
| project_id | BIGINT, foreign key | Mengacu ke `student_projects.id` |
| tag_id | BIGINT, foreign key | Mengacu ke `tags.id` |

Gunakan pasangan `project_id` dan `tag_id` sebagai primary key gabungan atau unique constraint. Relasi `student_projects` dan `tags` adalah many-to-many melalui tabel pivot `project_tag`. Penghapusan proyek/tag harus menjaga konsistensi relasi.

### 8.4 Relasi

- `StudentProject` memiliki banyak `Tag` melalui `project_tag`.
- `Tag` memiliki banyak `StudentProject` melalui `project_tag`.
- Penggunaan tabel pivot mencegah penyimpanan beberapa tag dalam satu kolom teks.

## 9. Rancangan Navigasi

**Publik:** Beranda → Profil → Program Studi → Fasilitas → Berita/Pengumuman → Portofolio → Detail Proyek.

**Admin:** Login → Dashboard → Kelola Proyek / Kelola Tag → Form Tambah/Edit → Logout.

## 10. Teknologi dan Lingkungan

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 13, PHP minimal 8.3 |
| Template | Blade |
| CSS | Tailwind CSS |
| Interaksi ringan | Alpine.js |
| Database lokal | MySQL |
| Database online | PostgreSQL Supabase |
| IDE dan alat bantu | Antigravity IDE, OpenCode, Google Stitch |
| Repository | Git |
| Hosting | Vercel sesuai konfigurasi runtime Laravel/PHP yang digunakan |

## 11. Kriteria Penerimaan / Definition of Done

Proyek dinyatakan memenuhi kebutuhan apabila:

1. Halaman publik dapat dibuka tanpa login.
2. Bagian dasar portal tampil dan dapat dinavigasi.
3. Daftar proyek publik hanya memuat proyek berstatus `published`.
4. Filter tag menampilkan proyek sesuai tag yang dipilih.
5. Halaman detail proyek dapat dibuka.
6. Admin dapat login dan logout.
7. Halaman administrasi tidak dapat diakses pengunjung yang belum login.
8. Admin dapat menambah, melihat, mengubah, dan menghapus proyek.
9. Admin dapat menambah, melihat, mengubah, dan menghapus tag.
10. Relasi many-to-many antara proyek dan tag berfungsi.
11. Validasi formulir berjalan dan pesan kesalahan ditampilkan.
12. Tampilan diuji pada lebar 360 px dan 1366 px.
13. Aplikasi dapat dijalankan pada lingkungan lokal dan telah disiapkan untuk deployment online.
14. Bukti pekerjaan, prompt, desain, pengujian, serta tautan hasil disimpan dalam dokumentasi proyek.

## 12. Di Luar Ruang Lingkup

Untuk menjaga fokus dan menghindari pekerjaan yang tidak diminta, versi ini tidak mencakup:

- Sistem penerimaan mahasiswa baru.
- Sistem akademik/KRS/nilai.
- Pembayaran atau transaksi.
- Chat langsung.
- Marketplace.
- Multi-role kompleks selain pengunjung dan admin.
- CRUD berita, pengumuman, program studi, dan fasilitas, kecuali kemudian diminta secara khusus.

## 13. Asumsi dan Hal yang Perlu Dikonfirmasi

1. Nama resmi kampus, logo, alamat, dan kontak final diisi berdasarkan informasi institusi yang benar.
2. Konten berita, pengumuman, profil, program studi, dan fasilitas dapat menggunakan konten contoh selama tahap prototipe, lalu diganti dengan data yang telah diverifikasi.
3. Data proyek mahasiswa dan gambar yang ditampilkan harus memiliki izin untuk dipublikasikan.
4. Akun admin awal dibuat secara aman melalui mekanisme seeder atau perintah yang tidak mengekspos password di repository.
5. Detail konfigurasi deployment Vercel harus diuji sesuai runtime PHP/Laravel yang benar-benar digunakan.

---

**Akhir dokumen PRD**
