# Sistem Informasi Manajemen Rayon Sukasari 1 - SMK Wikrama Bogor

> Aplikasi manajemen rayon, portal publik, jadwal piket 5R, kedisiplinan, uang kas, jurnal bimbingan, portofolio talenta, direktori alumni, dan pusat laporan bulanan untuk **Rayon Sukasari 1 SMK Wikrama Bogor**.

## Dokumentasi Proyek

- **Product Docs (Google Docs):** https://docs.google.com/document/d/1l2DwpTU99YV2FymrvAJ6JsTzZbOMNpbDojy1OLuxuiA/edit
- **Engineering Docs & Project Board (Notion):** https://app.notion.com/p/426b6e66693a81d39f2afb4bca8c3023?pvs=204
- **Entity Relationship Diagram / ERD (DrawSQL):** https://drawsql.app/teams/nandio-difanusantara/diagrams/sistem-informasi-manajemen-rayon-sukasari-1
- **Dokumentasi Query ORM ke Raw SQL (Google Docs):** https://docs.google.com/document/d/16rmBu5iREjggu6TfhogNiVtK5Swjr6Rlq1YZmOhwZOM/edit
- **Manual Book Aplikasi (Google Docs):** https://docs.google.com/document/d/1uRSxugWdCXU8gFMK-5Ez7EaPUIpyduZf77x62fuyOo0/edit

---

## Daftar Isi
1. [Gambaran Umum](#gambaran-umum)
2. [Pemetaan 9 Aturan Wajib Proyek](#pemetaan-9-aturan-wajib-proyek)
3. [Fitur Unggulan per Tahap](#fitur-unggulan-per-tahap)
4. [Teknologi & Dependensi](#teknologi--dependensi)
5. [Akun Pengujian Demo](#akun-pengujian-demo)
6. [Panduan Instalasi & Menjalankan](#panduan-instalasi--menjalankan)
7. [Arsitektur Aplikasi](#arsitektur-aplikasi)
8. [Diagram Hubungan Entitas (ERD)](#diagram-hubungan-entitas-erd)
9. [Struktur Pengujian Fitur (PHPUnit)](#struktur-pengujian-fitur-phpunit)

---

## Gambaran Umum
Rayon Sukasari 1 adalah unit pembinaan siswa di SMK Wikrama Bogor yang menaungi peserta didik dari berbagai kompetensi keahlian (PPLG, TJKT, DKV, PMN, HTL, KLN, MPB) untuk kelas 10, 11, 12, dan alumni.

Aplikasi ini dibangun oleh **Nandio Difanusantara (XI PPLG 3)** untuk menyederhanakan administrasi rayon, pembagian hak akses pengurus per-jabatan (18 jabatan), aktivasi pendaftar oleh admin maupun guru pembimbing, transparansi kas, pemantauan jadwal piket kebersihan 5R, bimbingan konseling, pengarsipan prestasi dan karya talenta siswa, serta pelacakan karir alumni dengan dukungan penuh *dark mode*.

---

## ✅ Pemetaan 9 Aturan Wajib Proyek

| No | Ketentuan Wajib | Implementasi Fitur & Lokasi File |
| :--- | :--- | :--- |
| **1** | **Minimal 6 Tabel Database** | Menggunakan **20+ tabel** terelasi di [database/migrations/](database/migrations/) (`users`, `rayons`, `jurusans`, `rombels`, `jadwal_pikets`, `area_pikets`, `uang_kas`, `kategori_kas`, `poin_kedisiplinans`, `kategori_pelanggarans`, `pengumumans`, `jurnal_bimbingans`, `struktur_pengurus`, `kegiatans`, `kegiatan_peserta`, `galeris`, `prestasis`, `talentas`, `talenta_karyas`, `alumnis`, `sertifikats`, `aspirasis`, `pembiasaan_harians`, `notifikasis`, `activity_logs`). |
| **2** | **Login & Registrasi Username** | Login berbasis username (NIS/NUPTK) + password, rate limiter 5x/menit, remember me, dan pesan validasi spesifik di [LoginRequest.php](app/Http/Requests/Auth/LoginRequest.php), [AuthenticatedSessionController.php](app/Http/Controllers/Auth/AuthenticatedSessionController.php), [RegisteredUserController.php](app/Http/Controllers/Auth/RegisteredUserController.php). |
| **3** | **Multi-Role, Middleware & Policy** | Middleware `role:` (`spatie/laravel-permission`) + `active` ([EnsureUserIsActive.php](app/Http/Middleware/EnsureUserIsActive.php)), 4 base role (`admin`, `guru`, `siswa`, `pengurus`), kapabilitas granular **18 jabatan** di [JabatanPengurus.php](app/Enums/JabatanPengurus.php) & [User.php](app/Models/User.php), serta 12 Laravel Policy di [app/Policies/](app/Policies/). |
| **4** | **CRUD Data Master** | CRUD terpusat untuk Rayon, Jurusan, Rombel, Area Piket, Kategori Pelanggaran, Kategori Kas, serta Manajemen User & Siswa di [MasterDataController.php](app/Http/Controllers/Admin/MasterDataController.php), [UserController.php](app/Http/Controllers/Admin/UserController.php), [SiswaController.php](app/Http/Controllers/Shared/SiswaController.php). |
| **5** | **ORM Eloquent + Filter, Sort, Search, Pagination** | Local scopes (`scopeFilter`, `scopeSort`, `scopeActive`, `scopeSameRayon`) pada model [User.php](app/Models/User.php), [UangKas.php](app/Models/UangKas.php), [Alumni.php](app/Models/Alumni.php), [Prestasi.php](app/Models/Prestasi.php), disertai pagination & DataTables server-side. |
| **6** | **Relasi Lengkap Antar Tabel** | `hasMany` (`User`→`JadwalPiket`, `PoinKedisiplinan`, `Sertifikat`), `belongsTo` (`User`→`Rayon`, `Rombel`), `belongsToMany` (`User`↔`Kegiatan` melalui pivot `kegiatan_peserta`), `hasOne` (`User`→`Talenta` & `latestStrukturPengurus`), dan polymorphic `morphTo` di [ActivityLog.php](app/Models/ActivityLog.php). |
| **7** | **Transaksi Antar Tabel (`DB::transaction`)** | **(a)** Kas masuk/keluar + sinkron `rayons.saldo_kas` ([KasService.php](app/Services/KasService.php)); **(b)** Rekod/ubah/hapus poin + update `users.total_poin` + notifikasi ([PoinService.php](app/Services/PoinService.php)); **(c)** Penolakan piket & scheduler penalti mingguan otomatis ([PiketService.php](app/Services/PiketService.php), [PenaltiPiketMingguanCommand.php](app/Console/Commands/PenaltiPiketMingguanCommand.php)); **(d)** Kelulusan siswa ke alumni + nonaktifkan akun ([AlumniController.php](app/Http/Controllers/Shared/AlumniController.php)). |
| **8** | **Ekspor PDF, Excel & Impor Excel** | PDF & Excel Siswa ([SiswaExport.php](app/Exports/SiswaExport.php), [pdf/siswa.blade.php](resources/views/pdf/siswa.blade.php)), Impor Excel Siswa ([SiswaImport.php](app/Imports/SiswaImport.php)), Alumni ([AlumniExport.php](app/Exports/AlumniExport.php)), Absensi Rekap ([AbsensiRekapExport.php](app/Exports/AbsensiRekapExport.php)), Jurnal PDF per Siswa ([JurnalBimbinganController.php](app/Http/Controllers/Shared/JurnalBimbinganController.php)), Laporan Bulanan A4 & Excel 4-Sheet ([LaporanController.php](app/Http/Controllers/Shared/LaporanController.php), [LaporanBulananExport.php](app/Exports/LaporanBulananExport.php)). |
| **9** | **Paket QR Code, DataTables & Chart.js** | **QR Code** (`simplesoftwareio/simple-qrcode`) untuk Kartu Anggota Digital PDF ([KartuController.php](app/Http/Controllers/Siswa/KartuController.php)); **DataTables Server-Side** (`yajra/laravel-datatables-oracle`) di tabel kelola & master; **Chart.js** di dashboard Admin/Guru/Siswa serta portal publik Prestasi, Alumni & Sidebar Jurusan. |

---

## ✨ Fitur Unggulan per Tahap

### Phase 1: Pondasi & Manajemen Master Data
- **Autentikasi & Otorisasi Multi-Peran**: Admin Rayon, Guru Pembimbing, Siswa, dan Pengurus Rayon (Spatie Laravel Permission).
- **Manajemen Anggota Rayon**: CRUD data siswa, impor/ekspor data Excel, aktivasi pendaftar baru, filter per rombel & jurusan.
- **Master Data Terpusat**: Manajemen jurusan, rombel, area piket, kategori kas, dan kategori pelanggaran.
- **Scoped Single-Rayon Architecture**: Sistem dirancang eksklusif untuk Rayon Sukasari 1 dengan `RayonScope` otomatis.

### Phase 2: Operasional Harian Siswa & Kedisiplinan
- **Presensi & Aktivasi Anggota**: Input presensi manual massal oleh guru/pengurus serta persetujuan akun pendaftar baru langsung oleh Admin atau Guru Pembimbing.
- **Jadwal Piket Kebersihan 5R**: Pembagian jadwal Senin s/d Jumat, batas waktu lapor kebersihan 5R (`07:00 WIB`), verifikasi harian oleh Guru & Koordinator Piket/Kebersihan, serta command mingguan otomatis (`sukasari:piket-penalti-mingguan`) di [routes/console.php](routes/console.php).
- **Transparansi Keuangan Kas**: Pencatatan transaksi iuran masuk dan pengeluaran operasional rayon secara atomik lewat `KasService` (`DB::transaction` + sinkronisasi `rayons.saldo_kas`).
- **Sistem Poin Kedisiplinan (100 Poin Awal)**:
  - Apresiasi karakter positif (+poin) & pelanggaran tata tertib (-poin).
  - Sinkronisasi poin otomatis saat tambah, ubah, dan hapus catatan poin + helper `WhatsAppNotifier` untuk notifikasi wali murid.
  - Ambang status: **Baik** ($\ge 80$), **Perhatian** ($50 - 79$), **Kritis** ($< 50$).
- **Jurnal Bimbingan & Konseling Siswa**: Catatan bimbingan privat guru pembimbing (terlindungi penuh jika `is_private = true`), lengkap dengan **Ekspor PDF Rekap Konseling per Siswa**.

### Phase 3: Komunitas, Portofolio & Keamanan Sistem
- **Agenda Kegiatan Rayon**: Manajemen agenda kegiatan rayon, daftar peserta, dan absensi kehadiran kegiatan.
- **Galeri Foto Dokumentasi**: Unggah multi-foto kegiatan rayon dengan kategori dan pratinjau lightbox.
- **Manajemen Prestasi Siswa**: Pengajuan mandiri sertifikat prestasi oleh siswa dan verifikasi resmi oleh guru.
- **Showroom Talenta & Portofolio Siswa**: Halaman profil keahlian, tautan GitHub/LinkedIn, dan galeri karya digital siswa.
- **Pelacakan & Transisi Alumni**:
  - Direktori alumni dengan status: Bekerja, Kuliah, Wirausaha, atau Mencari Kerja.
  - Fitur kelulusan massal (*graduation*) siswa kelas 12 menjadi alumni dalam satu klik.
- **Audit Trail & Keamanan**: Pencatatan riwayat aktivitas pengguna (`activity_logs`) dan ekspor pencadangan database.

### Phase 4: Portal Publik Interaktif (Clean, Modern, Simple)
- **Beranda Publik (`/`)**: Desain landing page modern beraksen Wikrama (Navy `#0B2E59` dan Emerald Teal `#0d9488`), stat counter animasi, modal pengumuman darurat, 4 Pilar Keyakinan Rayon Sukasari 1, dan CTA kemitraan BKK via WhatsApp.
- **Struktur Pengurus (`/struktur`)**: Bagan hierarki kepengurusan rayon dan guru pembimbing.
- **Jadwal Piket Publik (`/piket`)**: Matriks jadwal piket Senin - Jumat per rombel dan area.
- **Agenda Kegiatan (`/kegiatan`)**: Informasi kegiatan rayon mendatang dan riwayat kegiatan lampau.
- **Galeri Foto (`/galeri`)**: Tata letak masonry dengan modal lightbox interaktif (prev/next/keyboard navigation).
- **Hall of Fame Prestasi (`/prestasi`)**: Arsip prestasi siswa terverifikasi dengan grafik statistik Chart.js per tahun dan per tingkat (Nasional, Provinsi, Kota).
- **Direktori Talenta (`/talenta`)**: Direktori siswa berbakat berdasarkan keahlian dan portofolio karya.
- **Portal Sebaran Alumni (`/alumni`)**: Donut chart status karir alumni, filter kota, dan visualisasi interaktif sebaran kota alumni.

### Phase 5: Visualisasi Data, Pusat Laporan Resmi & Dark Mode
- **Enhanced Chart.js Dashboards**:
  - **Admin**: Tren presensi 10 hari sekolah, sebaran siswa per jurusan, grafik arus kas 6 bulan, dan piramida kedisiplinan.
  - **Guru Pembimbing**: Tren presensi harian rayon, status verifikasi piket minggu ini, distribusi poin kedisiplinan, dan daftar siswa kritis.
  - **Siswa & Pengurus**: Doughnut chart presensi bulanan, riwayat poin terkini, transparansi saldo kas rayon, dan banner jalan pintas pengurus rayon.
- **Pusat Laporan Eksekutif Bulanan**:
  - Pratinjau lengkap rekapitulasi kas, presensi per-siswa, kedisiplinan, dan prestasi.
  - **Ekspor PDF Resmi**: Kop surat resmi SMK Wikrama Bogor, tata letak standar A4, dan kolom tanda tangan Guru Pembimbing & Ketua Rayon.
  - **Ekspor Excel Multi-Sheet**: Berkas `.xlsx` rapi dengan 4 sheet terpisah (*Ringkasan & Kas*, *Buku Kas*, *Rekap Absensi*, *Prestasi*).
- **Polesan Dark Mode Menyeluruh**: Transisi tema gelap/terang tanpa kedipan (*zero-flash*) menggunakan Tailwind CSS `@custom-variant dark` dan penyimpanan preferensi di `localStorage`.

---

## 🛠 Teknologi & Dependensi

| Layer | Teknologi / Paket | Versi |
|---|---|---|
| **Backend Framework** | Laravel (PHP) | 13.x |
| **Bahasa Pemrograman** | PHP | ^8.3 |
| **Database** | SQLite (Default Dev/Testing) / MySQL | - |
| **Role & Permission** | `spatie/laravel-permission` | ^8.3 |
| **PDF Generation** | `barryvdh/laravel-dompdf` | ^3.1 |
| **Excel Export/Import** | `maatwebsite/excel` | ^4.0 |
| **QR Code Engine** | `simplesoftwareio/simple-qrcode` | ^4.2 |
| **DataTables Server-side**| `yajra/laravel-datatables-oracle` | ^13.3 |
| **Frontend Framework** | Tailwind CSS v4, Alpine.js | v4 / v3.x |
| **Chart & Visualisasi** | Chart.js | ^4.4 |
| **Icon Library** | Lucide Icons | - |
| **Alert & Notifikasi** | SweetAlert2, Notyf | - |

---

## 👥 Akun Pengujian Demo

| Peran | Username / NIS | Kata Sandi | Hak Akses Utama |
|---|---|---|---|
| **Admin Rayon** | `admin` | `admin12345` | Akses penuh dashboard kendali, aktivasi akun, master data, audit trail, backup, dan seluruh modul rayon. |
| **Guru Pembimbing** | `guru01` | `guru12345` | Aktivasi pendaftar siswa, verifikasi piket & prestasi/sertifikat, jurnal konseling (+ PDF), Suara Sukasari, poin kritis, laporan rayon. |
| **Siswa · Ketua Rayon** | `12309801` | `siswa12345` | Menu pribadi siswa + lihat anggota tersaring, kelola pengumuman/kegiatan/galeri, baca kas & piket, Pusat Laporan. |
| **Siswa · Bendahara 1** | `12309805` | `siswa12345` | Menu pribadi siswa + kelola Uang Kas rayon, kelola pengumuman buatan sendiri, Pusat Laporan. |
| **Siswa · Seksi Bidang Lain** | `12309812` | `siswa12345` | Menu pribadi siswa (kartu QR PDF, piket 5R, poin, jurnal non-privat, Suara Sukasari, talenta, sertifikat) + terbitkan pengumuman bidangnya. |

---

## 🚀 Panduan Instalasi & Menjalankan

### 1. Kloning & Masuk ke Direktori
```bash
git clone https://github.com/NandioWK/Manajemen-Rayon-Sukasari-1-CBT.git
cd Manajemen-Rayon-Sukasari-1-CBT
```

### 2. Pasang Dependensi Backend & Frontend
```bash
composer install
npm install
```

### 3. Konfigurasi Lingkungan (.env)
```bash
cp .env.example .env
php artisan key:generate
```

Pastikan variabel database pada `.env` telah disesuaikan (atau biarkan default untuk SQLite):
```env
DB_CONNECTION=sqlite
SUKASARI_BATAS_JAM=07:00
SUKASARI_DEFAULT_PASSWORD=siswa12345
BKK_WHATSAPP=6281998964210
```

### 4. Migrasi & Seeder Data Awal
```bash
php artisan migrate:fresh --seed
```

### 5. Kompilasi Aset Frontend (Vite)
```bash
npm run build
```
*Untuk mode pengembangan interaktif:*
```bash
npm run dev
```

### 6. Jalankan Server Lokal
```bash
php artisan serve
```
Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## 🏗 Arsitektur Aplikasi

```
app/
├── Enums/                     # Enum PHP untuk tipe data konsisten
│   ├── AbsensiStatus.php      # Hadir, Terlambat, Sakit, Izin, Alpa
│   ├── KasType.php            # Masuk, Keluar
│   ├── PiketStatus.php        # Pending, Approved, Rejected
│   ├── PoinType.php           # Prestasi, Pelanggaran
│   ├── StatusAlumni.php       # Bekerja, Kuliah, Wirausaha, Mencari Kerja
│   └── UserRole.php           # Admin, Guru, Siswa
├── Exports/                   # Kelas Ekspor Excel (Maatwebsite Excel)
│   ├── LaporanBulananExport.php (Multi-Sheet)
│   └── Sheets/                # LaporanRingkasan, LaporanKas, LaporanAbsensi, LaporanPrestasi
├── Http/
│   ├── Controllers/
│   │   ├── Admin/             # Dashboard, Aktivasi User, Master Data, Audit, Backup
│   │   ├── Guru/              # Dashboard Guru Pembimbing
│   │   ├── Siswa/             # Dashboard Siswa, Kartu QR, Absensi, Piket, Poin, Talenta
│   │   ├── Public/            # Landing, Struktur, Piket, Kegiatan, Galeri, Prestasi, Talenta, Alumni
│   │   └── Shared/            # LaporanController, SiswaController, AbsensiController, Kas, Poin, Jurnal
│   └── Concerns/
│       └── ResolvesPanel.php  # Trait resolusi panel URL dinamis (admin/guru/pengurus)
├── Models/
│   ├── Concerns/
│   │   ├── BelongsToRayon.php # Trait pengikatan model ke rayon
│   │   └── HasActivityLogs.php
│   └── Scopes/
│       └── RayonScope.php     # Global scope filter Rayon Sukasari 1
└── Services/
    ├── KasService.php          # Transaksi uang_kas & sinkronisasi saldo_kas rayon
    ├── PiketService.php        # Rotasi piket 5R & validasi penolakan berpoin
    ├── PoinService.php         # Pencatatan poin atomik + notifikasi siswa
    ├── PublicPortalService.php # Layanan terpusat portal publik & cache distribusi
    └── WhatsAppNotifier.php    # Format pesan & tautan WA orang tua/wali
```

---

## 📊 Diagram Hubungan Entitas (ERD)

```mermaid
erDiagram
    RAYONS ||--o{ USERS : "memiliki anggota"
    RAYONS ||--o{ UANG_KAS : "memiliki pembukuan"
    RAYONS ||--o{ AREA_PIKETS : "memiliki area"
    RAYONS ||--o{ STRUKTUR_PENGURUS : "memiliki pengurus"
    RAYONS ||--o{ KEGIATANS : "menyelenggarakan"

    JURUSANS ||--o{ ROMBELS : "memiliki"
    ROMBELS ||--o{ USERS : "berisi siswa"

    USERS ||--o{ ABSENSIS : "melakukan presensi"
    USERS ||--o{ JADWAL_PIKETS : "menerima tugas piket"
    USERS ||--o{ POIN_KEDISIPLINANS : "menerima catatan poin"
    USERS ||--o{ JURNAL_BIMBINGANS : "memiliki sesi konseling"
    USERS ||--o{ PRESTASIS : "mencatatkan prestasi"
    USERS ||--o| TALENTAS : "memiliki profil talenta"
    USERS ||--o| ALUMNIS : "beralih status alumni"
    USERS ||--o{ NOTIFIKASIS : "menerima notifikasi"
    USERS ||--o{ ACTIVITY_LOGS : "memicu log audit"

    AREA_PIKETS ||--o{ JADWAL_PIKETS : "lokasi piket"
    KATEGORI_KAS ||--o{ UANG_KAS : "klasifikasi kas"
    KATEGORI_PELANGGARANS ||--o{ POIN_KEDISIPLINANS : "jenis pelanggaran"

    TALENTAS ||--o{ TALENTA_KARYAS : "memiliki portofolio karya"
    KEGIATANS ||--o{ KEGIATAN_PESERTA : "diikuti peserta"
    KEGIATANS ||--o{ GALERIS : "dokumentasi foto"

    USERS {
        bigint id PK
        bigint rayon_id FK
        bigint rombel_id FK
        string role "admin|guru|siswa"
        string username "NIS/NIP"
        string name
        string email
        string password
        string gender
        int angkatan
        int total_poin
        boolean is_active
    }

    RAYONS {
        bigint id PK
        bigint guru_id FK
        string name "Sukasari 1"
        string slogan
        int saldo_kas
        json keyakinan
    }

    ABSENSIS {
        bigint id PK
        bigint user_id FK
        date date
        string status "hadir|terlambat|sakit|izin|alpa"
        time check_in_time
        string method "qr|manual"
    }

    JADWAL_PIKETS {
        bigint id PK
        bigint user_id FK
        bigint area_piket_id FK
        string day "Senin-Jumat"
        date week_start
        int status "0:pending|1:approved|2:rejected"
        string proof_file
    }

    UANG_KAS {
        bigint id PK
        bigint rayon_id FK
        bigint user_id FK
        bigint kategori_kas_id FK
        string type "masuk|keluar"
        bigint amount
        date date
        string description
    }

    POIN_KEDISIPLINANS {
        bigint id PK
        bigint user_id FK
        bigint kategori_pelanggaran_id FK
        string type "prestasi|pelanggaran"
        string title
        text description
        int point_value
    }

    JURNAL_BIMBINGANS {
        bigint id PK
        bigint user_id FK
        bigint guru_id FK
        date tanggal
        string topik
        text masalah
        text solusi
        string status "proses|selesai"
        boolean is_private
    }

    PRESTASIS {
        bigint id PK
        bigint user_id FK
        string judul
        string tingkat "sekolah|kota|provinsi|nasional|internasional"
        string peringkat
        date tanggal
        string status_verifikasi "pending|verified|rejected"
    }

    TALENTAS {
        bigint id PK
        bigint user_id FK
        string keahlian_utama
        text bio
        string github_url
        string linkedin_url
        boolean is_verified
        boolean is_featured
    }

    ALUMNIS {
        bigint id PK
        bigint user_id FK
        int tahun_lulus
        string status "bekerja|kuliah|wirausaha|mencari_kerja"
        string instansi
        string kota
    }
```

---

## 🧪 Struktur Pengujian Fitur (PHPUnit)

Seluruh logika bisnis dilindungi oleh pengujian fitur komprehensif menggunakan PHPUnit dan database in-memory SQLite:

```bash
php vendor/phpunit/phpunit/phpunit
```

### Cakupan Pengujian:
Pengujian mencakup seluruh modul melalui suite PHPUnit di `tests/Feature/`:
- **`AuthTest.php`**: Login multi-peran, pesan error autentikasi, redirect dashboard per role, registrasi pendaftar baru.
- **`Phase2Test.php`**: Absensi manual massal & penghapusan absensi QR, piket 5R, manajemen siswa & impor Excel, pengumuman & notifikasi.
- **`Phase3Test.php`**: Uang kas rayon & `saldo_kas`, poin kedisiplinan, jurnal bimbingan, kegiatan, galeri, prestasi, talenta, dan alumni.
- **`Phase4Test.php`**: Portal publik (`/`, `/struktur`, `/piket`, `/kegiatan`, `/galeri`, `/prestasi`, `/talenta`, `/alumni`) & Chart sebaran jurusan.
- **`Phase5Test.php`**: Dashboard Chart.js, Pusat Laporan, ekspor PDF & Excel Multi-Sheet (`.xlsx`).
- **`Phase6SidataFeaturesTest.php`, `Phase7SukasariFeaturesTest.php`, `Phase8ShowcaseAlumniTest.php`**: Fitur pembiasaan harian, Suara Sukasari, verifikasi sertifikat, data riil 22 pengurus & tracer alumni.
- **`Phase9RoleCapabilitiesTest.php`**: Granular role 18 jabatan pengurus, proteksi privasi siswa & `is_private` jurnal, aktivasi pendaftar oleh Guru Pembimbing, sinkronisasi `KasService`, PDF jurnal per siswa, dan command penalti piket mingguan.

---

## 📜 Lisensi
Aplikasi ini dikembangkan khusus untuk Rayon Sukasari 1 SMK Wikrama Bogor dengan lisensi tertutup (Proprietary). Hak Cipta dilindungi Undang-Undang.
