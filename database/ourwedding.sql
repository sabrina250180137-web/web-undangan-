-- OurWedding MySQL Dump for phpMyAdmin
-- Generated on 2026-12-04 12:12:28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+07:00";

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NULL,
  `activity` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `ip_address` VARCHAR(255) NULL,
  `user_agent` LONGTEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NOT NULL,
  `expiration` BIGINT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` BIGINT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `catalogs`;
CREATE TABLE `catalogs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `template_id` BIGINT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `image` VARCHAR(255) NULL,
  `demo_url` VARCHAR(255) NULL,
  `is_active` BIGINT NOT NULL DEFAULT 1,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `catalogs` (`id`, `template_id`, `title`, `slug`, `description`, `image`, `demo_url`, `is_active`, `sort_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
  (1, 1, 'Undangan Adat Minang — Ranah Minang Royal', 'ranah-minang-royal', 'Tema pernikahan adat Minang lengkap dengan ornamen Rumah Gadang Bagonjong, motif Itiak Pulang Patang, countdown, galeri, dompet digital, dan RSVP.', 'images/minang-cover.svg', '/demo/ranah-minang-royal', 1, 1, '2026-12-01 18:39:04', '2026-12-01 18:39:04', NULL),
  (2, 2, 'Undangan Adat Jawa — Keraton Mataram Heritage', 'keraton-mataram-heritage', 'Tema pernikahan adat Jawa bernuansa Keraton dengan siluet Gunungan Wayang, bingkai lengkung klasik, musik YouTube, peta acara, dan RSVP interaktif.', 'images/jawa-cover.svg', '/demo/keraton-mataram-heritage', 1, 2, '2026-12-01 18:39:04', '2026-12-01 18:39:04', NULL),
  (3, 3, 'Undangan Adat Palembang — Songket Sriwijaya', 'songket-sriwijaya', 'Tema pernikahan adat Palembang elegan dengan ornamen Rumah Limas, motif Songket Sriwijaya, kartu berbingkai emas ganda, galeri foto, dan buku ucapan.', 'images/palembang-cover.svg', '/demo/songket-sriwijaya', 1, 3, '2026-12-01 18:39:04', '2026-12-01 18:39:04', NULL);

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` VARCHAR(255) NOT NULL,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `guest_access_tokens`;
CREATE TABLE `guest_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `guest_id` BIGINT NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `expires_at` TIMESTAMP NULL,
  `used_at` TIMESTAMP NULL,
  `is_active` BIGINT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `guests`;
CREATE TABLE `guests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invitation_id` BIGINT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `invitation_code` VARCHAR(255) NULL,
  `category` VARCHAR(255) NULL,
  `group_name` VARCHAR(255) NULL,
  `is_invited` BIGINT NOT NULL DEFAULT 0,
  `invited_at` TIMESTAMP NULL,
  `notes` LONGTEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `invitation_galleries`;
CREATE TABLE `invitation_galleries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invitation_id` BIGINT NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(255) NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `is_active` BIGINT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `invitation_stories`;
CREATE TABLE `invitation_stories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invitation_id` BIGINT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `story_date` DATE NULL,
  `image` VARCHAR(255) NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `period` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `invitation_wallets`;
CREATE TABLE `invitation_wallets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invitation_id` BIGINT NOT NULL,
  `bank_name` VARCHAR(255) NOT NULL,
  `account_name` VARCHAR(255) NOT NULL,
  `account_number` VARCHAR(255) NOT NULL,
  `bank_logo` VARCHAR(255) NULL,
  `is_active` BIGINT NOT NULL DEFAULT 1,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `invitations`;
CREATE TABLE `invitations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NOT NULL,
  `template_id` BIGINT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `groom_full_name` VARCHAR(255) NOT NULL,
  `groom_nickname` VARCHAR(255) NULL,
  `groom_father_name` VARCHAR(255) NULL,
  `groom_mother_name` VARCHAR(255) NULL,
  `bride_full_name` VARCHAR(255) NOT NULL,
  `bride_nickname` VARCHAR(255) NULL,
  `bride_father_name` VARCHAR(255) NULL,
  `bride_mother_name` VARCHAR(255) NULL,
  `thumbnail_path` VARCHAR(255) NOT NULL,
  `couple_photo` VARCHAR(255) NULL,
  `akad_datetime` TIMESTAMP NULL,
  `akad_address` VARCHAR(255) NULL,
  `akad_maps_url` LONGTEXT NULL,
  `reception_datetime` TIMESTAMP NULL,
  `reception_address` VARCHAR(255) NULL,
  `reception_maps_url` LONGTEXT NULL,
  `youtube_music_url` VARCHAR(255) NULL,
  `published_at` TIMESTAMP NULL,
  `expires_at` TIMESTAMP NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'draft',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  `groom_photo` VARCHAR(255) NULL,
  `bride_photo` VARCHAR(255) NULL,
  `guest_token` VARCHAR(255) NULL,
  `guest_token_active` BIGINT NOT NULL DEFAULT 1,
  `created_by` VARCHAR(255) NOT NULL DEFAULT 'customer',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` BIGINT NOT NULL,
  `pending_jobs` BIGINT NOT NULL,
  `failed_jobs` BIGINT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` LONGTEXT NULL,
  `cancelled_at` BIGINT NULL,
  `created_at` BIGINT NOT NULL,
  `finished_at` BIGINT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` BIGINT NOT NULL,
  `reserved_at` BIGINT NULL,
  `available_at` BIGINT NOT NULL,
  `created_at` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
  (1, '0001_01_01_000000_create_users_table', 1),
  (2, '0001_01_01_000001_create_cache_table', 1),
  (3, '0001_01_01_000002_create_jobs_table', 1),
  (4, '2026_11_26_140516_add_fields_to_users_table', 2),
  (5, '2026_11_26_140552_create_templates_table', 2),
  (6, '2026_11_26_140611_create_catalogs_table', 2),
  (7, '2026_11_26_140626_create_invitations_table', 2),
  (8, '2026_11_26_142055_create_invitation_stories_table', 2),
  (9, '2026_11_26_142636_create_invitation_galleries_table', 2),
  (10, '2026_11_26_142926_create_invitation_wallets_table', 2),
  (11, '2026_11_26_143251_create_guests_table', 2),
  (12, '2026_11_26_143502_create_rsvps_table', 2),
  (13, '2026_11_26_143619_create_wishes_table', 2),
  (14, '2026_11_26_143749_create_quota_histories_table', 2),
  (15, '2026_11_26_144055_create_activity_logs_table', 2),
  (16, '2026_11_26_144245_create_system_settings_table', 2),
  (17, '2026_11_26_144336_create_guest_access_tokens_table', 2),
  (18, '2026_11_30_075829_add_columns_to_guests_table', 2),
  (19, '2026_11_30_111808_create_sales_table', 2),
  (20, '2026_12_02_000001_add_brd_fields_to_invitations_and_stories_table', 2);

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `quota_histories`;
CREATE TABLE `quota_histories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NOT NULL,
  `amount` BIGINT NOT NULL,
  `type` VARCHAR(255) NOT NULL,
  `quota_before` BIGINT NOT NULL,
  `quota_after` BIGINT NOT NULL,
  `description` VARCHAR(255) NULL,
  `admin_id` BIGINT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `rsvps`;
CREATE TABLE `rsvps` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invitation_id` BIGINT NOT NULL,
  `guest_id` BIGINT NULL,
  `guest_name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NULL,
  `attendance` VARCHAR(255) NOT NULL DEFAULT 'undecided',
  `guest_count` BIGINT NOT NULL DEFAULT 1,
  `message` LONGTEXT NULL,
  `responded_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT NULL,
  `admin_id` BIGINT NULL,
  `invoice_number` VARCHAR(255) NOT NULL,
  `customer_name` VARCHAR(255) NOT NULL,
  `customer_email` VARCHAR(255) NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `quantity` BIGINT NOT NULL DEFAULT 1,
  `unit_price` BIGINT NOT NULL,
  `total_amount` BIGINT NOT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'paid',
  `paid_at` TIMESTAMP NULL,
  `notes` LONGTEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT NULL,
  `ip_address` VARCHAR(255) NULL,
  `user_agent` LONGTEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
  ('ffPuKOnEMFZgBTXx1NHSFBIkZ1DyZ9b7pvFkslyn', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI5YnY2TTZ4WWd5b0E2MWNrMnpaR0xMU3VKR2lwWTZQTHZhd29QOUZ1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796184920),
  ('4WtM0nYo2IbWIyxDQZvq4VIhG6lYHNU307xWcsqg', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJLOWhvdlZUMWpLT0FKbmVhVjlQY2p3QmdTOXBDM0JxMkdMU2R5bm1JIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2RlbW9cL3JhbmFoLW1pbmFuZy1yb3lhbCIsInJvdXRlIjoidGVtcGxhdGVzLmRlbW8ifX0=', 1796200597);

DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NULL,
  `type` VARCHAR(255) NOT NULL DEFAULT 'text',
  `group` VARCHAR(255) NOT NULL DEFAULT 'general',
  `description` LONGTEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `system_settings` (`id`, `key`, `value`, `type`, `group`, `description`, `created_at`, `updated_at`) VALUES
  (1, 'website_name', 'OurWedding', 'text', 'general', 'Nama website', '2026-12-01 18:39:04', '2026-12-01 18:39:04'),
  (2, 'website_description', 'Platform pembuatan undangan pernikahan digital adat Nusantara & modern berbasis template dan kuota.', 'text', 'general', 'Deskripsi website', '2026-12-01 18:39:04', '2026-12-01 18:39:04'),
  (3, 'contact_email', 'admin@ourwedding.id', 'text', 'contact', 'Email kontak website', '2026-12-01 18:39:04', '2026-12-01 18:39:04'),
  (4, 'contact_whatsapp', '081234567890', 'text', 'contact', 'Nomor WhatsApp admin tunggal', '2026-12-01 18:39:04', '2026-12-01 18:39:04'),
  (5, 'contact_address', 'Jl. Merdeka Nusantara No. 21, Jakarta', 'text', 'contact', 'Alamat website', '2026-12-01 18:39:04', '2026-12-01 18:39:04'),
  (6, 'footer_text', 'OurWedding Nusantara — Merangkai Kisah Bahagia Anda', 'text', 'general', 'Teks footer website', '2026-12-01 18:39:04', '2026-12-01 18:39:04');

DROP TABLE IF EXISTS `templates`;
CREATE TABLE `templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `thumbnail` VARCHAR(255) NULL,
  `demo_url` VARCHAR(255) NULL,
  `primary_color` VARCHAR(255) NOT NULL DEFAULT '#4B1020',
  `secondary_color` VARCHAR(255) NOT NULL DEFAULT '#B58A55',
  `heading_font` VARCHAR(255) NOT NULL DEFAULT 'Cormorant Garamond',
  `body_font` VARCHAR(255) NOT NULL DEFAULT 'Lato',
  `custom_settings` LONGTEXT NULL,
  `is_active` BIGINT NOT NULL DEFAULT 1,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `templates` (`id`, `name`, `slug`, `description`, `thumbnail`, `demo_url`, `primary_color`, `secondary_color`, `heading_font`, `body_font`, `custom_settings`, `is_active`, `sort_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
  (1, 'Ranah Minang Royal', 'ranah-minang-royal', 'Kemegahan adat Minangkabau dengan siluet atap Rumah Gadang Bagonjong, ukiran Pucuak Rabuang, serta paduan merah marun crimson, hitam pekat, dan emas songket.', 'images/minang-cover.svg', '/demo/ranah-minang-royal', '#7A1C1C', '#D4AF37', 'Playfair Display', 'Plus Jakarta Sans', '{\"theme\":\"minang\",\"accent_color\":\"#1C1917\",\"bg_color\":\"#FAF7F2\",\"text_color\":\"#182621\",\"badge\":\"Adat Minangkabau\"}', 1, 1, '2026-12-01 18:39:04', '2026-12-01 18:39:04', NULL),
  (2, 'Keraton Mataram Heritage', 'keraton-mataram-heritage', 'Keanggunan klasik adat Jawa Keraton dengan ornamen Gunungan Wayang, pola Batik Kawung halus, dan nuansa cokelat sogan, hijau keraton, serta emas klasik.', 'images/jawa-cover.svg', '/demo/keraton-mataram-heritage', '#4A2E1B', '#C5A059', 'Cormorant Garamond', 'Plus Jakarta Sans', '{\"theme\":\"jawa\",\"accent_color\":\"#1A3C34\",\"bg_color\":\"#FAF5EB\",\"text_color\":\"#182621\",\"badge\":\"Adat Jawa Keraton\"}', 1, 2, '2026-12-01 18:39:04', '2026-12-01 18:39:04', NULL),
  (3, 'Songket Sriwijaya', 'songket-sriwijaya', 'Pesona mewah adat Palembang dengan siluet Rumah Limas, motif geometris Songket Lepus & Bunga Melati, serta paduan marun tenun, hijau zamrud, dan emas.', 'images/palembang-cover.svg', '/demo/songket-sriwijaya', '#5C162E', '#E0B453', 'Playfair Display', 'Plus Jakarta Sans', '{\"theme\":\"palembang\",\"accent_color\":\"#143D33\",\"bg_color\":\"#FDF8F0\",\"text_color\":\"#182621\",\"badge\":\"Adat Palembang\"}', 1, 3, '2026-12-01 18:39:04', '2026-12-01 18:39:04', NULL);

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'customer',
  `phone` VARCHAR(255) NULL,
  `quota` BIGINT NOT NULL DEFAULT 0,
  `is_active` BIGINT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `quota`, `is_active`) VALUES
  (1, 'Administrator OurWedding', 'admin@ourwedding.id', NULL, '$2y$12$H.NmtlcSo5P/vwBMioiIruEiS59IgCGrTUhGAs64lPwlF.dEjnJPe', NULL, '2026-12-01 18:39:03', '2026-12-01 18:39:03', 'admin', '081234567890', 99, 1),
  (2, 'Andi & Sinta', 'customer@ourwedding.id', NULL, '$2y$12$OrutnF0oGo16H5Eot/NFGOjMD0bvaCL7eRyppfY/2XOK2saNzswUm', NULL, '2026-12-01 18:39:04', '2026-12-01 18:39:04', 'customer', '081298765432', 0, 1);

DROP TABLE IF EXISTS `wishes`;
CREATE TABLE `wishes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invitation_id` BIGINT NOT NULL,
  `guest_id` BIGINT NULL,
  `guest_name` VARCHAR(255) NOT NULL,
  `message` LONGTEXT NOT NULL,
  `is_approved` BIGINT NOT NULL DEFAULT 0,
  `is_visible` BIGINT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
