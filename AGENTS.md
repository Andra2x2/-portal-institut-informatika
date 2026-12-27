# AGENTS.md — Portal Institut Informatika

## Sumber kebenaran & kondisi repo
- `docs/PRD.md` = acuan fitur/perilaku; `design/DESIGN.md`, `design/design-system.json`, `design/screens/`, `design/components/` = acuan visual (ekspor Google Stitch). `docs/prompt-desain.md` masih kosong. Jika docs bertentangan dengan kode/config yang bisa diverifikasi, ikuti yang bisa dijalankan dan jelaskan konfliknya sebelum perubahan besar.
- Repo baru skeleton Laravel 13 (PHP ≥8.3): `routes/web.php` hanya merender `welcome`, satu-satunya model adalah `User`. `StudentProject`, `Tag`, `project_tag`, auth admin, dan halaman portal **belum ada** — semuanya target PRD, bukan kode yang sudah berfungsi.
- `CLAUDE.md` adalah bootstrap Laravel Boost yang meminta `composer require laravel/boost --dev` + `php artisan boost:install`; Boost **belum terpasang**. Jangan menginstalnya diam-diam — jelaskan dulu.

## Stack & batasan fitur
- Laravel 13 + Blade + Tailwind CSS v4 (`@tailwindcss/vite`) + Alpine.js (diwajibkan PRD, belum ada di `package.json`). MySQL lokal, PostgreSQL Supabase online, SQLite `:memory:` untuk test. Tanpa React/Vue/Next/SPA terpisah; jangan tambah dependensi bila fitur sudah tersedia di stack.
- Migration/query wajib kompatibel MySQL + PostgreSQL + SQLite (hindari SQL khusus vendor). Data: `StudentProject` & `Tag` dengan `belongsToMany` lewat pivot `project_tag` (`project_id`, `tag_id`, FK + unique/composite PK + pembersihan cascade); jangan simpan tag sebagai teks dipisah koma.
- Publik hanya menampilkan `published` (daftar, filter tag, detail); `draft` tidak boleh muncul/bocor. Filter aman saat tag tidak ditemukan atau kosong; sediakan pagination dan empty state.
- Admin: lindungi route dan aksi CRUD dengan middleware auth di server (bukan sekadar menyembunyikan tombol), validasi Form Request, validasi URL repository/demo, tipe & ukuran gambar, CSRF Laravel, dan konfirmasi sebelum hapus.
- Jangan mengarang nama kampus, logo, alamat, kontak, data mahasiswa, pencapaian, atau statistik; tandai "Konten contoh" sampai data asli diberikan. Nama "Institut Informatika Cendekia (IIC)" dan `@iic.ac.id` di mockup `design/` adalah placeholder. Target responsif: 360 px dan 1366 px.
- `.env` diabaikan `.gitignore`; jangan tulis nilai `.env`, password, API key, atau token ke source/docs/git, atau tampilkan stack trace ke pengunjung. Jangan jalankan `migrate:fresh` / hapus data pada DB berisi data tanpa persetujuan eksplisit; jelaskan dulu perubahan env/DB produksi.

## Perintah & jebakan environment
- Belum ada `.env`: `php artisan test` gagal dengan `MissingAppKeyException`. Siapkan dulu `copy .env.example .env` lalu `php artisan key:generate`. `composer setup` melakukan itu sekaligus `migrate --force`, `npm install --ignore-scripts`, dan `npm run build` — jangan jalankan pada DB yang sudah berisi data tanpa persetujuan.
- `.env.example` default ke `sqlite` dengan `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` = `database`; PRD menargetkan MySQL lokal / Supabase PostgreSQL. `phpunit.xml` memaksa `DB_CONNECTION=sqlite` dan `DB_DATABASE=:memory:` berapa pun nilai `.env`.
- Verifikasi: `php vendor/bin/pint --test`, `composer test` (= `php artisan config:clear` + `php artisan test`), `php artisan test --filter=<nama>`, `npm.cmd run build`.
- `composer dev` / `php artisan dev` menjalankan `serve`, `queue:listen`, dan `npm run dev` (via `concurrently` di Windows); butuh `node_modules`. Di PowerShell mesin ini `npm` (.ps1) diblokir execution policy → pakai `npm.cmd` / `npx.cmd`. `.npmrc` berisi `ignore-scripts=true`.
- Vite entrypoints: `resources/css/app.css` (Tailwind v4 `@import 'tailwindcss'`) dan `resources/js/app.js`; font `Instrument Sans` diunduh lewat plugin `bunny()` saat dev/build.
- HTML di `design/screens/` berukuran 1–7,4 MB karena gambar base64 inline; baca selektif (`design-system.json`, `DESIGN.md`, marker `<!-- COMPONENT -->`) daripada memuat seluruh file.

## Sebelum selesai
- Jalankan pint, test, dan build; uji alur publik (beranda, katalog, filter tag, detail) dan admin (login, CRUD proyek/tag, akses tanpa login); cek 360 px & 1366 px. Laporkan hanya perintah yang benar-benar dijalankan beserta hasilnya.
