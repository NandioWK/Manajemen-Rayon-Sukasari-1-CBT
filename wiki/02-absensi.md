# Fitur Absensi Kehadiran

## Pembagian Akses Role
- **Admin:** Input absensi semua rayon + lihat rekap bulanan + export PDF/Excel.
- **Guru:** Input absensi khusus rayonnya + lihat rekap bulanan + export PDF/Excel.
- **Pengurus (Ketua/Wakil/Sekretaris/Kedisiplinan):** Hanya bantu input absensi harian rayonnya (`canPengurus('absensi')`). Tidak bisa buka rekap/export. Bendahara/seksi lain tidak punya akses.
- **Siswa:** Hanya lihat status hari ini, kalender bulanan, & 10 riwayat terakhir miliknya sendiri.

## File Utama
1. `config/navigation.php` & `app/Enums/JabatanPengurus.php` → Pembagian menu sidebar & izin jabatan pengurus (`absensi`).
2. `app/Http/Requests/Manage/AbsensiStoreRequest.php` → Cek izin input + validasi tanggal (`<= today`), status (`hadir/terlambat/sakit/izin/alpa`), & foto surat izin maks 2MB.
3. `app/Http/Controllers/Shared/AbsensiController.php` →
   - `index()`: Ambil daftar siswa aktif satu rayon & status absen yang sudah tersimpan di tanggal itu.
   - `store()`: Panggil `AbsensiService::saveBulk()`, catat ke `ActivityLog`, lalu redirect dengan pesan sukses.
   - `rekap()` & `export()`: Khusus Admin/Guru (`authorizeRekap`), tampilkan persentase kehadiran & cetak PDF (DomPDF) / Excel (`AbsensiRekapExport`).
4. `app/Services/AbsensiService.php` →
   - `saveBulk()`: Filter ulang ID siswa rayon (biar aman), simpan semua dalam `DB::transaction`, kompres foto surat lewat `ImageService`.
   - `cekAlpaBerulang()`: **Kalau siswa sudah Alpa >= 3 kali dalam sebulan, otomatis potong `-15` poin** lewat `PoinService` (dicek dulu pakai `exists()` biar maksimal kena 1x per bulan).
   - `rekapBulanan()`: Hitung rekap per siswa & persentase kehadiran dibanding hari efektif Senin–Jumat.
5. `app/Http/Controllers/Siswa/AbsensiController.php` → Ambil absensi milik `$request->user()` saja untuk ditampilkan di panel siswa.
