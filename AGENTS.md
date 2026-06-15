# AGENTS.md

## PROJECT OVERVIEW

Nama Project: **LaporKampus PNC**

LaporKampus PNC adalah sistem pelaporan kerusakan fasilitas kampus berbasis web untuk Politeknik Negeri Cilacap.

Sistem ini digunakan untuk:

* Mahasiswa
* Dosen
* Staff
* Admin
* Petugas Maintenance

Tujuan utama sistem:

* Mempermudah pelaporan kerusakan fasilitas kampus.
* Mempercepat proses tindak lanjut perbaikan.
* Membuat proses pelaporan lebih transparan.
* Menyediakan tracking status laporan secara realtime.
* Menjadikan lingkungan kampus lebih aman dan nyaman.

---

# STACK YANG DIGUNAKAN

## Backend

* Laravel 12
* PHP 8+
* MySQL

## Frontend

* Blade Template
* TailwindCSS
* AlpineJS (optional)

## Authentication
* Breeze

## Styling

* Dark modern UI
* Blue gradient theme
* Rounded modern components
* Soft shadow
* Minimalist dashboard style

---

# STRUKTUR ROLE SISTEM

## 1. Guest

Hak akses:

* Melihat landing page
* Melihat informasi sistem
* Login
* Register

Tidak bisa:

* Membuat laporan
* Mengakses dashboard

---

## 2. User / Pelapor

Hak akses:

* Login
* Logout
* Membuat laporan kerusakan
* Upload foto kerusakan
* Melihat status laporan
* Mengedit profile
* Melihat riwayat laporan

Fitur utama:

* Dashboard user
* Form laporan
* Tracking laporan
* Notifikasi status

---

## 3. Admin

Hak akses:

* Verifikasi laporan
* Mengubah status laporan
* Mengelola user
* Mengelola kategori kerusakan
* Mengelola data fasilitas
* Melihat statistik laporan
* Menghapus laporan spam

Fitur utama:

* Dashboard admin
* Statistik laporan
* Management laporan
* Management kategori
* Management fasilitas

---

## 4. Petugas Maintenance

Hak akses:

* Melihat laporan yang sudah diverifikasi
* Mengupdate progres perbaikan
* Mengubah status menjadi selesai
* Upload dokumentasi perbaikan

Fitur utama:

* Dashboard maintenance
* Daftar tugas perbaikan
* Upload hasil perbaikan

---

# ALUR SISTEM

## FLOW UTAMA

### 1. User menemukan kerusakan

Contoh:

* Kursi rusak
* Lampu mati
* AC bocor
* LCD rusak
* Toilet rusak
* Wifi bermasalah

---

### 2. User membuat laporan

User mengisi:

* Judul laporan
* Deskripsi kerusakan
* Lokasi
* Kategori
* Upload foto

Status awal:
`pending`

---

### 3. Admin memverifikasi laporan

Admin:

* Meninjau laporan
* Memastikan laporan valid
* Menentukan prioritas

Jika valid:
Status menjadi:
`verified`

Jika ditolak:
Status menjadi:
`rejected`

---

### 4. Maintenance melakukan perbaikan

Petugas maintenance:

* Melihat laporan verified
* Melakukan perbaikan
* Upload dokumentasi

Status:
`on_progress`

---

### 5. Laporan selesai

Jika perbaikan selesai:
Status:
`completed`

User dapat melihat histori laporan.

---

# STATUS LAPORAN

Gunakan status berikut secara konsisten:

| Status      | Keterangan          |
| ----------- | ------------------- |
| pending     | Menunggu verifikasi |
| verified    | Sudah diverifikasi  |
| rejected    | Ditolak             |
| on_progress | Sedang diperbaiki   |
| completed   | Sudah selesai       |

---

# DATABASE STRUCTURE

## users

Field:

* id
* name
* email
* password
* role
* created_at
* updated_at

Role:

* admin
* user
* maintenance

---

## categories

Field:

* id
* name
* description
* created_at
* updated_at

Contoh kategori:

* Elektronik
* Furniture
* Infrastruktur
* Kebersihan
* Internet

---

## facilities

Field:

* id
* name
* location
* description
* created_at
* updated_at

---

## reports

Field:

* id
* user_id
* category_id
* facility_id
* title
* description
* image
* location
* status
* admin_note
* maintenance_note
* created_at
* updated_at

---

## report_histories

Field:

* id
* report_id
* status
* note
* created_by
* created_at

Digunakan untuk:

* Tracking perubahan status
* Riwayat aktivitas laporan

---

# ROUTING STRUCTURE

## PUBLIC ROUTES

* /
* /login
* /register

---

## USER ROUTES

Prefix:
`/user`

Contoh:

* /user/dashboard
* /user/reports
* /user/reports/create
* /user/profile

---

## ADMIN ROUTES

Prefix:
`/admin`

Contoh:

* /admin/dashboard
* /admin/reports
* /admin/categories
* /admin/facilities
* /admin/users

---

## MAINTENANCE ROUTES

Prefix:
`/maintenance`

Contoh:

* /maintenance/dashboard
* /maintenance/tasks
* /maintenance/history

---

# UI DESIGN GUIDELINES

## VERY IMPORTANT

SEMUA DESIGN HARUS MEMBACA FILE:

`DESIGN.md`

JANGAN membuat design baru yang berbeda.

JANGAN mengubah:

* warna utama
* style card
* layout utama
* identitas visual
* font hierarchy
* spacing pattern

Gunakan DESIGN.md sebagai sumber utama visual design.

Jika terdapat konflik:
PRIORITASKAN DESIGN.md.

---

# DESIGN STYLE

## Theme

* Modern dashboard
* Dark elegant UI
* Blue gradient background
* Minimalist clean interface
* Rounded corner components
* Professional campus system

---

## Color Palette

### Primary Colors

* Sky Blue
* Deep Blue
* Navy
* Dark Slate

### Background Gradient

Gunakan gradient seperti:

```css
background: linear-gradient(
180deg,
#3d69c5 0%,
#234b96 35%,
#17356d 65%,
#0b1735 100%
);
```

---

## Component Style

### Cards

* Rounded-xl atau rounded-2xl
* Soft shadow
* Clean spacing
* Modern layout
* Tidak terlalu ramai

---

### Buttons

Primary Button:

* Sky blue
* Rounded-xl/full
* Bold text

Secondary Button:

* Dark transparent
* Border subtle

---

### Navbar

Style:

* Dark navbar
* Thin border bawah biru
* Clean modern navigation
* Compact spacing

---

### Footer

Style:

* Dark footer
* Informasi kontak
* Minimal clean layout

---

# LANDING PAGE STRUCTURE

Landing page WAJIB memiliki:

## 1. Navbar

Isi:

* Logo
* Menu navigation
* Login button
* Register button

---

## 2. Hero Section

Isi:

* Headline besar
* Subheadline
* CTA button
* Gradient background

Headline utama:

"Kampus Lebih Baik Dimulai Dari Anda"

---

## 3. Process Cards

Minimal 4 card:

1. Temukan Kerusakan
2. Buat Laporan
3. Verifikasi
4. Perbaikan

---

## 4. Footer

Isi:

* Logo
* Deskripsi sistem
* Kontak
* Alamat kampus

---

# LOGO GUIDELINES

Logo sistem menggunakan:

* Shield icon
* Lightning/petir icon
* Modern minimal style
* Dark blue container
* White icon

JANGAN menggunakan:

* Checklist icon
* Icon random
* Logo berbeda

---

# CODING GUIDELINES

## Backend Rules

* Gunakan clean controller.
* Gunakan validation Laravel.
* Gunakan resource route.
* Gunakan middleware role.
* Gunakan migration.
* Gunakan Eloquent ORM.

---

## Frontend Rules

* Gunakan TailwindCSS.
* Responsive design wajib.
* Mobile friendly.
* Hindari inline CSS berlebihan.
* Gunakan spacing konsisten.
* Gunakan component reusable.

---

## Naming Convention

### Variable

Gunakan:

* camelCase

Contoh:

```php
$reportData
```

---

### Class

Gunakan:

* PascalCase

Contoh:

```php
ReportController
```

---

### Database

Gunakan:

* snake_case

Contoh:

```sql
report_histories
```

---

# DASHBOARD GUIDELINES

## Admin Dashboard

Harus memiliki:

* Statistik laporan
* Total pending
* Total completed
* Grafik laporan
* Activity terbaru

---

## User Dashboard

Harus memiliki:

* Jumlah laporan
* Status laporan
* Quick action
* Recent reports

---

## Maintenance Dashboard

Harus memiliki:

* Tugas aktif
* Laporan progress
* Riwayat pekerjaan

---

# NOTIFICATION SYSTEM

Sistem dapat menggunakan:

* Toast notification
* Alert status
* Badge status

Contoh:

* Success
* Error
* Warning
* Info

---

# FUTURE FEATURE

Fitur yang dapat ditambahkan:

* Realtime notification
* Email notification
* WhatsApp integration
* AI kerusakan detection
* GIS lokasi kerusakan
* QR code fasilitas
* Mobile app
* Export PDF
* Analytics dashboard

---

# PRIORITAS PENGEMBANGAN

Prioritas utama:

1. Authentication
2. CRUD laporan
3. Status laporan
4. Dashboard
5. Maintenance flow
6. Statistik
7. Notification
8. Optimization

---

# IMPORTANT DEVELOPMENT RULES

## WAJIB

* Ikuti DESIGN.md.
* Pertahankan visual consistency.
* Jangan ubah identitas visual.
* Jangan membuat design yang bertabrakan.
* Gunakan modern clean style.
* Responsive wajib.
* Utamakan readability.

---

# RESPONSE GUIDELINES FOR AI AGENT

Saat membuat:

* Blade template
* Dashboard
* Form
* Component
* Navbar
* Footer
* Card
* Statistik

AI HARUS:

1. Membaca DESIGN.md terlebih dahulu.
2. Mengikuti visual design project.
3. Menjaga konsistensi UI.
4. Menggunakan TailwindCSS.
5. Menggunakan struktur clean modern.
6. Menghasilkan code siap pakai.
7. Meminimalkan kebutuhan edit manual.

---

# FINAL GOAL

Tujuan akhir project:

Membangun sistem pelaporan fasilitas kampus modern yang:

* cepat,
* transparan,
* profesional,
* responsive,
* mudah digunakan,
* dan memiliki tampilan modern setara aplikasi startup/dashboard professional.
