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
1. Buat filder `lab10_php_oop` di `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, menu Import, pilih `database.sql`.
4. Buka `http://localhost/lab10_php_oop/` lalu login: `admin` / `admin123`.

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
Class Mobil
<img width="1920" height="1080" alt="Screenshot (326)" src="https://github.com/user-attachments/assets/5d420efc-5cac-4733-8442-ab39256cde51" />
Class Form & Penggunaannya
<img width="1920" height="1080" alt="Screenshot (327)" src="https://github.com/user-attachments/assets/596b49ea-056b-4bcb-89e9-4e3067451d10" />
<img width="1920" height="1080" alt="Screenshot (329)" src="https://github.com/user-attachments/assets/0c3d3a8c-6573-442e-8724-88f6ad179d26" />
Test Koneksi Database
<img width="1920" height="1080" alt="Screenshot (330)" src="https://github.com/user-attachments/assets/9470c674-7bd0-42f7-9ef5-68c60ad46282" />
Struktur Direktory
<img width="250" height="885" alt="Screenshot 2026-12-02 142815" src="https://github.com/user-attachments/assets/f01805bb-dc33-4933-9cea-64e98ae135e0" />
Template
<img width="232" height="112" alt="Screenshot 2026-12-02 143701" src="https://github.com/user-attachments/assets/ca6e2072-988b-4260-a0c7-87f0cbe875db" />
Routing & 404
<img width="1920" height="1080" alt="Screenshot (332)" src="https://github.com/user-attachments/assets/ac56d08d-1536-4fe8-a862-3320f57d0267" />
<img width="1920" height="1080" alt="Screenshot (334)" src="https://github.com/user-attachments/assets/826bb04e-20fa-4666-acc4-e9d5ee2cabef" />
<img width="1920" height="1080" alt="Screenshot (354)" src="https://github.com/user-attachments/assets/cf9a00f8-fd1f-4a1f-8463-640248c204b0" />
<img width="1920" height="1080" alt="Screenshot (335)" src="https://github.com/user-attachments/assets/939ce1c2-b697-4948-a20a-4583b8b34f7b" />
<img width="1920" height="1080" alt="Screenshot (336)" src="https://github.com/user-attachments/assets/5a3cd041-778f-4203-880b-b220ae4519ed" />
<img width="1920" height="1080" alt="Screenshot (337)" src="https://github.com/user-attachments/assets/be8d406e-5d1e-4473-83d4-6374426e85e9" />
<img width="1920" height="1080" alt="Screenshot (338)" src="https://github.com/user-attachments/assets/c6752840-6d35-4c83-bcf7-4b422ebf66f0" />
<img width="1920" height="1080" alt="Screenshot (339)" src="https://github.com/user-attachments/assets/699b9d68-10b5-4f7e-892b-8eef35135714" />
<img width="1920" height="1080" alt="Screenshot (340)" src="https://github.com/user-attachments/assets/5725d54f-5978-4f20-866d-b94706a6c0aa" />
<img width="1920" height="1080" alt="Screenshot (341)" src="https://github.com/user-attachments/assets/c22d1920-0be3-47cf-a418-adee855d06b7" />
<img width="1920" height="1080" alt="Screenshot (342)" src="https://github.com/user-attachments/assets/31e2f753-6a04-4dfe-b259-bfff6d287c6e" />
<img width="1920" height="1080" alt="Screenshot (343)" src="https://github.com/user-attachments/assets/c4963607-30aa-4fde-bfc6-0c904cad3c63" />
<img width="1920" height="1080" alt="Screenshot (344)" src="https://github.com/user-attachments/assets/53012cf2-65b3-48e1-a9da-f9930f140a1b" />
<img width="1920" height="1080" alt="Screenshot (345)" src="https://github.com/user-attachments/assets/2cee3740-325a-432c-b8ad-a170438844a1" />
<img width="1920" height="1080" alt="Screenshot (346)" src="https://github.com/user-attachments/assets/7c6b09bb-7ff2-439e-9e50-abd021a86ace" />
<img width="1920" height="1080" alt="Screenshot (348)" src="https://github.com/user-attachments/assets/28a87303-d6c8-466a-8ec7-83d1feae950e" />
<img width="1920" height="1080" alt="Screenshot (349)" src="https://github.com/user-attachments/assets/1e7424a1-6682-4e97-bc65-af07de0c7cd8" />
<img width="1920" height="1080" alt="Screenshot (350)" src="https://github.com/user-attachments/assets/33654d26-1bb3-409b-8829-f9291a0a62da" />
<img width="1920" height="1080" alt="Screenshot (351)" src="https://github.com/user-attachments/assets/42ac5380-1d45-409a-819f-9ef28c228ff9" />
<img width="1920" height="1080" alt="Screenshot (352)" src="https://github.com/user-attachments/assets/286fa1a0-b929-4d56-a22f-263d04413d42" />
<img width="1920" height="1080" alt="Screenshot (357)" src="https://github.com/user-attachments/assets/948e8ff5-1b9e-4dd8-9853-f078abadccdc" />
404
<img width="1920" height="1080" alt="Screenshot (353)" src="https://github.com/user-attachments/assets/325ca1b7-de3a-4484-b613-40af94efaa20" />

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
