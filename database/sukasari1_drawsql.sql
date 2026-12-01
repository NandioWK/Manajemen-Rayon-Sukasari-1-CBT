-- Skema Database Sistem Informasi Manajemen Rayon Sukasari 1 (SMK Wikrama Bogor)
-- Dialek: MySQL 8.0 (Siap Import ke DrawSQL)

CREATE TABLE `jurusans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `warna` varchar(7) NOT NULL DEFAULT '#1E5AA8',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jurusans_kode_unique` (`kode`)
);

CREATE TABLE `rombels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jurusan_id` bigint unsigned NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tingkat` enum('10','11','12') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rombels_nama_unique` (`nama`)
);

CREATE TABLE `rayons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guru_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slogan` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `keyakinan` json DEFAULT NULL,
  `saldo_kas` bigint NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned DEFAULT NULL,
  `rombel_id` bigint unsigned DEFAULT NULL,
  `role` enum('admin','guru','siswa') NOT NULL DEFAULT 'siswa',
  `username` varchar(12) NOT NULL,
  `nis` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `parent_phone` varchar(20) DEFAULT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `angkatan` year DEFAULT NULL,
  `total_poin` int NOT NULL DEFAULT 100,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_nis_unique` (`nis`),
  UNIQUE KEY `users_email_unique` (`email`)
);

CREATE TABLE `struktur_pengurus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `struktur_unik` (`rayon_id`,`user_id`,`jabatan`,`periode`)
);

CREATE TABLE `area_pikets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `jadwal_pikets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `area_piket_id` bigint unsigned NOT NULL,
  `day` enum('Senin','Selasa','Rabu','Kamis','Jumat') NOT NULL,
  `week_start` date NOT NULL,
  `status` tinyint NOT NULL DEFAULT 0,
  `proof_file` varchar(255) DEFAULT NULL,
  `tugas_selesai` json DEFAULT NULL,
  `catatan_kegiatan` text DEFAULT NULL,
  `upload_time` datetime DEFAULT NULL,
  `verified_time` datetime DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `reject_reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `absensis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `status` enum('hadir','sakit','izin','alpa','terlambat') NOT NULL,
  `check_in_time` time DEFAULT NULL,
  `method` enum('manual','qr') NOT NULL DEFAULT 'manual',
  `proof_file` varchar(255) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `recorded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `absensis_user_id_date_unique` (`user_id`,`date`)
);

CREATE TABLE `kategori_kas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `uang_kas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `kategori_kas_id` bigint unsigned DEFAULT NULL,
  `type` enum('masuk','keluar') NOT NULL,
  `amount` int unsigned NOT NULL,
  `description` text NOT NULL,
  `date` date NOT NULL,
  `proof_file` varchar(255) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `kategori_pelanggarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `jenis` enum('ringan','sedang','berat','apresiasi') NOT NULL,
  `poin_default` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `poin_kedisiplinans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `kategori_pelanggaran_id` bigint unsigned DEFAULT NULL,
  `type` enum('prestasi','pelanggaran') NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `point_value` int NOT NULL,
  `send_wa` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `jurnal_bimbingans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `guru_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `topik` varchar(255) NOT NULL,
  `masalah` text NOT NULL,
  `solusi` text DEFAULT NULL,
  `tindak_lanjut` text DEFAULT NULL,
  `status` enum('open','selesai') NOT NULL DEFAULT 'open',
  `is_private` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `pengumumans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `priority` enum('biasa','penting','darurat') NOT NULL DEFAULT 'biasa',
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `kegiatans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tujuan` text DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `kategori` enum('rutin','keagamaan','keputrian','baksos','lomba','lainnya') NOT NULL DEFAULT 'lainnya',
  `status` enum('direncanakan','berjalan','selesai','batal') NOT NULL DEFAULT 'direncanakan',
  `cover` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kegiatans_slug_unique` (`slug`)
);

CREATE TABLE `kegiatan_peserta` (
  `kegiatan_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `hadir` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`kegiatan_id`,`user_id`)
);

CREATE TABLE `galeris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned DEFAULT NULL,
  `kegiatan_id` bigint unsigned DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `tipe` enum('foto','video') NOT NULL DEFAULT 'foto',
  `uploaded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `prestasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tingkat` enum('sekolah','kota','provinsi','nasional','internasional') NOT NULL,
  `kategori` enum('akademik','non_akademik') NOT NULL,
  `peringkat` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `penyelenggara` varchar(255) DEFAULT NULL,
  `sertifikat` varchar(255) DEFAULT NULL,
  `status_verifikasi` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `sertifikats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nama` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `nomor_sertifikat` varchar(255) DEFAULT NULL,
  `jenis` varchar(255) NOT NULL DEFAULT 'kompetensi',
  `tanggal_terbit` date NOT NULL,
  `berlaku_sampai` date DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `talentas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `headline` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `keahlian` json DEFAULT NULL,
  `minat` varchar(255) DEFAULT NULL,
  `portofolio_url` varchar(255) DEFAULT NULL,
  `github` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status_ketersediaan` varchar(255) NOT NULL DEFAULT 'tersedia',
  `peluang_dicari` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `talentas_user_id_unique` (`user_id`)
);

CREATE TABLE `talenta_karyas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `talenta_id` bigint unsigned NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `alumnis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `angkatan_lulus` year NOT NULL,
  `jurusan_id` bigint unsigned DEFAULT NULL,
  `status` enum('kuliah','kerja','wirausaha','belum') NOT NULL DEFAULT 'belum',
  `instansi` varchar(255) DEFAULT NULL,
  `posisi` varchar(255) DEFAULT NULL,
  `kota` varchar(255) DEFAULT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `testimoni` text DEFAULT NULL,
  `is_mentor` tinyint(1) NOT NULL DEFAULT 0,
  `topik_mentoring` varchar(255) DEFAULT NULL,
  `tracer_token` varchar(64) DEFAULT NULL,
  `tracer_updated_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `alumnis_tracer_token_unique` (`tracer_token`)
);

CREATE TABLE `aspirasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `kategori` varchar(50) NOT NULL DEFAULT 'aspirasi_rayon',
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `is_anonim` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL DEFAULT 'menunggu',
  `tanggapan` text DEFAULT NULL,
  `ditanggapi_oleh` bigint unsigned DEFAULT NULL,
  `ditanggapi_pada` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `pembiasaan_harians` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rayon_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `sholat_fardhu` json DEFAULT NULL,
  `sholat_dhuha` tinyint(1) NOT NULL DEFAULT 0,
  `tadarus_literasi` tinyint(1) NOT NULL DEFAULT 0,
  `olahraga_sehat` tinyint(1) NOT NULL DEFAULT 0,
  `kebaikan_harian` varchar(255) DEFAULT NULL,
  `skor_kepatuhan` tinyint unsigned NOT NULL DEFAULT 0,
  `catatan_guru` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_tanggal_pembiasaan` (`user_id`,`tanggal`)
);

CREATE TABLE `notifikasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);

ALTER TABLE `rombels`
  ADD CONSTRAINT `rombels_jurusan_id_foreign` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusans` (`id`) ON DELETE CASCADE;

ALTER TABLE `rayons`
  ADD CONSTRAINT `rayons_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `users`
  ADD CONSTRAINT `users_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_rombel_id_foreign` FOREIGN KEY (`rombel_id`) REFERENCES `rombels` (`id`) ON DELETE SET NULL;

ALTER TABLE `struktur_pengurus`
  ADD CONSTRAINT `struktur_pengurus_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `struktur_pengurus_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `area_pikets`
  ADD CONSTRAINT `area_pikets_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE CASCADE;

ALTER TABLE `jadwal_pikets`
  ADD CONSTRAINT `jadwal_pikets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_pikets_area_piket_id_foreign` FOREIGN KEY (`area_piket_id`) REFERENCES `area_pikets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_pikets_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `absensis`
  ADD CONSTRAINT `absensis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensis_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `uang_kas`
  ADD CONSTRAINT `uang_kas_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `uang_kas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `uang_kas_kategori_kas_id_foreign` FOREIGN KEY (`kategori_kas_id`) REFERENCES `kategori_kas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `uang_kas_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `poin_kedisiplinans`
  ADD CONSTRAINT `poin_kedisiplinans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `poin_kedisiplinans_kategori_id_foreign` FOREIGN KEY (`kategori_pelanggaran_id`) REFERENCES `kategori_pelanggarans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `poin_kedisiplinans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `jurnal_bimbingans`
  ADD CONSTRAINT `jurnal_bimbingans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jurnal_bimbingans_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `pengumumans`
  ADD CONSTRAINT `pengumumans_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengumumans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `kegiatans`
  ADD CONSTRAINT `kegiatans_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE CASCADE;

ALTER TABLE `kegiatan_peserta`
  ADD CONSTRAINT `kegiatan_peserta_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kegiatan_peserta_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `galeris`
  ADD CONSTRAINT `galeris_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `galeris_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `galeris_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `prestasis`
  ADD CONSTRAINT `prestasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `sertifikats`
  ADD CONSTRAINT `sertifikats_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `talentas`
  ADD CONSTRAINT `talentas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `talenta_karyas`
  ADD CONSTRAINT `talenta_karyas_talenta_id_foreign` FOREIGN KEY (`talenta_id`) REFERENCES `talentas` (`id`) ON DELETE CASCADE;

ALTER TABLE `alumnis`
  ADD CONSTRAINT `alumnis_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `alumnis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `alumnis_jurusan_id_foreign` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusans` (`id`) ON DELETE SET NULL;

ALTER TABLE `aspirasis`
  ADD CONSTRAINT `aspirasis_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aspirasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aspirasis_ditanggapi_oleh_foreign` FOREIGN KEY (`ditanggapi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `pembiasaan_harians`
  ADD CONSTRAINT `pembiasaan_harians_rayon_id_foreign` FOREIGN KEY (`rayon_id`) REFERENCES `rayons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembiasaan_harians_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `notifikasis`
  ADD CONSTRAINT `notifikasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
