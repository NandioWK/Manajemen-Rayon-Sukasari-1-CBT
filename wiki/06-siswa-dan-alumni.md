# Data Siswa, Kartu Digital & Alumni (Tracer Study)

## 1. Data Anggota / Siswa
- **File:** `Shared/SiswaController.php`, `UserPolicy.php`, `SiswaRequest.php`, `App/Imports/SiswaImport.php`, `App/Exports/SiswaExport.php`, `Siswa/KartuController.php`.
- **Pembagian Akses:**
  - **Admin & Guru:** CRUD penuh biodata siswa, import massal dari Excel (`SiswaImport`), download template Excel, export Excel & cetak PDF daftar siswa.
  - **Pengurus (Ketua/Wakil/Sekretaris):** Hanya lihat daftar & profil dasar siswa (`siswa.view`)—email, nomor HP, poin, kas pribadi, dan jurnal otomatis disembunyikan untuk menjaga privasi.
  - **Siswa:** Mengunduh **Kartu Pelajar Digital** ber-QR Code di `Siswa/KartuController.php` (`resources/views/pdf/kartu.blade.php`).

---

## 2. Alumni & Tracer Study Tanpa Login
- **File:** `Shared/AlumniController.php`, `Public/AlumniController.php`, `AlumniPolicy.php`, `AlumniExport.php`.
- **Alur:**
  1. **Kelulusan Massal (`graduate`):** Admin/Guru memilih siswa kelas XII lalu klik Luluskan → `Shared/AlumniController::graduate()` memindahkan mereka menjadi record `Alumni`, menonaktifkan status siswa aktifnya, dan membuatkan **`tracer_token` unik** untuk tiap alumni dalam `DB::transaction`.
  2. **Update Tracer Study Mandiri:** Alumni membuka link unik `/alumni/tracer/{token}` tanpa perlu login (diamankan `throttle:15,1` anti-spam) untuk mengisi status terbaru (Kuliah / Bekerja / Wirausaha, nama kampus/perusahaan).
  3. **Direktori & Rekap:** Data alumni tampil di halaman publik `/alumni` dan bisa diekspor Guru/Admin ke PDF maupun Excel.
