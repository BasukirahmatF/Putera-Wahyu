-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Feb 2025 pada 05.07
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pwts`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `car_rentals`
--

CREATE TABLE `car_rentals` (
  `id` char(36) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `capacity` int(11) NOT NULL DEFAULT 0,
  `transmission` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `is_publish` smallint(6) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `car_rentals`
--

INSERT INTO `car_rentals` (`id`, `name`, `price`, `capacity`, `transmission`, `cover_image`, `is_publish`, `created_at`, `updated_at`, `deleted_at`) VALUES
('0372b75f-4e8a-4311-bce2-8b0c0174a278', 'Elf Shot', 225000.00, 10, 'Manual', 'images/elf_short.jpg', 1, NULL, '2023-10-29 22:27:47', '2023-10-29 22:27:47'),
('04aff899-3c88-4680-a894-4cfa6b8e0586', 'Long Elf / Hiace', 450000.00, 14, 'Manual', 'images/hiace.png', 1, NULL, '2023-10-29 22:27:14', '2023-10-29 22:27:14'),
('1aefed74-db05-4102-9598-1a65721e01a2', 'Long Elf / Hiace', 350000.00, 14, 'Manual', 'images/hiace.png', 1, NULL, '2023-10-31 18:20:37', NULL),
('1ef3a20f-9748-49ed-ac4b-062e94e32a63', 'Bus', 700000.00, 35, 'Manual', 'images/bus.png', 1, NULL, NULL, NULL),
('241bde29-fe19-497c-982f-1369db2ada6b', 'Bus', 1000000.00, 35, 'Manual', 'images/bus.png', 1, NULL, '2023-10-29 22:27:33', '2023-10-29 22:27:33'),
('2d9fff4c-44bf-40e9-adf9-2c0613dd0d54', 'Bus', 900000.00, 28, 'Manual', 'images/bus.png', 1, NULL, '2023-10-29 22:27:38', '2023-10-29 22:27:38'),
('444b367b-171d-44af-acca-a54aedfb3c47', 'Elf Shot', 350000.00, 10, 'Manual', 'images/elf_short.jpg', 1, NULL, NULL, NULL),
('472b643e-b167-4530-9eb7-ced76ac85a16', 'Bus', 600000.00, 28, 'Manual', 'images/bus.png', 1, NULL, NULL, NULL),
('47c0b519-f8c3-41eb-a514-ad91a10b24db', 'Avanza', 250000.00, 4, 'Manual', 'images/avanza.png', 1, NULL, NULL, NULL),
('9a747588-1e4c-4f28-b88b-01871e04d21e', 'acacacaca', 20000.00, 12, 'Hybrid', 'uploads/deOnLEqW0GSB5knpiv8Uapacq0Po96vRusOcHIxP.png', 1, '2023-10-25 16:03:07', '2023-10-29 22:26:48', '2023-10-29 22:26:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `is_active` smallint(6) NOT NULL,
  `email_varified_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `id_membership` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `password`, `address`, `remember_token`, `reset_token`, `is_active`, `email_varified_at`, `deleted_at`, `created_at`, `updated_at`, `token`, `id_membership`) VALUES
('9b1036f6-e154-4922-93bb-2ba437370352', 'Basuki Firmansyah', 'basukisph@gmail.com', '0896-5652-6266', '$2y$10$Ydey00JZQtGdFwmgGUOOcOsktDZqI8aGvmQ34Pki1z7qyhQ24lc6O', 'Komp. Margahayu kencana blok 6 nomor 9 ,RT 005 RW 014, Margahayu', NULL, 'mYJeOq0y0ArR4wEp7bS5AplcVuRPRSQmCZ0TJxNsAjcsUNSasy1PtufpTyd8GQY7SJ2X0rk4fMWYVnxTpEMqpuFByAxeXrVSURRZxkvSKg2QiMxxxOUU5ZFn9KvSrmuVmohMTotKNmbEd5K8PfiGqMmINHxY3s4lYb30CYLWouaXgN41x1tnsuOdPYuuj9smcKgmRfPQDT4OTj7myA3HBVVB2oqhpN3aYT5n8wqk5n0Uv7WEUCivGR41TaM9HC', 1, '2024-01-11 02:49:01', NULL, '2024-01-11 02:17:19', '2025-01-23 08:21:38', NULL, 2),
('9d9eb862-a3ce-40e1-bf7e-249f4db6908d', 'Testing', 'testing@puterawahyu.site', '-', '$2y$10$1iuDa4Qe/7Z3RFLuREaKK.ke2JIkk5qUDgigZO4P5e/yHWggLpPdy', NULL, NULL, NULL, 1, '2024-12-01 10:51:04', NULL, '2024-12-01 10:50:38', '2024-12-01 11:54:00', NULL, 2),
('9d9edaf2-e198-4300-8e91-581b57639b8b', 'Angkasa Yudha', 'ardivaangkasa21@gmail.com', '0895356280778', '$2y$10$890dGWp44AaSTGV/J9nJFOJ4EkUZ.ZB4BJIs2UYKtX4oVUr2oMrfG', NULL, NULL, NULL, 1, '2024-12-01 12:32:50', NULL, '2024-12-01 12:27:17', '2024-12-01 12:37:04', NULL, 1),
('9dcec709-7b38-4e90-a2fe-1f29dbcf296d', 'Rizky Hanif Mubaarok', 'iky280909@gmail.com', '081222703909', '$2y$10$qkGjOu2me/52WqzQWGlsN.j0hHthTsine7m3IZZfZZfC0.ELPVbPe', NULL, NULL, NULL, 0, NULL, NULL, '2024-12-25 08:11:21', '2024-12-25 08:11:21', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `faqs`
--

CREATE TABLE `faqs` (
  `id` char(36) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` varchar(1000) DEFAULT NULL,
  `order` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `order`, `created_at`, `updated_at`, `deleted_at`) VALUES
('9a6cac22-1454-4d30-913c-695e907e7b45', 'Bagaimana cara pemesanan paket tour di Putera Wahyu?', 'Untuk memesan paket tour di Putera Wahyu, Anda dapat mengikuti langkah – langkah berikut. Pertama Klik “Paket Tour” dan cari kebutuhan wisata atau destinasi yang Anda inginkan. Kemudian dapat melakukan penelusuran dengan menggunakan filter destinasi, daerah dan harga. Kedua Pilih produk wisata yang Anda inginkan dan akan melihat rincian produk seperti Deskripsi Perjalanan,Kebijakan pembatalan dan Perubahan jadwal. Sebelum memesan tentukan dahulu jumlah peserta dan tanggal keberangkatan. Lalu Klik \"Tambahkan Pesanan\"  ini akan tersimpan pada menu keranjang pesanan. Klik tombol “Bayar” untuk proses pembayaran pesanan Anda.', 1, '2023-10-21 19:09:10', '2024-10-03 08:48:58', NULL),
('9ca2dd57-38ea-452f-a193-e27ec9ec8cc9', 'Apa saja metode pembayaran di Putera Wahyu?', 'Pilihan pembayaran pada platform kami yaitu Virtual Account,Retail Outlet (Alfamart,Indomaret),E-Wallet,Kartu Kredit. Semua pilihan tersebut tersedia dikarenakan kami bekerja sama dengan Midtrans - Payment Gateway Indonesia. Anda dapat memilih salah satu pilihan pembayaran ini saat memesan. Anda juga dapat mengubah pilihan pembayaran Anda kapan saja sebelum batas waktu pembayaran 1x24 jam.', 2, '2024-07-29 06:05:21', '2024-07-29 06:05:21', NULL),
('9ca2e1c4-113e-4fee-b37e-54e8ed5e98f8', 'Apakah bisa melakukan pembatalan dan mendapat pengembalian dana?', 'Anda dapat membatalkan pemesanan Anda dan mendapatkan pengembalian dana dengan syarat dan ketentuan yang berlaku. Anda harus mengirimkan permintaan pembatalan dan pengembalian dana melalui email ke <a href=\"mailto:pwtravel@puterawahyu.com\">pwtravel@puterawahyu.com</a> atau melalui WhatsApp ke <a href=\"https://api.whatsapp.com/send/?phone=6285729120777\">085729120777</a>. <b>Paling lambat 7 hari sebelum tanggal keberangkatan Anda</b> jika kurang dari batas hari tersebut hanya akan kembali 50%.', 3, '2024-07-29 06:17:43', '2024-07-29 06:19:05', NULL),
('9ca2e306-71c3-403d-b134-8cbcbd0ce3bb', 'Jika barang tertinggal bagaimana setelah kegiatan selesai?', 'Jika kamu memiliki barang yang tertinggal di kendaraan, tidak perlu khawatir, mohon hubungi kami melalui WhatsApp <a href=\"https://api.whatsapp.com/send/?phone=6285729120777\">085729120777</a> dengan menginformasikan kode pesanan kamu dan detail barang yang tertinggal.', 4, '2024-07-29 06:21:14', '2024-07-29 06:21:46', NULL),
('9ca2e751-b78b-48fb-84bf-7574c30c26c0', 'Jika sudah melakukan pembayaran, selanjutnya bagaimana?', 'Apabila kamu telah melakukan pembayaran, kamu akan kami hubungi baik melalui Whatsapp atau Email dalam waktu 1x24 jam untuk proses pra kegiatan yang sudah Anda tentukan tanggal keberangkatannya.', 5, '2024-07-29 06:33:15', '2024-07-29 06:33:15', NULL),
('9ca2e953-dcd3-4501-89af-1dc9bd69e985', 'Apabila sudah submit pada form reservasi cutom tour setelahnya bagaimana?', 'Jika Anda sudah melakukan submit form reservasi custom tour maka akan kami proses terlebih dahulu untuk penyesuaian jadwal pada kami. Jika Approve dan tidak ada kendala terkait jadwal akan kami langsung kirim kan total pembayaran yang harus dibayar melaui Email. Namun jika ada kendala jadwal akan kami konfirmasi ke Anda.', 6, '2024-07-29 06:38:52', '2024-07-29 06:38:52', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `files`
--

CREATE TABLE `files` (
  `id` char(36) NOT NULL,
  `path` varchar(255) DEFAULT NULL,
  `show_on` smallint(6) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `files`
--

INSERT INTO `files` (`id`, `path`, `show_on`, `created_at`, `updated_at`, `deleted_at`) VALUES
('0b3f26c5-0000-474e-9906-18aaf24a55ec', 'images/2.jpg', 3, NULL, '2023-11-08 04:17:20', '2023-11-08 04:17:20'),
('29c835d1-2b1c-44e5-b6cf-a9813577ef44', 'images/4.jpg', 1, NULL, '2023-11-08 04:17:23', '2023-11-08 04:17:23'),
('5b144e83-d41d-473b-a6d7-e8a4643e355b', 'images/1.jpg', 2, NULL, '2023-11-08 04:17:04', '2023-11-08 04:17:04'),
('8253b483-6524-4d9e-8360-5ee34234794f', 'images/3.jpg', 0, NULL, '2023-11-08 04:17:26', '2023-11-08 04:17:26'),
('9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', 'images/post1.webp', 0, '2023-09-13 03:38:54', '2023-09-13 03:38:54', NULL),
('9a1eee0b-4e80-4828-8931-94b5c71d2f20', 'images/post2.webp', 0, '2023-09-13 03:38:54', '2023-11-08 04:17:08', '2023-11-08 04:17:08'),
('9a1eee0b-4f9d-45e3-a325-345c5223feeb', 'images/post3.webp', 0, '2023-09-13 03:38:54', '2023-11-08 04:17:13', '2023-11-08 04:17:13'),
('9a1eee0b-50d5-425e-97ff-157c245ab4c1', 'images/post4.webp', 0, '2023-09-13 03:38:54', '2023-11-08 04:17:16', '2023-11-08 04:17:16'),
('9a1fa6de-0d3f-4ba3-a043-f923baabfa39', 'uploads/qu63ArYrsqbGz9Oi3bLke9ixNqWhGQ61vqMyBTLJ.png', 0, '2023-09-13 12:15:42', '2023-09-13 12:15:42', NULL),
('9a8c02ef-1d1e-494e-ab42-9d3d59617051', 'uploads/drB5UC0zB9Xzeqvn2uVRzf4zML9IYh4L8iqBBv43.jpg', 0, '2023-11-06 09:02:33', '2023-11-06 09:02:33', NULL),
('9a8c02f5-5f4c-4214-beff-d62b935d19ee', 'uploads/lOGeMShG62uYOdTe7buBEBQk8SQO12yBPowT8pxO.jpg', 0, '2023-11-06 09:02:37', '2023-11-06 09:02:37', NULL),
('9a8c02fa-7b15-4519-b604-a761505af65c', 'uploads/AYGYFrBzJ97LoqrGDkIU4ypFBp7LpNOfbeULKf3S.jpg', 0, '2023-11-06 09:02:40', '2023-11-08 04:16:42', NULL),
('9a8c0321-6a00-4b33-8692-cfccdf9c5a7d', 'uploads/UYJWdcJRjuG7OdlKhmUNYR975SYOw7qJ1dStKoF6.jpg', 0, '2023-11-06 09:03:06', '2023-11-06 09:03:06', NULL),
('9a8c066a-6dc1-4452-babd-af05afff29a6', 'uploads/gbomt5lPWSiG8m4jcyEcN8pCb1K7Fyur6ogtKAeJ.jpg', 0, '2023-11-06 09:12:17', '2023-11-06 09:12:17', NULL),
('9a8c0670-615c-4101-b2b2-189b8ed1a948', 'uploads/KORaO9CALjpy8todq27bXlqRt9kCtUeG6zaiIeGr.jpg', 0, '2023-11-06 09:12:21', '2023-11-06 09:12:21', NULL),
('9a8c0687-7af4-4b14-a325-2cadbd381940', 'uploads/DxBZPOb8Nfib0XsQn0T3iC9gmnMC0yn3uVigRzt6.jpg', 0, '2023-11-06 09:12:36', '2023-11-06 09:12:36', NULL),
('9a8fb509-1b1a-483c-b491-9cb3afe3364d', 'uploads/eZxdJYDxvgVTsLpgoYDAJEugPXDGyv5Rj1zvJ3O2.jpg', 0, '2023-11-08 05:08:02', '2023-11-08 05:08:02', NULL),
('9a8fb512-67c1-433a-9021-242574038b6b', 'uploads/ts1yO9pBUa7oJIYs4T5caNYGSKlaKtGotpoSbkeu.jpg', 0, '2023-11-08 05:08:08', '2023-11-08 05:08:08', NULL),
('9a8fb53c-20b5-4490-a43e-334a11d37785', 'uploads/D0OeHyFRKuhHCzJCzSsmmPolkwY8h3vXGqtEi3ii.jpg', 0, '2023-11-08 05:08:36', '2023-11-08 05:08:36', NULL),
('9a8fb61f-ae48-4863-b213-271e6a37bb63', 'uploads/vmwd6P1PuL8Mf0GrCFpKxUQ85had8BfIXVrWhsat.webp', 0, '2023-11-08 05:11:05', '2023-11-08 05:11:05', NULL),
('9a8fb642-80f0-4843-875e-4299086f9e6f', 'uploads/bwrw5fWc4eGObajXKrLV9hK9vjLe7CsLuMMjGHgc.webp', 0, '2023-11-08 05:11:28', '2023-11-08 05:11:28', NULL),
('9a8fb848-c828-447a-a3e8-34168fd05b96', 'uploads/qhKMYPLdS3pOXLy7kEHa9kfCOfVItNNUSk0rxP8M.jpg', 0, '2023-11-08 05:17:07', '2023-11-08 05:17:07', NULL),
('9a8fb862-b5ce-4ee6-88d8-85e966953505', 'uploads/elSKRrABDRlgOrh0qWyciOxvQKdleWBaMdgsTVTA.jpg', 0, '2023-11-08 05:17:24', '2023-11-08 05:17:24', NULL),
('9a8fba86-3ff8-48bf-938b-9788f2b2e6e3', 'uploads/cErQT59PueJqRRK58Z1Xi5QvUWIKAfG0REmLY7Ki.jpg', 0, '2023-11-08 05:23:23', '2023-11-08 05:23:23', NULL),
('9a8fba9a-9483-4a51-9e7d-cfbc3ec8f47b', 'uploads/5x6WCPgpXK6aYvLXQKTqyYUYapH2T3wmTxiRS2lt.jpg', 0, '2023-11-08 05:23:36', '2023-11-08 05:23:36', NULL),
('9a92ddc5-d006-453a-9509-2bc824e6ee4a', 'uploads/SzFDO9atFnaKZYUoOnDGKgNwuWLB6oYWJUm7mAmN.jpg', 0, '2023-11-09 18:49:26', '2023-11-09 18:49:26', NULL),
('9a92ddd5-3298-48a1-aaba-98edfce6f322', 'uploads/smcqcuXVoZhIlnyrDotXv1quTFGtDu7zKZcmpSmA.jpg', 0, '2023-11-09 18:49:36', '2023-11-09 18:49:36', NULL),
('9a92ecfc-bd5c-4eec-80e0-3c6c237a39be', 'uploads/Bft2p1UGfkZFklEPxQJZ1NuhNR9GlmwIgs6oN9ut.jpg', 0, '2023-11-09 19:31:58', '2023-11-09 19:31:58', NULL),
('9a92f30a-1bd2-4bd5-9a50-02659a3bc7aa', 'uploads/ii4XAlF4JAQDXpVIEJX1NK9MdFDs55Vg6qmWCv9w.jpg', 0, '2023-11-09 19:48:54', '2023-11-09 19:48:54', NULL),
('9a92f32e-d235-465e-ac85-883b8faa4ce5', 'uploads/kssIRH22zdTYXTFUzE2MlDPFLQCCyZridEtshsqx.jpg', 1, '2023-11-09 19:49:18', '2023-11-09 20:41:05', '2023-11-09 20:41:05'),
('9a92f342-e91b-4cd9-aebc-45e4ae785b9f', 'uploads/sK0xqrn7MstJP7RKpCqVTUReoF7fbqUmqQ8gqXnv.jpg', 0, '2023-11-09 19:49:31', '2023-11-09 20:11:57', '2023-11-09 20:11:57'),
('9a92f36e-e618-45e5-8105-98115f903b9f', 'uploads/yK6XgYherRRrsJr0TRJpH79qFG6v3FLnN9g7Ks2w.jpg', 0, '2023-11-09 19:50:00', '2023-11-09 20:11:37', '2023-11-09 20:11:37'),
('9a92f9be-e648-40fc-9a11-8f6d14be8b4c', 'uploads/aqsuw5Z6mzVfIwZi0O9vXutdnLDstDtvH3zEcSn6.jpg', 2, '2023-11-09 20:07:39', '2023-11-09 20:40:55', '2023-11-09 20:40:55'),
('9a92fdb3-8561-4a27-aecb-e88cd1f946f3', 'uploads/u9bY7CQxaD60sl3C91ek1uVtzt8FbhF7CyvlcCGL.jpg', 0, '2023-11-09 20:18:43', '2023-11-09 20:40:59', '2023-11-09 20:40:59'),
('9a93033a-b1a3-4ede-8c83-2ae97e8d09e5', 'uploads/7vLmyLQ4vV72BNmZNHivJv7DiWptNpgkRqIDzilr.jpg', 0, '2023-11-09 20:34:10', '2023-11-09 20:40:36', '2023-11-09 20:40:36'),
('9a93eb01-3ef5-4831-9304-924fc15b2b4f', 'uploads/ZuyUVWmRZ18NFiaNHddVqXEkqvoVVZxxbXhZjVX9.jpg', 1, '2023-11-10 07:22:15', '2023-11-10 07:22:15', NULL),
('9a93eb31-3084-47cc-b011-91d63e864e29', 'uploads/eUDuyjqBEGF3oRQjiZZoUg48jr6A2DxSe4SQILSi.jpg', 2, '2023-11-10 07:22:47', '2023-11-10 07:22:47', NULL),
('9a93eb97-6b60-416a-a3b2-0a0fe95d5978', 'uploads/zwkMk6JApcUa6uaxg0OWeKNjeigC66ZHkmdL4o7T.jpg', 3, '2023-11-10 07:23:54', '2023-11-10 07:23:54', NULL),
('9aa9b53d-ee02-469f-9191-57ac2118f59f', 'uploads/Ua3JjgCnPZFQA9qQbtBZlEk8ZjyUICO4FQSUAaVv.jpg', 0, '2023-11-21 03:20:08', '2023-11-21 03:20:08', NULL),
('9aa9b57d-e709-4c75-8d04-6228abc70056', 'uploads/kQR6N95CBBYzr6WvC0uMlXP7SrmdXVpMhV5pIURk.jpg', 0, '2023-11-21 03:20:50', '2023-11-21 03:20:50', NULL),
('9aa9b594-7f51-409c-a688-b0718a41ea76', 'uploads/ByNalYVLnqDm6UUwkWbhZJVGc0pt8N4FhcPdcqW3.jpg', 0, '2023-11-21 03:21:05', '2023-11-21 03:21:05', NULL),
('9aa9f314-49d2-4e8d-aed4-06c98c680773', 'uploads/fZaEIFkODzo2QoxABmGB99F6Bcl8UXoSQoMyhgQA.jpg', 0, '2023-11-21 06:13:03', '2023-11-21 06:13:03', NULL),
('9aa9f321-6c4b-4f1e-8137-70dd4f9ed1a3', 'uploads/jlxHPOZGG4ZlVACg8dQSxmpSKWj9x3BlTWVtJGbe.jpg', 0, '2023-11-21 06:13:12', '2023-11-21 06:13:12', NULL),
('9aa9f337-7d56-4c6a-8fa6-19265ef8f6c0', 'uploads/SbZtT3ioOjmyifcyHySQhXLcnd8ZH7l5vIzvJQV8.jpg', 0, '2023-11-21 06:13:26', '2023-11-21 06:13:26', NULL),
('9c7c7369-738a-4a0c-a452-06dda8ed1393', 'uploads/62p8IGHcEGQKExSkDbUGH92vnQI0evww8NGEOlxi.jpg', 0, '2024-07-10 03:47:42', '2024-07-10 03:47:42', NULL),
('9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', 'uploads/n9BSb4ErTgk8ly8NrvTxJCUZ6I6PI7qCSaXZCmS0.jpg', 0, '2024-07-10 03:47:49', '2024-07-10 03:47:49', NULL),
('9c7c779d-5969-41bc-9017-2b7d35fc6249', 'uploads/dDRlITaUfyp1TDSV1MKxv8HkgpmNvBwFf234BnhQ.jpg', 0, '2024-07-10 03:59:26', '2024-07-10 03:59:26', NULL),
('9c7c77d7-ddc6-48c5-82af-079b92b3c5e7', 'uploads/oOMEDSBMvRx2X0Cww1rr9BBnI49bMNBJDQ9ehSRQ.jpg', 0, '2024-07-10 04:00:05', '2024-07-10 04:00:05', NULL),
('9d6e32c2-a799-4e2e-923a-8b249b51fa62', 'uploads/EY9eXbFOjcCeRYmVwF7nZZN4Nghd61D114zkgloB.jpg', 0, '2024-11-07 07:57:16', '2024-11-07 07:57:16', NULL),
('9d6e32ce-3c65-4b0a-b700-f029a3cf6c54', 'uploads/aOhUQpx41RK9MDzamdTm8bnFJwEGjJTuWiJRDYMK.jpg', 0, '2024-11-07 07:57:23', '2024-11-07 07:57:23', NULL),
('9d6e32d7-b699-4169-bdc1-dcf866e8b7b7', 'uploads/a1zMEXFQEgOCD0cwoUmTZxxAyXa4jzQFqa1co4Hg.jpg', 0, '2024-11-07 07:57:29', '2024-11-07 07:57:29', NULL),
('9d6e336d-8e15-4bfe-9f03-a91550df0c2c', 'uploads/a49KOYAggrZEJ8iHZLqWrEVyfy1hYRP3vzGczqOl.jpg', 0, '2024-11-07 07:59:07', '2024-11-07 07:59:07', NULL),
('9d6e3cbe-4af8-4048-9819-357441ba56da', 'uploads/vD7Z64C7g78gdCObNUsbOMbeqfIQrrMkpUZsjwAN.jpg', 0, '2024-11-07 08:25:10', '2024-11-07 08:25:10', NULL),
('9d6e3cc5-cb2c-4717-ae90-efa06aa98b8c', 'uploads/2fRA32H4uVHhD5qRu7qRnlKd9fM8FjemTZHTSr65.jpg', 0, '2024-11-07 08:25:15', '2024-11-07 08:25:15', NULL),
('9d6e3ccd-bb24-4bb8-b3cf-26f74599abd9', 'uploads/FyampWKIggnPx9OnKcmWv3ISVovV0dLKAaLrNL9Z.jpg', 0, '2024-11-07 08:25:20', '2024-11-07 08:25:20', NULL),
('9d6e3cd5-f64e-4154-8f5c-8a49d5227e89', 'uploads/HwMoSlvhh4MvKUJqIBvdcZQjX8TtklgXyZPDEYhR.jpg', 0, '2024-11-07 08:25:26', '2024-11-07 08:25:26', NULL),
('9d6e3ce0-b7e4-4ffb-a69c-5ca1841d5d5a', 'uploads/q2S8ixXk6mSPIQ93l1V1src7iVwJuJXUxh1rrc4p.jpg', 0, '2024-11-07 08:25:33', '2024-11-07 08:25:33', NULL),
('9d6e3ce9-2258-451c-8d45-2aac7a36b01d', 'uploads/grgaU7Q6wlq56rTUFvw2fmfuuKVfhbKoOJf8M0p2.jpg', 0, '2024-11-07 08:25:38', '2024-11-07 08:25:38', NULL),
('9d6e3e9c-938f-454c-8ec8-29b386c3e6a2', 'uploads/FI1WbOXHMjW6TiDqW6JU6YahJUrAiq9meKeWl1Ep.jpg', 0, '2024-11-07 08:30:24', '2024-11-07 08:30:24', NULL),
('9d6e3ea3-a3f5-494e-b017-0ac6d5986096', 'uploads/8dne2lVkAXqv5kkZlMefxPZcHgoA8mpxjbcFsIlo.jpg', 0, '2024-11-07 08:30:28', '2024-11-07 08:30:28', NULL),
('9d6e3eaf-cd2b-475f-97a9-fb663a254f17', 'uploads/bwnZsum1Xem1Qa15Ma2sPbQQT7uEyvGHSHfskWJC.jpg', 0, '2024-11-07 08:30:36', '2024-11-07 08:30:36', NULL),
('9d6e3eb7-2f93-45cf-93c3-40fa1259130f', 'uploads/HrhdlM4CYx3zfZD9wQjqXVYnKm6OmXt1D8C4l6P5.jpg', 0, '2024-11-07 08:30:41', '2024-11-07 08:30:41', NULL),
('9d6e3ebe-0d71-4ef3-8b4e-7d9e1909b2e2', 'uploads/kBo4HhlOA8UahZKX7HE2WpK0jCq7DsccTnTQkfpx.jpg', 0, '2024-11-07 08:30:46', '2024-11-07 08:30:46', NULL),
('9d6e3ec6-6f0a-49c5-9214-d63504647455', 'uploads/VKPZMNNxrQjmoGRwOyETt4PRePLDlDDSeqMZmO1m.jpg', 0, '2024-11-07 08:30:51', '2024-11-07 08:30:51', NULL),
('9d6e3ecf-4ee5-4a1b-b91a-14c5efbdca9b', 'uploads/0gZzd0E46heJ9lQbO5QIOjCYvrc9NQoBO0RZKCaN.jpg', 0, '2024-11-07 08:30:57', '2024-11-07 08:30:57', NULL),
('9d6e3eda-96d0-4056-aaf8-b8ea3a8e8e8f', 'uploads/W65PiC9sN8YsmjVWaMySEoWQorZKilDudgT2Xzcd.jpg', 0, '2024-11-07 08:31:04', '2024-11-07 08:31:04', NULL),
('9d6e40a8-ea7a-47ac-b4b0-c6460e5970d6', 'uploads/GIhAN80mejgIYt7IPmv3oYNEIp9u625Qd393ezkH.jpg', 0, '2024-11-07 08:36:07', '2024-11-07 08:36:07', NULL),
('9d6e40b3-7450-4de4-b91e-35c22447112c', 'uploads/ENa6856scXW3ghi8AHBJq17SxRNjUK8jV1iB33wR.jpg', 0, '2024-11-07 08:36:14', '2024-11-07 08:36:14', NULL),
('9d6e40bc-a571-495d-a7b7-0b0fa405f2d2', 'uploads/RUGuaezMl3DOLK4Ib50gq118067DqnyN5ycR4FuF.jpg', 0, '2024-11-07 08:36:20', '2024-11-07 08:36:20', NULL),
('9d6e40c3-9b07-4b89-8282-14b84252aca3', 'uploads/6ZdZ0zhOa0JDSsVXuq0TBFCdX2hKWcNauirOKyTv.jpg', 0, '2024-11-07 08:36:25', '2024-11-07 08:36:25', NULL),
('9d6e40c9-c8c6-4e8c-844c-a8593bd45869', 'uploads/8gAok8eGoiT4kRvQNOjobAOBkpoVew4iGKL5gOwN.jpg', 0, '2024-11-07 08:36:29', '2024-11-07 08:36:29', NULL),
('9d6e40d1-6671-4ef1-b874-d66ff98d2b0d', 'uploads/o0SST1SFcBUC8nNim6d93H99P2w4MCmFmAFNVm5G.jpg', 0, '2024-11-07 08:36:34', '2024-11-07 08:36:34', NULL),
('9d6fdfd1-61e1-47d6-8549-55d38d4f9135', 'uploads/p9vn067VGq2k8EGractIhJr5cYvv2xoGMZU3HcGD.jpg', 0, '2024-11-08 03:56:59', '2024-11-08 03:56:59', NULL),
('9d6fdfd9-aee8-4b0f-b7b9-bd5876e37a95', 'uploads/Jrw6ezAPd3yttkA0dT1vkeYP8yBAUSWn50HkpG81.jpg', 0, '2024-11-08 03:57:05', '2024-11-08 03:57:05', NULL),
('9d6fdfe8-5b85-4f2a-97e3-bf231cfdb133', 'uploads/rra3h0IDdHMjA5RrFVjFcRK4XRDe0GdAlhnpfGtZ.jpg', 0, '2024-11-08 03:57:14', '2024-11-08 03:57:14', NULL),
('9d6fdff4-052b-4ef9-b21a-aa6417fa0efd', 'uploads/3s2ssGU06wsr5ggg9JpXIWtikhwsqNlG6qgF0kjn.jpg', 0, '2024-11-08 03:57:22', '2024-11-08 03:57:22', NULL),
('9d6fe318-c925-4936-915a-6d2df5a18ccd', 'uploads/rVEyCKX0T3imNT4NPWnCL3vXA9up1V7PsmkJrsF6.jpg', 0, '2024-11-08 04:06:11', '2024-11-08 04:06:11', NULL),
('9d6fe31b-b72a-441c-aa99-b06cf067100b', 'uploads/zOSrTGTJwF5bVXELrWmBf9D331QGbJvr57zDG49C.jpg', 0, '2024-11-08 04:06:11', '2024-11-08 04:06:11', NULL),
('9d6fe322-b98d-45bf-8a21-f6ee220b51f1', 'uploads/12tyh180fphD2zuy96KuoWOmkRO6Egq0roPzgcRY.jpg', 0, '2024-11-08 04:06:16', '2024-11-08 04:06:16', NULL),
('9d6fe329-1be9-4ca7-99c3-178d2cae929b', 'uploads/2vs0J65BbvzBlMqwstBEFtTePm52rPze7kTTHyqa.jpg', 0, '2024-11-08 04:06:20', '2024-11-08 04:06:20', NULL),
('9d6fe331-30cb-4031-b9f6-2faac0b75a9f', 'uploads/Y50OkYvGQCUqLXs8AWWRFWpgBScL4qrLX1k23RUz.jpg', 0, '2024-11-08 04:06:25', '2024-11-08 04:06:25', NULL),
('9d6fe33b-5f5e-4cf5-8c96-9e56a602b753', 'uploads/pJCn24cCSaUU34lHzCygwDyfKaducJ3TkO7cyg0F.jpg', 0, '2024-11-08 04:06:32', '2024-11-08 04:06:32', NULL),
('9d6fe34d-b417-4352-8228-e16f849d29ba', 'uploads/ptKm0hgEzxBCbL8KaWuzc6tntXIyTgmKfZMq50JQ.jpg', 0, '2024-11-08 04:06:44', '2024-11-08 04:06:44', NULL),
('9d6fe76c-ad0f-41e3-9c53-3e66d9f72653', 'uploads/HWkp62bivaQdOzYKV4fdU8SI7gjxvnTW1O654xEb.jpg', 0, '2024-11-08 04:18:15', '2024-11-08 04:18:15', NULL),
('9d6fe774-fa2c-42ba-af85-000d74981994', 'uploads/XBQK353JB9NSnuldsr8GOGwtYfUAlI9A52LZG9v1.jpg', 0, '2024-11-08 04:18:21', '2024-11-08 04:18:21', NULL),
('9d6fe77c-51ab-4251-adb7-80a478475907', 'uploads/vpcGuExUqmXmeKj9eJc2inrX3AY9g1BjMz9ZfoD6.jpg', 0, '2024-11-08 04:18:26', '2024-11-08 04:18:26', NULL),
('9d6fe782-fd30-4fb9-ae3f-9745a16de8c2', 'uploads/wLKjzdKAqQGXP9d1RXg4KwvgLoyxql519MgNfe6s.jpg', 0, '2024-11-08 04:18:30', '2024-11-08 04:18:30', NULL),
('9d6fe78a-bc31-4019-b311-45930f4dc310', 'uploads/YWCoWEiCjBN0aUsUjNnS5sWYjYWRIzJwlUcrjJci.jpg', 0, '2024-11-08 04:18:35', '2024-11-08 04:18:35', NULL),
('9d6fe795-73b7-4ba5-89d9-69d2f735bff0', 'uploads/ysal1sqd3S1tZxGH5GaD9k8la0gNJHnJ43XCNAJn.jpg', 0, '2024-11-08 04:18:42', '2024-11-08 04:18:42', NULL),
('9d6fe8d5-8b4f-40e2-a96d-c8c409c60855', 'uploads/VOPlHOONZDqYME00N9CeDJiDNU3ltWQIhC7wC4Pr.webp', 0, '2024-11-08 04:22:12', '2024-11-08 04:22:12', NULL),
('9d73c32d-832d-4474-807e-8c4d5e02b901', 'uploads/0L8q3WI2j8XKKHTJGmiJ4JaC2aU0Xn3NsJ4RIvYq.jpg', 0, '2024-11-10 02:20:14', '2024-11-10 02:20:14', NULL),
('9d73ccd4-6254-4ce7-ae3b-d50f04afd5c6', 'uploads/sxlKzQO4PP7qwOS84Q0NEJU7jQ6uyZmCSGDo7KwV.png', 0, '2024-11-10 02:47:12', '2024-11-10 02:47:12', NULL),
('9d73d6c4-0cfb-4c85-8ece-f1ff63713407', 'uploads/gu8PVyXGKXt0hTVehQIE0bzvHeadFyYqPTe4ZaLU.png', 0, '2024-11-10 03:14:59', '2024-11-10 03:14:59', NULL),
('9d7406c4-56a6-4c78-ad36-51c83525db9e', 'uploads/pff90RkD1vNqzZkBZk4zXpHbpeK4qZXQCD0tZeK7.png', 0, '2024-11-10 05:29:13', '2024-11-10 05:29:13', NULL),
('9d740855-11c2-4ab4-8354-9587b0de3132', 'uploads/ocuL3jmVv5gFNQjWNwX5vbOEjd6lsLYtcnAQoN63.png', 0, '2024-11-10 05:33:35', '2024-11-10 05:33:35', NULL),
('9d7421df-7711-45a2-a448-f6f2657c1f20', 'uploads/yqW9phjzMIKJUmeDjV0mpKeMSFbSUozSJxungPEC.png', 0, '2024-11-10 06:45:00', '2024-11-10 06:45:00', NULL),
('9d742486-8396-4f01-8ce0-b2b902510f65', 'uploads/ZPP3enq2MxQuBmymo9FGEeuM67cb1FJWSX97Qibi.png', 0, '2024-11-10 06:52:25', '2024-11-10 06:52:25', NULL),
('9d742699-6cb3-40a1-b534-56b57cfcb516', 'uploads/Ys26okK8S6n5U4rC0Bwrmc4YvxwuOXeW1sLaTUbB.png', 0, '2024-11-10 06:58:13', '2024-11-10 06:58:13', NULL),
('9d743053-a872-46c5-9d36-ef2f464e42fa', 'uploads/C5yim8l09QTAZg0iXxN4f2fxC9YIebcUV1VNoUtK.png', 0, '2024-11-10 07:25:25', '2024-11-10 07:25:25', NULL),
('9d744b5a-7600-4a00-a29d-920dee3460c1', 'uploads/hn3WlT4XXcyKFu1abN81MPmKRTAIi2WsEGHC8PnT.png', 0, '2024-11-10 08:40:59', '2024-11-10 08:40:59', NULL),
('9de78681-9ac2-421c-842b-e9696d02a54b', 'uploads/VyxHLDM6cNK6VG7M6t2UiTTHDmpxuiPPJfXlTRAG.png', 0, '2025-01-06 15:26:37', '2025-01-06 15:26:37', NULL),
('9de786b3-884e-4858-848a-64f122e008c8', 'uploads/49g65XldeKFM4T2nZJA5pLOHhpDxgFwUJZu639nm.png', 0, '2025-01-06 15:27:09', '2025-01-06 15:27:09', NULL),
('9de786d9-54e5-4e4c-885c-eec3c97611d2', 'uploads/5l9Gl6KmRUsYtTzsjtvu5Y08r7DlxJIyWAYHKvq5.png', 0, '2025-01-06 15:27:33', '2025-01-06 15:27:33', NULL),
('9e17f7a1-5523-4cd3-8187-dd830f2a05fb', 'uploads/VOUh4DwIaWxrMSnNDC45JTKKwhDRehI4Mkl9dKwF.png', 0, '2025-01-30 17:22:39', '2025-01-30 17:22:39', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `membership`
--

CREATE TABLE `membership` (
  `id_membership` int(11) NOT NULL,
  `name_membership` varchar(255) NOT NULL,
  `discount_membership` int(11) NOT NULL,
  `deleted_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `membership`
--

INSERT INTO `membership` (`id_membership`, `name_membership`, `discount_membership`, `deleted_at`) VALUES
(1, 'Newbie', 0, NULL),
(2, 'Bronze', 5, NULL),
(3, 'Silver', 10, NULL),
(4, 'Gold', 15, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_02_05_130618_create_settings_table', 1),
(6, '2023_02_05_130631_create_customers_table', 1),
(7, '2023_02_05_130637_create_posts_table', 1),
(8, '2023_02_05_130642_create_pages_table', 1),
(9, '2023_02_05_130659_create_files_table', 1),
(10, '2023_02_05_130724_create_tour_packages_table', 1),
(11, '2023_02_05_130737_create_tour_package_prices_table', 1),
(12, '2023_02_05_130743_create_car_rentals_table', 1),
(15, '2023_02_05_130820_create_model_images_table', 1),
(16, '2023_02_05_131422_create_tags_table', 1),
(17, '2023_02_05_131427_create_post_tags_table', 1),
(18, '2023_02_05_153320_create_permissions_table', 1),
(19, '2023_02_05_153325_create_roles_table', 1),
(20, '2023_02_05_153330_create_role_permissions_table', 1),
(22, '2023_02_21_223534_create_orders_table', 1),
(23, '2023_02_21_223539_create_order_items_table', 1),
(24, '2023_02_21_223816_create_faqs_table', 1),
(29, '2023_03_05_153056_create_fastboat_track_order_capacities_table', 1),
(30, '2023_03_05_153640_create_fastboat_track_agents_table', 1),
(31, '2023_03_11_013744_create_order_item_passengers_table', 1),
(32, '2023_03_11_024453_create_promos_table', 1),
(33, '2023_03_11_025208_create_order_promos_table', 1),
(34, '2023_03_12_203209_update_customersagent_to_customers_table', 1),
(35, '2023_03_15_203459_update_promo_to_promos_table', 1),
(36, '2023_03_15_203538_create_free_tiket_promos_table', 1),
(37, '2023_03_16_211759_create_fastboat_track_group_agents_table', 1),
(38, '2023_03_16_221431_update_add_groupid_fastboat_track_agents', 1),
(39, '2023_03_21_205454_create_fastboat_pickups_table', 1),
(40, '2023_03_22_092824_update_source_ekajaya', 1),
(41, '2023_03_23_144225_update_add_isapply_promos', 1),
(42, '2023_04_26_204125_add_fastboat_tracks_attibute_json', 1),
(43, '2023_05_10_113326_alter_fastboat_track_agents', 1),
(44, '2023_05_13_112644_add_column_info_in_order_items', 1),
(45, '2023_05_21_221233_update_permission_to_ekajaya_track_custom_price', 1),
(46, '2023_05_28_044112_update_colum_orders_payment_token_to_text', 1),
(47, '2023_05_29_010127_create_deposit_histories_table', 1),
(48, '2023_06_11_224803_update_setting_value_ekaja_integration', 1),
(49, '2023_07_10_225630_update_unavailable_date', 1),
(50, '2018_08_08_100000_create_telescope_entries_table', 2),
(51, '2024_06_27_104940_create_tour_bookings_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_images`
--

CREATE TABLE `model_images` (
  `id` char(36) NOT NULL,
  `related_model` varchar(255) DEFAULT NULL,
  `related_id` char(36) DEFAULT NULL,
  `file_id` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_images`
--

INSERT INTO `model_images` (`id`, `related_model`, `related_id`, `file_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
('9a1eee0b-6449-4471-897b-723c09ac5f30', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-13 03:38:54', '2023-09-23 16:08:53', '2023-09-23 16:08:53'),
('9a1eee0b-6560-4cce-95c6-3d30e94e7bc6', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-13 03:38:54', '2023-09-23 16:08:53', '2023-09-23 16:08:53'),
('9a1eee0b-666b-4f4f-a4b5-b5f88beaae5b', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-13 03:38:54', '2023-09-23 16:08:53', '2023-09-23 16:08:53'),
('9a1eee0b-6768-4063-8ff5-62bb55398f54', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-13 03:38:54', '2023-09-23 16:08:53', '2023-09-23 16:08:53'),
('9a1eee0b-6e7c-4478-b11b-ade6efa42821', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-13 03:38:54', '2023-09-23 14:33:17', '2023-09-23 14:33:17'),
('9a1eee0b-6f9a-4d07-9249-8f2e60589bb2', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-13 03:38:54', '2023-09-23 14:33:17', '2023-09-23 14:33:17'),
('9a1eee0b-709d-46a3-a072-24319922fdec', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-13 03:38:54', '2023-09-23 14:33:17', '2023-09-23 14:33:17'),
('9a1eee0b-71b8-438c-8479-bf82a9592fac', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-13 03:38:54', '2023-09-23 14:33:17', '2023-09-23 14:33:17'),
('9a1eee0b-797d-47db-9076-d4892f189f28', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-13 03:38:54', '2023-09-23 15:00:31', '2023-09-23 15:00:31'),
('9a1eee0b-7a88-4dc2-8e96-19e55386770b', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-13 03:38:54', '2023-09-23 15:00:31', '2023-09-23 15:00:31'),
('9a1eee0b-7bd0-4e73-abfa-cc27c52970bb', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-13 03:38:54', '2023-09-23 15:00:31', '2023-09-23 15:00:31'),
('9a1eee0b-7d01-4a7b-a363-6cdbb008f37f', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-13 03:38:54', '2023-09-23 15:00:31', '2023-09-23 15:00:31'),
('9a1eee0b-84ad-4a12-8d15-1874094dbeef', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-13 03:38:54', '2023-09-23 16:09:57', '2023-09-23 16:09:57'),
('9a1eee0b-85af-4c45-96a3-3bf354468e00', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-13 03:38:54', '2023-09-23 16:09:57', '2023-09-23 16:09:57'),
('9a1eee0b-86b8-4128-87a6-1e52f83b9c31', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-13 03:38:54', '2023-09-23 16:09:57', '2023-09-23 16:09:57'),
('9a1eee0b-87ad-40ba-9c3b-c546952c7a4c', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-13 03:38:54', '2023-09-23 16:09:57', '2023-09-23 16:09:57'),
('9a33f5e9-48c8-4d4e-b7ab-febed300fee9', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 14:33:17', '2023-09-23 14:34:28', '2023-09-23 14:34:28'),
('9a33f5e9-4b74-4a60-9f5a-47ec6a784b89', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 14:33:17', '2023-09-23 14:34:28', '2023-09-23 14:34:28'),
('9a33f5e9-4d26-4fe7-bb80-9b2a6025efd7', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 14:33:17', '2023-09-23 14:34:28', '2023-09-23 14:34:28'),
('9a33f5e9-4ed8-4b41-9031-49ff640ec24f', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 14:33:17', '2023-09-23 14:34:28', '2023-09-23 14:34:28'),
('9a33f656-2f6b-4f6f-908f-6ea776524cdf', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 14:34:28', '2023-09-23 14:50:02', '2023-09-23 14:50:02'),
('9a33f656-321e-4c2a-9620-a3a3f8280fcb', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 14:34:28', '2023-09-23 14:50:02', '2023-09-23 14:50:02'),
('9a33f656-33c4-438d-9217-7789546b72d9', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 14:34:28', '2023-09-23 14:50:02', '2023-09-23 14:50:02'),
('9a33f656-3517-4668-92a2-e607a05171f4', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 14:34:28', '2023-09-23 14:50:02', '2023-09-23 14:50:02'),
('9a33fbe9-737c-49a0-8fdc-dcb7ace34258', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 14:50:04', '2023-09-23 14:53:32', '2023-09-23 14:53:32'),
('9a33fbea-0ffb-42e7-8cbe-76ed486b1dbf', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 14:50:04', '2023-09-23 14:53:32', '2023-09-23 14:53:32'),
('9a33fbea-1155-46e2-8fba-fb5e92775000', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 14:50:04', '2023-09-23 14:53:32', '2023-09-23 14:53:32'),
('9a33fbea-124f-422e-99b7-20189c2f2553', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 14:50:04', '2023-09-23 14:53:32', '2023-09-23 14:53:32'),
('9a33fd27-dee3-4d6f-b2a7-d1511b498c0b', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 14:53:32', '2023-09-23 14:53:45', '2023-09-23 14:53:45'),
('9a33fd27-e2e5-4e89-a20d-161fceeee810', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 14:53:32', '2023-09-23 14:53:45', '2023-09-23 14:53:45'),
('9a33fd27-e415-4cf9-8781-2567ecb79cd6', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 14:53:32', '2023-09-23 14:53:45', '2023-09-23 14:53:45'),
('9a33fd27-e4ed-492e-8fba-4e7d5b871fd3', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 14:53:32', '2023-09-23 14:53:45', '2023-09-23 14:53:45'),
('9a33fd3b-385e-4828-928d-2668a406e8df', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 14:53:45', '2023-09-23 14:58:44', '2023-09-23 14:58:44'),
('9a33fd3b-3b01-4455-aae8-63f3676c08a9', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 14:53:45', '2023-09-23 14:58:44', '2023-09-23 14:58:44'),
('9a33fd3b-3cb7-47d2-ace2-98b63c552cb8', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 14:53:45', '2023-09-23 14:58:44', '2023-09-23 14:58:44'),
('9a33fd3b-3e57-495b-9200-c35f509a2d19', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 14:53:45', '2023-09-23 14:58:44', '2023-09-23 14:58:44'),
('9a33ff03-3c9b-458d-a135-1a32eca949d3', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 14:58:44', '2023-09-23 15:00:11', '2023-09-23 15:00:11'),
('9a33ff03-3f16-48df-982b-809da2fba64e', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 14:58:44', '2023-09-23 15:00:11', '2023-09-23 15:00:11'),
('9a33ff03-406f-4387-b5e9-2e6c2f1463d1', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 14:58:44', '2023-09-23 15:00:11', '2023-09-23 15:00:11'),
('9a33ff03-41ab-4685-8e93-499220e54597', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 14:58:44', '2023-09-23 15:00:11', '2023-09-23 15:00:11'),
('9a33ff88-8e5c-4048-8135-fe1dcf03d10d', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 15:00:11', '2023-09-23 16:09:20', '2023-09-23 16:09:20'),
('9a33ff88-91b6-458c-8bc5-288a68eb42f7', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 15:00:11', '2023-09-23 16:09:20', '2023-09-23 16:09:20'),
('9a33ff88-932e-4343-972a-269326a1fc6c', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 15:00:11', '2023-09-23 16:09:20', '2023-09-23 16:09:20'),
('9a33ff88-9460-464e-ab6d-589454f5309b', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 15:00:11', '2023-09-23 16:09:20', '2023-09-23 16:09:20'),
('9a33ffa7-7fc2-4442-ae20-dc016285fde9', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 15:00:31', '2023-09-23 15:04:24', '2023-09-23 15:04:24'),
('9a33ffa7-8302-4ca1-840d-b3063028b9e5', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 15:00:31', '2023-09-23 15:04:24', '2023-09-23 15:04:24'),
('9a33ffa7-84d3-447a-bbf6-159129c8b922', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 15:00:31', '2023-09-23 15:04:24', '2023-09-23 15:04:24'),
('9a33ffa7-85c5-46f5-b7aa-364c3c49e66f', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 15:00:31', '2023-09-23 15:04:24', '2023-09-23 15:04:24'),
('9a34010a-6431-4d8b-8a99-b28fcfb02e31', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 15:04:24', '2023-09-23 16:09:35', '2023-09-23 16:09:35'),
('9a34010a-682e-4131-b748-1b4287e20fda', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 15:04:24', '2023-09-23 16:09:35', '2023-09-23 16:09:35'),
('9a34010a-692b-4210-aa3a-d0880cb5babe', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 15:04:24', '2023-09-23 16:09:35', '2023-09-23 16:09:35'),
('9a34010a-6aaa-41a1-87a6-7e1a4893f426', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 15:04:24', '2023-09-23 16:09:35', '2023-09-23 16:09:35'),
('9a34181a-8cb6-40cb-9760-380e92a1d99b', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 16:08:53', '2023-10-25 15:49:44', '2023-10-25 15:49:44'),
('9a34181a-91ae-4f02-9561-2e3ff773a75f', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 16:08:53', '2023-10-25 15:49:44', '2023-10-25 15:49:44'),
('9a34181a-92d9-4df9-a21b-0b513c7410b6', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 16:08:53', '2023-10-25 15:49:44', '2023-10-25 15:49:44'),
('9a34181a-941b-4835-8db0-af35ddd652ad', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 16:08:53', '2023-10-25 15:49:44', '2023-10-25 15:49:44'),
('9a341843-1c75-4693-9eb5-bdf64b655c6f', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 16:09:20', '2023-09-25 03:03:52', '2023-09-25 03:03:52'),
('9a341843-1f84-4f87-91b0-499994f64992', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 16:09:20', '2023-09-25 03:03:52', '2023-09-25 03:03:52'),
('9a341843-217b-4efd-ae5b-0b2209a1c3f2', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 16:09:20', '2023-09-25 03:03:52', '2023-09-25 03:03:52'),
('9a341843-22cc-403f-8a54-19946a0e72bb', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 16:09:20', '2023-09-25 03:03:52', '2023-09-25 03:03:52'),
('9a34185a-a033-4c1d-92e2-43dbf9be1ccc', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 16:09:35', '2023-11-06 06:43:58', '2023-11-06 06:43:58'),
('9a34185a-a300-450c-add9-69cc345aa7cd', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 16:09:35', '2023-11-06 06:43:58', '2023-11-06 06:43:58'),
('9a34185a-a425-497a-8f1f-13200c4af0cb', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 16:09:35', '2023-11-06 06:43:58', '2023-11-06 06:43:58'),
('9a34185a-a557-4768-bebc-3e88ff180919', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 16:09:35', '2023-11-06 06:43:58', '2023-11-06 06:43:58'),
('9a34187c-4484-4105-96ad-0bf535218810', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-23 16:09:57', '2023-11-06 06:44:23', '2023-11-06 06:44:23'),
('9a34187c-48d8-4d31-b0b9-ef5160a7d001', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-23 16:09:57', '2023-11-06 06:44:23', '2023-11-06 06:44:23'),
('9a34187c-4a05-4fa2-9908-fe9bf5c3b09d', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-23 16:09:57', '2023-11-06 06:44:23', '2023-11-06 06:44:23'),
('9a34187c-4baf-4c85-b80c-d7c406c0fb49', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-23 16:09:57', '2023-11-06 06:44:23', '2023-11-06 06:44:23'),
('9a370554-36af-4eb9-a926-3a09f09e4559', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-09-25 03:03:52', '2023-11-06 06:43:15', '2023-11-06 06:43:15'),
('9a370554-3bf6-4acd-b8f2-7531577bd69d', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-09-25 03:03:52', '2023-11-06 06:43:15', '2023-11-06 06:43:15'),
('9a370554-3d39-4c41-a0e1-d521210a58e4', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-09-25 03:03:52', '2023-11-06 06:43:15', '2023-11-06 06:43:15'),
('9a370554-3ec5-4a15-99e8-257dde807b21', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-09-25 03:03:52', '2023-11-06 06:43:15', '2023-11-06 06:43:15'),
('9a7470be-c24a-4e0c-b0af-a859439d47f9', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-10-25 15:49:44', '2023-10-25 16:23:33', '2023-10-25 16:23:33'),
('9a7470be-c5e8-4475-9823-faf8e0146b3e', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-10-25 15:49:44', '2023-10-25 16:23:33', '2023-10-25 16:23:33'),
('9a7470be-c72d-4da3-be02-eee4e07a29bd', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-10-25 15:49:44', '2023-10-25 16:23:33', '2023-10-25 16:23:33'),
('9a7470be-c8a0-4934-ad53-87db67ff620e', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-10-25 15:49:44', '2023-10-25 16:23:33', '2023-10-25 16:23:33'),
('9a747cd7-3737-4701-850d-3c17b0fe5581', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-10-25 16:23:33', '2023-10-25 16:24:28', '2023-10-25 16:24:28'),
('9a747cd7-3af4-47cb-a2f5-6727d5bd5751', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-10-25 16:23:33', '2023-10-25 16:24:28', '2023-10-25 16:24:28'),
('9a747cd7-3bd3-4841-b522-662d3bc5e3ce', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-10-25 16:23:33', '2023-10-25 16:24:28', '2023-10-25 16:24:28'),
('9a747cd7-3cc6-4a1f-8e19-7a8fe128121a', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-10-25 16:23:33', '2023-10-25 16:24:28', '2023-10-25 16:24:28'),
('9a747d2b-640c-41e9-ad74-a46635adc5cc', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-10-25 16:24:28', '2023-11-06 06:33:04', '2023-11-06 06:33:04'),
('9a747d2b-6ae3-4bdf-82f0-d5ab817cfb18', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-10-25 16:24:28', '2023-11-06 06:33:04', '2023-11-06 06:33:04'),
('9a747d2b-6df8-4e4c-ae87-99f6a44881da', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-10-25 16:24:28', '2023-11-06 06:33:04', '2023-11-06 06:33:04'),
('9a747d2b-6eeb-4f27-bb38-ee6f20e86991', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-10-25 16:24:28', '2023-11-06 06:33:04', '2023-11-06 06:33:04'),
('9a8bcd79-c260-4a88-804e-871b262d47ab', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 06:33:04', '2023-11-06 06:45:13', '2023-11-06 06:45:13'),
('9a8bcd79-c6e4-46a1-a080-d82d3b33c446', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 06:33:04', '2023-11-06 06:45:13', '2023-11-06 06:45:13'),
('9a8bcd79-c7e2-492b-a934-7ee65acfb4a5', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 06:33:04', '2023-11-06 06:45:13', '2023-11-06 06:45:13'),
('9a8bcd79-c8db-4681-bc63-6c594d44cfb7', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 06:33:04', '2023-11-06 06:45:13', '2023-11-06 06:45:13'),
('9a8bd11e-c2ec-43a9-96b1-5bbe14b0b5f1', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 06:43:15', '2023-11-06 06:43:39', '2023-11-06 06:43:39'),
('9a8bd11e-c814-456d-9777-310d92538bf1', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 06:43:15', '2023-11-06 06:43:39', '2023-11-06 06:43:39'),
('9a8bd11e-c9b2-434f-9d58-1e322d6466fc', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 06:43:15', '2023-11-06 06:43:39', '2023-11-06 06:43:39'),
('9a8bd11e-cb29-4d35-a471-021312cb22d5', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 06:43:15', '2023-11-06 06:43:39', '2023-11-06 06:43:39'),
('9a8bd143-7db9-4dfa-abad-d32c16e340fa', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 06:43:39', '2023-11-06 07:24:10', '2023-11-06 07:24:10'),
('9a8bd143-80b0-4f6d-a584-bca07b382e87', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 06:43:39', '2023-11-06 07:24:10', '2023-11-06 07:24:10'),
('9a8bd143-8280-438f-9ec7-a24fb1f7811c', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 06:43:39', '2023-11-06 07:24:10', '2023-11-06 07:24:10'),
('9a8bd143-83f7-443d-8f53-d0cf360c786b', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 06:43:39', '2023-11-06 07:24:10', '2023-11-06 07:24:10'),
('9a8bd160-5ae5-40fa-8c74-d425fce3d228', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 06:43:58', '2023-11-06 07:24:41', '2023-11-06 07:24:41'),
('9a8bd160-5dba-4da8-8526-e5a91df919bf', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 06:43:58', '2023-11-06 07:24:41', '2023-11-06 07:24:41'),
('9a8bd160-5f3b-4456-a3ab-932babc55f5f', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 06:43:58', '2023-11-06 07:24:41', '2023-11-06 07:24:41'),
('9a8bd160-607a-4661-9d08-1da654ede096', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 06:43:58', '2023-11-06 07:24:41', '2023-11-06 07:24:41'),
('9a8bd186-4b51-4d88-95ff-dd8c8f4b84e8', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 06:44:23', '2023-11-06 07:24:54', '2023-11-06 07:24:54'),
('9a8bd186-4e49-433b-9956-01cf9f439db6', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 06:44:23', '2023-11-06 07:24:54', '2023-11-06 07:24:54'),
('9a8bd186-4fc9-4159-b418-83c8eab7bf22', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 06:44:23', '2023-11-06 07:24:54', '2023-11-06 07:24:54'),
('9a8bd186-5149-434d-9d4a-80c878a14338', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 06:44:23', '2023-11-06 07:24:54', '2023-11-06 07:24:54'),
('9a8bd1d2-1ade-4b1b-9c72-f06e701c0f4e', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 06:45:13', '2023-11-06 07:23:11', '2023-11-06 07:23:11'),
('9a8bd1d2-1d5f-4577-95e4-69f779b4d16f', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 06:45:13', '2023-11-06 07:23:11', '2023-11-06 07:23:11'),
('9a8bd1d2-27d6-4513-96ed-bd122ada2008', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 06:45:13', '2023-11-06 07:23:11', '2023-11-06 07:23:11'),
('9a8bd1d2-29ab-4174-b711-26eeafc731f5', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 06:45:13', '2023-11-06 07:23:11', '2023-11-06 07:23:11'),
('9a8bdf65-f182-4b76-b065-bf97b48da565', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 07:23:11', '2023-11-06 09:16:04', '2023-11-06 09:16:04'),
('9a8bdf65-f866-4073-b856-7d31a314d9d9', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 07:23:11', '2023-11-06 09:16:04', '2023-11-06 09:16:04'),
('9a8bdf65-f995-4100-a305-c91bcd84d34c', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 07:23:11', '2023-11-06 09:16:04', '2023-11-06 09:16:04'),
('9a8bdf65-faff-4ce3-a521-df09e0e0f5e0', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 07:23:11', '2023-11-06 09:16:04', '2023-11-06 09:16:04'),
('9a8bdfc1-08be-48b7-90bf-e0df6aaa1d53', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 07:24:11', '2023-11-08 04:06:52', '2023-11-08 04:06:52'),
('9a8bdfc1-0c51-4ffd-bc9f-1f9600019e42', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 07:24:11', '2023-11-08 04:06:52', '2023-11-08 04:06:52'),
('9a8bdfc1-0dae-418e-90cb-d83ebff22425', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 07:24:11', '2023-11-08 04:06:52', '2023-11-08 04:06:52'),
('9a8bdfc1-0ef1-4496-be87-13c1b11e411e', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 07:24:11', '2023-11-08 04:06:52', '2023-11-08 04:06:52'),
('9a8bdff0-2bd5-400c-800a-d4bbc6afe12f', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 07:24:41', '2023-11-06 09:04:21', '2023-11-06 09:04:21'),
('9a8bdff0-2f57-44d3-b274-88bb11edaa0c', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 07:24:41', '2023-11-06 09:04:21', '2023-11-06 09:04:21'),
('9a8bdff0-30a5-4b8e-8f0f-48b1d340aece', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 07:24:41', '2023-11-06 09:04:21', '2023-11-06 09:04:21'),
('9a8bdff0-31d4-4dd9-b195-bcf7ee350a91', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 07:24:41', '2023-11-06 09:04:21', '2023-11-06 09:04:21'),
('9a8be003-9040-4f16-9ae9-135af0a911f0', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 07:24:54', '2023-11-06 09:06:19', '2023-11-06 09:06:19'),
('9a8be003-92d9-4f70-b621-7fb27ea649b6', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 07:24:54', '2023-11-06 09:06:19', '2023-11-06 09:06:19'),
('9a8be003-9405-4945-8370-84cacf3aa16c', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 07:24:54', '2023-11-06 09:06:19', '2023-11-06 09:06:19'),
('9a8be003-958a-48fa-86a3-50a891350fc4', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 07:24:54', '2023-11-06 09:06:19', '2023-11-06 09:06:19'),
('9a8c0321-9c00-4acf-9b1a-9e2377661da2', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02ef-1d1e-494e-ab42-9d3d59617051', '2023-11-06 09:03:06', '2023-11-06 09:18:25', '2023-11-06 09:18:25'),
('9a8c0321-9f2d-46ac-8a7c-fedf661bf749', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02f5-5f4c-4214-beff-d62b935d19ee', '2023-11-06 09:03:06', '2023-11-06 09:18:25', '2023-11-06 09:18:25'),
('9a8c0321-a070-459c-957a-ff8cb5973e53', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02fa-7b15-4519-b604-a761505af65c', '2023-11-06 09:03:06', '2023-11-06 09:18:25', '2023-11-06 09:18:25'),
('9a8c0394-5c32-401f-abd9-3b46774179a4', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 09:04:21', '2023-11-08 04:12:28', '2023-11-08 04:12:28'),
('9a8c0394-6028-41f6-a6ed-883abbe4068c', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 09:04:21', '2023-11-08 04:12:28', '2023-11-08 04:12:28'),
('9a8c0394-6156-4422-8f5b-76a9819f98af', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 09:04:21', '2023-11-08 04:12:28', '2023-11-08 04:12:28'),
('9a8c0394-6286-4db0-9dcc-e4d67c691eb1', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 09:04:21', '2023-11-08 04:12:28', '2023-11-08 04:12:28'),
('9a8c0449-1a60-45cd-8967-855f7bb2c1ef', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 09:06:19', '2023-11-06 09:13:52', '2023-11-06 09:13:52'),
('9a8c0449-1dcd-406f-b9e8-58c40943f4b6', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 09:06:19', '2023-11-06 09:13:52', '2023-11-06 09:13:52'),
('9a8c0449-1ef6-4856-9c9f-073797927cf3', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 09:06:19', '2023-11-06 09:13:52', '2023-11-06 09:13:52'),
('9a8c0449-2070-41c7-8c97-56dc199e8bd7', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 09:06:20', '2023-11-06 09:13:52', '2023-11-06 09:13:52'),
('9a8c0687-861e-46d5-b39b-c3144689825c', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2023-11-06 09:12:36', '2023-11-06 09:13:14', '2023-11-06 09:13:14'),
('9a8c0687-871f-4044-8bda-2461b7640ac5', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2023-11-06 09:12:36', '2023-11-06 09:13:14', '2023-11-06 09:13:14'),
('9a8c06c1-f83e-4cfc-9b0a-9e90d9895d4d', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2023-11-06 09:13:14', '2023-11-08 04:11:45', '2023-11-08 04:11:45'),
('9a8c06c1-fb56-4c05-bfaa-710e8aeb363e', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2023-11-06 09:13:14', '2023-11-08 04:11:45', '2023-11-08 04:11:45'),
('9a8c06fb-4ef4-4a5e-95bb-6ac81b0befbc', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 09:13:52', '2023-11-08 04:12:54', '2023-11-08 04:12:54'),
('9a8c06fb-5195-4afd-aa37-39e8d256bf06', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 09:13:52', '2023-11-08 04:12:54', '2023-11-08 04:12:54'),
('9a8c06fb-5292-4898-9960-5958309e4da6', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 09:13:52', '2023-11-08 04:12:54', '2023-11-08 04:12:54'),
('9a8c06fb-5484-42f8-8201-b946655ece97', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 09:13:52', '2023-11-08 04:12:54', '2023-11-08 04:12:54'),
('9a8c07c5-bc5c-4133-bb2b-0c91fcb6f7e6', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 09:16:04', '2023-11-06 09:16:44', '2023-11-06 09:16:44'),
('9a8c07c5-bfeb-4e2d-b023-0ccaf41f19de', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 09:16:04', '2023-11-06 09:16:44', '2023-11-06 09:16:44'),
('9a8c07c5-c11e-4228-805f-b5146b059b12', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 09:16:04', '2023-11-06 09:16:44', '2023-11-06 09:16:44'),
('9a8c07c5-c21a-4940-98d2-d2528d294ce1', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 09:16:04', '2023-11-06 09:16:44', '2023-11-06 09:16:44'),
('9a8c0801-b353-4d61-be00-2c508902bf15', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-06 09:16:44', '2023-11-08 04:15:40', '2023-11-08 04:15:40'),
('9a8c0801-b7e1-40c5-9af3-8c0a8afda5d7', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-06 09:16:44', '2023-11-08 04:15:40', '2023-11-08 04:15:40'),
('9a8c0801-b914-470d-ba3d-81f433cae01e', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-06 09:16:44', '2023-11-08 04:15:40', '2023-11-08 04:15:40'),
('9a8c0801-ba56-461e-a69b-8bb2b3af011c', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-06 09:16:44', '2023-11-08 04:15:40', '2023-11-08 04:15:40'),
('9a8c089e-c28e-4106-96e9-2cf8493442e0', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02ef-1d1e-494e-ab42-9d3d59617051', '2023-11-06 09:18:27', '2023-11-08 04:15:04', '2023-11-08 04:15:04'),
('9a8c089f-95b6-4d4d-8537-1e5313002dd4', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02f5-5f4c-4214-beff-d62b935d19ee', '2023-11-06 09:18:27', '2023-11-08 04:15:04', '2023-11-08 04:15:04'),
('9a8c089f-995e-4799-bfa1-2cb232a47f43', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02fa-7b15-4519-b604-a761505af65c', '2023-11-06 09:18:27', '2023-11-08 04:15:04', '2023-11-08 04:15:04'),
('9a8f9f29-67cd-4440-a281-e778f9cc13f5', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-08 04:06:52', '2023-11-08 04:13:53', '2023-11-08 04:13:53'),
('9a8f9f29-6c68-4535-a648-3e7c4c9f7b87', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-08 04:06:52', '2023-11-08 04:13:53', '2023-11-08 04:13:53'),
('9a8f9f29-6dd0-4a4a-b379-56bfbb9b1dc6', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-08 04:06:52', '2023-11-08 04:13:53', '2023-11-08 04:13:53'),
('9a8f9f29-6f26-495f-bc2e-9d0ad6fca54f', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-08 04:06:52', '2023-11-08 04:13:53', '2023-11-08 04:13:53'),
('9a8fa0e7-cc5a-4b44-9b58-47f809d93206', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2023-11-08 04:11:45', '2023-11-08 05:49:51', '2023-11-08 05:49:51'),
('9a8fa0e7-d018-44bc-a6e2-5fe34675ad91', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2023-11-08 04:11:45', '2023-11-08 05:49:51', '2023-11-08 05:49:51'),
('9a8fa129-a783-4478-b784-a95cfc120cec', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-08 04:12:28', '2023-11-08 04:14:38', '2023-11-08 04:14:38'),
('9a8fa129-aa82-4aa2-8d2f-0930d9725501', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-08 04:12:28', '2023-11-08 04:14:38', '2023-11-08 04:14:38'),
('9a8fa129-abdd-43bb-8f3d-3d403834f50b', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-08 04:12:28', '2023-11-08 04:14:38', '2023-11-08 04:14:38'),
('9a8fa129-ad07-4a7e-9f5c-82db3954e775', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-08 04:12:28', '2023-11-08 04:14:38', '2023-11-08 04:14:38'),
('9a8fa151-e4ff-4f35-9ea4-9fc3e27efad0', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-08 04:12:55', '2023-11-08 04:14:14', '2023-11-08 04:14:14'),
('9a8fa151-e89d-46a5-b305-607f69e9cd2e', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-08 04:12:55', '2023-11-08 04:14:14', '2023-11-08 04:14:14'),
('9a8fa151-e9e5-46ed-a4f7-f10b37e35f10', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-08 04:12:55', '2023-11-08 04:14:14', '2023-11-08 04:14:14'),
('9a8fa151-eb55-42f0-977b-0e51b59bb575', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-08 04:12:55', '2023-11-08 04:14:14', '2023-11-08 04:14:14'),
('9a8fa1ab-c832-4f4d-9531-d5ae4c84ec57', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-08 04:13:53', '2023-11-08 04:13:53', NULL),
('9a8fa1ab-cc2d-4a89-9225-686aea33b5a8', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-08 04:13:53', '2023-11-08 04:13:53', NULL),
('9a8fa1ab-cdcb-49a9-a562-8c3419b145f1', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-08 04:13:53', '2023-11-08 04:13:53', NULL),
('9a8fa1ab-cef6-488d-aa39-3db31951d198', NULL, '9a1eee0b-685e-422e-8bb2-f8857de032ff', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-08 04:13:53', '2023-11-08 04:13:53', NULL),
('9a8fa1ca-9c4e-4147-920a-0d84c0f2b1ab', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-08 04:14:14', '2023-11-08 04:14:14', NULL),
('9a8fa1ca-9f6d-494a-ac98-383180a77271', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-08 04:14:14', '2023-11-08 04:14:14', NULL),
('9a8fa1ca-a0d4-4132-9f83-cf8d77119ff5', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-08 04:14:14', '2023-11-08 04:14:14', NULL),
('9a8fa1ca-a1fd-438d-a655-ba8bd12ecbbd', NULL, '9a1eee0b-7e21-419f-9f69-6d96acda70f0', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-08 04:14:14', '2023-11-08 04:14:14', NULL),
('9a8fa1ef-6c7f-40cb-9e5d-f32a81bc5b3d', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-08 04:14:38', '2023-11-08 04:14:38', NULL),
('9a8fa1ef-6f3e-4569-9dd6-319fc9d138b0', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-08 04:14:38', '2023-11-08 04:14:38', NULL),
('9a8fa1ef-7074-4a9d-a554-9a0b023024d9', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-08 04:14:38', '2023-11-08 04:14:38', NULL),
('9a8fa1ef-71cb-4ecc-b5c0-06557dbfa6c5', NULL, '9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-08 04:14:38', '2023-11-08 04:14:38', NULL),
('9a8fa217-9eeb-42cf-89a0-bd7ab7251108', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02ef-1d1e-494e-ab42-9d3d59617051', '2023-11-08 04:15:04', '2023-11-08 04:15:16', '2023-11-08 04:15:16'),
('9a8fa217-a275-4741-9bf5-895c31c705d6', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02f5-5f4c-4214-beff-d62b935d19ee', '2023-11-08 04:15:04', '2023-11-08 04:15:16', '2023-11-08 04:15:16'),
('9a8fa217-a3a4-4786-a78c-cffc58c46c01', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02fa-7b15-4519-b604-a761505af65c', '2023-11-08 04:15:04', '2023-11-08 04:15:16', '2023-11-08 04:15:16'),
('9a8fa229-c3eb-4a8b-857d-f9603ff3a849', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02ef-1d1e-494e-ab42-9d3d59617051', '2023-11-08 04:15:16', '2023-11-08 05:56:37', '2023-11-08 05:56:37'),
('9a8fa229-c72f-4364-b812-193e5737e276', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02f5-5f4c-4214-beff-d62b935d19ee', '2023-11-08 04:15:16', '2023-11-08 05:56:37', '2023-11-08 05:56:37'),
('9a8fa229-c85d-4ce8-aa0b-75560907706c', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02fa-7b15-4519-b604-a761505af65c', '2023-11-08 04:15:16', '2023-11-08 05:56:37', '2023-11-08 05:56:37'),
('9a8fa24f-3651-43b1-89b2-ae3c2db14c7c', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4b7f-4b0c-8323-837f2a05b77d', '2023-11-08 04:15:41', '2023-11-08 04:15:41', NULL),
('9a8fa24f-3a38-4182-abb5-be60ca20ba21', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4e80-4828-8931-94b5c71d2f20', '2023-11-08 04:15:41', '2023-11-08 04:15:41', NULL),
('9a8fa24f-3b7d-49a6-9c94-7fec1d7487bb', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-4f9d-45e3-a325-345c5223feeb', '2023-11-08 04:15:41', '2023-11-08 04:15:41', NULL),
('9a8fa24f-3cc8-4ecd-9d30-09af6ecd3020', NULL, '9a1eee0b-5db2-4c04-94a0-8a15b950f551', '9a1eee0b-50d5-425e-97ff-157c245ab4c1', '2023-11-08 04:15:41', '2023-11-08 04:15:41', NULL),
('9a8fb53c-5c56-45dd-a284-2111bb71f2e7', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb509-1b1a-483c-b491-9cb3afe3364d', '2023-11-08 05:08:36', '2023-11-08 06:00:50', '2023-11-08 06:00:50'),
('9a8fb53c-607b-4c26-8f2f-67acb7a9c93f', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb512-67c1-433a-9021-242574038b6b', '2023-11-08 05:08:36', '2023-11-08 06:00:50', '2023-11-08 06:00:50'),
('9a8fb642-8b80-4e60-b348-15604c024f9a', NULL, '9a8fb642-897c-4284-b7f1-0d98463763fe', '9a8fb61f-ae48-4863-b213-271e6a37bb63', '2023-11-08 05:11:28', '2023-11-08 05:57:01', '2023-11-08 05:57:01'),
('9a8fb862-c061-4ebc-b250-6fee6b48c942', NULL, '9a8fb862-be46-45dd-93ac-0ef5792109dd', '9a8fb848-c828-447a-a3e8-34168fd05b96', '2023-11-08 05:17:24', '2024-11-04 16:49:40', '2024-11-04 16:49:40'),
('9a8fba9a-9eed-4259-8418-3a2b85d29a51', NULL, '9a8fba9a-9c7b-4306-9950-ea6dc5fa4714', '9a8fba86-3ff8-48bf-938b-9788f2b2e6e3', '2023-11-08 05:23:36', '2023-11-09 20:18:48', '2023-11-09 20:18:48'),
('9a8fc3fd-5113-4cc6-8a3b-4fbaad712e87', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2023-11-08 05:49:51', '2023-11-10 09:48:32', '2023-11-10 09:48:32'),
('9a8fc3fd-5570-4149-aa22-8e64bc49ce87', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2023-11-08 05:49:51', '2023-11-10 09:48:32', '2023-11-10 09:48:32'),
('9a8fc668-f3c2-4575-8b9b-c6b5b2036f06', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02ef-1d1e-494e-ab42-9d3d59617051', '2023-11-08 05:56:37', '2024-11-04 16:50:29', '2024-11-04 16:50:29'),
('9a8fc668-f825-4ae3-b60f-d3c71300b4bc', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02f5-5f4c-4214-beff-d62b935d19ee', '2023-11-08 05:56:37', '2024-11-04 16:50:29', '2024-11-04 16:50:29'),
('9a8fc668-f94f-4001-9bf7-60fb439fdadd', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02fa-7b15-4519-b604-a761505af65c', '2023-11-08 05:56:37', '2024-11-04 16:50:29', '2024-11-04 16:50:29'),
('9a8fc68c-e023-44eb-a4de-d1255c0e7cbf', NULL, '9a8fb642-897c-4284-b7f1-0d98463763fe', '9a8fb61f-ae48-4863-b213-271e6a37bb63', '2023-11-08 05:57:01', '2023-11-09 18:49:40', '2023-11-09 18:49:40'),
('9a8fc7eb-59e2-48e2-9dd9-23c60f858718', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb509-1b1a-483c-b491-9cb3afe3364d', '2023-11-08 06:00:50', '2023-11-09 07:00:18', '2023-11-09 07:00:18'),
('9a8fc7eb-5c8e-4462-8b88-023fdc702504', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb512-67c1-433a-9021-242574038b6b', '2023-11-08 06:00:50', '2023-11-09 07:00:18', '2023-11-09 07:00:18'),
('9a91e02a-a9dc-4907-b6e1-c648ef5e6f33', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb509-1b1a-483c-b491-9cb3afe3364d', '2023-11-09 07:00:18', '2024-11-04 16:50:10', '2024-11-04 16:50:10'),
('9a91e02a-ae4b-4915-a4b3-668eace60818', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb512-67c1-433a-9021-242574038b6b', '2023-11-09 07:00:18', '2024-11-04 16:50:10', '2024-11-04 16:50:10'),
('9a92dddb-5dad-48f6-8183-a7c4742b0ddb', NULL, '9a8fb642-897c-4284-b7f1-0d98463763fe', '9a92ddc5-d006-453a-9509-2bc824e6ee4a', '2023-11-09 18:49:40', '2024-11-04 16:49:56', '2024-11-04 16:49:56'),
('9a92dddb-6159-4427-90e3-a4ab0637b5b0', NULL, '9a8fb642-897c-4284-b7f1-0d98463763fe', '9a92ddd5-3298-48a1-aaba-98edfce6f322', '2023-11-09 18:49:40', '2024-11-04 16:49:56', '2024-11-04 16:49:56'),
('9a92fdbc-8995-41fe-a24a-41877e580c43', NULL, '9a8fba9a-9c7b-4306-9950-ea6dc5fa4714', '9a92fdb3-8561-4a27-aecb-e88cd1f946f3', '2023-11-09 20:18:49', '2023-11-09 20:34:14', '2023-11-09 20:34:14'),
('9a930340-cce4-4e84-be6c-89d37ed48750', NULL, '9a8fba9a-9c7b-4306-9950-ea6dc5fa4714', '9a92fdb3-8561-4a27-aecb-e88cd1f946f3', '2023-11-09 20:34:14', '2023-11-09 20:37:08', '2023-11-09 20:37:08'),
('9a930340-cffe-4444-a31d-62cb79f16f8f', NULL, '9a8fba9a-9c7b-4306-9950-ea6dc5fa4714', '9a93033a-b1a3-4ede-8c83-2ae97e8d09e5', '2023-11-09 20:34:14', '2023-11-09 20:37:08', '2023-11-09 20:37:08'),
('9a93044b-163f-4dda-9981-90b256ffd1e9', NULL, '9a8fba9a-9c7b-4306-9950-ea6dc5fa4714', '9a92fdb3-8561-4a27-aecb-e88cd1f946f3', '2023-11-09 20:37:09', '2023-11-09 20:37:09', NULL),
('9a93044b-1b24-456c-acf2-0fe57c15e17f', NULL, '9a8fba9a-9c7b-4306-9950-ea6dc5fa4714', '9a93033a-b1a3-4ede-8c83-2ae97e8d09e5', '2023-11-09 20:37:09', '2023-11-09 20:37:09', NULL),
('9a941f51-f645-44b8-8f12-ce1c2c47bb63', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2023-11-10 09:48:33', '2023-11-10 09:52:32', '2023-11-10 09:52:32'),
('9a941f51-fc4e-4a02-a66c-3d503bb01bc7', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2023-11-10 09:48:33', '2023-11-10 09:52:32', '2023-11-10 09:52:32'),
('9a9420bf-fd92-409c-aa5b-10bb897ed778', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2023-11-10 09:52:32', '2024-11-04 16:50:20', '2024-11-04 16:50:20'),
('9a9420c0-01ea-4ec7-85d9-efad71f650a4', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2023-11-10 09:52:32', '2024-11-04 16:50:20', '2024-11-04 16:50:20'),
('9aa9b594-a54b-4a15-9bb8-766d789f0e95', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2023-11-21 03:21:05', '2024-07-10 03:51:28', '2024-07-10 03:51:28'),
('9aa9b594-af7f-4eec-8746-4b3ed580de1c', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2023-11-21 03:21:05', '2024-07-10 03:51:28', '2024-07-10 03:51:28'),
('9aa9f337-89fb-4eb8-8353-f712d3414767', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f314-49d2-4e8d-aed4-06c98c680773', '2023-11-21 06:13:26', '2024-07-09 10:00:57', '2024-07-09 10:00:57'),
('9aa9f337-8be6-40d7-bb5b-e2fb7a27a6f8', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f321-6c4b-4f1e-8137-70dd4f9ed1a3', '2023-11-21 06:13:26', '2024-07-09 10:00:57', '2024-07-09 10:00:57'),
('9c7af5ed-fd7e-4b40-b846-eec894cc9207', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f314-49d2-4e8d-aed4-06c98c680773', '2024-07-09 10:01:00', '2024-07-09 10:02:03', '2024-07-09 10:02:03'),
('9c7af5ee-e96d-4502-b4cf-1e3dc3a08493', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f321-6c4b-4f1e-8137-70dd4f9ed1a3', '2024-07-09 10:01:00', '2024-07-09 10:02:03', '2024-07-09 10:02:03'),
('9c7af64f-c704-4cc3-93d2-e0133ba70367', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f314-49d2-4e8d-aed4-06c98c680773', '2024-07-09 10:02:03', '2024-11-04 16:49:01', '2024-11-04 16:49:01'),
('9c7af64f-cb56-437d-9e3a-a3afcd13c249', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f321-6c4b-4f1e-8137-70dd4f9ed1a3', '2024-07-09 10:02:03', '2024-11-04 16:49:01', '2024-11-04 16:49:01'),
('9c7c74c3-f68e-4ba4-b03a-d69a87f63af9', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-07-10 03:51:28', '2024-07-10 03:52:06', '2024-07-10 03:52:06'),
('9c7c74c3-fb9d-44c2-9e5f-8049e87bd030', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-07-10 03:51:28', '2024-07-10 03:52:06', '2024-07-10 03:52:06'),
('9c7c74c3-fd83-41c9-be38-ef6e5dc36db0', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-07-10 03:51:28', '2024-07-10 03:52:06', '2024-07-10 03:52:06'),
('9c7c74fd-d936-4187-833a-34cf1d5f2e4f', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-07-10 03:52:06', '2024-07-10 03:54:26', '2024-07-10 03:54:26'),
('9c7c74fd-dcdf-41a4-a486-844079f93f8f', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-07-10 03:52:06', '2024-07-10 03:54:26', '2024-07-10 03:54:26'),
('9c7c74fd-de6d-4ee3-8d11-99c91fafeb6f', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-07-10 03:52:06', '2024-07-10 03:54:26', '2024-07-10 03:54:26'),
('9c7c75d2-e05d-4eaa-b282-3007631a82f0', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-07-10 03:54:26', '2024-07-10 04:00:10', '2024-07-10 04:00:10'),
('9c7c75d2-e5cb-47a5-a7ce-cabd1bcb6c71', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-07-10 03:54:26', '2024-07-10 04:00:10', '2024-07-10 04:00:10'),
('9c7c75d2-e726-4594-8ac8-4ca8db6ede79', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-07-10 03:54:26', '2024-07-10 04:00:10', '2024-07-10 04:00:10'),
('9c7c77e0-1bfa-48b1-93dc-650129cc8f4c', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-07-10 04:00:10', '2024-07-10 04:02:49', '2024-07-10 04:02:49'),
('9c7c77e0-1f14-4e43-bb73-8b2338f6768f', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-07-10 04:00:10', '2024-07-10 04:02:49', '2024-07-10 04:02:49'),
('9c7c77e0-2085-478f-9085-393c2eb7708d', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-07-10 04:00:10', '2024-07-10 04:02:49', '2024-07-10 04:02:49'),
('9c7c78d3-50f0-41b6-b85b-ce22a47dad2b', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-07-10 04:02:49', '2024-07-10 04:05:00', '2024-07-10 04:05:00'),
('9c7c78d3-5658-40b0-bf58-57818786db95', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-07-10 04:02:49', '2024-07-10 04:05:00', '2024-07-10 04:05:00'),
('9c7c78d3-5917-4fa9-b7f7-30e521ce7cfa', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-07-10 04:02:49', '2024-07-10 04:05:00', '2024-07-10 04:05:00'),
('9c7c799a-0109-414f-971c-c2d72e44c560', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-07-10 04:05:00', '2024-07-10 04:05:13', '2024-07-10 04:05:13'),
('9c7c799a-0bad-4150-b6ec-ae4e19d1ad7b', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-07-10 04:05:00', '2024-07-10 04:05:13', '2024-07-10 04:05:13'),
('9c7c799a-0cec-454d-a7fa-4028cbc8a53f', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-07-10 04:05:00', '2024-07-10 04:05:13', '2024-07-10 04:05:13'),
('9c7c79ae-5c4f-4f72-80a6-65db95d80f1f', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-07-10 04:05:13', '2024-11-04 16:49:27', '2024-11-04 16:49:27'),
('9c7c79ae-5f35-4632-a23b-9cc822b628a9', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-07-10 04:05:13', '2024-11-04 16:49:27', '2024-11-04 16:49:27'),
('9c7c79ae-60ec-4a45-beaf-0490775e0382', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-07-10 04:05:13', '2024-11-04 16:49:27', '2024-11-04 16:49:27'),
('9d68e7fc-376c-445f-8cac-98aabd9ba117', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f314-49d2-4e8d-aed4-06c98c680773', '2024-11-04 16:49:02', '2025-01-30 17:24:08', '2025-01-30 17:24:08'),
('9d68e7fc-d838-48b5-90f2-acb966728873', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f321-6c4b-4f1e-8137-70dd4f9ed1a3', '2024-11-04 16:49:02', '2025-01-30 17:24:08', '2025-01-30 17:24:08'),
('9d68e822-681d-47fe-9fd5-512e0e21bd47', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-11-04 16:49:27', '2024-11-07 08:19:29', '2024-11-07 08:19:29'),
('9d68e822-6b2d-4f7f-991b-f3ebe0502b92', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-11-04 16:49:27', '2024-11-07 08:19:29', '2024-11-07 08:19:29'),
('9d68e822-6c2d-4f50-a948-bff842587801', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-11-04 16:49:27', '2024-11-07 08:19:29', '2024-11-07 08:19:29'),
('9d68e836-9864-41e4-a6a4-9f1c17fd0a28', NULL, '9a8fb862-be46-45dd-93ac-0ef5792109dd', '9a8fb848-c828-447a-a3e8-34168fd05b96', '2024-11-04 16:49:40', '2024-11-08 04:22:40', '2024-11-08 04:22:40'),
('9d68e84e-81e4-4562-b7b0-d8e93c0b9d8f', NULL, '9a8fb642-897c-4284-b7f1-0d98463763fe', '9a92ddc5-d006-453a-9509-2bc824e6ee4a', '2024-11-04 16:49:56', '2025-01-30 17:26:29', '2025-01-30 17:26:29'),
('9d68e84e-84dc-4f30-a105-edf6a781597b', NULL, '9a8fb642-897c-4284-b7f1-0d98463763fe', '9a92ddd5-3298-48a1-aaba-98edfce6f322', '2024-11-04 16:49:56', '2025-01-30 17:26:29', '2025-01-30 17:26:29'),
('9d68e864-691a-4926-8422-3f67a3ba8f58', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb509-1b1a-483c-b491-9cb3afe3364d', '2024-11-04 16:50:10', '2024-11-08 10:14:21', '2024-11-08 10:14:21'),
('9d68e864-6bf5-4d4a-9a2d-9cfe98910be2', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb512-67c1-433a-9021-242574038b6b', '2024-11-04 16:50:10', '2024-11-08 10:14:21', '2024-11-08 10:14:21'),
('9d68e873-5ffd-4099-aa9d-a5bb7336e67a', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2024-11-04 16:50:20', '2024-12-01 07:47:45', '2024-12-01 07:47:45'),
('9d68e873-6196-4d0a-ad99-4f6a3a75c32b', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2024-11-04 16:50:20', '2024-12-01 07:47:45', '2024-12-01 07:47:45');
INSERT INTO `model_images` (`id`, `related_model`, `related_id`, `file_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
('9d68e881-b241-4646-9da6-abfb141b4e45', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02ef-1d1e-494e-ab42-9d3d59617051', '2024-11-04 16:50:29', '2025-01-30 17:27:53', '2025-01-30 17:27:53'),
('9d68e881-b40d-4095-be9b-157834d774f5', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02f5-5f4c-4214-beff-d62b935d19ee', '2024-11-04 16:50:29', '2025-01-30 17:27:53', '2025-01-30 17:27:53'),
('9d68e881-b65d-4af9-b4e9-ceb47b4cc05c', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02fa-7b15-4519-b604-a761505af65c', '2024-11-04 16:50:29', '2025-01-30 17:27:53', '2025-01-30 17:27:53'),
('9d6e336d-a70c-4d3d-8e5f-2f49be898c78', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32c2-a799-4e2e-923a-8b249b51fa62', '2024-11-07 07:59:07', '2024-11-07 08:18:56', '2024-11-07 08:18:56'),
('9d6e336d-ac82-48ed-81bc-e0bcc1e14ed1', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32ce-3c65-4b0a-b700-f029a3cf6c54', '2024-11-07 07:59:07', '2024-11-07 08:18:56', '2024-11-07 08:18:56'),
('9d6e336d-ae06-4f08-a651-6769b77e2244', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32d7-b699-4169-bdc1-dcf866e8b7b7', '2024-11-07 07:59:07', '2024-11-07 08:18:56', '2024-11-07 08:18:56'),
('9d6e3a82-b7b0-4680-9b96-594f61d93d3c', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32c2-a799-4e2e-923a-8b249b51fa62', '2024-11-07 08:18:56', '2025-01-30 17:23:24', '2025-01-30 17:23:24'),
('9d6e3a82-bc24-41a3-97b8-168ba17f3903', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32ce-3c65-4b0a-b700-f029a3cf6c54', '2024-11-07 08:18:56', '2025-01-30 17:23:24', '2025-01-30 17:23:24'),
('9d6e3a82-bddf-4b8b-8a45-5c777c66d6a4', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32d7-b699-4169-bdc1-dcf866e8b7b7', '2024-11-07 08:18:56', '2025-01-30 17:23:24', '2025-01-30 17:23:24'),
('9d6e3ab5-0250-4c24-b9dc-666117eb5991', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2024-11-07 08:19:29', '2025-01-30 17:25:01', '2025-01-30 17:25:01'),
('9d6e3ab5-06c3-4621-b298-6055d80a5274', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2024-11-07 08:19:29', '2025-01-30 17:25:01', '2025-01-30 17:25:01'),
('9d6e3ab5-089b-43fc-b3a5-5f4077adbcf6', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2024-11-07 08:19:29', '2025-01-30 17:25:01', '2025-01-30 17:25:01'),
('9d6e3ce9-2fb2-4548-9878-e58a505392db', NULL, '9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', '9d6e3cc5-cb2c-4717-ae90-efa06aa98b8c', '2024-11-07 08:25:38', '2025-01-30 17:21:51', '2025-01-30 17:21:51'),
('9d6e3ce9-31a8-48e8-8c0a-46e20c29014f', NULL, '9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', '9d6e3ccd-bb24-4bb8-b3cf-26f74599abd9', '2024-11-07 08:25:38', '2025-01-30 17:21:51', '2025-01-30 17:21:51'),
('9d6e3ce9-3301-4c9f-9393-843bae909877', NULL, '9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', '9d6e3cd5-f64e-4154-8f5c-8a49d5227e89', '2024-11-07 08:25:38', '2025-01-30 17:21:51', '2025-01-30 17:21:51'),
('9d6e3ce9-3430-4ea9-b957-ea06b3d60628', NULL, '9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', '9d6e3ce0-b7e4-4ffb-a69c-5ca1841d5d5a', '2024-11-07 08:25:38', '2025-01-30 17:21:51', '2025-01-30 17:21:51'),
('9d6e3eda-a14e-40a7-aeeb-5ab32b6a90d5', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3e9c-938f-454c-8ec8-29b386c3e6a2', '2024-11-07 08:31:04', '2024-11-10 03:21:57', '2024-11-10 03:21:57'),
('9d6e3eda-a24c-46f6-9ef9-78406cc90817', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3eaf-cd2b-475f-97a9-fb663a254f17', '2024-11-07 08:31:04', '2024-11-10 03:21:57', '2024-11-10 03:21:57'),
('9d6e3eda-a42f-4967-8da2-1e74f70a486e', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3eb7-2f93-45cf-93c3-40fa1259130f', '2024-11-07 08:31:04', '2024-11-10 03:21:57', '2024-11-10 03:21:57'),
('9d6e3eda-a536-40b1-95a9-ccec745619f0', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ebe-0d71-4ef3-8b4e-7d9e1909b2e2', '2024-11-07 08:31:04', '2024-11-10 03:21:57', '2024-11-10 03:21:57'),
('9d6e3eda-a631-4991-9071-0c7ec4056614', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ec6-6f0a-49c5-9214-d63504647455', '2024-11-07 08:31:04', '2024-11-10 03:21:57', '2024-11-10 03:21:57'),
('9d6e3eda-a746-479a-adf2-2acc9251feaa', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ecf-4ee5-4a1b-b91a-14c5efbdca9b', '2024-11-07 08:31:04', '2024-11-10 03:21:57', '2024-11-10 03:21:57'),
('9d6e40d1-70d6-4aaf-a595-6020a8cbc5b6', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40a8-ea7a-47ac-b4b0-c6460e5970d6', '2024-11-07 08:36:34', '2025-01-30 17:21:16', '2025-01-30 17:21:16'),
('9d6e40d1-7211-4c78-a510-d83c33c0e7c8', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40b3-7450-4de4-b91e-35c22447112c', '2024-11-07 08:36:34', '2025-01-30 17:21:16', '2025-01-30 17:21:16'),
('9d6e40d1-73f4-4251-8a29-5e0549213c75', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40bc-a571-495d-a7b7-0b0fa405f2d2', '2024-11-07 08:36:34', '2025-01-30 17:21:16', '2025-01-30 17:21:16'),
('9d6e40d1-753a-49b0-9a2d-4539f8b9d63f', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40c3-9b07-4b89-8282-14b84252aca3', '2024-11-07 08:36:34', '2025-01-30 17:21:16', '2025-01-30 17:21:16'),
('9d6e40d1-769a-4751-a569-c508b1f99985', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40c9-c8c6-4e8c-844c-a8593bd45869', '2024-11-07 08:36:34', '2025-01-30 17:21:16', '2025-01-30 17:21:16'),
('9d6fdff4-1872-451d-8e3e-3d000382305f', NULL, '9d6fdff4-13e8-4170-bc28-5f575f3840c5', '9d6fdfd1-61e1-47d6-8549-55d38d4f9135', '2024-11-08 03:57:22', '2025-01-30 17:19:51', '2025-01-30 17:19:51'),
('9d6fdff4-1ce6-4616-9031-43815fd28c87', NULL, '9d6fdff4-13e8-4170-bc28-5f575f3840c5', '9d6fdfd9-aee8-4b0f-b7b9-bd5876e37a95', '2024-11-08 03:57:22', '2025-01-30 17:19:51', '2025-01-30 17:19:51'),
('9d6fdff4-1e83-4bac-b6c2-e42e7a1c9390', NULL, '9d6fdff4-13e8-4170-bc28-5f575f3840c5', '9d6fdfe8-5b85-4f2a-97e3-bf231cfdb133', '2024-11-08 03:57:22', '2025-01-30 17:19:51', '2025-01-30 17:19:51'),
('9d6fe34e-04a0-42f4-9bc5-c9d55de83be1', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe31b-b72a-441c-aa99-b06cf067100b', '2024-11-08 04:06:44', '2024-11-08 04:07:18', '2024-11-08 04:07:18'),
('9d6fe34e-0606-4814-8098-443d27ae0ecd', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe322-b98d-45bf-8a21-f6ee220b51f1', '2024-11-08 04:06:44', '2024-11-08 04:07:18', '2024-11-08 04:07:18'),
('9d6fe34e-079c-4ca2-ba33-36468b067ba9', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe329-1be9-4ca7-99c3-178d2cae929b', '2024-11-08 04:06:44', '2024-11-08 04:07:18', '2024-11-08 04:07:18'),
('9d6fe34e-0940-4129-b742-c127ee1c6ef0', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe331-30cb-4031-b9f6-2faac0b75a9f', '2024-11-08 04:06:44', '2024-11-08 04:07:18', '2024-11-08 04:07:18'),
('9d6fe34e-0b09-4b07-8250-51ee35f7110b', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe33b-5f5e-4cf5-8c96-9e56a602b753', '2024-11-08 04:06:44', '2024-11-08 04:07:18', '2024-11-08 04:07:18'),
('9d6fe382-0c37-426b-9117-696393d64d99', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe31b-b72a-441c-aa99-b06cf067100b', '2024-11-08 04:07:18', '2025-01-30 17:17:42', '2025-01-30 17:17:42'),
('9d6fe382-106c-48ef-ae22-2f041417ba44', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe322-b98d-45bf-8a21-f6ee220b51f1', '2024-11-08 04:07:18', '2025-01-30 17:17:42', '2025-01-30 17:17:42'),
('9d6fe382-125f-4a18-a8d7-cf75da8a778b', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe329-1be9-4ca7-99c3-178d2cae929b', '2024-11-08 04:07:18', '2025-01-30 17:17:42', '2025-01-30 17:17:42'),
('9d6fe382-1450-40a0-8e4c-e1da08b35ff1', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe331-30cb-4031-b9f6-2faac0b75a9f', '2024-11-08 04:07:18', '2025-01-30 17:17:42', '2025-01-30 17:17:42'),
('9d6fe382-15f1-4408-a79f-4a461d17b032', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe33b-5f5e-4cf5-8c96-9e56a602b753', '2024-11-08 04:07:18', '2025-01-30 17:17:42', '2025-01-30 17:17:42'),
('9d6fe795-81a0-4e8f-865e-a8e46d1d091e', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe76c-ad0f-41e3-9c53-3e66d9f72653', '2024-11-08 04:18:42', '2025-01-30 17:16:41', '2025-01-30 17:16:41'),
('9d6fe795-83b3-496d-b12e-1aa1d0426949', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe774-fa2c-42ba-af85-000d74981994', '2024-11-08 04:18:42', '2025-01-30 17:16:41', '2025-01-30 17:16:41'),
('9d6fe795-84de-4d15-a962-28f72f6df495', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe77c-51ab-4251-adb7-80a478475907', '2024-11-08 04:18:42', '2025-01-30 17:16:41', '2025-01-30 17:16:41'),
('9d6fe795-8625-4bc5-91c7-4a80997cfe88', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe782-fd30-4fb9-ae3f-9745a16de8c2', '2024-11-08 04:18:42', '2025-01-30 17:16:41', '2025-01-30 17:16:41'),
('9d6fe795-8792-4eac-aaea-8bf463d9ec2a', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe78a-bc31-4019-b311-45930f4dc310', '2024-11-08 04:18:42', '2025-01-30 17:16:41', '2025-01-30 17:16:41'),
('9d6fe900-9f1d-42f7-8775-1ccbc04bee29', NULL, '9a8fb862-be46-45dd-93ac-0ef5792109dd', '9a8fb848-c828-447a-a3e8-34168fd05b96', '2024-11-08 04:22:40', '2025-01-30 17:25:44', '2025-01-30 17:25:44'),
('9d6fe900-a36b-4549-81b9-0f41b5c689ee', NULL, '9a8fb862-be46-45dd-93ac-0ef5792109dd', '9d6fe8d5-8b4f-40e2-a96d-c8c409c60855', '2024-11-08 04:22:40', '2025-01-30 17:25:44', '2025-01-30 17:25:44'),
('9d7066ca-7558-4302-8fc1-5cbb74e39d2c', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb509-1b1a-483c-b491-9cb3afe3364d', '2024-11-08 10:14:25', '2025-01-30 17:27:12', '2025-01-30 17:27:12'),
('9d7066cb-eb44-4194-8892-3633c91515b3', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb512-67c1-433a-9021-242574038b6b', '2024-11-08 10:14:25', '2025-01-30 17:27:12', '2025-01-30 17:27:12'),
('9d73d941-0d08-41a3-a3dc-a1874a842545', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3e9c-938f-454c-8ec8-29b386c3e6a2', '2024-11-10 03:21:57', '2024-12-18 08:14:13', '2024-12-18 08:14:13'),
('9d73d941-13ab-4253-bdf4-0a856b915bb8', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3eaf-cd2b-475f-97a9-fb663a254f17', '2024-11-10 03:21:57', '2024-12-18 08:14:13', '2024-12-18 08:14:13'),
('9d73d941-14c7-4df9-86f9-dbe55842ed15', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3eb7-2f93-45cf-93c3-40fa1259130f', '2024-11-10 03:21:57', '2024-12-18 08:14:13', '2024-12-18 08:14:13'),
('9d73d941-1618-4bd0-bbc9-ac4d77ee08d1', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ebe-0d71-4ef3-8b4e-7d9e1909b2e2', '2024-11-10 03:21:57', '2024-12-18 08:14:13', '2024-12-18 08:14:13'),
('9d73d941-1a0e-4f9a-8145-d9a19c9ef2ea', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ec6-6f0a-49c5-9214-d63504647455', '2024-11-10 03:21:57', '2024-12-18 08:14:13', '2024-12-18 08:14:13'),
('9d73d941-1b4b-42cb-94e8-9a34f0d31f97', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ecf-4ee5-4a1b-b91a-14c5efbdca9b', '2024-11-10 03:21:57', '2024-12-18 08:14:13', '2024-12-18 08:14:13'),
('9d9e76fa-ac1a-43e0-85da-e0ccd377a758', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2024-12-01 07:47:45', '2024-12-01 11:04:30', '2024-12-01 11:04:30'),
('9d9e76fa-ad79-4ee5-93f0-a6dc92aee2d6', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2024-12-01 07:47:45', '2024-12-01 11:04:30', '2024-12-01 11:04:30'),
('9d9ebd57-ce33-40cb-bf2b-f675aa4fa902', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c066a-6dc1-4452-babd-af05afff29a6', '2024-12-01 11:04:30', '2024-12-01 11:04:30', NULL),
('9d9ebd57-cf94-4c6a-a214-ab9b461bdc98', NULL, '9a8c0687-8250-425c-803b-42855468bbb5', '9a8c0670-615c-4101-b2b2-189b8ed1a948', '2024-12-01 11:04:30', '2024-12-01 11:04:30', NULL),
('9dc0b32c-8956-4a2a-ab53-8c28417a26e4', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3e9c-938f-454c-8ec8-29b386c3e6a2', '2024-12-18 08:14:13', '2024-12-18 08:14:13', NULL),
('9dc0b32c-8b5f-4f5d-bf76-af114945bea8', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3eaf-cd2b-475f-97a9-fb663a254f17', '2024-12-18 08:14:13', '2024-12-18 08:14:13', NULL),
('9dc0b32c-8baf-4da3-af30-471fa4a47e8a', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3eb7-2f93-45cf-93c3-40fa1259130f', '2024-12-18 08:14:13', '2024-12-18 08:14:13', NULL),
('9dc0b32c-8bfb-478b-846a-031a2082eabe', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ebe-0d71-4ef3-8b4e-7d9e1909b2e2', '2024-12-18 08:14:13', '2024-12-18 08:14:13', NULL),
('9dc0b32c-8c4a-4dab-a7b8-912287632639', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ec6-6f0a-49c5-9214-d63504647455', '2024-12-18 08:14:13', '2024-12-18 08:14:13', NULL),
('9dc0b32c-8d26-46d3-813b-956e3bad02b5', NULL, '9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', '9d6e3ecf-4ee5-4a1b-b91a-14c5efbdca9b', '2024-12-18 08:14:13', '2024-12-18 08:14:13', NULL),
('9e17f582-a1ae-41ae-a9de-a3925c2c9685', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe76c-ad0f-41e3-9c53-3e66d9f72653', '2025-01-30 17:16:45', '2025-01-30 17:16:45', NULL),
('9e17f584-40f9-48e6-9c5d-1401b68244ad', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe774-fa2c-42ba-af85-000d74981994', '2025-01-30 17:16:45', '2025-01-30 17:16:45', NULL),
('9e17f584-42db-4e73-b0a1-d49b3d48bba8', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe77c-51ab-4251-adb7-80a478475907', '2025-01-30 17:16:45', '2025-01-30 17:16:45', NULL),
('9e17f584-45cb-464c-94f2-4d77e82b7586', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe782-fd30-4fb9-ae3f-9745a16de8c2', '2025-01-30 17:16:45', '2025-01-30 17:16:45', NULL),
('9e17f584-4717-4c3e-8b9f-be5123a316d5', NULL, '9d6fe795-7ec8-4348-9dbf-8aed03607504', '9d6fe78a-bc31-4019-b311-45930f4dc310', '2025-01-30 17:16:45', '2025-01-30 17:16:45', NULL),
('9e17f5db-6782-4d27-a250-efed4f25b1e0', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe31b-b72a-441c-aa99-b06cf067100b', '2025-01-30 17:17:42', '2025-01-30 17:18:34', '2025-01-30 17:18:34'),
('9e17f5db-6a7d-4aeb-9c13-2b9fa8f50799', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe322-b98d-45bf-8a21-f6ee220b51f1', '2025-01-30 17:17:42', '2025-01-30 17:18:34', '2025-01-30 17:18:34'),
('9e17f5db-6c51-4dd7-9970-5224986a1984', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe329-1be9-4ca7-99c3-178d2cae929b', '2025-01-30 17:17:42', '2025-01-30 17:18:34', '2025-01-30 17:18:34'),
('9e17f5db-6da3-45a4-a080-195c4b5ae6e6', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe331-30cb-4031-b9f6-2faac0b75a9f', '2025-01-30 17:17:42', '2025-01-30 17:18:34', '2025-01-30 17:18:34'),
('9e17f5db-6ec2-4a19-8c75-f1c70d967f34', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe33b-5f5e-4cf5-8c96-9e56a602b753', '2025-01-30 17:17:42', '2025-01-30 17:18:34', '2025-01-30 17:18:34'),
('9e17f62a-6787-4baf-9d4d-40aff9482bf2', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe31b-b72a-441c-aa99-b06cf067100b', '2025-01-30 17:18:34', '2025-01-30 17:18:34', NULL),
('9e17f62a-6bfb-4faf-8a4f-232b9810102b', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe322-b98d-45bf-8a21-f6ee220b51f1', '2025-01-30 17:18:34', '2025-01-30 17:18:34', NULL),
('9e17f62a-6d1a-48a1-9ab4-8fe31ed73060', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe329-1be9-4ca7-99c3-178d2cae929b', '2025-01-30 17:18:34', '2025-01-30 17:18:34', NULL),
('9e17f62a-6e5f-433f-be37-af48f93d1738', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe331-30cb-4031-b9f6-2faac0b75a9f', '2025-01-30 17:18:34', '2025-01-30 17:18:34', NULL),
('9e17f62a-708f-4092-ba19-3b0a7559cacc', NULL, '9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', '9d6fe33b-5f5e-4cf5-8c96-9e56a602b753', '2025-01-30 17:18:34', '2025-01-30 17:18:34', NULL),
('9e17f6a1-0aa4-4528-be2c-e34e1516723c', NULL, '9d6fdff4-13e8-4170-bc28-5f575f3840c5', '9d6fdfd1-61e1-47d6-8549-55d38d4f9135', '2025-01-30 17:19:51', '2025-01-30 17:19:51', NULL),
('9e17f6a1-1257-4d32-904e-cce3da4a3586', NULL, '9d6fdff4-13e8-4170-bc28-5f575f3840c5', '9d6fdfd9-aee8-4b0f-b7b9-bd5876e37a95', '2025-01-30 17:19:51', '2025-01-30 17:19:51', NULL),
('9e17f6a1-1480-4b07-8a5c-000385a50491', NULL, '9d6fdff4-13e8-4170-bc28-5f575f3840c5', '9d6fdfe8-5b85-4f2a-97e3-bf231cfdb133', '2025-01-30 17:19:51', '2025-01-30 17:19:51', NULL),
('9e17f722-de67-4b6d-883b-c38312cba43f', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40a8-ea7a-47ac-b4b0-c6460e5970d6', '2025-01-30 17:21:16', '2025-01-30 17:21:16', NULL),
('9e17f722-e276-4dd8-b9cd-a6c2281ff10a', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40b3-7450-4de4-b91e-35c22447112c', '2025-01-30 17:21:16', '2025-01-30 17:21:16', NULL),
('9e17f722-e379-42da-aa49-c59ec5130b2b', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40bc-a571-495d-a7b7-0b0fa405f2d2', '2025-01-30 17:21:16', '2025-01-30 17:21:16', NULL),
('9e17f722-e48a-4fbb-a374-b93fe07e62ad', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40c3-9b07-4b89-8282-14b84252aca3', '2025-01-30 17:21:16', '2025-01-30 17:21:16', NULL),
('9e17f722-e5a3-4629-86d3-f2c121a6175f', NULL, '9d6e40d1-6e8e-487a-95e5-ded27d233195', '9d6e40c9-c8c6-4e8c-844c-a8593bd45869', '2025-01-30 17:21:16', '2025-01-30 17:21:16', NULL),
('9e17f758-190f-47f9-9f17-c0d6361f5314', NULL, '9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', '9d6e3cc5-cb2c-4717-ae90-efa06aa98b8c', '2025-01-30 17:21:51', '2025-01-30 17:21:51', NULL),
('9e17f758-1d43-46d2-ab5b-0bce32e35138', NULL, '9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', '9d6e3ccd-bb24-4bb8-b3cf-26f74599abd9', '2025-01-30 17:21:51', '2025-01-30 17:21:51', NULL),
('9e17f758-1e42-4e18-934e-9c662565c6b4', NULL, '9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', '9d6e3cd5-f64e-4154-8f5c-8a49d5227e89', '2025-01-30 17:21:51', '2025-01-30 17:21:51', NULL),
('9e17f758-1f38-4830-9b97-80b0362dbcc9', NULL, '9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', '9d6e3ce0-b7e4-4ffb-a69c-5ca1841d5d5a', '2025-01-30 17:21:51', '2025-01-30 17:21:51', NULL),
('9e17f7e6-175c-46f3-84f1-d85ae96055d7', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32c2-a799-4e2e-923a-8b249b51fa62', '2025-01-30 17:23:24', '2025-01-30 17:23:24', NULL),
('9e17f7e6-1a55-45c8-a8a4-a3b46d6c4d00', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32ce-3c65-4b0a-b700-f029a3cf6c54', '2025-01-30 17:23:24', '2025-01-30 17:23:24', NULL),
('9e17f7e6-1b42-49ec-8db7-3f43a04e4132', NULL, '9d6e336d-98ba-43dd-a3be-aecd7d708736', '9d6e32d7-b699-4169-bdc1-dcf866e8b7b7', '2025-01-30 17:23:24', '2025-01-30 17:23:24', NULL),
('9e17f828-1787-4929-8574-2ae5cf047cbf', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f314-49d2-4e8d-aed4-06c98c680773', '2025-01-30 17:24:08', '2025-01-30 17:24:08', NULL),
('9e17f828-1a24-49cb-b1db-31771c7ad130', NULL, '9aa9f337-8641-4309-acec-73d1d3eb0492', '9aa9f321-6c4b-4f1e-8137-70dd4f9ed1a3', '2025-01-30 17:24:08', '2025-01-30 17:24:08', NULL),
('9e17f879-3eed-4d61-95e4-89f84c1c40b9', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b53d-ee02-469f-9191-57ac2118f59f', '2025-01-30 17:25:01', '2025-01-30 17:25:01', NULL),
('9e17f879-433e-4598-b180-03a4af0f709e', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9aa9b57d-e709-4c75-8d04-6228abc70056', '2025-01-30 17:25:01', '2025-01-30 17:25:01', NULL),
('9e17f879-4453-44ea-8957-4eca41fad426', NULL, '9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', '9c7c7374-ca9a-4240-aa1b-85f6a7f2d3cc', '2025-01-30 17:25:01', '2025-01-30 17:25:01', NULL),
('9e17f8bb-3f18-433b-8266-bcc709b1be24', NULL, '9a8fb862-be46-45dd-93ac-0ef5792109dd', '9a8fb848-c828-447a-a3e8-34168fd05b96', '2025-01-30 17:25:44', '2025-01-30 17:25:44', NULL),
('9e17f8bb-4325-48da-8f6c-eade32660d99', NULL, '9a8fb862-be46-45dd-93ac-0ef5792109dd', '9d6fe8d5-8b4f-40e2-a96d-c8c409c60855', '2025-01-30 17:25:44', '2025-01-30 17:25:44', NULL),
('9e17f8ff-5ec5-48e8-88ec-6bf9b1e19697', NULL, '9a8fb642-897c-4284-b7f1-0d98463763fe', '9a92ddc5-d006-453a-9509-2bc824e6ee4a', '2025-01-30 17:26:29', '2025-01-30 17:26:29', NULL),
('9e17f8ff-614f-4865-8b62-6535fe9bb7b4', NULL, '9a8fb642-897c-4284-b7f1-0d98463763fe', '9a92ddd5-3298-48a1-aaba-98edfce6f322', '2025-01-30 17:26:29', '2025-01-30 17:26:29', NULL),
('9e17f940-c1ef-4b9f-a7d8-dc75965d0e8c', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb509-1b1a-483c-b491-9cb3afe3364d', '2025-01-30 17:27:12', '2025-01-30 17:27:12', NULL),
('9e17f940-c95a-47e0-ac01-5681d617a37d', NULL, '9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', '9a8fb512-67c1-433a-9021-242574038b6b', '2025-01-30 17:27:12', '2025-01-30 17:27:12', NULL),
('9e17f980-5153-4cfc-a68f-cf277a67e4b5', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02ef-1d1e-494e-ab42-9d3d59617051', '2025-01-30 17:27:53', '2025-01-30 17:27:53', NULL),
('9e17f980-55b4-4a4b-b4d0-2fbc8fd87bb9', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02f5-5f4c-4214-beff-d62b935d19ee', '2025-01-30 17:27:53', '2025-01-30 17:27:53', NULL),
('9e17f980-56d4-4ec0-a22a-2fff5c03a7f7', NULL, '9a8c0321-986b-4d60-9eae-de3de73ec758', '9a8c02fa-7b15-4519-b604-a761505af65c', '2025-01-30 17:27:53', '2025-01-30 17:27:53', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` char(36) NOT NULL,
  `order_code` varchar(255) NOT NULL,
  `customer_id` char(36) DEFAULT NULL,
  `total_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `date` timestamp NULL DEFAULT NULL,
  `order_type` varchar(255) NOT NULL,
  `payment_token` text DEFAULT NULL,
  `payment_status` varchar(255) DEFAULT NULL,
  `payment_response` text DEFAULT NULL,
  `payment_channel` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `customer_id`, `total_amount`, `date`, `order_type`, `payment_token`, `payment_status`, `payment_response`, `payment_channel`, `payment_type`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
('9df89966-ff59-492b-a1a0-ce218068b1c5', '032PWT15012025', '9b1036f6-e154-4922-93bb-2ba437370352', 350004.00, '2025-01-15 11:54:32', '1', '2fe648bc-b05b-4adc-acfd-2324dc419e8f', '1', '{\"status_code\":\"200\",\"status_message\":\"Success, Credit Card capture transaction is successful\",\"transaction_id\":\"f9c7476f-31cb-4ed6-be6b-70e6d1c971da\",\"order_id\":\"032PWT15012025\",\"gross_amount\":\"350004.00\",\"payment_type\":\"credit_card\",\"transaction_time\":\"2025-01-15 18:56:41\",\"transaction_status\":\"capture\",\"fraud_status\":\"accept\",\"bank\":\"bni\",\"masked_card\":\"48111111-1114\",\"card_type\":\"credit\",\"finish_redirect_url\":\"http:\\/\\/example.com?order_id=032PWT15012025&status_code=200&transaction_status=capture\"}', 'midtrans', 'credit_card', 'Testing Payment', '2025-01-15 03:08:32', '2025-01-15 11:56:56', NULL),
('9e09207f-fb89-4412-bf18-bf584d471ea4', 'XCFPWT23012025', '9b1036f6-e154-4922-93bb-2ba437370352', 250000.00, '2025-01-23 08:19:57', '1', '7535def3-7ff4-4b5c-8654-5bb4f59de4b0', '1', '{\"status_code\":\"200\",\"status_message\":\"Success, Credit Card capture transaction is successful\",\"transaction_id\":\"61647ae5-efb7-42f5-93ba-c14c91321bbe\",\"order_id\":\"XCFPWT23012025\",\"gross_amount\":\"250000.00\",\"payment_type\":\"credit_card\",\"transaction_time\":\"2025-01-23 15:21:21\",\"transaction_status\":\"capture\",\"fraud_status\":\"accept\",\"bank\":\"bni\",\"masked_card\":\"48111111-1114\",\"card_type\":\"credit\",\"finish_redirect_url\":\"http:\\/\\/example.com?order_id=XCFPWT23012025&status_code=200&transaction_status=capture\"}', 'midtrans', 'credit_card', 'Avanza', '2025-01-23 08:19:32', '2025-01-23 08:21:36', NULL),
('9e092198-593d-47fa-9e95-85302030c367', 'TQRPWT23012025', '9b1036f6-e154-4922-93bb-2ba437370352', 2379560.00, '2025-01-23 08:23:02', '1', 'f2b47ccc-8ef7-4331-809b-b5e9e034cde2', '1', '{\"status_code\":\"200\",\"status_message\":\"Success, Credit Card capture transaction is successful\",\"transaction_id\":\"3d440bd5-e236-4a32-a02d-fa9a840f005f\",\"order_id\":\"TQRPWT23012025\",\"gross_amount\":\"2379560.00\",\"payment_type\":\"credit_card\",\"transaction_time\":\"2025-01-23 15:23:24\",\"transaction_status\":\"capture\",\"fraud_status\":\"accept\",\"bank\":\"bni\",\"masked_card\":\"48111111-1114\",\"card_type\":\"credit\",\"finish_redirect_url\":\"http:\\/\\/example.com?order_id=TQRPWT23012025&status_code=200&transaction_status=capture\"}', 'midtrans', 'credit_card', 'Candi Borobudur - Pantai Sadranan - Goa Pindul', '2025-01-23 08:22:35', '2025-01-23 08:23:39', NULL),
('9e18ab32-1439-4f87-9995-4857fe088998', 'MNCPWT31012025', '9b1036f6-e154-4922-93bb-2ba437370352', 1436400.00, '2025-01-31 01:44:56', '1', NULL, NULL, NULL, 'midtrans', NULL, 'Lawang Sewu - Kota Lama Tour', '2025-01-31 01:44:45', '2025-01-31 01:44:56', NULL),
('9e18ab8d-577d-44e5-ab9b-696286efd86a', 'UL0PWT31012025', '9b1036f6-e154-4922-93bb-2ba437370352', 332500.00, '2025-01-31 01:45:52', '1', '6e6737f6-6c7a-4cdf-bea4-9e077d15c157', NULL, NULL, 'midtrans', NULL, 'Long Elf / Hiace', '2025-01-31 01:45:45', '2025-02-02 02:54:11', NULL),
('9e1cca26-85e7-43c9-b722-3a79990de338', 'UBWPWT02022025', '9b1036f6-e154-4922-93bb-2ba437370352', 332500.00, '2025-02-02 02:54:44', '1', '00f33fe8-5a2f-48db-9443-1fac0487bf18', NULL, NULL, 'midtrans', NULL, 'Long Elf / Hiace', '2025-02-02 02:54:37', '2025-02-02 02:54:50', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` char(36) NOT NULL,
  `order_id` char(36) NOT NULL,
  `entity_order` varchar(255) DEFAULT NULL,
  `entity_id` char(36) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `item_addtional_info_json` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `entity_order`, `entity_id`, `description`, `amount`, `quantity`, `date`, `created_at`, `updated_at`, `deleted_at`, `item_addtional_info_json`) VALUES
('9df95568-52b5-4cab-86d0-d75603ee6670', '9df89966-ff59-492b-a1a0-ce218068b1c5', 'App\\Models\\TourPackage', '9a8c0687-8250-425c-803b-42855468bbb5', 'Testing Payment', 1.00, 4, '2025-01-14 17:00:00', '2025-01-15 11:54:13', '2025-01-15 11:54:32', '2025-01-15 11:54:32', NULL),
('9df9557b-0c98-4c71-bd8c-78a2d632a967', '9df89966-ff59-492b-a1a0-ce218068b1c5', 'App\\Models\\CarRental', '444b367b-171d-44af-acca-a54aedfb3c47', 'Elf Shot', 350000.00, 1, '2025-01-14 17:00:00', '2025-01-15 11:54:25', '2025-01-15 11:54:32', '2025-01-15 11:54:32', NULL),
('9df95586-1cc2-452b-a598-ca57cc571837', '9df89966-ff59-492b-a1a0-ce218068b1c5', 'App\\Models\\TourPackage', '9a8c0687-8250-425c-803b-42855468bbb5', 'Testing Payment', 1.00, 4, '2025-01-14 17:00:00', '2025-01-15 11:54:32', '2025-01-15 11:54:32', NULL, NULL),
('9df95586-229e-494f-ad21-6c618267110e', '9df89966-ff59-492b-a1a0-ce218068b1c5', 'App\\Models\\CarRental', '444b367b-171d-44af-acca-a54aedfb3c47', 'Elf Shot', 350000.00, 1, '2025-01-14 17:00:00', '2025-01-15 11:54:32', '2025-01-15 11:54:32', NULL, NULL),
('9e092081-fd82-4cce-a2ab-f3950518ae0e', '9e09207f-fb89-4412-bf18-bf584d471ea4', 'App\\Models\\CarRental', '47c0b519-f8c3-41eb-a514-ad91a10b24db', 'Avanza', 250000.00, 1, '2025-01-22 17:00:00', '2025-01-23 08:19:32', '2025-01-23 08:19:57', '2025-01-23 08:19:57', NULL),
('9e0920a7-3c2b-4e7b-a988-4bce61be8c92', '9e09207f-fb89-4412-bf18-bf584d471ea4', 'App\\Models\\CarRental', '47c0b519-f8c3-41eb-a514-ad91a10b24db', 'Avanza', 250000.00, 1, '2025-01-22 17:00:00', '2025-01-23 08:19:57', '2025-01-23 08:19:57', NULL, NULL),
('9e092198-6248-4e75-b457-136494e8c173', '9e092198-593d-47fa-9e95-85302030c367', 'App\\Models\\TourPackage', '9d6e40d1-6e8e-487a-95e5-ded27d233195', 'Candi Borobudur - Pantai Sadranan - Goa Pindul', 626200.00, 4, '2025-01-29 17:00:00', '2025-01-23 08:22:35', '2025-01-23 08:23:02', '2025-01-23 08:23:02', NULL),
('9e0921c1-b9d2-42af-8bd0-a74e1923a9c2', '9e092198-593d-47fa-9e95-85302030c367', 'App\\Models\\TourPackage', '9d6e40d1-6e8e-487a-95e5-ded27d233195', 'Candi Borobudur - Pantai Sadranan - Goa Pindul', 594890.00, 4, '2025-01-29 17:00:00', '2025-01-23 08:23:02', '2025-01-23 08:23:02', NULL, NULL),
('9e18ab32-22f1-4e87-bfed-0b058e350bca', '9e18ab32-1439-4f87-9995-4857fe088998', 'App\\Models\\TourPackage', '9a8c0321-986b-4d60-9eae-de3de73ec758', 'Lawang Sewu - Kota Lama Tour', 378000.00, 4, '2025-02-06 17:00:00', '2025-01-31 01:44:45', '2025-01-31 01:44:56', '2025-01-31 01:44:56', NULL),
('9e18ab42-8f55-4110-8885-a2c4e04b2479', '9e18ab32-1439-4f87-9995-4857fe088998', 'App\\Models\\TourPackage', '9a8c0321-986b-4d60-9eae-de3de73ec758', 'Lawang Sewu - Kota Lama Tour', 359100.00, 4, '2025-02-06 17:00:00', '2025-01-31 01:44:56', '2025-01-31 01:44:56', NULL, NULL),
('9e18ab8d-5ed8-440d-8ab3-47f9ded2e73d', '9e18ab8d-577d-44e5-ab9b-696286efd86a', 'App\\Models\\CarRental', '1aefed74-db05-4102-9598-1a65721e01a2', 'Long Elf / Hiace', 350000.00, 1, '2025-01-30 17:00:00', '2025-01-31 01:45:45', '2025-01-31 01:45:52', '2025-01-31 01:45:52', NULL),
('9e18ab97-7db4-40df-9206-8aca8f3c4c09', '9e18ab8d-577d-44e5-ab9b-696286efd86a', 'App\\Models\\CarRental', '1aefed74-db05-4102-9598-1a65721e01a2', 'Long Elf / Hiace', 332500.00, 1, '2025-01-30 17:00:00', '2025-01-31 01:45:52', '2025-01-31 01:45:52', NULL, NULL),
('9e1cca26-92c6-4981-8672-6227978a6367', '9e1cca26-85e7-43c9-b722-3a79990de338', 'App\\Models\\CarRental', '1aefed74-db05-4102-9598-1a65721e01a2', 'Long Elf / Hiace', 350000.00, 1, '2025-02-01 17:00:00', '2025-02-02 02:54:37', '2025-02-02 02:54:44', '2025-02-02 02:54:44', NULL),
('9e1cca30-4d08-4862-9337-90ff5c07bf82', '9e1cca26-85e7-43c9-b722-3a79990de338', 'App\\Models\\CarRental', '1aefed74-db05-4102-9598-1a65721e01a2', 'Long Elf / Hiace', 332500.00, 1, '2025-02-01 17:00:00', '2025-02-02 02:54:44', '2025-02-02 02:54:44', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_item_passengers`
--

CREATE TABLE `order_item_passengers` (
  `id` char(36) NOT NULL,
  `order_item_id` char(36) NOT NULL,
  `customer_id` char(36) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pages`
--

CREATE TABLE `pages` (
  `id` char(36) NOT NULL,
  `key` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `body` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `lang` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pages`
--

INSERT INTO `pages` (`id`, `key`, `title`, `body`, `created_at`, `updated_at`, `deleted_at`, `lang`) VALUES
('9a1eee0a-b444-4f31-98f6-e769506a2028', 'syarat&ketentuan', 'Syarat dan Ketentuan', '<ol>\n<li>Putera Wahyu Trans Solutions adalah sebuah usaha yang bergerak di bidang agensi perjalanan yang menawarkan layanan melalui situs web <a href=\"http://www.wahyutravel.id/\" target=\"_new\">www.puterawahyu.com</a>. Selanjutnya dikenal sebagai Putera Wahyu. Persyaratan dan Ketentuan adalah perjanjian yang mengatur hubungan antara pelanggan dan Putera Wahyu, mencakup peraturan yang mengatur hak, kewajiban, tanggung jawab pelanggan dan Putera Wahyu, serta prosedur penggunaan layanan.</li>\n</ol>\n<p><strong>Ketentuan Umum</strong></p>\n<p>1.1. Dengan menggunakan layanan kami, Anda setuju untuk mematuhi dan terikat oleh syarat dan ketentuan ini.</p>\n<p>1.2.&nbsp; \"Putera Wahyu Trans Solutions\" berhak untuk mengubah syarat dan ketentuan ini tanpa pemberitahuan sebelumnya.</p>\n<p>1.3. Pelanggan adalah individu atau kelompok yang menggunakan layanan Putera Wahyu, namun tidak terbatas pada mereka yang memesan perjalanan wisata,sewa kendaraan atau sekadar mengunjungi situs web kami.</p>\n<ol>\n<li style=\"list-style-type: none;\">\n<ol>\n<li>1.4. Pemesan adalah pelanggan terdaftar yang melakukan permintaan pemesanan melalui situs Putera Wahyu.</li>\n<li>1.5. Perjalanan adalah paket perjalanan yang mencakup layanan seperti transportasi, akomodasi, dan kegiatan wisata lainnya.</li>\n</ol>\n</li>\n<li>\n<p>&nbsp;</p>\n<p><strong>Pemesanan dan Pembayaran</strong></p>\n<p>2.1. Untuk memesan paket tour atau sewa kendaraan, Anda harus melakukan pembayaran sesuai dengan jumlah yang telah ditentukan oleh Putera Wahyu Trans Solutions.</p>\n<p>2.2. Pembayaran dapat dilakukan melalui metode yang telah disediakan oleh kami pada situs web Putera wahyu.</p>\n</li>\n<li>\n<p>&nbsp;</p>\n<p><strong>Pembatalan dan Pengembalian Dana</strong></p>\n<p>3.1. Pembatalan oleh pelanggan dapat dikenakan biaya pembatalan sesuai dengan kebijakan \"Putera Wahyu Trans Solutions\". Rincian biaya pembatalan akan diberikan pada saat pelanggan mengajukan pembatalan.</p>\n<p>3.2. Pengembalian dana akan dilakukan sesuai dengan kebijakan pengembalian yang berlaku. Silakan merujuk pada kebijakan pengembalian dana untuk informasi lebih lanjut.</p>\n</li>\n<li>\n<p>&nbsp;</p>\n<p><strong>Perubahan Jadwal dan Rute</strong></p>\n<p>4.1. Putera Wahyu Trans Solutions berhak untuk mengubah jadwal dan rute tur jika diperlukan karena alasan yang tidak terduga seperti cuaca buruk, bencana alam, atau peristiwa lain yang di luar kendali.</p>\n</li>\n<li>\n<p>&nbsp;</p>\n<p><strong>Tanggung Jawab Pelanggan</strong></p>\n<p>5.1. Pelanggan bertanggung jawab untuk memastikan bahwa mereka memiliki dokumen perjalanan yang sesuai, termasuk ktp jika diperlukan.</p>\n<p>5.2. Pelanggan bertanggung jawab atas barang pribadi mereka selama tur dan perjalanan.</p>\n</li>\n<li>\n<p>&nbsp;</p>\n<p><strong>Perlindungan Privasi</strong></p>\n<p>6.1. Informasi pribadi pelanggan akan dijaga dengan kerahasiaan sesuai dengan kebijakan privasi kami.</p>\n</li>\n<li>\n<p>&nbsp;</p>\n<p><strong>Pengaduan</strong></p>\n<p>7.1. Jika Anda memiliki keluhan atau masalah selama tur, silakan sampaikan langsung kepada kami untuk penyelesaian yang cepat melalui email : <a href=\"mailto:pwtravel@puterawahyu.com\">pwtravel@puterawahyu.com</a></p>\n</li>\n<li>&nbsp;</li>\n<li>\n<p><strong>Kontak</strong></p>\n<p>9.1. Untuk informasi lebih lanjut atau pertanyaan terkait syarat dan ketentuan ini, silakan hubungi kami melalui kontak yang tertera di situs web kami.</p>\n<p>&nbsp;</p>\n</li>\n</ol>\n<p>&nbsp;</p>\n<ul>\n<li>&nbsp;</li>\n</ul>', '2023-09-13 03:38:53', '2023-11-01 05:27:51', NULL, NULL),
('9a1eee0a-be5e-42c2-a8fc-6c9843c194da', 'privacy-policy', 'Kebijakan Privasi', '<p><strong>Pengumpulan Informasi Pribadi</strong></p>\n<p>1.1. Kami dapat mengumpulkan informasi pribadi Anda, seperti nama, alamat, nomor telepon, alamat email, dan informasi lain yang relevan saat Anda menggunakan layanan kami atau berinteraksi dengan situs web kami.</p>\n<p><strong>Penggunaan Informasi</strong></p>\n<p>2.1. Informasi pribadi yang kami kumpulkan digunakan untuk menyediakan layanan pemesanan paket tour travel, mengelola akun Anda, menghubungi Anda terkait perjalanan, dan memproses pembayaran.</p>\n<p>2.2. Kami juga dapat menggunakan informasi Anda untuk memberikan pembaruan, tawaran khusus, atau informasi terkait produk dan layanan kami.</p>\n<p><strong>Keamanan Informasi</strong></p>\n<p>3.1. Kami menjaga keamanan informasi pribadi Anda dengan langkah-langkah keamanan fisik, elektronik, dan prosedural yang sesuai.</p>\n<p><strong>Pengungkapan Informasi</strong></p>\n<p>4.1. Kami tidak akan mengungkapkan informasi pribadi Anda kepada pihak ketiga tanpa izin Anda, kecuali jika diwajibkan oleh hukum.</p>\n<p><strong>Akses dan Kontrol Informasi</strong></p>\n<p>5.1. Anda memiliki hak untuk mengakses, memperbarui, dan mengoreksi informasi pribadi Anda. Jika Anda ingin melakukan hal ini, silakan hubungi kami melalui kontak yang tersedia di situs web kami.</p>\n<p><strong>Cookie dan Teknologi Pelacakan</strong></p>\n<p>6.1. Situs web kami dapat menggunakan cookie dan teknologi pelacakan serupa untuk meningkatkan pengalaman pengguna. Anda dapat mengatur preferensi cookie melalui pengaturan peramban Anda.</p>\n<p><strong>Perubahan dalam Kebijakan Privasi</strong></p>\n<p>7.1. Kebijakan Privasi ini dapat diperbarui dari waktu ke waktu. Perubahan tersebut akan diumumkan di situs web kami.</p>\n<p><strong>Kontak</strong></p>\n<p>8.1. Jika Anda memiliki pertanyaan atau kekhawatiran terkait Kebijakan Privasi ini, silakan hubungi kami melalui kontak yang tercantum di situs web kami.</p>', '2023-09-13 03:38:53', '2024-07-29 07:37:00', NULL, NULL),
('9a1eee0a-e1ae-4590-a240-a80a5d083c5f', 'tentangkami', 'Tentang Kami', '<p dir=\"ltr\"><strong>Masih Dalam Pengembangan.</strong></p>', '2023-09-13 03:38:53', '2023-10-13 17:32:10', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` char(36) NOT NULL,
  `label` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `permissions`
--

INSERT INTO `permissions` (`id`, `label`, `name`, `created_at`, `updated_at`) VALUES
('045a4514-2c0c-4770-8a70-af9785afac5a', 'View Booking', 'view-booking', NULL, NULL),
('060066ae-f89e-4e24-88e5-a6f6053ec844', 'Update Role', 'update-role', NULL, NULL),
('06109562-c1d7-4686-8a2a-41d869d75aa4', 'View FAQ', 'view-faq', NULL, NULL),
('0f06c6d8-f5f5-48bc-a97d-950555c93e7c', 'View Post', 'view-post', NULL, NULL),
('0f744e03-788c-4aa0-9056-8f8a741b73c2', 'View Page', 'view-page', NULL, NULL),
('10f96f22-ef8f-42be-85de-21758bb56656', 'View Gallery', 'view-gallery', NULL, NULL),
('174b86d7-a0b9-4f6c-993c-8626cff024ef', 'View Tour Package', 'view-tour-package', NULL, NULL),
('1add8ea6-2b33-47f2-8dfb-a16034cc1024', 'View Gallery', 'view-gallery', NULL, NULL),
('1b85dfe9-d0a6-4bd2-9924-cbd4e6c1e410', 'View Unavailable Date', 'view-unavailable-date', NULL, NULL),
('1bc71360-8bb1-4cf9-aaf9-9baebb3097a7', 'View Car Rental', 'view-car-rental', NULL, NULL),
('245efdc9-a72e-4d7e-aeae-ad4667e6b6e9', 'Create Role', 'create-role', NULL, NULL),
('25d80b45-91e4-4892-a62d-c553c5d9aad4', 'View Order', 'view-order', NULL, NULL),
('2bcb3e9b-6c97-4f54-8e00-3afb2087aa5e', 'Update User', 'update-user', NULL, NULL),
('2c7040b7-1002-40c9-802a-a7f6739091b5', 'View Unavailable Date', 'view-unavailable-date', NULL, NULL),
('3445cbde-dbe0-45f3-a8a7-eb5e36cfcf5d', 'View Car Rental', 'view-car-rental', NULL, NULL),
('35873597-780c-49ee-a82c-690127efea7c', 'View Tag', 'view-tag', NULL, NULL),
('39bb0f1a-b7f9-498d-b143-9d6eb8003b53', 'View Dashboard', 'view-dashboard', NULL, NULL),
('42f1cca0-ac84-4185-a42c-2ca25fdb0773', 'View Unavailable Date', 'view-unavailable-date', NULL, NULL),
('51b79170-44d6-40d8-9ef1-0594f6dc77dd', 'View FAQ', 'view-faq', NULL, NULL),
('53393316-cebd-472d-9804-0f2a2886854d', 'View Booking', 'view-booking', NULL, NULL),
('559f31ea-1b63-4cdd-bb6b-76d4f9091567', 'View Customer', 'view-customer', NULL, NULL),
('56d623e3-6354-44b9-a286-e526637e62a8', 'View User', 'view-user', NULL, NULL),
('58adad35-402b-473c-8b74-952ad7beb007', 'Create User', 'create-user', NULL, NULL),
('5f2927ed-37f0-455f-82f7-c8934337dbbc', 'View Car Rental', 'view-car-rental', NULL, NULL),
('67657a0e-3c93-44fe-9b36-401740fe78b8', 'View FAQ', 'view-faq', NULL, NULL),
('67d0abb8-5bf1-491b-9667-a3aa85524a2d', 'View Setting', 'view-setting', NULL, NULL),
('68f7c7f4-1d9c-453e-8576-57d1f98ec453', 'View Order', 'view-order', NULL, NULL),
('698f43c9-65aa-42a4-8eea-f091c8aaa69a', 'View Dashboard', 'view-dashboard', NULL, NULL),
('6e61b23a-73fc-4d2f-b216-cca37ea63905', 'View Customer', 'view-customer', NULL, NULL),
('70acf244-d909-4b5f-9dc5-d5ddad33b9b8', 'View Page', 'view-page', NULL, NULL),
('730eabc7-2cc2-4a45-a612-814884963f5c', 'View Post', 'view-post', NULL, NULL),
('793fcdda-76aa-47c4-bf82-0490ea619677', 'View Dashboard', 'view-dashboard', NULL, NULL),
('795547ec-675f-4fd7-a368-63c5a353ed9e', 'View Tour Package', 'view-tour-package', NULL, NULL),
('7a1e410d-ef0e-4a67-a4d7-5c96492b67b0', 'View Tour Package', 'view-tour-package', NULL, NULL),
('801fc60c-85a1-484f-b3b9-426bb6a15994', 'Update Car Rental', 'update-car-rental', NULL, NULL),
('856ce6a8-f2a9-4dba-87ff-47a5aeeb1123', 'View Tag', 'view-tag', NULL, NULL),
('8875b1df-df5f-45a5-b7ff-34dcb88e9f36', 'View Order', 'view-order', NULL, NULL),
('88d7989a-f2d1-4074-969b-43a47930d143', 'View Page', 'view-page', NULL, NULL),
('8e5da746-9f26-4bc2-9fe8-1b942f01cace', 'View Role', 'view-role', NULL, NULL),
('93851312-fc48-49d9-95a5-9bc8e2479d3b', 'View Gallery', 'view-gallery', NULL, NULL),
('95f9ed00-41a2-472c-a69e-ace12c55debb', 'Delete Post', 'delete-post', NULL, NULL),
('96d2c93e-d417-41df-9ebf-d4dea39e9474', 'View Setting', 'view-setting', NULL, NULL),
('99ca29df-acde-4dff-b229-f1020b656bdd', 'Delete Unavailable Date', 'delete-unavailable-date', NULL, NULL),
('9b1bfa44-b08a-4562-9b75-60f216c3f2be', 'View Car Rental', 'view-car-rental', NULL, NULL),
('9de514a7-5876-4810-9e8f-631ae14509d6', 'Create Unavailable Date', 'create-unavailable-date', NULL, NULL),
('a4a8d3c8-72e3-41b2-b73d-9bb79516eea2', 'View Order', 'view-order', NULL, NULL),
('a4ee6231-2318-4998-becf-da67b83ebf3c', 'View Gallery', 'view-gallery', NULL, NULL),
('a78099ad-740d-42d5-a39c-57011d139f56', 'Delete Page', 'delete-page', NULL, NULL),
('a97bd747-42a9-4aca-a162-a504376ec2d4', 'Update Tour Package', 'update-tour-package', NULL, NULL),
('aa825f76-8e4b-4f99-929e-e1985922dff2', 'Create Tour Package', 'create-tour-package', NULL, NULL),
('ab29e05d-fea7-452c-ad15-8941045e5734', 'View Booking', 'view-booking', NULL, NULL),
('b0e0a3bd-7c94-44ad-a11b-8d3a92b91a8e', 'Delete Role', 'delete-role', NULL, NULL),
('b1ba872b-8278-4a86-ad2c-0de165077404', 'View Post', 'view-post', NULL, NULL),
('b26019a8-0be4-41ea-a498-db7e0844d960', 'View Setting', 'view-setting', NULL, NULL),
('b2b7e2f0-13c5-46d0-9263-0e95af8a4cf9', 'Create Car Rental', 'create-car-rental', NULL, NULL),
('b2c25948-8a09-4582-82c7-c491524cc490', 'Create Booking', 'create-booking', NULL, NULL),
('b435287e-84c4-4e2f-ae47-133ead6ec954', 'Update Page', 'update-page', NULL, NULL),
('b5ec4d79-1658-4a33-9ce2-578e6f50019c', 'Update Booking', 'update-booking', NULL, NULL),
('b7c93d3b-645e-4fbc-97ea-a945fefe9b86', 'View FAQ', 'view-faq', NULL, NULL),
('b7f980a4-0c5e-4c06-adff-e497c18f0f1e', 'View User', 'view-user', NULL, NULL),
('c0d23660-12ea-4026-8a94-8c1a4cbb1072', 'Update Order', 'update-order', NULL, NULL),
('c22caf63-6161-42c4-b596-b1e229da266e', 'Delete Gallery', 'delete-gallery', NULL, NULL),
('c4425a04-23f8-4c88-a0e4-08d9770f7e10', 'Update Gallery', 'update-gallery', NULL, NULL),
('c45c4ca9-1422-483a-9f67-139fd0dcb49c', 'View Tag', 'view-tag', NULL, NULL),
('ca18bbf0-916b-42c9-b692-705efa7e2796', 'Delete Tour Package', 'delete-tour-package', NULL, NULL),
('ce433db7-5899-4bfe-8c5e-e29169cd4b05', 'Create Gallery', 'create-gallery', NULL, NULL),
('d44c4e8b-b5fd-4605-98ec-2ebd141d04d9', 'Delete Booking', 'delete-booking', NULL, NULL),
('d4648448-0f91-41b8-bf21-71c846ed2e4d', 'Create Page', 'create-page', NULL, NULL),
('d5ae55d5-031a-4e35-8308-0ac0483e6d1f', 'Create FAQ', 'create-faq', NULL, NULL),
('d5e5dfd3-0af1-490b-aa51-699ee5f419a4', 'View Tag', 'view-tag', NULL, NULL),
('d7bc4865-ed5b-410b-9564-4793c8170cc5', 'Update Unavailable Date', 'update-unavailable-date', NULL, NULL),
('d9e03a17-cc15-4aac-84cb-541ededdb09e', 'View Post', 'view-post', NULL, NULL),
('db22a326-f650-4a5d-85b3-f6e9639c098e', 'Delete Car Rental', 'delete-car-rental', NULL, NULL),
('ddb3da17-d15b-454a-afa1-c0dfb417259e', 'View User', 'view-user', NULL, NULL),
('debdd9df-b386-4f28-86be-726f8105b547', 'Update Post', 'update-post', NULL, NULL),
('deec6423-554c-46eb-ad28-e926dbca0c7c', 'View Dashboard', 'view-dashboard', NULL, NULL),
('def34d99-87bc-44e1-93b3-26beb0a4081d', 'View Tour Package', 'view-tour-package', NULL, NULL),
('df776e32-089a-45e7-86d7-9d3e55e93513', 'View Setting', 'view-setting', NULL, NULL),
('e0064f74-6466-49a9-ae1a-d6e74f73631f', 'Update Customer', 'update-customer', NULL, NULL),
('e38e039b-9057-4c08-bcdb-1e03d110bca7', 'View Customer', 'view-customer', NULL, NULL),
('e5be8d70-d7c1-4538-90b4-27ddbc986e05', 'View Customer', 'view-customer', NULL, NULL),
('e747b19d-c46b-4272-b669-7c707f425129', 'View Unavailable Date', 'view-unavailable-date', NULL, NULL),
('e7fc9827-a59a-42ba-8cd0-fd677fb9abf3', 'Create Post', 'create-post', NULL, NULL),
('e85d4130-8430-4f2c-85c3-b263f89e3afa', 'Delete FAQ', 'delete-faq', NULL, NULL),
('e8f7561d-46c2-42c5-9d60-7fd58eec197a', 'Delete Customer', 'delete-customer', NULL, NULL),
('eb94cb11-203c-44c3-8f41-af35fed32a78', 'Update Tag', 'update-tag', NULL, NULL),
('eb960bd2-b3e6-48b7-9e97-49fa8d244c6b', 'Delete Order', 'delete-order', NULL, NULL),
('ed550bfd-675a-417a-992f-4e5d803257e5', 'Update FAQ', 'update-faq', NULL, NULL),
('efc6d104-2500-407a-938a-32bf4268c4d6', 'Update Setting', 'update-setting', NULL, NULL),
('f0fa9358-25a6-4219-b1cc-5e55ed0f6cf8', 'Delete User', 'delete-user', NULL, NULL),
('f2807d8c-b37e-4f87-87d4-a6e2f82bba66', 'Create Tag', 'create-tag', NULL, NULL),
('f29534e9-d0e3-46fd-86cd-e3c417f355ae', 'View Page', 'view-page', NULL, NULL),
('f9123998-19ea-4160-87d5-3f65572c7ef3', 'Create Customer', 'create-customer', NULL, NULL),
('f9f02ad8-5795-4850-ba19-c6dd82926ca4', 'Delete Tag', 'delete-tag', NULL, NULL),
('fab5bb13-9ed6-4268-b872-aa743feac4bf', 'View User', 'view-user', NULL, NULL),
('fd21ecf5-8d28-4072-b907-af5c864279f0', 'Create Order', 'create-order', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `posts`
--

CREATE TABLE `posts` (
  `id` char(36) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `cover_image` varchar(255) NOT NULL,
  `is_publish` smallint(6) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `original_id` char(36) DEFAULT NULL,
  `lang` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `posts`
--

INSERT INTO `posts` (`id`, `slug`, `title`, `cover_image`, `is_publish`, `created_at`, `updated_at`, `deleted_at`, `original_id`, `lang`) VALUES
('9de78683-0474-4ad4-bbb8-065012e3668a', 'edisi-baru', 'EDISI BARU!', 'uploads/VyxHLDM6cNK6VG7M6t2UiTTHDmpxuiPPJfXlTRAG.png', 1, '2025-01-06 15:26:37', '2025-01-06 15:26:37', NULL, NULL, NULL),
('9de786b3-9231-4905-ac74-78d14cac2b8e', 'promo-terbaru', 'PROMO TERBARU!!', 'uploads/49g65XldeKFM4T2nZJA5pLOHhpDxgFwUJZu639nm.png', 1, '2025-01-06 15:27:09', '2025-01-06 15:27:09', NULL, NULL, NULL),
('9de786d9-5dac-4828-97f9-f8d153c2a758', 'edisi-terbaru-solo', 'EDISI TERBARU SOLO!!', 'uploads/5l9Gl6KmRUsYtTzsjtvu5Y08r7DlxJIyWAYHKvq5.png', 1, '2025-01-06 15:27:33', '2025-01-06 15:27:33', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
('9a1eee09-89dc-433e-b5a7-c0a07ef6cfd1', 'admin', '2023-09-13 03:38:53', '2024-12-01 07:50:31', '2024-12-01 07:50:31'),
('9d9b06cc-a5ef-4d28-90ca-0db86e7c0881', 'admin', '2024-11-29 14:46:36', '2024-12-19 07:08:04', '2024-12-19 07:08:04'),
('9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'Admin', '2024-12-18 10:06:19', '2024-12-19 07:08:13', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` char(36) NOT NULL,
  `role_id` char(36) NOT NULL,
  `permission_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
('9dc0db44-ae98-4e0a-8c5f-63a1ce17cc49', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '045a4514-2c0c-4770-8a70-af9785afac5a', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-aefb-4130-9fd6-051cc676b819', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '06109562-c1d7-4686-8a2a-41d869d75aa4', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-af41-4ca6-a4b6-d245a62d9c9f', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '0f06c6d8-f5f5-48bc-a97d-950555c93e7c', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-af86-4b1b-b36a-35cfac85e80d', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '0f744e03-788c-4aa0-9056-8f8a741b73c2', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-afcc-4add-a41a-867fe3b92edb', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '174b86d7-a0b9-4f6c-993c-8626cff024ef', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b012-4551-8aee-cba384249fd0', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '1b85dfe9-d0a6-4bd2-9924-cbd4e6c1e410', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b057-4284-8844-984c1a1faae8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '1bc71360-8bb1-4cf9-aaf9-9baebb3097a7', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b09b-46fc-912e-88f858fd06d8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '25d80b45-91e4-4892-a62d-c553c5d9aad4', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b0e1-4053-8c19-88a2b5d57321', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '2c7040b7-1002-40c9-802a-a7f6739091b5', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b127-4974-a058-32a72c4b7f08', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '3445cbde-dbe0-45f3-a8a7-eb5e36cfcf5d', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b16b-43f3-92e6-ca27ed076131', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '39bb0f1a-b7f9-498d-b143-9d6eb8003b53', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b1b0-4cc2-953e-a330b731658f', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '42f1cca0-ac84-4185-a42c-2ca25fdb0773', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b1f5-485f-bf30-27c3f7019ece', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '51b79170-44d6-40d8-9ef1-0594f6dc77dd', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b23a-4eb8-a8a0-8b30b35ad4fa', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '53393316-cebd-472d-9804-0f2a2886854d', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b27f-44a5-b752-d3c21e4dfae2', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '559f31ea-1b63-4cdd-bb6b-76d4f9091567', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b2c4-4124-a7a3-f7c95fe770d9', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '5f2927ed-37f0-455f-82f7-c8934337dbbc', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b309-4590-a032-2d9013f89ff2', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '67657a0e-3c93-44fe-9b36-401740fe78b8', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b350-4a76-9d75-2f5856f94923', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '67d0abb8-5bf1-491b-9667-a3aa85524a2d', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b395-484a-b2ff-6989d21df8f8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '68f7c7f4-1d9c-453e-8576-57d1f98ec453', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b3d9-44a4-8742-c26c0df432ee', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '698f43c9-65aa-42a4-8eea-f091c8aaa69a', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b41e-4848-8077-370f9d6ed3cf', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '6e61b23a-73fc-4d2f-b216-cca37ea63905', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b462-44c1-b9ff-625c789d323a', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '70acf244-d909-4b5f-9dc5-d5ddad33b9b8', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b4a8-45e4-ba41-68fa37302c2c', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '730eabc7-2cc2-4a45-a612-814884963f5c', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b4ed-4103-9e39-fb0734ea60b1', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '793fcdda-76aa-47c4-bf82-0490ea619677', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b532-4719-979d-56040b237285', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '795547ec-675f-4fd7-a368-63c5a353ed9e', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b578-498b-9d09-350dfa486807', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '7a1e410d-ef0e-4a67-a4d7-5c96492b67b0', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b5bd-4b05-8b1c-fe4e7d5ea6a1', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '801fc60c-85a1-484f-b3b9-426bb6a15994', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b602-4bd8-a8ea-ef0913dad9e5', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '8875b1df-df5f-45a5-b7ff-34dcb88e9f36', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b648-4666-b181-76f2a48f1c37', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '88d7989a-f2d1-4074-969b-43a47930d143', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b68c-4b53-bf7a-cb3f68f2c143', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '95f9ed00-41a2-472c-a69e-ace12c55debb', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b6d2-47be-9ad2-c4dbdb974af3', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '96d2c93e-d417-41df-9ebf-d4dea39e9474', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b717-4446-a78e-f7fcda3a5e1d', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '99ca29df-acde-4dff-b229-f1020b656bdd', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b75b-4b39-8770-0cd1021733c7', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '9b1bfa44-b08a-4562-9b75-60f216c3f2be', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b7a1-4f51-8e05-661242f9b9d7', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '9de514a7-5876-4810-9e8f-631ae14509d6', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b7e6-411d-a402-c6c7f3c33b24', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'a4a8d3c8-72e3-41b2-b73d-9bb79516eea2', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b830-47a6-bb91-1d1ad0a25981', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'a78099ad-740d-42d5-a39c-57011d139f56', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b8c2-4fa7-a15b-d02c07cb72a4', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'a97bd747-42a9-4aca-a162-a504376ec2d4', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b907-4676-b26f-4f8c9cd9253a', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'aa825f76-8e4b-4f99-929e-e1985922dff2', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b94b-4cec-ab94-4af74daa1347', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'ab29e05d-fea7-452c-ad15-8941045e5734', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b990-45c8-a948-b1be35701c18', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b1ba872b-8278-4a86-ad2c-0de165077404', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-b9d5-440f-9872-37b976675488', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b26019a8-0be4-41ea-a498-db7e0844d960', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-ba1a-4fee-a967-d424d1305047', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b2b7e2f0-13c5-46d0-9263-0e95af8a4cf9', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-ba5e-48fe-ac04-fad6aea2e5c1', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b2c25948-8a09-4582-82c7-c491524cc490', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-baa3-431c-9c16-a3cc208f82a8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b435287e-84c4-4e2f-ae47-133ead6ec954', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bae9-4bc7-98de-0231a386ab74', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b5ec4d79-1658-4a33-9ce2-578e6f50019c', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bb2d-44d8-a63a-39d5bc07baa2', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b7c93d3b-645e-4fbc-97ea-a945fefe9b86', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bb72-4945-9baf-70ed2f217565', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'c0d23660-12ea-4026-8a94-8c1a4cbb1072', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bbba-4042-80d4-9c06a7d9bf04', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'ca18bbf0-916b-42c9-b692-705efa7e2796', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bc07-48c1-97ec-463fab5b6d17', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd44c4e8b-b5fd-4605-98ec-2ebd141d04d9', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bc4d-4545-8bf5-16702e01e48e', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd4648448-0f91-41b8-bf21-71c846ed2e4d', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bc90-4d5f-abca-0fff76294482', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd5ae55d5-031a-4e35-8308-0ac0483e6d1f', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bcd2-4cb5-a313-2be27fbee675', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd7bc4865-ed5b-410b-9564-4793c8170cc5', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bd16-40bf-8fb5-22ac303529e9', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd9e03a17-cc15-4aac-84cb-541ededdb09e', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bd5a-4e11-840e-cb7b4466a486', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'db22a326-f650-4a5d-85b3-f6e9639c098e', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bd9c-4789-ada2-125353ce9f73', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'debdd9df-b386-4f28-86be-726f8105b547', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bddf-4877-b46b-b288c7cc731f', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'deec6423-554c-46eb-ad28-e926dbca0c7c', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-be22-4610-8d9f-08f1ec261a1f', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'def34d99-87bc-44e1-93b3-26beb0a4081d', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-be64-4cd3-8d8c-6de683b48b0d', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'df776e32-089a-45e7-86d7-9d3e55e93513', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bea9-4279-9843-6b8212668119', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e0064f74-6466-49a9-ae1a-d6e74f73631f', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-beed-4db0-bafd-0e2ea893a8f6', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e38e039b-9057-4c08-bcdb-1e03d110bca7', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bf30-4e7a-b535-d8b2dd24ceb6', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e5be8d70-d7c1-4538-90b4-27ddbc986e05', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bf73-461a-8a87-21f4a12723a6', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e747b19d-c46b-4272-b669-7c707f425129', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bfb5-4a3d-bf9b-17c7bea55f76', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e7fc9827-a59a-42ba-8cd0-fd677fb9abf3', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-bff8-4699-afa0-252055542b64', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e85d4130-8430-4f2c-85c3-b263f89e3afa', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-c035-48e1-8a97-9f1ccd061874', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e8f7561d-46c2-42c5-9d60-7fd58eec197a', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-c071-418a-9c88-febe60fb624c', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'eb960bd2-b3e6-48b7-9e97-49fa8d244c6b', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-c0ab-4da6-ba3c-98c3b4f028e2', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'ed550bfd-675a-417a-992f-4e5d803257e5', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-c0e6-4c69-abc1-bc4a570548f5', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'efc6d104-2500-407a-938a-32bf4268c4d6', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-c120-4f86-8d56-18cb605b3d85', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'f29534e9-d0e3-46fd-86cd-e3c417f355ae', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-c15b-4dc0-9a0a-d4998ca990af', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'f9123998-19ea-4160-87d5-3f65572c7ef3', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc0db44-c198-4204-8c26-e7c3373e0edc', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'fd21ecf5-8d28-4072-b907-af5c864279f0', '2024-12-18 10:06:19', '2024-12-19 07:08:13', '2024-12-19 07:08:13'),
('9dc29e8f-2a98-4e33-b916-8dead6e2c0aa', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '045a4514-2c0c-4770-8a70-af9785afac5a', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2bf9-4f22-bddf-b53f34ff93bc', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '06109562-c1d7-4686-8a2a-41d869d75aa4', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2c39-4d9d-ac27-a948e0da5b4c', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '0f06c6d8-f5f5-48bc-a97d-950555c93e7c', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2c75-41cc-a5c4-736a15026396', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '0f744e03-788c-4aa0-9056-8f8a741b73c2', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2caf-4191-9ed7-8777e6f9631b', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '174b86d7-a0b9-4f6c-993c-8626cff024ef', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2cea-43f8-9be5-211477a875e8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '1b85dfe9-d0a6-4bd2-9924-cbd4e6c1e410', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2d25-4476-b063-c1ffe62b1779', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '1bc71360-8bb1-4cf9-aaf9-9baebb3097a7', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2d5e-4488-897a-cab4b2eaccd3', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '25d80b45-91e4-4892-a62d-c553c5d9aad4', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2d98-41ce-97b4-693649bdde8d', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '2c7040b7-1002-40c9-802a-a7f6739091b5', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2dd2-4442-8e32-27e830d94d2e', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '3445cbde-dbe0-45f3-a8a7-eb5e36cfcf5d', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2e0c-4bcc-b12d-a04037ad164c', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '39bb0f1a-b7f9-498d-b143-9d6eb8003b53', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2e45-44a1-848a-c2c8d4516b32', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '42f1cca0-ac84-4185-a42c-2ca25fdb0773', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2e7f-4956-967b-e67c41c09a46', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '51b79170-44d6-40d8-9ef1-0594f6dc77dd', '2024-12-19 07:08:13', '2024-12-19 07:08:13', NULL),
('9dc29e8f-2eb9-4278-8657-c46cacee1594', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '53393316-cebd-472d-9804-0f2a2886854d', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-2ef2-4c24-afff-b78f06d55cb7', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '559f31ea-1b63-4cdd-bb6b-76d4f9091567', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-2f2c-4d4c-8bc6-e56288584337', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '5f2927ed-37f0-455f-82f7-c8934337dbbc', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-2f65-4fd1-b711-2bf489371118', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '67657a0e-3c93-44fe-9b36-401740fe78b8', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-2f9f-40c5-a090-a701e5552174', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '67d0abb8-5bf1-491b-9667-a3aa85524a2d', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-2fd8-45d6-b5ac-89b1c4188ae8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '68f7c7f4-1d9c-453e-8576-57d1f98ec453', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3012-494e-8d52-048a448089c7', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '698f43c9-65aa-42a4-8eea-f091c8aaa69a', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-304c-46b8-a371-db7ea78cea8c', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '6e61b23a-73fc-4d2f-b216-cca37ea63905', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3085-45af-bc90-c879bfe03e83', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '70acf244-d909-4b5f-9dc5-d5ddad33b9b8', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-30c0-4789-bd88-256e769db9d5', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '730eabc7-2cc2-4a45-a612-814884963f5c', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-30f9-4192-8a9a-c32c04adb8f9', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '793fcdda-76aa-47c4-bf82-0490ea619677', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3133-4010-8628-e2cbf4a59a9b', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '795547ec-675f-4fd7-a368-63c5a353ed9e', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-316c-4f47-946c-06e289914c0d', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '7a1e410d-ef0e-4a67-a4d7-5c96492b67b0', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-31a6-46ef-8a61-8eb8051e31db', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '801fc60c-85a1-484f-b3b9-426bb6a15994', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-31df-4e98-8068-8a317a5d397e', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '8875b1df-df5f-45a5-b7ff-34dcb88e9f36', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3218-46a6-8436-155c8d92843f', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '88d7989a-f2d1-4074-969b-43a47930d143', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3253-4ead-ba19-400bbfe8e538', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '95f9ed00-41a2-472c-a69e-ace12c55debb', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-328b-44f7-9ff2-781859eca5f0', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '96d2c93e-d417-41df-9ebf-d4dea39e9474', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-32cd-4e3a-bfd6-fcddf0fe9184', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '99ca29df-acde-4dff-b229-f1020b656bdd', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-330c-43dc-b076-34e7659e1831', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '9b1bfa44-b08a-4562-9b75-60f216c3f2be', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3347-4fce-8461-fc1cac698b20', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', '9de514a7-5876-4810-9e8f-631ae14509d6', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3383-4a42-b42f-753d8b68186a', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'a4a8d3c8-72e3-41b2-b73d-9bb79516eea2', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-33be-4fac-a442-d31e8df18383', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'a78099ad-740d-42d5-a39c-57011d139f56', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-33fa-4e35-927a-2b857b3fc3b8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'a97bd747-42a9-4aca-a162-a504376ec2d4', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3436-4cb7-b34f-c299493d692f', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'aa825f76-8e4b-4f99-929e-e1985922dff2', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3472-4ad4-be15-9d5b0ad1e3ab', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'ab29e05d-fea7-452c-ad15-8941045e5734', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-34ad-481a-b9bf-db2df3cbdd67', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b1ba872b-8278-4a86-ad2c-0de165077404', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-34e8-4f2d-abfb-d79521369aff', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b26019a8-0be4-41ea-a498-db7e0844d960', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3524-4ddd-8cc9-a5fc53f43e60', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b2b7e2f0-13c5-46d0-9263-0e95af8a4cf9', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-355f-43ec-9391-a62c31fda0a7', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b2c25948-8a09-4582-82c7-c491524cc490', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-35a0-491b-aca1-9022ecc676a2', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b435287e-84c4-4e2f-ae47-133ead6ec954', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-35de-4a2f-a733-348bc689d0ed', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b5ec4d79-1658-4a33-9ce2-578e6f50019c', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-361a-4190-a2ca-8fe56e7f04a4', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'b7c93d3b-645e-4fbc-97ea-a945fefe9b86', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3655-4264-9f3d-1e20fcecedb1', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'c0d23660-12ea-4026-8a94-8c1a4cbb1072', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3690-47e9-861e-0dfd7cad466e', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'ca18bbf0-916b-42c9-b692-705efa7e2796', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-36cb-45e9-85c5-8d60ab73369e', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd44c4e8b-b5fd-4605-98ec-2ebd141d04d9', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3706-488a-b9ae-d42058f2b1f1', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd4648448-0f91-41b8-bf21-71c846ed2e4d', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3741-4513-ad7f-0a1fb67cd5ed', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd5ae55d5-031a-4e35-8308-0ac0483e6d1f', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-377c-4a0a-b66b-857cc15c44d9', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd7bc4865-ed5b-410b-9564-4793c8170cc5', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-37b7-461b-9177-a63cae6aae98', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'd9e03a17-cc15-4aac-84cb-541ededdb09e', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-37f2-4a0e-b94a-02f64fcfa653', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'db22a326-f650-4a5d-85b3-f6e9639c098e', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-382d-4607-b0f4-232adc1d74f0', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'debdd9df-b386-4f28-86be-726f8105b547', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3868-4b05-9d7a-5c9a89b5983f', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'deec6423-554c-46eb-ad28-e926dbca0c7c', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3976-4aa6-9739-a2e04305e9b8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'def34d99-87bc-44e1-93b3-26beb0a4081d', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-39b8-4c2d-84e1-bbddb81f5d6e', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'df776e32-089a-45e7-86d7-9d3e55e93513', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-39f6-4f70-a207-a8daa21551b8', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e0064f74-6466-49a9-ae1a-d6e74f73631f', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3a32-41a2-aadd-7560cb0f8d76', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e38e039b-9057-4c08-bcdb-1e03d110bca7', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3a6e-4388-9921-f24db2d644c4', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e5be8d70-d7c1-4538-90b4-27ddbc986e05', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3aa9-467a-a7c4-c861a1714cef', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e747b19d-c46b-4272-b669-7c707f425129', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3ae4-456e-bf6d-5f1b7154befe', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e7fc9827-a59a-42ba-8cd0-fd677fb9abf3', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3b1e-48bf-a9c8-45cf1ad962c0', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e85d4130-8430-4f2c-85c3-b263f89e3afa', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3b59-4e74-b2b2-e7599b5f6825', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'e8f7561d-46c2-42c5-9d60-7fd58eec197a', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3b93-4171-9b71-3fda109f82c5', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'eb960bd2-b3e6-48b7-9e97-49fa8d244c6b', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3bcd-4d95-b4d4-0a35db82dc45', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'ed550bfd-675a-417a-992f-4e5d803257e5', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3c07-48fb-86af-8ee6f9d5a488', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'efc6d104-2500-407a-938a-32bf4268c4d6', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3c41-4f95-baeb-f741353d9793', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'f29534e9-d0e3-46fd-86cd-e3c417f355ae', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3c7c-470c-9b71-d55a246f4f07', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'f9123998-19ea-4160-87d5-3f65572c7ef3', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL),
('9dc29e8f-3cb5-4057-a1c9-bffde520b762', '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', 'fd21ecf5-8d28-4072-b907-af5c864279f0', '2024-12-19 07:08:14', '2024-12-19 07:08:14', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` char(36) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `type` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `label`, `deleted_at`, `created_at`, `updated_at`) VALUES
('2e5c10ea-927e-448e-b023-85979f68e080', 'midtrans_logo', 'http://127.0.0.1:8000/images/midtrans_logo.png', 'image', 'Midtrans Logo', NULL, NULL, '2024-12-18 09:38:12'),
('39c8d753-5733-463b-a097-bb37a261f31f', 'G_SITE_LOGO', 'uploads/vv1mSaUaOGW7vbJapao0V9ZmC7PX06zsNlUCgjIr.png', 'image', 'Site Logo', NULL, NULL, '2023-11-10 06:47:17'),
('3a36b614-db7f-49c7-bc0a-501deb7642ce', 'G_SITE_META_DESC', 'description here', 'textarea', 'Site Meta', NULL, NULL, '2024-07-17 05:42:10'),
('3e3100ed-85bc-49f2-8920-92eb6c1ef3da', 'midtrans_client_key', 'SB-Mid-client-9XakrkjMEtUIep-j', 'text', 'Midtrans Client Key', NULL, NULL, '2024-12-18 09:38:12'),
('713d601c-cba6-485a-a8e6-9d6e7b2664a7', 'G_LANDING_SLIDE_2', 'uploads/q1vqg1KjcrNU8LkrHJEe4Mvgxm51weEJWGnMPADn.png', 'image', 'SLIDE 2', NULL, NULL, '2023-10-13 17:29:50'),
('71600995-c572-470b-99de-10e49a0e9872', 'G_WHATSAPP_URL', 'https://wa.me/6285729120777', 'text', 'Whatsapp Url', NULL, NULL, '2024-11-08 09:11:45'),
('80ca2319-42c6-487b-9d72-72cfeb4f48f8', 'G_SITE_ADDRESS', 'Jalan Wahyu II No.28 Kelurahan Kebokura, Kec. Sumpiuh, Kabupaten Banyumas, Jawa Tengah 53195', 'textarea', 'Site Address', NULL, NULL, '2024-11-08 09:11:45'),
('824875b7-7501-457f-a8f2-222d5a52e604', 'midtrans_server_key', 'SB-Mid-server-MfkxvMqnp7czRJ60sPDMmYcX', 'text', 'Midtrans Server Key', NULL, NULL, '2024-12-18 09:38:12'),
('8dfd27e9-ffb5-4f3c-a4a4-e25a553b1575', 'G_LANDING_SLIDE_1', 'uploads/63JDQk3SiLqju5ErLx9BJmNnvhB87adUHWa1bp2t.png', 'image', 'SLIDE 1', NULL, NULL, '2023-10-13 17:29:49'),
('ca6f60fe-8e00-4ddf-8c38-52502a71074a', 'G_SITE_META_KEYWORD', 'keyword here', 'textarea', 'Site Keyword', NULL, NULL, '2024-07-17 05:42:10'),
('f191fb14-dbd3-4482-96eb-d4380193779d', 'G_SITE_NAME', 'Putera Wahyu Trans Solutions', 'text', 'Site Name', NULL, NULL, '2024-11-08 09:11:45'),
('fa2cd8e8-5690-465d-b7e7-a70f5723739c', 'midtrans_merchant_id', 'G042681172', 'text', 'Midtrans Merchatn Id', NULL, NULL, '2024-12-18 09:38:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimonial`
--

CREATE TABLE `testimonial` (
  `id` int(11) NOT NULL,
  `description_testimonial` varchar(225) NOT NULL,
  `customer_id` char(36) NOT NULL,
  `star_rating` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `testimonial`
--

INSERT INTO `testimonial` (`id`, `description_testimonial`, `customer_id`, `star_rating`, `updated_at`, `created_at`) VALUES
(43, 'Menarik beberapa paketnya', '9d9eb862-a3ce-40e1-bf7e-249f4db6908d', 4, '2024-12-02 04:38:09', '2024-12-02 04:38:09'),
(44, 'Layanannya cukup memuaskan', '9d9eb862-a3ce-40e1-bf7e-249f4db6908d', 4, '2024-12-02 04:38:46', '2024-12-02 04:38:46'),
(45, 'Menyenangkan berpariwisata bersama Putera Wahyu', '9b1036f6-e154-4922-93bb-2ba437370352', 4, '2025-01-06 15:18:14', '2025-01-06 15:18:14'),
(46, 'dsdasdas', '9b1036f6-e154-4922-93bb-2ba437370352', 1, '2025-01-06 16:14:34', '2025-01-06 16:14:34'),
(47, 'dsdasdas', '9b1036f6-e154-4922-93bb-2ba437370352', 1, '2025-01-06 16:14:35', '2025-01-06 16:14:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tour_bookings`
--

CREATE TABLE `tour_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `participants` int(11) NOT NULL,
  `meeting_point` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `days` int(11) NOT NULL,
  `tour_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tour_bookings`
--

INSERT INTO `tour_bookings` (`id`, `name`, `phone`, `email`, `participants`, `meeting_point`, `date`, `days`, `tour_type`, `created_at`, `updated_at`) VALUES
(26, 'Basuki Firmansyah', '0896-5652-6266', 'admin@gmail.com', 2, 'jl.margahayu v .kota bandung', '2024-12-27', 3, 'study_tour', '2024-12-01 06:35:22', '2024-12-01 06:35:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tour_packages`
--

CREATE TABLE `tour_packages` (
  `id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `location_package` varchar(255) DEFAULT NULL,
  `day` int(31) DEFAULT NULL,
  `body` text DEFAULT NULL,
  `price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `diskon` int(11) DEFAULT NULL,
  `total_harga` decimal(10,0) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `is_publish` smallint(6) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tour_packages`
--

INSERT INTO `tour_packages` (`id`, `name`, `slug`, `location_package`, `day`, `body`, `price`, `diskon`, `total_harga`, `cover_image`, `is_publish`, `created_at`, `updated_at`, `deleted_at`) VALUES
('9a1eee0b-5db2-4c04-94a0-8a15b950f551', 'Pantai Menganti - Mangrove Logending Tour', 'pantai-menganti-mangrove-logending-tour', 'Kebumen', 1, '<p>Cek dskripsi</p>', 380000.00, 10, 342000, 'images/post3.webp', 1, '2023-09-13 03:38:54', '2023-11-08 05:05:09', '2023-11-08 05:05:09'),
('9a1eee0b-685e-422e-8bb2-f8857de032ff', 'Lembang Park - Maribaya Tour', 'lembang-park-maribaya-tour', 'Yogyakarta', 2, '<p>Cek deskripsi</p>', 540000.00, 20, 432000, 'images/post3.webp', 1, '2023-09-13 03:38:54', '2023-11-08 05:04:47', '2023-11-08 05:04:47'),
('9a1eee0b-72d0-4a1f-a6cf-cc37cdec6cfb', 'Pangalengan Tour', 'pangalengan-tour', 'Wonosobo', 1, '<p>Cek deskripsi</p>', 590000.00, 0, 590000, 'images/post2.webp', 1, '2023-09-13 03:38:54', '2023-11-08 05:03:43', '2023-11-08 05:03:43'),
('9a1eee0b-7e21-419f-9f69-6d96acda70f0', 'Ciwidey Tour', 'ciwidey-tour', 'Banyumas', 1, '<p>Cek deskripsi</p>', 580000.00, 10, 522000, 'images/post1.webp', 1, '2023-09-13 03:38:54', '2023-11-08 05:04:23', '2023-11-08 05:04:23'),
('9a8c0321-986b-4d60-9eae-de3de73ec758', 'Lawang Sewu - Kota Lama Tour', 'lawang-sewu-kota-lama-tour', 'Semarang', 2, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Lawang Sewu, akan dimulai. Di sini, Anda dapat menjelajahi gedung bersejarah yang terkenal dengan arsitektur kolonialnya yang megah dan kisah misteriusnya. Lawang Sewu, yang dulunya merupakan kantor perusahaan kereta api, kini menjadi ikon kota Semarang yang penuh dengan sejarah dan cerita menarik. Setelah puas mengeksplor Lawang Sewu, perjalanan dilanjutkan menuju Kota Lama Semarang, kawasan yang dipenuhi dengan bangunan-bangunan tua bersejarah yang memancarkan pesona zaman kolonial. Anda bisa berjalan-jalan di sepanjang jalanan Kota Lama yang penuh warna dan mengunjungi berbagai tempat menarik, seperti Gereja Blenduk dan Museum Kota Lama. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan, membawa kenangan sejarah yang tak terlupakan</p>', 420000.00, 10, 378000, 'uploads/UYJWdcJRjuG7OdlKhmUNYR975SYOw7qJ1dStKoF6.jpg', 1, '2023-11-06 09:03:06', '2025-01-30 17:27:53', NULL),
('9a8c0687-8250-425c-803b-42855468bbb5', 'Testing Payment', 'testing-payment', 'Bali', 1, NULL, 1.00, 0, 1, 'uploads/DxBZPOb8Nfib0XsQn0T3iC9gmnMC0yn3uVigRzt6.jpg', 1, '2023-11-06 09:12:36', '2024-12-01 11:04:30', NULL),
('9a8fb53c-580f-4e98-8cd9-93fa5eb3c818', 'Jatim park - Eco Green Park', 'jatim-park-eco-green-park', 'Malang', 1, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Jatim Park, akan dimulai. Di sini, Anda bisa menikmati berbagai wahana menarik dan edukatif yang cocok untuk seluruh keluarga, mulai dari taman hiburan hingga atraksi sains yang interaktif. Setelah puas mengeksplor Jatim Park, perjalanan dilanjutkan menuju Eco Green Park, sebuah taman yang mengusung konsep ramah lingkungan. Di sini, Anda bisa menikmati pemandangan alam yang asri sambil belajar tentang keberagaman flora dan fauna, serta berpartisipasi dalam berbagai aktivitas yang mengedukasi tentang pelestarian lingkungan. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan, membawa kenangan seru dari kedua tempat wisata yang menyenangkan ini.</p>', 460000.00, 0, 460000, 'uploads/D0OeHyFRKuhHCzJCzSsmmPolkwY8h3vXGqtEi3ii.jpg', 1, '2023-11-08 05:08:36', '2025-01-30 17:27:12', NULL),
('9a8fb642-897c-4284-b7f1-0d98463763fe', 'The Heritage Palace - Kraton Mangkunegaran', 'the-heritage-palace-kraton-mangkunegaran', 'Solo', 1, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu The Heritage Palace, akan dimulai. Di sini, Anda dapat mengagumi koleksi mobil klasik yang luar biasa, serta berbagai barang antik dan barang bersejarah yang memamerkan kemegahan masa lalu. Tempat ini juga memiliki desain yang unik dan Instagramable, cocok untuk berfoto dan menikmati suasana yang berbeda. Setelah puas mengeksplor The Heritage Palace, perjalanan dilanjutkan menuju Kraton Mangkunegaran, sebuah istana yang sarat dengan sejarah dan kebudayaan Jawa. Di sini, Anda bisa menikmati keindahan arsitektur khas Jawa, serta melihat koleksi seni dan budaya yang menjadi bagian dari warisan kerajaan Mangkunegaran. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan, membawa kenangan dari perjalanan yang mempesona ini.</p>', 524000.00, 0, 524000, 'uploads/bwrw5fWc4eGObajXKrLV9hK9vjLe7CsLuMMjGHgc.webp', 1, '2023-11-08 05:11:28', '2025-01-30 17:26:29', NULL),
('9a8fb862-be46-45dd-93ac-0ef5792109dd', 'Bukit Penanjakan - Kawah Bromo Tour', 'bukit-penanjakan-kawah-bromo-tour', 'Bromo', 2, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Bukit Penanjakan, akan dimulai. Di sini, Anda akan disuguhkan pemandangan spektakuler matahari terbit yang memukau di atas Gunung Bromo, dengan latar belakang lautan pasir dan gunung-gunung di sekitarnya. Setelah menikmati pemandangan sunrise yang menakjubkan, perjalanan dilanjutkan menuju Kawah Bromo. Anda akan melanjutkan perjalanan dengan jeep melewati lautan pasir menuju kaki Gunung Bromo, lalu mendaki anak tangga untuk mencapai kawah yang aktif. Di sini, Anda bisa merasakan sensasi melihat langsung kawah yang mengeluarkan asap dan menikmati pemandangan alam yang luar biasa. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan, membawa kenangan tak terlupakan dari petualangan di Bromo.</p>', 830000.00, 6, 780200, 'uploads/elSKRrABDRlgOrh0qWyciOxvQKdleWBaMdgsTVTA.jpg', 1, '2023-11-08 05:17:24', '2025-01-30 17:25:44', NULL),
('9a8fba9a-9c7b-4306-9950-ea6dc5fa4714', 'Gili Iyang - Kebun Binatang Surabaya - Pantai Ropet Tour', 'gili-iyang-kebun-binatang-surabaya-pantai-ropet-tour', 'Surabaya', 2, '<p>Cek deskripsi</p>', 420000.00, 8, 386400, 'uploads/5x6WCPgpXK6aYvLXQKTqyYUYapH2T3wmTxiRS2lt.jpg', 1, '2023-11-08 05:23:36', '2023-11-20 17:00:09', '2023-11-20 17:00:09'),
('9aa9b594-a0b0-4b26-8409-b85f32a3e1ef', 'Gili Trawangan - Bukit Malaka - Gili Petelu', 'gili-trawangan-bukit-malaka-gili-petelu', 'Lombok', 3, '<p style=\"text-align: left;\"><span style=\"font-family: georgia, palatino, serif;\"><span style=\"font-size: 13.3333px;\">Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Gili Trawangan, akan dimulai. Di sini, Anda dapat menikmati keindahan pantai dengan pasir putih yang lembut, air laut yang jernih, serta suasana pulau yang hidup dengan berbagai aktivitas air seperti snorkeling, diving, atau sekadar berkeliling dengan sepeda. Setelah puas mengeksplor Gili Trawangan, perjalanan dilanjutkan menuju Bukit Malaka, sebuah bukit yang menawarkan pemandangan luar biasa dari atas, di mana Anda bisa melihat panorama lautan dan pulau-pulau sekitarnya dengan latar belakang yang indah. Sebagai penutup, rombongan akan menuju Gili Petelu, sebuah pulau kecil yang tenang dan cocok untuk snorkeling atau menikmati keindahan bawah lautnya yang memukau. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan</span></span></p>', 860000.00, 4, 825600, 'uploads/ByNalYVLnqDm6UUwkWbhZJVGc0pt8N4FhcPdcqW3.jpg', 1, '2023-11-21 03:21:05', '2025-01-30 17:25:01', NULL),
('9aa9f337-8641-4309-acec-73d1d3eb0492', 'Pulau Cilik -  Takak Nemo - Pantai Tanjung Gelam', 'pulau-cilik-takak-nemo-pantai-tanjung-gelam', 'Karimun Jawa', 3, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Pulau Cilik, akan dimulai. Di sini, Anda dapat menikmati keindahan pantai pribadi yang tenang dengan pasir putihnya yang halus, serta air laut yang jernih dan cocok untuk snorkeling. Setelah puas mengeksplor Pulau Cilik, perjalanan dilanjutkan menuju Takak Nemo, sebuah spot snorkeling terkenal di mana Anda dapat melihat terumbu karang yang indah dan berbagai jenis ikan hias, termasuk ikan nemo yang lucu. Sebagai penutup, rombongan akan menuju Pantai Tanjung Gelam, sebuah pantai eksotis dengan pemandangan laut yang memukau dan batu-batu besar yang menjadi ikon tempat ini. Anda bisa bersantai sambil menikmati suasana matahari terbenam yang menawan. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan</p>', 1200000.00, 10, 1080000, 'uploads/SbZtT3ioOjmyifcyHySQhXLcnd8ZH7l5vIzvJQV8.jpg', 1, '2023-11-21 06:13:26', '2025-01-30 17:24:08', NULL),
('9d6e336d-98ba-43dd-a3be-aecd7d708736', 'Pantai Kuta Mandalika - Bukit Merese - Desa Sukarara', 'pantai-kuta-mandalika-bukit-merese-desa-sukarara', 'Lombok', 2, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Pantai Kuta Mandalika, akan dimulai. Di sini, Anda dapat menikmati keindahan pantai berpasir putih dengan air laut yang jernih, ideal untuk bersantai atau menikmati berbagai aktivitas air. Setelah puas mengeksplor Pantai Kuta Mandalika, perjalanan dilanjutkan menuju Bukit Merese, sebuah bukit yang menawarkan pemandangan spektakuler dari atas, dengan hamparan pantai dan lautan yang luas. Di sini, Anda bisa menikmati keindahan alam sambil menikmati angin sepoi-sepoi. Sebagai penutup, rombongan akan menuju Desa Sukarara, tempat yang terkenal dengan kerajinan tenun tradisionalnya. Di desa ini, Anda bisa melihat langsung proses pembuatan kain tenun yang indah dan membeli oleh-oleh khas setempat. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan.</p>\n<p>&nbsp;</p>', 1154999.00, 0, 1154999, 'uploads/a49KOYAggrZEJ8iHZLqWrEVyfy1hYRP3vzGczqOl.jpg', 1, '2024-11-07 07:59:07', '2025-01-30 17:23:24', NULL),
('9d6e3ce9-2c8c-46d7-bbf5-1b83a219efa0', 'Adventure Merapi - Malioboro - Pinus Mangunan', 'adventure-merapi-malioboro-pinus-mangunan', 'Yogyakarta', 1, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Adventure Merapi, akan dimulai. Di sini, Anda akan merasakan sensasi petualangan seru dengan jeep lava tour, menjelajahi kawasan sekitar Gunung Merapi yang penuh dengan jejak erupsi dan pemandangan alam yang dramatis. Setelah puas berpetualang di Merapi, perjalanan dilanjutkan menuju Malioboro, pusat keramaian Yogyakarta yang terkenal. Di sini, Anda bisa berbelanja oleh-oleh khas Yogyakarta, mencicipi kuliner lokal, atau sekadar berjalan-jalan menikmati suasana yang hidup dan penuh warna. Sebagai penutup, rombongan akan menuju Pinus Mangunan, sebuah tempat yang menawarkan panorama hutan pinus yang menenangkan. Di sini, Anda bisa menikmati udara segar dan keindahan alam yang menyejukkan, sambil bersantai atau berfoto di spot-spot yang instagramable. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan.</p>', 599999.00, 0, 599999, 'uploads/grgaU7Q6wlq56rTUFvw2fmfuuKVfhbKoOJf8M0p2.jpg', 1, '2024-11-07 08:25:38', '2025-01-30 17:21:51', NULL),
('9d6e3eda-9f1c-4381-9509-cba9b15ab3d7', 'Heha Ocean View - Kebun Buah Mangunan - Obelix Hills', 'heha-ocean-view-kebun-buah-mangunan-obelix-hills', 'Yogyakarta', 1, '<p style=\"text-align: justify;\">Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu perjalanan menuju destinasi pertama, yaitu Heha Ocean View, akan dimulai. Di sini, anda dapat menikmati panorama laut yang memukau sambil bersantai di area yang penuh spot foto menarik. Setelah puas mengeksplor Heha Ocean View, perjalanan dilanjutkan ke Kebun Buah Mangunan, di mana anda dapat menikmati pemandangan alam dari ketinggian dengan hamparan hijau yang menyegarkan. Sebagai penutup, rombongan akan menuju Obelix Hills, destinasi yang menawarkan pengalaman menikmati sunset dengan suasana yang romantis dan modern. Setelah selesai anda akan diantar kembali ke lokasi awal penjemputan</p>', 600000.00, 5, 570000, 'uploads/W65PiC9sN8YsmjVWaMySEoWQorZKilDudgT2Xzcd.jpg', 1, '2024-11-07 08:31:04', '2024-12-18 08:14:13', NULL),
('9d6e40d1-6e8e-487a-95e5-ded27d233195', 'Candi Borobudur - Pantai Sadranan - Goa Pindul', 'candi-borobudur-pantai-sadranan-goa-pindul', 'Yogyakarta', 1, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Candi Borobudur, akan dimulai. Di sini, Anda dapat mengagumi kemegahan candi Buddha terbesar di dunia, sambil menjelajahi relief-relief indah yang menceritakan kisah-kisah spiritual. Setelah puas mengeksplor Candi Borobudur, perjalanan dilanjutkan menuju Pantai Sadranan, tempat yang menawarkan pesona alam bawah laut yang memukau. Di sini, Anda bisa menikmati keindahan pantai berpasir putih, berenang, atau snorkeling untuk melihat keindahan terumbu karang. Sebagai penutup, rombongan akan menuju Goa Pindul, sebuah gua yang terkenal dengan wisata cave tubing-nya. Di dalam gua, Anda bisa merasakan sensasi menyusuri sungai bawah tanah yang tenang dan menenangkan. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan</p>', 620000.00, 0, 620000, 'uploads/o0SST1SFcBUC8nNim6d93H99P2w4MCmFmAFNVm5G.jpg', 1, '2024-11-07 08:36:34', '2025-01-30 17:21:16', NULL),
('9d6fdff4-13e8-4170-bc28-5f575f3840c5', 'Candi Prambanan - Kraton Yogyakarta - Tamansari', 'candi-prambanan-kraton-yogyakarta-tamansari', 'Yogyakarta', 1, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Candi Prambanan, akan dimulai. Di sini, Anda dapat mengagumi keindahan arsitektur candi Hindu terbesar di Indonesia, yang dikelilingi oleh pemandangan alam yang menakjubkan dan suasana yang penuh sejarah. Setelah puas mengeksplor Candi Prambanan, perjalanan dilanjutkan menuju Kraton Yogyakarta, istana resmi Sultan Yogyakarta. Di sini, Anda bisa merasakan atmosfer kebudayaan Jawa yang kental, melihat koleksi artefak bersejarah, serta menikmati keindahan arsitektur kraton yang elegan. Selanjutnya, rombongan akan menuju Tamansari, sebuah taman air yang indah dan bersejarah, yang dahulu digunakan sebagai tempat peristirahatan keluarga kerajaan. Di Tamansari, Anda bisa berjalan-jalan di sekitar bangunan kuno yang memukau dan menikmati suasana yang tenang dan asri. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan.</p>', 399999.00, -1, 403999, 'uploads/3s2ssGU06wsr5ggg9JpXIWtikhwsqNlG6qgF0kjn.jpg', 1, '2024-11-08 03:57:22', '2025-01-30 17:19:51', NULL),
('9d6fe34e-00c3-46d5-aa70-f0bfcdd05cf6', 'Kawah Sikidang - Candi Arjuna - Telaga Warna - Batu Pandang', 'kawah-sikidang-candi-arjuna-telaga-warna-batu-pandang', 'Dieng', 2, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Kawah Sikidang, akan dimulai. Di sini, Anda akan disuguhkan pemandangan kawah vulkanik dengan asap belerang yang mengepul dan permukaan tanah yang berwarna-warni. Setelah puas mengeksplor Kawah Sikidang, perjalanan dilanjutkan menuju Candi Arjuna, sebuah kompleks candi kuno yang terletak di Dataran Tinggi Dieng. Di sini, Anda bisa menikmati arsitektur bersejarah yang megah dan mengagumi keindahan alam sekitar yang menyejukkan. Selanjutnya, rombongan akan menuju Telaga Warna, sebuah danau indah yang memiliki air dengan warna-warna cerah yang berpadu dengan pemandangan alam sekitar yang mempesona. Sebagai penutup, perjalanan akan menuju Batu Pandang, sebuah spot yang menawarkan pemandangan luar biasa dari atas bukit, cocok untuk menikmati panorama Dieng Plateau yang spektakuler. Setelah selesai, Anda akan diantar kembali ke lokasi awal penjemputan.</p>', 628000.00, 0, 628000, 'uploads/ptKm0hgEzxBCbL8KaWuzc6tntXIyTgmKfZMq50JQ.jpg', 1, '2024-11-08 04:06:44', '2025-01-30 17:18:34', NULL),
('9d6fe795-7ec8-4348-9dbf-8aed03607504', 'Pura Ulun Danu Bedugul - Uluwatu - Pantai Melasti - Pura Tanah lot', 'pura-ulun-danu-bedugul-uluwatu-pantai-melasti-pura-tanah-lot', 'Bali', 2, '<p>Perjalanan dimulai dengan penjemputan di titik lokasi yang telah disepakati. Setelah itu, perjalanan menuju destinasi pertama, yaitu Pura Ulun Danu Bedugul, akan dimulai. Di sini, Anda dapat menikmati keindahan pura yang terletak di tepi Danau Beratan, dengan latar belakang pegunungan yang sejuk dan udara yang segar. Setelah puas mengeksplor Pura Ulun Danu Bedugul, perjalanan dilanjutkan menuju Uluwatu, tempat yang terkenal dengan tebing-tebing tinggi dan pemandangan laut yang memukau. Di Uluwatu, Anda juga bisa menyaksikan keindahan pura yang terletak di atas tebing dan menikmati seni tari Kecak yang memukau. Sebagai penutup, rombongan akan menuju Pantai Melasti, tempat yang menawarkan pasir putih dan air laut yang jernih, sempurna untuk bersantai atau menikmati matahari terbenam. Setelah selesai, perjalanan dilanjutkan ke Pura Tanah Lot, ikon Bali yang terkenal dengan pura yang berdiri kokoh di atas batu karang di tengah laut. Di sini, Anda dapat menikmati pemandangan matahari terbenam yang memukau, menutup perjalanan dengan kenangan tak terlupakan. Setelah itu, Anda akan diantar kembali ke lokasi awal penjemputan.</p>', 1280000.00, 0, 1280000, 'uploads/ysal1sqd3S1tZxGH5GaD9k8la0gNJHnJ43XCNAJn.jpg', 1, '2024-11-08 04:18:42', '2025-01-30 17:16:41', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `unavailable_dates`
--

CREATE TABLE `unavailable_dates` (
  `id` char(36) NOT NULL,
  `close_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `unavailable_dates`
--

INSERT INTO `unavailable_dates` (`id`, `close_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
('9a2e5363-6ca2-4f65-809f-25abfc34cd5e', '2023-09-29', '2023-09-20 19:19:41', '2023-09-20 19:22:01', '2023-09-20 19:22:01'),
('9ab8d2b3-b6c8-4478-8f8e-3b422c0e5a5e', '2023-11-24', '2023-11-28 15:39:56', '2023-11-28 15:40:03', '2023-11-28 15:40:03'),
('9ab8d582-4f16-41b8-a531-6ad6eb51d9ca', '2023-12-01', '2023-11-28 15:47:47', '2024-10-03 08:18:51', '2024-10-03 08:18:51'),
('9d27d760-9f13-434c-8f7d-d6e49f3cb1a2', '2024-10-23', '2024-10-03 08:33:48', '2024-10-23 03:28:29', '2024-10-23 03:28:29'),
('9d51c00a-2fe9-4c16-9ea6-3efa0963c888', '2024-10-24', '2024-10-24 04:33:18', '2024-11-10 13:50:53', '2024-11-10 13:50:53'),
('9d74ba3d-ba5b-4080-b7c5-20cce926476d', '2024-11-12', '2024-11-10 13:51:03', '2024-11-10 13:51:03', NULL),
('9d84ba83-15be-42aa-be69-a15a5c28faf6', '2024-11-26', '2024-11-18 12:45:03', '2024-11-26 15:03:21', '2024-11-26 15:03:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `role_id` char(36) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `reset_token`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
('9a1eee0a-368c-479a-bc2f-24fdec52c0e4', 'Super Administrator', 'root@admin.com', NULL, '$2y$10$ZjcMxNQFtmYaWo2XHyKApem8sC0eYTy49fn1v98ZW8htZjuXTuQ1.', NULL, NULL, NULL, '2023-09-13 03:38:53', '2023-09-13 03:38:53'),
('9dc0db72-1b2e-4b2e-8414-ac65eaf92f2f', 'Administrator', 'pengelola@gmail.com', NULL, '$2y$10$heW2GLKsevfwYnWcqbqvyucJnwBtMbf4SZEUYnvul1le9wzJ79/Au', NULL, '9dc0db44-acd7-41cb-adf9-1e3380fe6fe1', NULL, '2024-12-18 10:06:49', '2024-12-19 07:08:30');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `car_rentals`
--
ALTER TABLE `car_rentals`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`),
  ADD UNIQUE KEY `customers_phone_unique` (`phone`),
  ADD KEY `fk_customers_membership` (`id_membership`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `membership`
--
ALTER TABLE `membership`
  ADD PRIMARY KEY (`id_membership`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_images`
--
ALTER TABLE `model_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tour_packages_model_images` (`related_id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`),
  ADD KEY `fk_orders_customer_id` (`customer_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order_id` (`order_id`);

--
-- Indeks untuk tabel `order_item_passengers`
--
ALTER TABLE `order_item_passengers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_item_passengers_order_item_id` (`order_item_id`),
  ADD KEY `fk_order_item_passengers_customer_id` (`customer_id`);

--
-- Indeks untuk tabel `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_role_permissions_role_id` (`role_id`),
  ADD KEY `fk_role_permissions_permission_id` (`permission_id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tour_bookings`
--
ALTER TABLE `tour_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tour_packages`
--
ALTER TABLE `tour_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `unavailable_dates`
--
ALTER TABLE `unavailable_dates`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `fk_users_roles` (`role_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `membership`
--
ALTER TABLE `membership`
  MODIFY `id_membership` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `tour_bookings`
--
ALTER TABLE `tour_bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `fk_customers_membership` FOREIGN KEY (`id_membership`) REFERENCES `membership` (`id_membership`);

--
-- Ketidakleluasaan untuk tabel `model_images`
--
ALTER TABLE `model_images`
  ADD CONSTRAINT `fk_tour_packages_model_images` FOREIGN KEY (`related_id`) REFERENCES `tour_packages` (`id`);

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ketidakleluasaan untuk tabel `order_item_passengers`
--
ALTER TABLE `order_item_passengers`
  ADD CONSTRAINT `fk_order_item_passengers_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `fk_order_item_passengers_order_item_id` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`);

--
-- Ketidakleluasaan untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_role_permissions_permission_id` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  ADD CONSTRAINT `fk_role_permissions_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
