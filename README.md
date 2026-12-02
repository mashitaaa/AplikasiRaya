# Raya: Sistem Pemesanan dan Manajemen Tiket Online

Raya adalah aplikasi web untuk memesan tiket event (seminar dan workshop, konser dan pertunjukan,
pendidikan, festival dan pameran, serta kegiatan komunitas). Backend memakai **CodeIgniter 4**
(PHP 8.2+) dan database **MySQL** dengan arsitektur client-server.

## Fitur

| Peran | Fitur |
|---|---|
| Customer | Cari dan filter event, pilih tiket, checkout, bayar (VA, QRIS, e-wallet, transfer; mode sandbox), e-ticket ber-QR code, riwayat pesanan |
| Organizer | Dashboard penjualan, kelola event beserta jenis dan kuota tiket, daftar peserta, transaksi, laporan (hanya event miliknya) |
| Admin | Semua fitur organizer untuk seluruh event, kelola kategori tiket dan pengguna, konfirmasi pembayaran manual |
| Petugas tiket | Scan QR lewat kamera atau input kode, validasi, dan check-in di lokasi |

Catatan teknis:
- Kuota tiket dikunci secara atomik saat checkout dan dilepas otomatis bila pesanan tidak dibayar dalam 30 menit.
- Notifikasi pembayaran (webhook) diverifikasi dengan signature HMAC-SHA256 dan aman dikirim berulang.
- Satu e-ticket hanya bisa dipakai check-in satu kali.

## Instalasi

1. Siapkan PHP 8.2+ (ekstensi intl, mbstring, mysqli) dan MySQL/MariaDB, misalnya lewat XAMPP atau Laragon.
2. Buat database:
   ```sql
   CREATE DATABASE raya;
   ```
3. Salin `env.example` menjadi `.env`, lalu sesuaikan hostname, username, dan password database.
4. Jalankan:
   ```bash
   php spark migrate
   php spark db:seed RayaSeeder
   php spark serve
   ```
5. Buka http://localhost:8080

Folder `system/` (framework CodeIgniter 4.7) sudah disertakan, jadi tidak perlu `composer install`.
Font, ikon, dan library QR disimpan lokal di `public/assets`, jadi aplikasi tetap jalan tanpa internet.

## Akun demo

Kata sandi semua akun: `password123`

| Peran | Email |
|---|---|
| Customer | customer@raya.id |
| Organizer | organizer@raya.id, eo.musik@raya.id |
| Admin | admin@raya.id |
| Petugas tiket | petugas@raya.id |

## Struktur folder utama

```
app/
  Config/Routes.php         routing per peran
  Controllers/              Home, Events, Auth, Checkout, Payment, Account, Scan, Panel/*
  Database/Migrations/      skema 8 tabel
  Database/Seeds/           RayaSeeder (data awal)
  Filters/AuthFilter.php    cek login dan peran
  Libraries/                OrderService, PaymentGateway
  Models/                   8 model
  Views/                    layout, halaman publik, customer, panel, petugas
public/assets/              css, font, ikon, library QR
public/uploads/events/      foto banner event
```

## Uji webhook manual

```
signature = HMAC_SHA256(reference + "|" + status + "|" + amount (2 desimal), payment.serverKey)

POST /payment/webhook
{"reference":"PAY-...","status":"success","amount":"77500.00","signature":"..."}
```

## Kredit

- Foto event dari [Unsplash](https://unsplash.com) (Unsplash License): Product School, Amélie Mourichon,
  Nainoa Shizuru, Kyle Head, javier trueba, Praveen Gupta, Jonny Gios, Mārtiņš Zemlickis, Olena Kholina.
- Font: Caprasimo dan Instrument Sans (SIL Open Font License), ikon Bootstrap Icons (MIT).
- Library: qrcode-generator (MIT), html5-qrcode (Apache 2.0).
