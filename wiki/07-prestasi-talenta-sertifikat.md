# Prestasi, Sertifikat Keahlian & Talenta Siswa

*(Ketiga fitur ini punya pola alur kurasi yang sama: **Siswa input mandiri → Guru/Admin verifikasi → Tampil di Portal Publik**).*

---

## 1. Prestasi Siswa
- **File:** `Siswa/PrestasiController.php`, `Shared/PrestasiController.php`, `Public/PrestasiController.php`.
- **Alur:** Siswa mengajukan prestasi lomba + foto bukti (status awal `verified = false`). Guru/Admin mengecek dan klik **Verifikasi** (`verify()`), baru prestasi tersebut muncul di halaman publik `/prestasi` dan menambah rekam prestasi rayon.

## 2. Sertifikat Keahlian & Lisensi
- **File:** `Siswa/SertifikatController.php`, `Shared/SertifikatVerifikasiController.php`.
- **Alur:** Siswa mengunggah sertifikat kursus/kompetensi/lisensi industri. Guru/Admin menelaah di menu **Sertifikat** lalu klik `verify()` (setujui) atau `reject()` (tolak beserta catatan perbaikan).

## 3. Profil Talenta & Portofolio Karya
- **File:** `Siswa/TalentaController.php`, `Shared/TalentaController.php`, `Public/TalentaController.php`.
- **Alur:**
  - Siswa melengkapi headline karier, daftar skill (`keahlian`), link GitHub/LinkedIn, serta menambahkan item portofolio karya (`TalentaKarya` di method `storeKarya()`).
  - Guru/Admin memverifikasi (`toggleVerified`) atau menandai sebagai **Talenta Unggulan** (`toggleFeatured`) agar tampil di showcase publik `/talenta` dan `/talenta/{username}` (di-cache lewat `PublicPortalService` agar ringan).
