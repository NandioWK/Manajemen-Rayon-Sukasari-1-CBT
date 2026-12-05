# Auth, Registrasi & Aktivasi Akun

## File Utama
- `routes/web.php` (grup `guest` & route `activate`/`reject`)
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php` (Login & Logout)
- `app/Http/Controllers/Auth/RegisteredUserController.php` (Daftar akun siswa)
- `app/Http/Middleware/EnsureUserIsActive.php` (Cek akun aktif)
- `app/Http/Controllers/Admin/UserActivationController.php` (Aktivasi / Tolak pendaftar)
- `app/Http/Controllers/DashboardController.php` (Pengarah dashboard sesuai role)

## Alur Singkat
1. **Daftar Mandiri:** Siswa mengisi form register → `RegisteredUserController::store()` menyimpan akun dengan `role = siswa` dan **`is_active = false`**, lalu mengirim notifikasi ke Admin & Guru Pembimbing.
2. **Pencegahan Login Sebelum Aktif:** Kalau siswa belum diaktivasi mencoba masuk, dicegat oleh `LoginRequest` / middleware `EnsureUserIsActive` (`active`) dan otomatis dikeluarkan.
3. **Aktivasi oleh Guru/Admin:** Di dashboard Guru/Admin muncul daftar pendaftar baru → klik **Aktifkan** memanggil `UserActivationController::activate()` yang mengubah `is_active = true`, memasangkan `rayon_id`, dan mengirim notifikasi ke siswa.
4. **Redirect Dashboard:** Saat login berhasil, `/dashboard` (`DashboardController`) otomatis mengarahkan Admin ke `/admin/dashboard`, Guru ke `/guru/dashboard`, dan Siswa/Pengurus ke `/siswa/dashboard`.
