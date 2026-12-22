# Poliklinik Laravel

## Identitas
- Nama: Muhammad Surya Aditya
- NIM: A11.2023.14950
- Kelas: Bimkar WD-06
- Mata Kuliah: Bimbingan karir

## Deskripsi
Project Laravel ini berisi implementasi seluruh migration untuk aplikasi poliklinik, termasuk tabel `users`, `poli`, `jadwal_periksa`, `daftar_poli`, `periksa`, `obat`, dan `detail_periksa`.

## Migrasi
Database dapat dijalankan dengan perintah:

```bash
php artisan migrate
php artisan migrate:status
```

## Login dan Register

Fitur autentikasi mendukung tiga peran:

- Admin: `admin@poliklinik.test`
- Dokter: `dokter@poliklinik.test`
- Pasien: `pasien@poliklinik.test`

Password akun demo: `password`

Pasien baru dapat membuat akun melalui halaman `/register`. Setelah login, aplikasi akan diarahkan ke dashboard sesuai role:

- `/admin/dashboard`
- `/dokter/dashboard`
- `/pasien/dashboard`
