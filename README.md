# Klinik Sehat — Sistem Informasi Rawat Jalan

Aplikasi PHP Native + MySQL tanpa framework, MVC, atau OOP.

## Instalasi
1. Buat database `db_klinik_rawat_jalan`.
2. Import SQL skema klinik yang disediakan.
3. Opsional: impor `database-seed.sql` untuk data contoh (database harus kosong).
4. Sesuaikan koneksi database di `config.php`.
5. Letakkan direktori proyek di document root (mis. `htdocs/klinik`) dan buka `http://localhost/klinik/`.

## Fitur
Dashboard, data pasien, pendaftaran, nomor antrean, riwayat kunjungan/diagnosis, data dokter, stok obat, dan pembayaran tunai/debit/BPJS.

## Alur
Pasien didaftarkan dengan nomor rekam medis; kunjungan dibuat dengan memilih dokter/poli dan keluhan. Nomor antrean dihitung per dokter dan tanggal dari urutan `id_kunjungan`, karena skema asal tidak menyimpan nomor antrean atau waktu pendaftaran. Petugas memperbarui diagnosis/status dan mencatat pembayaran. BPJS hanya diterima untuk peserta aktif.

## Batasan skema
Data resep, rekap tahunan, serta jadwal praktik belum memiliki alur pengelolaan UI. Skema juga tidak menyediakan tabel akun; label Administrator bukan autentikasi. Aplikasi ini merupakan fondasi demo/tugas, belum siap dipakai untuk operasional klinis sungguhan.
