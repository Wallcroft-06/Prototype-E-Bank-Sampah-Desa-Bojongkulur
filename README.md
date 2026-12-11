# ♻️ Prototype e-Bank Sampah Desa Bojongkulur

> **Ubah sampah terpilah jadi tabungan warga — cepat, transparan, dan siap pakai di desktop maupun HP.**

[https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white]
[https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white]
[https://img.shields.io/badge/Database-MySQL_8-4479A1?style=flat-square&logo=mysql&logoColor=white]
[https://img.shields.io/badge/Mobile-PWA_Ready-256B3B?style=flat-square]

**e-Bank Sampah Desa Bojongkulur** adalah aplikasi web & PWA berbasis Laravel untuk mendigitalisasi pencatatan setoran sampah, saldo tabungan, poin lingkungan, penarikan dana, penjadwalan jemput sampah, hingga laporan resmi bulanan tingkat desa dan RW.

---

## 🎓 Tentang Penelitian (Magang / PKL)

Prototype ini dikembangkan sebagai bagian dari penelitian dan proyek **Magang / Praktik Kerja Lapangan (PKL)** mengenai **digitalisasi pengelolaan Bank Sampah tingkat desa** di **Desa Bojongkulur** (cakupan simulasi RW 005 – RW 008).

- **Permasalahan yang Dikaji**: Pencatatan transaksi bank sampah secara manual menyulitkan rekapitulasi saldo tabungan warga, memperlambat pembuatan laporan bulanan desa/RW, serta kurang memberi transparansi riwayat setoran dan poin partisipasi kepada nasabah.
- **Tujuan Penelitian**: Merancang, membangun, dan menguji kelayakan sistem informasi **e-Bank Sampah berbasis web & PWA** yang mendukung pencatatan setoran terstandar, pemantauan saldo secara *real-time*, pengajuan penarikan & penjemputan sampah, serta pelaporan resmi lintas peran.
- **Pendekatan Sistem**: Dibangun dengan arsitektur **Laravel 12 + MySQL** menggunakan pembatasan hak akses (*Role-Based Access Control*) untuk **Warga**, **Admin RW**, dan **Petugas Desa**, transaksi atomik (`row-locking`) untuk menjaga akurasi saldo, serta `audit_log` untuk akuntabilitas data.
- **Pengujian Prototype**: Evaluasi fungsionalitas dan antarmuka (desktop & mobile) dilakukan menggunakan dataset simulasi berisi **126 akun pengguna**, **10 jenis/harga sampah**, dan **1.549 transaksi setoran**.

---

## ✨ Keunggulan Utama

- **Ringan & Mobile-First (PWA)**: Bisa di-install layaknya aplikasi di HP warga lengkap dengan *mobile bottom navigation*, drawer menu responsif, mode gelap/terang, dan halaman offline statis.
- **Multi-Peran & Aman Per Wilayah**: Pembatasan akses otomatis per peran dan per RW, dilengkapi `audit_log` anti-ubah (*immutable* via trigger MySQL) serta transaksi saldo dengan *row-locking*.
- **Pendaftaran Mandiri (`/daftar`)**: Warga baru dapat langsung membuat akun dari desktop maupun HP tanpa perlu input manual oleh petugas.
- **Laporan Resmi Siap Cetak**: Rekapitulasi otomatis per bulan, per jenis sampah, dan per wilayah RW—lengkap dengan kop surat, blok tanda tangan, ekspor CSV, dan cetak PDF langsung dari browser.

---

## 🚀 Fitur Berdasarkan Peran

| Peran | Fitur yang Tersedia |
| :--- | :--- |
| **Publik / Tamu** | Ringkasan statistik desa bulan berjalan, pengumuman terbaru, papan peringkat warga & RT, halaman **Masuk (`/login`)** dan **Buat Akun (`/daftar`)** |
| **Warga (`warga`)** | Cek saldo & poin, level partisipasi (*Tunas*, *Pemilah*, *Penjaga Bumi*), ajukan penarikan saldo, ajukan jemput sampah, lihat jadwal RW & riwayat setoran |
| **Admin RW (`rw`)** | Kelola nasabah di wilayah RW-nya, input setoran sampah, proses penarikan & ajuan jemput, atur jadwal RW, cetak laporan RW, dan pantau aktivitas (`audit_log`) |
| **Petugas Desa (`admin`)** | Semua fitur Admin RW untuk **seluruh RW**, kelola Unit & Lokasi bank sampah, atur Master Harga sampah, terbitkan Pengumuman, dan rekap laporan lintas RW |

---

## 📊 Isi Dataset Simulasi (`prototype_ebank_sampah_desa_bojongkulur.sql`)

- **126 Akun Pengguna**: 121 Warga, 4 Admin RW (`rw005` – `rw008`), dan 1 Petugas Desa (`admin`)
- **10 Jenis Sampah** (anorganik & residu beserta tarif rupiah dan poin/kg)
- **1.549 Transaksi Setoran** & **128 Transaksi Penarikan**
- **8 Unit Bank Sampah**, **18 Jadwal Penimbangan**, **20 Ajuan Penjemputan**, **5 Pengumuman**, dan **8 Referensi Regulasi**

---

## 🛠️ Cara Menjalankan di Laragon (Lokal)

1. **Clone / Ekstrak** project ke folder `C:\laragon\www\banksampah`.
2. Jalankan **Start All** di Laragon.
3. Impor file `prototype_ebank_sampah_desa_bojongkulur.sql` lewat **phpMyAdmin** atau **HeidiSQL** (otomatis membuat database `prototype_ebanksampah_bojongkulur`).
4. Buka terminal di folder project lalu jalankan:

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan optimize:clear
php artisan serve
```

5. Pastikan konfigurasi database di `.env` sesuai:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=prototype_ebanksampah_bojongkulur
DB_USERNAME=root
DB_PASSWORD=
```

6. Buka browser dan akses **`http://127.0.0.1:8000`**.

> **Catatan:** Jangan jalankan `php artisan migrate:fresh` pada database yang sudah berisi data SQL impor karena akan menghapus seluruh tabel dan transaksi.

---

## 🔑 Akun Demo

| Peran | Username | Password |
| :--- | :--- | :--- |
| **Petugas Desa (Admin)** | `admin` | `admin123` |
| **Admin RW** | `rw005`, `rw006`, `rw007`, `rw008` | `warga123` |
| **Warga** | `budi`, `siti`, `dewi`, `warga001` – `warga118` | `warga123` |

---

## ⚠️ Catatan Sebelum Produksi

Proyek ini masih berstatus **prototype**. Sebelum digunakan untuk operasional warga secara langsung:
- Aktifkan `APP_ENV=production`, `APP_DEBUG=false`, dan gunakan HTTPS (`SESSION_SECURE_COOKIE=true`).
- Ganti seluruh password default dan gunakan akun MySQL khusus dengan hak akses minimum (bukan `root`).
- Siapkan jadwal backup database otomatis.

---

<p align="center">
  Dibuat untuk digitalisasi pengelolaan sampah <b>Desa Bojongkulur</b> 🌿
</p>
