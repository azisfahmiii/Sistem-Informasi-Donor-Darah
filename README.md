# SI Donor Darah

Sistem informasi manajemen donor darah berbasis web — mengelola pendaftaran pendonor,
jadwal kegiatan donor, check-in & pemeriksaan kesehatan, hingga riwayat dan statistik donor.
Dibangun dengan PHP native (OOP) dan MySQL, tanpa framework.

🔗 **Demo live:** https://sidonordarah.id

## Peran Pengguna

Sistem punya 4 peran dengan hak akses berbeda (matriks akses didefinisikan di `classes.php`):

| Peran | Hak akses utama |
|---|---|
| **Admin** | Kelola akun & role, wilayah, lokasi, jadwal, pengumuman, laporan & statistik penuh |
| **Petugas Registrasi** | Check-in pendonor, pendaftaran walk-in, kelola jadwal & lokasi kegiatan yang ditugaskan |
| **Petugas Pemeriksaan** | Mencatat hasil pemeriksaan kesehatan & keputusan kelayakan donor |
| **Pendonor** | Daftar jadwal donor mandiri, lihat riwayat & kartu tanda donor |

Akses dibatasi dua lapis: hak akses per **role**, dan penugasan per **kegiatan** — jadi
petugas hanya bisa mengelola kegiatan yang memang ditugaskan kepadanya.

## Fitur Utama

- Registrasi & login pendonor, dengan profil (NIK, golongan darah, wilayah domisili)
- Pendaftaran jadwal donor & manajemen kuota per lokasi/kegiatan
- Check-in, pemeriksaan kesehatan, dan pencatatan hasil kunjungan donor
- Validasi jeda minimum antar donor (kebijakan 60 hari)
- Riwayat donor & kartu/sertifikat tanda donor
- Statistik & laporan (per status kunjungan, golongan darah, wilayah)
- Pengumuman untuk pendonor

## Teknologi

- PHP native (OOP, tanpa framework)
- MySQL / MariaDB
- HTML, CSS, JavaScript vanilla

## Struktur Proyek

```
├── config.php             # Koneksi DB, session, helper inti
├── classes.php             # Matriks hak akses (Akses)
├── index.php                # Halaman publik (jadwal & pengumuman)
├── login.php, register.php
├── dashboard.php            # Dashboard Admin/Petugas
├── beranda.php              # Beranda Pendonor
├── pendonor.php, pendaftaran.php, riwayat.php, pemeriksaan.php, ...
├── database/
│   └── sistem_donor_darah.sql   # Struktur tabel + data dummy
└── assets/                  # CSS, JS, font
```

## Instalasi Lokal

1. Clone repo ini ke folder `htdocs`/`www` server lokal (XAMPP/Laragon/dsb).
2. Buat database baru, lalu import `database/sistem_donor_darah.sql`.
3. Sesuaikan kredensial database di `config.php` bila perlu (default: host `localhost`, user `root`, password kosong).
4. Akses lewat `http://localhost/<nama-folder>/`.

## Akun Dummy (Demo)

| Peran | Email | Password |
|---|---|---|
| Admin | admin@donor.test | 123456 |
| Petugas Registrasi | reg@donor.test | 123456 |
| Petugas Pemeriksaan | periksa@donor.test | 123456 |
| Pendonor | budi@donor.test | 123456 |

## Kontributor

- Aditya Najibul Firdaus
- Azis Fahmi
