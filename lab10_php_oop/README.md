# Lab10Web: PHP OOP dan Framework Modular

- Nama : Jezen Dwiki Erlangga
- NIM  : 312510106
- Kelas: I252A

## Deskripsi
Pengembangan project CRUD pengguna + login dari [Lab9Web](https://github.com/jezendwikier-max/Lab9Web),
ditambah CRUD Artikel dan Kategori (pengayaan), dengan class library (Form, Database), struktur modular,
front controller, routing whitelist, dan URL rewrite. Disertai latihan OOP dari modul.

## Kebutuhan Perangkat
PHP 7.4+ (disarankan 8.x, ekstensi mysqli dengan mysqlnd), Apache (XAMPP/Laragon),
MySQL/MariaDB, browser, Visual Studio Code.

## Instalasi
1. Salin folder `lab10_php_oop` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, menu **Import**, pilih `database.sql`.
4. Buka `http://localhost/lab10_php_oop/` lalu login: `admin` / `admin123` (akun contoh).

## Konfigurasi Database
Atur `config.php`: host `localhost`, username `root`, password kosong (default XAMPP), db `db_latihan`.
Jika nama folder berbeda, ubah `RewriteBase` di `.htaccess`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess, config.php, database.sql, index.php
├── class/        Database.php, Form.php
├── helpers/      functions.php
├── module/       auth/, dashboard/, user/, artikel/, kategori/
├── template/     header, sidebar, footer, 404
├── assets/       css/, js/
├── latihan/      latihan1, latihan2, latihan3, pengayaan Produk
└── mobil.php, form_input.php, test_koneksi.php, tambah_user.php
```

## Daftar Route
| URL | Fungsi |
|---|---|
| /login (publik), /logout | Autentikasi |
| / atau /dashboard | Dashboard |
| /user/index, /user/tambah, /user/ubah?id=1, /user/hapus (POST) | CRUD user |
| /artikel/index, /artikel/tambah, /artikel/ubah?id=1, /artikel/hapus (POST) | CRUD artikel |
| /kategori/index, /kategori/tambah, /kategori/ubah?id=1, /kategori/hapus (POST) | CRUD kategori |
| lainnya | 404 |

Semua route aplikasi selain `/login` wajib login. File latihan dapat dibuka tanpa login dan
`tambah_user.php` serta `latihan3_database.php` menulis ke database, jadi gunakan hanya di lokal.

## Perubahan dari Lab9
| Lab9 | Lab10 |
|---|---|
| PDO di config/database.php | class Database (MySQLi, prepared statement) + config.php |
| HTML form ditulis manual | class Form |
| modules/user/list, add, edit, delete | module/user/index, tambah, ubah, hapus |
| views/ | template/ dan module/dashboard/ |
| index.php?page=user/list | /user/index |

## Langkah Pengujian
| No | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | mobil.php | Warna mobil pertama berubah, mobil kedua tetap |
| 2 | latihan/latihan1_mahasiswa.php | Hanya mahasiswa kedua yang berubah |
| 3 | form_input.php, kirim dengan 2 hobi | Semua data tampil, kedua hobi muncul |
| 4 | test_koneksi.php | Koneksi database berhasil |
| 5 | latihan/latihan3_database.php | Insert, baca, delete berhasil |
| 6 | tambah_user.php | Data muncul di Data Pengguna |
| 7 | Tambah artikel | Data muncul di daftar |
| 8 | Ubah artikel | Data lama terisi, perubahan tersimpan |
| 9 | Hapus artikel | Data hilang setelah konfirmasi |
| 10 | Judul `O'Brien "PHP" <script>alert(1)</script>` | Tersimpan sebagai teks, script tidak jalan |
| 11 | Isi hanya spasi | Pesan error, input lain tidak hilang |
| 12 | CRUD kategori, hapus kategori yang dipakai | Ditolak dengan pesan |
| 13 | /admin/rahasia | Halaman 404 |
| 14 | Buka /user/index tanpa login | Dialihkan ke /login |
| 15 | Login salah, lalu benar, lalu logout | Pesan sesuai |
| 16 | Tambah, ubah, hapus pengguna | Data berubah sesuai aksi |

## Screenshot
Simpan di folder `screenshots/` dengan nama berikut, lalu hapus tanda komentar di bawah.
<!--
![Class Mobil](screenshots/01-mobil.png)
![Class Form](screenshots/02-class-form.png)
![Penggunaan Form](screenshots/03-form.png)
![Koneksi Database](screenshots/04-koneksi.png)
![Struktur Direktori](screenshots/05-struktur.png)
![Template](screenshots/06-template.png)
![Routing dan 404](screenshots/07-routing.png)
![Pengujian CRUD](screenshots/08-crud.png)
-->

## Kendala dan Solusi
(Tulis hanya kendala yang benar-benar Anda alami. Satu catatan teknis tentang penyesuaian dari modul:)
- Router contoh modul mencetak header sebelum modul dijalankan. Redirect dengan `header()` setelah
  simpan/hapus dapat gagal ("headers already sent") jika output sudah terkirim. Solusi: modul
  dijalankan di dalam `ob_start()`, template dicetak sesudahnya.

- `csrfValid()` di Lab9 meloloskan token kosong saat session belum punya token
  (`hash_equals('', '')` bernilai true). Solusi: bandingkan dengan `csrfToken()`.

## Jawaban Pertanyaan Pemahaman
1. **Class dan object.** Class adalah cetak biru, object adalah instance-nya. `Mobil` adalah class; `$mobilA = new Mobil()` adalah object.
2. **Constructor.** Menyiapkan nilai awal object. `__construct()` dijalankan otomatis saat `new` dipanggil.
3. **Visibility.** `public` dapat diakses dari mana saja; `private` hanya dari class yang mendeklarasikannya; `protected` dari class itu dan turunannya.
4. **$this.** Merujuk object yang sedang menjalankan method, misalnya `$this->warna`.
5. **Class library tidak menghasilkan halaman** karena file hanya berisi deklarasi class. Output baru muncul jika object dibuat dan method yang mencetak dipanggil.
6. **Alur Form.** `require_once`, `new Form(action, tombol)`, `addField()` untuk tiap input (disimpan di array `$fields`), lalu `displayForm()` melakukan perulangan dan mencetak HTML.
7. **Tanggung jawab Database.** Membuka dan menutup koneksi serta menjalankan operasi data (baca, tambah, ubah, hapus).
8. **Konfigurasi dipisah** agar pengaturan dapat diganti tanpa mengubah kode class, dan kredensial lebih mudah dijaga agar tidak ikut diunggah.
9. **Module dan template.** Module berisi fitur/konten per halaman; template berisi tata letak bersama (header, sidebar, footer).
10. **Front controller.** `index.php` menjadi satu pintu masuk halaman aplikasi: memuat class, membaca path, memeriksa whitelist, menjalankan modul, dan memasang template.
11. **.htaccess.** Jika URL bukan file (`!-f`) atau folder (`!-d`) yang ada, `RewriteRule` meneruskannya ke `index.php/$1`, sehingga path terbaca di `PATH_INFO`.
12. **Whitelist** membatasi file yang boleh dipanggil. Tanpanya, input URL dapat dipakai untuk memuat file yang tidak direncanakan.
13. **SQL injection** terjadi saat input digabung ke SQL sehingga dapat mengubah makna query (membaca, mengubah, atau menghapus data). Prepared statement mengirim struktur SQL dan nilai secara terpisah, sehingga nilai diperlakukan sebagai data. Nama tabel/kolom tidak bisa menjadi parameter sehingga harus dibatasi.
14. **Alur request.** Browser meminta URL, Apache menerapkan rewrite, `index.php` membaca `PATH_INFO` dan mencocokkan whitelist, modul memakai Form/Database, hasilnya dibungkus template, lalu HTML dikirim ke browser. (Di project ini modul diproses dulu ke buffer, baru header, konten, dan footer dicetak.)
