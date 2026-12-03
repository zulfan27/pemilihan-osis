# E-Voting Pemilihan Ketua OSIS — Laravel 12

Aplikasi Laravel untuk pemilihan Ketua OSIS sesuai jobsheet: login admin, login token/RFID, CRUD kandidat, data pemilih, bilik suara, anti double-voting, buka/tutup pemilihan, dashboard, dan quick count setelah pemilihan ditutup.

## Kebutuhan
- PHP 8.2 atau lebih baru dan Composer
- MySQL/MariaDB (XAMPP)
- Ekstensi PHP: pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, fileinfo

## Instalasi Windows + XAMPP
1. Ekstrak folder `evoting-osis-laravel` ke `C:\xampp\htdocs\`.
2. Buka terminal di folder project:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. Buat database MySQL bernama `evoting_db`.
4. Atur `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=evoting_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000`.

## Akun awal
- Admin: `admin`
- Password: `Admin123!`

Segera ganti password admin sebelum dipakai di sekolah. Jangan bagikan file `.env`.

## Alur penggunaan
1. Login admin, tambah minimal tiga kandidat dan data seluruh siswa pemilih.
2. Sistem membuat token unik untuk setiap siswa. UID RFID boleh dikosongkan bila memakai token saja.
3. Uji token dan RFID dengan akun siswa percobaan.
4. Admin membuka pemilihan.
5. Siswa login token atau menempelkan kartu RFID ke kolom input, lalu memilih satu kandidat dan mengonfirmasi.
6. Admin menutup pemilihan. Quick count baru dapat dibuka setelah status ditutup.

## RFID
Reader USB keyboard-wedge biasanya mengetik UID ke kolom input seperti keyboard. Pastikan input aktif. Bila belum memiliki reader, uji dengan mengetik UID secara manual. Pastikan format UID konsisten dengan yang disimpan pada data pemilih.

## Keamanan dan catatan sebelum pemakaian nyata
- Tabel `votes.voter_id` memiliki UNIQUE constraint; suara disimpan dalam transaksi database dan baris pemilih dikunci.
- Token dan UID harus dirahasiakan. Jangan unggah database berisi data siswa ke repositori publik.
- UID kartu RFID sederhana dapat dikloning pada sebagian kartu. Untuk pemilihan resmi, pertimbangkan verifikasi identitas tambahan, HTTPS, backup database, pengujian beban, dan pengawasan panitia.
- Tambahkan fitur edit/hapus data pemilih dan impor CSV bila dibutuhkan sekolah; versi awal ini menyediakan tambah pemilih dan regenerasi token.
- Dashboard status pemilihan menampilkan pilihan status pada form; admin harus memastikan semua data sudah benar sebelum membuka pemungutan.

## Catatan
Folder `vendor/` tidak disertakan. Composer akan mengunduh dependensi Laravel pada langkah `composer install`.
