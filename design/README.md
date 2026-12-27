# Ekspor Desain Google Stitch — Institut Informatika

- **Sumber Proyek:** `Institut Informatika` (`projects/14731666515973842473`)
- **Tipe Proyek:** `DESIGN_V2` (Private)
- **Design System:** `Institut Informatika Cendekia - Design System` (*Cendekia Academic System*)
- **Tanggal Ekspor:** 25 Desember 2026

## Struktur Folder

| File / Folder | Keterangan |
|---|---|
| `DESIGN.md` | Dokumentasi lengkap sistem desain (palet warna, tipografi, grid/spacing, elevasi, shapes, motion, strategi konten). |
| `design-system.json` | Token desain terstruktur (warna, tipografi, radius, spacing) dan daftar komponen. |
| `project.json` | Metadata proyek Stitch beserta daftar screen dan komponen hasil ekspor. |
| `thumbnail.png` | Thumbnail pratinjau proyek dari Stitch (`2560 × 1600`, menampilkan Dashboard Admin Portal). |
| `screens/` | 7 file HTML screen lengkap hasil ekspor dari Stitch (termasuk aset gambar inline pada halaman publik). |
| `components/` | 5 sticker sheet komponen HTML dari design system (`button`, `card`, `chip`, `input-field`, `table`). |

## Daftar Screen (`screens/`)

| No | File | Nama Screen | Viewport | Device |
|---|---|---|---|---|
| 1 | `screens/01-portal-beranda-desktop.html` | Portal Beranda (Desktop 1366px) | `1366 × 5320` | `DESKTOP` |
| 2 | `screens/02-portal-beranda-mobile.html` | Portal Beranda (Mobile 360px) | `390 × 6437` | `MOBILE` |
| 3 | `screens/03-detail-proyek-desktop.html` | Detail Proyek Mahasiswa (Desktop 1366px) | `1366 × 1588` | `DESKTOP` |
| 4 | `screens/04-admin-login.html` | Admin Login (Desktop & Mobile) | `1280 × 1024` | `DESKTOP` |
| 5 | `screens/05-admin-dashboard.html` | Dashboard Admin (Desktop & Mobile) | `1280 × 1024` | `DESKTOP` |
| 6 | `screens/06-admin-kelola-proyek.html` | Pengelolaan Proyek Mahasiswa (Desktop & Mobile) | `1280 × 1024` | `DESKTOP` |
| 7 | `screens/07-admin-kelola-tag.html` | Pengelolaan Tag (Desktop & Mobile) | `1280 × 1024` | `DESKTOP` |

## Daftar Komponen (`components/`)

| File | Kelompok | Jumlah Varian |
|---|---|---|
| `components/button.html` | Button (Actions) | 3 |
| `components/card.html` | Card (Containment) | 3 |
| `components/chip.html` | Chip (Feedback) | 3 |
| `components/input-field.html` | Input Field | 2 |
| `components/table.html` | Table | 1 |

## Catatan

- API Stitch MCP untuk proyek ini tidak menyediakan file screenshot terpisah per screen (`screenshot: {}`); hanya `thumbnail.png` proyek dan kode HTML lengkap untuk setiap screen.
- Beberapa file HTML (`01-portal-beranda-desktop.html`, `02-portal-beranda-mobile.html`, `03-detail-proyek-desktop.html`) berukuran besar (~1–7,4 MB) karena menyertakan gambar base64 secara inline sehingga bisa langsung dibuka secara offline di browser.
- Sesuai `AGENTS.md` dan `docs/PRD.md`, nama seperti **Institut Informatika Cendekia (IIC)**, alamat email `@iic.ac.id`, serta data proyek/mahasiswa/statistik di dalam mockup merupakan konten contoh (placeholder) dan perlu disesuaikan apabila data institusi asli diberikan.
