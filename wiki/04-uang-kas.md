# Fitur Uang Kas Rayon

## Pembagian Akses Role
- **Admin, Guru, & Bendahara (`kas.manage`):** Tambah, edit, dan hapus transaksi kas masuk (iuran siswa/umum) maupun kas keluar (pengeluaran rayon + bukti nota).
- **Ketua & Wakil Rayon (`kas.view`):** Hanya lihat daftar transaksi & saldo rayon (tidak bisa tambah/edit/hapus, dicek di `UangKasPolicy.php`).
- **Siswa:** Lihat transparansi total saldo kas rayon & riwayat setoran iuran pribadinya sendiri (tanpa bocor catatan setoran pribadi teman lain).

## File Utama
1. `app/Policies/UangKasPolicy.php` → Membatasi lihat (`kas.view`) vs kelola transaksi (`kas.manage`).
2. `app/Http/Requests/Manage/UangKasRequest.php` → Validasi kategori kas, tipe (`masuk`/`keluar`), nominal minimal Rp1.000, keterangan minimal 10 karakter, tanggal, & foto nota.
3. `app/Http/Controllers/Shared/UangKasController.php` → CRUD transaksi kas + endpoint `data()` untuk tabel DataTables.
4. `app/Services/KasService.php` →
   - Dibungkus `DB::transaction`: setiap kali transaksi kas ditambah (`store`), diubah (`update`), atau dihapus (`delete`), service otomatis menghitung ulang dan menyinkronkan kolom `saldo_kas` pada tabel `rayons` supaya saldo selalu akurat.
5. `app/Http/Controllers/Siswa/UangKasController.php` → Menampilkan ringkasan pemasukan/pengeluaran rayon & riwayat iuran milik siswa yang login.
