# Poin Kedisiplinan, Jurnal Bimbingan & Kotak Aspirasi

*(Catatan penting: Ketiga modul sensitif ini **tidak bisa diakses Pengurus** demi menjaga privasi teman sebaya—eksklusif Guru Pembimbing & Admin, sedangkan Siswa hanya akses miliknya sendiri).*

---

## 1. Poin Kedisiplinan & Apresiasi
- **File:** `Shared/PoinKedisiplinanController.php`, `PoinService.php`, `PoinKedisiplinanPolicy.php`, `Siswa/PoinController.php`.
- **Alur:**
  - Siswa mulai dengan poin dasar `100`.
  - Guru/Admin input pelanggaran (poin minus) atau prestasi/apresiasi (poin plus) → `PoinService` menyimpan di dalam `DB::transaction` sekaligus meng-update `users.total_poin`.
  - Kalau catatan poin diedit atau dihapus, selisih poinnya (*delta*) otomatis dikalkulasi ulang ke `total_poin` siswa.
  - Status otomatis berubah: **Baik (`>=80`)**, **Perhatian (`50–79`)**, **Kritis (`<50`)**, plus bisa buat link WhatsApp otomatis (`WhatsAppNotifier` / `getWaLink`) ke nomor orang tua.

---

## 2. Jurnal Bimbingan Konseling
- **File:** `Shared/JurnalBimbinganController.php`, `JurnalBimbinganPolicy.php`, `Siswa/JurnalController.php`.
- **Alur:**
  - Guru/Admin mencatat topik, masalah, solusi, tindak lanjut, dan opsi **`is_private`** (rahasia khusus guru).
  - Guru bisa cetak rekap jurnal per siswa ke PDF (`pdfSiswa()` → `resources/views/pdf/jurnal-siswa.blade.php`).
  - Di panel Siswa (`Siswa/JurnalController.php`), query difilter `where('is_private', false)` sehingga catatan rahasia guru tidak pernah bocor ke siswa.

---

## 3. Suara Sukasari (Kotak Aspirasi & Konseling)
- **File:** `Siswa/AspirasiController.php` & `Shared/AspirasiManageController.php`.
- **Alur:**
  - Siswa mengirim aspirasi/keluhan (bisa centang `is_anonim = true` agar namanya disembunyikan di tampilan).
  - Hanya Guru Pembimbing & Admin yang bisa membuka kotak masuk aspirasi, mengubah status (`menunggu` / `diproses` / `selesai`), dan menulis tanggapan balasan.
