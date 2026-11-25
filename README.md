# Sistem Pendaftaran Anggota Perpustakaan

Proyek praktikum **Pemrograman Web Dasar (Modul 10 & Lanjutan Git/GitHub)** — Politeknik Negeri Cilacap.

## Identitas Mahasiswa
- **Nama**: Muhammad Fatih Abdul Aziz
- **NIM**: 250302115
- **Kelas**: TI 2D

## Struktur Berkas
- `koneksi.php` — Konfigurasi koneksi ke database MySQL `db_perpustakaan` menggunakan `mysqli_connect()`.
- `test_koneksi.php` — Pengujian status koneksi database dan informasi versi MySQL.
- `form_anggota.php` — Formulir HTML pendaftaran anggota perpustakaan.
- `proses_anggota.php` — Validasi input sisi server dan penyimpanan data ke tabel `anggota` menggunakan Prepared Statement (`mysqli_prepare`).
