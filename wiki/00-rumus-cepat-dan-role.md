# Ringkasan Umum & Pembagian Role

## 1. Urutan Jawab Cepat (Kalau Ditunjuk Method Apapun)
1. **Pintu Masuk (`routes/web.php`)** → Request masuk lewat middleware `auth`, `active` (`EnsureUserIsActive.php`), dan `role:...`.
2. **Penjaga Akses (`app/Policies/` & `app/Http/Requests/`)** → Cek hak akses lewat `$this->authorize(...)` atau `authorize()`, lalu validasi input lewat FormRequest.
3. **Inti Proses (`app/Services/` & `app/Models/`)** → Data diolah/disimpan ke database (pakai `DB::transaction` kalau mengubah lebih dari 1 tabel).
4. **Penutup (`ActivityLog` & Output)** → Dicatat ke `ActivityLog::record(...)`, lalu dikembalikan ke halaman Blade (`resources/views/`), DataTables JSON, PDF, atau Excel.

---

## 2. Pembagian Akses Tiap Role
- **Publik (Tanpa Login):** Lihat profil rayon, struktur, piket, kegiatan, galeri, prestasi/talenta terverifikasi, alumni, & isi form tracer study pakai token.
- **Admin (`/admin`):** Akses penuh semua rayon + fitur eksklusif: **Master Data**, **Kelola User**, **Activity Log**, dan **Backup Database `.sql`**.
- **Guru Pembimbing (`/guru`):** Akses penuh operasional & pembinaan **khusus rayon binaannya sendiri** (dikunci otomatis oleh `RayonScope.php`), termasuk aktivasi siswa baru, poin, jurnal rahasia, verifikasi prestasi/sertifikat, dan rekap laporan.
- **Pengurus (`/pengurus`):** Akun siswa yang diberi role tambahan `pengurus`. Punya menu siswa pribadi + menu pengurus sesuai jabatan di `app/Enums/JabatanPengurus.php`:
  - **Semua Pengurus:** Kelola Pengumuman.
  - **Ketua / Wakil / Sekretaris:** Input Absensi, lihat daftar Siswa (*view only*), Kegiatan, Galeri, Laporan (Ketua/Wakil juga bisa lihat Kas & Piket).
  - **Bendahara:** Kelola transaksi Uang Kas (`kas.manage`) & Laporan.
  - **Koordinator Piket / Seksi Kebersihan:** Approve/reject foto bukti Piket (`piket.manage`).
  - **Humas / Seksi TIK:** Kelola Kegiatan & Galeri.
  - **Seksi Kedisiplinan:** Bantu Input Absensi harian.
- **Siswa (`/siswa`):** Lihat data miliknya sendiri (absensi, poin, jurnal non-rahasia, transparansi kas), cetak kartu digital, upload bukti piket, ajukan prestasi/sertifikat/talenta, & kirim aspirasi.
