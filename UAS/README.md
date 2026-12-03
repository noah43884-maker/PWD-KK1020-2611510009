# Pengembangan aplikasi web pada folder `UAS/` yang melanjutkan dasar aplikasi dari `uts/` 

## Langkah pengerjaan yang telah saya lakukan:
1. Saya menyalin dan melanjutkan berkas    dasar dari folder `uts/` ke folder `UAS/` agar proyek UTS tetap aman dan fitur lama tetap berjalan.
2. lalu saya menyelaraskan kebutuhan kolom formulir pendaftaran seminar teknologi dengan spesifikasi soal UTS yang belum terselesaikan di folder uts saya kemarin.
3. Pembuatan Basis Data & Tabel di HeidiSQL
   - Membuat  basis data `pwd_seminar`.
   - Membuat tabel `pendaftaran_seminar` dengan struktur kolom sesuai kebutuhan formulir prndaftaran seminar.
4. saya mengimplementasi CRUD dengan MySQLi Prepared Statement dengan:
- Membuat `config/db.php` untuk koneksi ke `pwd_seminar` dan fungsi bantuan *flash message* serta sanitasi *output*.
- Menerapkan operasi **Create & Read** (`store.php` dan `index.php`) untuk menambah dan menampilkan data pendaftar.
- Menerapkan operasi **Update** (`edit.php` dan `update.php`) untuk memilih data, menampilkannya di formulir edit, dan menyimpan perubahan.
- Menerapkan operasi **Delete** (`delete.php`) melalui metode `POST` setelah konfirmasi pengguna.
5. Lalu saya melakukan validasi sisi peladen, normalisasi/sanitasi input, pengamanan keluaran HTML, alur *Post-Redirect-Get* (PRG), dan pesan *flash* berbasis `session`.
6. Saya melakukan pengujian Fungsional CRUD, dengan mengisi formulir pendaftaran, memverifikasi pesan sukses, dan memastikan data tersimpan serta tampil di tabel. Mengubah data melalui formulir edit, memverifikasi pesan pembaruan dan memastikan perubahan tampil di tabel. Menghapus data lewat tombol *Hapus* dengan konfirmasi, memverifikasi pesan penghapusan, dan memastikan data terhapus dari tabel , yang terakhir saya lakukan memastikan fitur halaman dan formulir sebelumnya tetap berjalan tanpa galat.
7. Hasil akhir yang saya lakukan mengekspor basis data ke berkas `UAS/pwd seminar.sql` melalui HeidiSQL.
