---
name: "Cendekia Academic System"
description: "Sistem desain editorial-akademik untuk portal Institut Informatika Cendekia (IIC) dan dashboard admin yang bersih, terstruktur, dan berwibawa."
---

## Overview

**Cendekia Academic System** dirancang untuk **Institut Informatika Cendekia (IIC)**, sebuah institusi pendidikan tinggi bidang informatika, rekayasa perangkat lunak, IoT, dan teknologi finansial. Sistem desain ini memadukan ketegasan institusi akademik dengan kejernihan produk digital modern.

Gaya visualnya mengusung **Editorial Minimalist Academic**: ruang putih yang lega, hierarki tipografi serif-sans yang kontras untuk membedakan narasi kelembagaan dengan data operasional, serta permukaan tonal lembut tanpa bayangan berat atau gradien dekoratif.

## Colors

Palet warna berakar pada **Academic Cobalt** (`#00367A` / `#1B4D9B`) sebagai warna utama yang mencerminkan integritas dan keilmuan, dipadukan dengan aksen **Warm Amber** (`#D97707`) yang digunakan secara terukur untuk penanda pengumuman penting, akreditasi, dan sorotan tag. Permukaan dasar menggunakan putih bersih (`#FFFFFF`) dan abu-abu kebiruan sangat lembut (`#F9F9FF`, `#F3F3FA`, `#EDEDF5`) untuk menciptakan lapisan hierarki tanpa garis batas yang ramai.

```yaml
colors:
  primary: "#00367A"
  on-primary: "#FFFFFF"
  primary-container: "#1B4D9B"
  on-primary-container: "#FFFFFF"
  primary-soft: "#D8E2FF"
  on-primary-soft: "#001A42"
  secondary: "#505E7E"
  on-secondary: "#FFFFFF"
  secondary-container: "#CBDAFF"
  on-secondary-container: "#21304E"
  tertiary: "#904D00"
  on-tertiary: "#FFFFFF"
  tertiary-container: "#FFEDE3"
  on-tertiary-container: "#4D2600"
  accent: "#D97707"
  on-accent: "#2A2A2A"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#93000A"
  background: "#F9F9FF"
  on-background: "#1A1B21"
  surface: "#F9F9FF"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F3F3FA"
  surface-container: "#EDEDF5"
  surface-container-high: "#E8E7EF"
  surface-container-highest: "#E2E2E9"
  on-surface: "#1A1B21"
  surface-variant: "#DFE2EF"
  on-surface-variant: "#434751"
  outline: "#737782"
  outline-variant: "#C3C6D3"
  inverse-surface: "#2F3036"
  inverse-on-surface: "#F0F0F7"
```

## Typography

Sistem tipografi memadukan **Instrument Serif** untuk judul utama dan pernyataan kelembagaan (memberikan wibawa editorial perguruan tinggi) dengan **Instrument Sans** untuk antarmuka, navigasi, kartu informasi, dan teks bacaan agar tetap tajam di layar desktop `1366px` maupun ponsel `360px`. **Source Code Pro** digunakan untuk kode program studi, NIM, ID proyek, dan metrik teknis dengan `tabular-nums`.

Setiap level ukuran di atas `32px` memiliki padanan `-mobile` untuk tampilan `360px`.

```yaml
typography:
  display-lg:
    fontFamily: "Instrument Serif"
    fontSize: 56px
    fontWeight: 400
    lineHeight: 62px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Instrument Serif"
    fontSize: 32px
    fontWeight: 400
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Instrument Serif"
    fontSize: 40px
    fontWeight: 400
    lineHeight: 46px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Instrument Serif"
    fontSize: 28px
    fontWeight: 400
    lineHeight: 34px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Instrument Sans"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Instrument Sans"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Instrument Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.25px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Portal desktop (`1366px`) menggunakan **Fixed-Max-Width Grid** (`max-w-7xl` / `1240px`) dengan 12 kolom dan margin horizontal `32px` (pada desktop) serta `16px` (pada mobile `360px`). Dashboard admin menggunakan tata letak sidebar persisten `256px` di desktop yang melipat menjadi drawer/bar navigasi ringkas di mobile `360px`. Skala spasi berbasis kelipatan `4px` dan `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  page-margin: 16px
```

## Elevation & Depth

Hierarki kedalaman dibangun melalui **Tonal Layers** (perbedaan kontras antara `surface`, `surface-container-lowest`, dan `surface-container-low`) serta garis batas tipis `1px` (`outline-variant` dengan opasitas rendah) alih-alih bayangan tebal. Kartu interaktif menggunakan transisi perubahan latar tonal atau penegasan garis tepi saat hover, menjaga kesan bersih dan akademik.

## Shapes

Bahasa bentuk mengadopsi gaya **Soft Modern Academic**: sudut membulat `16px` (`lg`) untuk kartu konten utama, `10px` (`md`) untuk tombol dan input formulir, serta `9999px` (`full`) untuk tag/chip filter proyek mahasiswa.

```yaml
rounded:
  sm: 6px
  DEFAULT: 10px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat, fungsional, dan tidak berlebihan. Umpan balik tombol, filter tag, dan tautan berlangsung seketika (`120ms`), sedangkan pembukaan panel detail atau menu mobile menggunakan kurva deselerasi halus (`220ms`). Tidak ada animasi dekoratif yang berulang.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada suara**: Akademik, informatif, lugas, dan membanggakan karya mahasiswa tanpa jargon pemasaran berlebihan.
- **Kapitalisasi**: Gunakan *sentence case* untuk judul berita, deskripsi, dan label formulir; *title case* hanya untuk nama resmi program studi, jabatan, dan nama institusi.
- **Label aksi**: Gunakan frasa kata kerja yang jelas (contoh: *Jelajahi Program Studi*, *Lihat Detail Proyek*, *Simpan Perubahan*, *Tambah Tag Baru*).
- **Angka & tanggal**: Format tanggal Indonesia (`24 Desember 2026`), angka metrik menggunakan `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Chip** → `@components/chip.html` — `chip-action`, `chip-input`, `chip-with-icon`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
