# Administrasi Sekolah

Aplikasi administrasi untuk sekolah dengan jenjang TK dan SD. Data yang dikelola mencakup tahun ajaran, kelas, siswa, wali, pendaftaran siswa baru, dan kenaikan kelas. Seluruh halaman administrasi berada di balik proses login.

## Fitur

- **Dashboard**: menampilkan jumlah siswa aktif TK dan SD, jumlah kelas, serta distribusi siswa per kelas pada tahun ajaran aktif. Tersedia pintasan ke data siswa, pendaftaran baru, dan proses naik kelas.
- **Tahun ajaran**: menambah tahun ajaran, menetapkan satu tahun sebagai aktif, dan menghapus tahun ajaran yang tidak aktif. Tahun aktif dipakai untuk pendaftaran, penempatan kelas, naik kelas, dan statistik dashboard.
- **Kelas**: daftar rombel TK A1 sampai B3 dan Kelas 1A sampai 6C dari seeder, lengkap dengan jumlah siswa pada tahun ajaran aktif. Kelas baru dapat ditambahkan.
- **Data siswa**: menambah, mengubah, menghapus, mencari, dan memfilter siswa. Pencarian mencakup nama, NIS, dan NISN; filter jenjang mencakup TK dan SD. Saat menambah siswa, wali bisa dipilih dari data yang ada atau dibuat baru.
- **Data wali**: menambah, mengubah, menghapus, dan melihat daftar wali.
- **Pendaftaran siswa baru**: form pendaftaran menyimpan data siswa, memilih wali dan kelas, lalu membuat penempatan kelas dengan status `baru` pada tahun ajaran aktif.
- **Naik kelas**: memilih kelas asal, melihat siswa yang belum memiliki penempatan pada tahun ajaran aktif, lalu memindahkan siswa terpilih ke kelas tujuan. Untuk SD, target dibatasi pada tingkat yang sama atau satu tingkat di atasnya. TK A dapat tetap di TK A atau naik ke TK B; TK B hanya dapat tetap di TK B. Penempatan tahun ajaran aktif diperbarui, sementara riwayat kelas tahun sebelumnya tetap tersimpan.
- **Profil pengguna**: mengubah data profil dan kata sandi, serta menghapus akun.
- **Antarmuka**: navigasi samping responsif, modal, tabel dengan aksi berukuran minimal 44 px, dan dukungan Reduce Motion untuk guliran Lenis.

## Teknologi

- PHP 8.3 dan Laravel 13
- SQLite sebagai database lokal
- Laravel Breeze untuk autentikasi
- Blade, Tailwind CSS 3 melalui PostCSS, dan Alpine.js
- Vite untuk build aset
- Lenis untuk guliran halus, dengan `data-lenis-prevent` pada wadah gulir bertingkat

## Menjalankan secara lokal

Pastikan PHP, Composer, dan Node.js tersedia. Buat berkas `database/database.sqlite` bila belum ada, lalu jalankan:

```bash
composer setup
php artisan db:seed
composer dev
```

`composer setup` menyalin `.env.example` menjadi `.env` bila `.env` belum ada, membuat application key, menjalankan migrasi, memasang dependensi npm, dan membangun aset. `composer dev` menjalankan server web, queue worker, dan Vite bersamaan.

Seeder membuat akun `admin@sekolah.test` dengan kata sandi `password` untuk pengembangan lokal. Ganti kredensial tersebut sebelum aplikasi dipakai di lingkungan bersama atau produksi.

## Pengujian

```bash
composer test
php vendor/bin/pint --test
```

Untuk menjalankan satu pengujian:

```bash
php artisan test --filter=nama_test
```

## Data untuk uji beban

Setelah database terisi dan tahun ajaran aktif tersedia:

```bash
php artisan db:seed --class=StressTestSeeder
```

Seeder ini menambah 500 wali dan 1.000 siswa dengan NIS unik, nama Indonesia, dan nomor telepon berformat `08...`. Setiap siswa mendapat penempatan kelas pada tahun ajaran aktif dengan status `aktif`. Seeder ini ditujukan untuk pengujian lokal dan menambah data di atas data yang sudah ada.

## Batasan saat ini

- Modul keuangan belum tersedia; dashboard masih menampilkan placeholder untuk ringkasan kas.
- Belum ada pembagian peran. Seluruh rute administrasi hanya dilindungi middleware `auth`, dan rute registrasi Breeze masih terbuka.
- `public/build` tidak disimpan di Git. Untuk kloning baru, jalankan `npm run build` atau `composer setup` sebelum membuka aplikasi.
