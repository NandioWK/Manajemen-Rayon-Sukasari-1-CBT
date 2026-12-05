# Fitur Jadwal & Bukti Piket 5R

## Pembagian Akses Role
- **Admin & Guru:** Generate jadwal piket otomatis, pindah hari/area (`move`), serta approve/reject bukti foto piket.
- **Pengurus:** Koordinator Piket & Seksi Kebersihan bisa approve/reject bukti piket (`piket.manage`); Ketua & Wakil hanya lihat rekap (`piket.view`). Tidak bisa generate jadwal.
- **Siswa:** Lihat jadwal piket & upload foto bukti piket bagiannya.

## File Utama
1. `app/Http/Controllers/Shared/PiketController.php` → Mengatur tampil jadwal/rekap (`index`), generate jadwal (`generate`), validasi (`approve` / `reject`), dan pindah jadwal (`move`).
2. `app/Http/Controllers/Siswa/PiketController.php` & `UploadPiketRequest.php` → Siswa upload foto bukti piket; foto dikompres lewat `ImageService` dan status berubah jadi menunggu validasi.
3. `app/Services/PiketService.php` →
   - `generateMingguan()`: Membagi siswa aktif di rayon secara acak & merata ke seluruh hari (Senin–Jumat) dan `AreaPiket` dalam `DB::transaction`.
   - `approve()` / `reject()`: Mengubah status piket, mencatat validator, dan mengirim notifikasi ke siswa (kalau ditolak wajib isi alasan di `RejectPiketRequest`).
4. `app/Console/Commands/PenaltiPiketMingguanCommand.php` (dijadwalkan di `routes/console.php`) →
   - Jalan otomatis tiap akhir pekan: mencari jadwal piket minggu berjalan yang masih `pending` (belum dikerjakan), mengubahnya jadi `rejected`, lalu otomatis memotong `-10` poin lewat `PoinService` tanpa duplikasi.
