# Sistem Klinik Hewan (PBO)

Proyek Pemrograman Berorientasi Objek (PBO) — **Kelompok 4**.

## Anggota Kelompok 4

| No | NIM | Nama | Tugas |
| --- | --- | --- | --- |
| 1 | 21120124130095 | Muhammad Rafli Buchori | Pembuatan Kode Java CLI |
| 2 | 21120124140163 | Aufan Damays Marsuki | Pembuatan Kode PHP CLI |
| 3 | 21120124140114 | Alul Fahmi Akbar | Pembuatan Kode Java CLI |
| 4 | 21120124130070 | Muhammad Rafi Byzanorva Ramadhan | Pembuatan Kode PHP CLI |
| 5 | 21120124120023 | Lanjar Setiawan | Pembuatan Web PHP dengan database |

## Struktur Proyek

- `Class_Diagram_Klinik_Hewan.png` — Class diagram sistem klinik hewan
- `Java/Main.java` — Implementasi OOP CLI menggunakan Java
- `PHP/` — Implementasi aplikasi web OOP menggunakan PHP & MySQL:
  - `classes.php` — Definisi seluruh class OOP sesuai class diagram
  - `koneksi.php` — Konfigurasi koneksi PDO ke database `klinik_hewan`
  - `database.sql` — Skema database MySQL `klinik_hewan` (`dokter`, `pemilik`, `hewan`, `pemeriksaan`, `pembayaran`) beserta data awal
  - Halaman antarmuka & layout web (`index.php`, `dashboard_pemilik.php`, `dashboard_dokter.php`, `tambah_hewan.php`, `buat_janji.php`, `periksa.php`, `rekam_medis.php`, `riwayat.php`, `bayar.php`, `header.php`, `footer.php`, `logout.php`)
