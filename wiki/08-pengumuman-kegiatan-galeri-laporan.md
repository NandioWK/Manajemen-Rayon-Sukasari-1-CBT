# Pengumuman, Kegiatan, Galeri, Laporan & Menu Admin

## 1. Pengumuman & Lonceng Notifikasi
- **File:** `Shared/PengumumanController.php`, `NotifikasiController.php`.
- **Alur:** Admin, Guru, dan Pengurus membuat pengumuman (`biasa`, `penting`, atau `darurat` khusus Guru/Admin yang memunculkan banner merah di atas halaman). Saat terbit, otomatis mengirim notifikasi ke anggota rayon yang dibaca lewat ikon lonceng AJAX (`NotifikasiController`).

## 2. Kegiatan & Galeri Rayon
- **File:** `Shared/KegiatanController.php`, `Shared/GaleriController.php`, `ImageService.php`.
- **Alur:** Admin, Guru, dan Pengurus (Inti/Humas/TIK) mengelola agenda kegiatan (lengkap dengan pencatatan presensi peserta di `presensi()`) serta multi-upload foto dokumentasi galeri yang dikompres otomatis oleh `ImageService`, lalu tampil juga di Portal Publik.

## 3. Pusat Laporan Bulanan
- **File:** `Shared/LaporanController.php`, `LaporanBulananExport.php`, `resources/views/pdf/laporan-bulanan.blade.php`.
- **Alur:** Menggabungkan ringkasan absensi, mutasi & saldo uang kas, kepatuhan piket, poin disiplin, dan prestasi bulan berjalan menjadi satu laporan lengkap yang bisa dicetak PDF atau diunduh Excel oleh Admin, Guru, dan Pengurus Inti/Bendahara.

## 4. Fitur Eksklusif Admin (`/admin`)
- **Master Data (`Admin/MasterDataController.php`):** Satu controller dinamis untuk CRUD 5 tabel referensi sekaligus (`jurusan`, `rombel`, `area-piket`, `kategori-pelanggaran`, `kategori-kas`).
- **Kelola User (`Admin/UserController.php`):** Tambah/edit/hapus akun semua role, aktif/nonaktifkan akun (`toggle`), dan reset password.
- **Activity Log (`Admin/ActivityLogController.php` & `Models/ActivityLog.php`):** Menampilkan seluruh jejak aktivitas pengguna (siapa melakukan aksi apa dan kapan).
- **Backup Database (`Admin/BackupController.php`):** Mengekspor struktur & isi tabel database menjadi file `.sql` siap unduh sebagai cadangan keamanan data.
