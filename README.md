# PRAKTIKUM 10 – PHP OOP DAN FRAMEWORK MODULAR

## 1. Deskripsi Praktikum

Praktikum 10 membahas penerapan konsep Object Oriented Programming (OOP) pada PHP serta pengembangan aplikasi menggunakan struktur modular. Praktikum ini mencakup pembuatan class, koneksi database, operasi CRUD, template, routing, dan konfigurasi URL menggunakan `.htaccess`.

## 2. Tujuan Praktikum

1. Memahami konsep dasar OOP pada PHP.
2. Membuat class dan object.
3. Menghubungkan PHP dengan database MySQL.
4. Menerapkan operasi CRUD.
5. Membuat template halaman yang dapat digunakan kembali.
6. Menerapkan sistem routing modular.
7. Mengatur URL menggunakan `.htaccess`.

## 3. Teknologi yang Digunakan

- PHP
- MySQL
- Laragon
- Visual Studio Code
- Apache
- Git dan GitHub

## 4. Persiapan Database

### Database `latihan_oop`

Database ini digunakan untuk pengujian fitur CRUD pengguna.

```sql
CREATE DATABASE latihan_oop;

USE latihan_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);
```

### Database `latihan01`

Database ini digunakan untuk pengelolaan data barang dengan tabel `data_barang`.

Kolom yang digunakan:
- id_barang
- kategori
- nama
- gambar
- harga_beli
- harga_jual
- stok

## 5. Struktur Folder

Struktur folder utama project:

```text
Lab10Web/
│
├── assets/
│   └── style.css
│
├── class/
│   ├── Mobil.php
│   ├── Form.php
│   ├── Database.php
│   └── BarangDatabase.php
│
├── module/
│   ├── home.php
│   ├── user_list.php
│   ├── tambah_user.php
│   ├── barang_list.php
│   ├── barang_tambah.php
│   ├── barang_edit.php
│   └── barang_hapus.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── screenshots/
│
├── config.php
├── config_barang.php
├── index.php
├── .htaccess
└── README.md
```

## 6. Hasil Praktikum dan Dokumentasi

### 6.1 Membuat Class Mobil

Membuat class Mobil untuk memahami konsep dasar class, property, dan method pada PHP.

![Class Mobil](ss/class%20mobil.png)

### 6.2 Membuat Class Mahasiswa

Menerapkan konsep class dan object menggunakan contoh data mahasiswa.

![Class Mahasiswa](ss/class%20mahasiswa.png)

### 6.3 Membuat Form dengan OOP

Membuat class Form untuk menghasilkan elemen input HTML seperti text, radio, checkbox, dan submit.

![Form OOP](ss/hasil%20input.png)

### 6.4 Koneksi Database

Membuat class Database untuk menghubungkan aplikasi PHP dengan database MySQL.

![Koneksi Database](ss/koneksi%20database.png)

### 6.5 CRUD User

Menerapkan proses tambah, tampil, dan hapus data pengguna menggunakan database `latihan_oop`.

![CRUD User](ss/crud.png)

### 6.6 Penerapan Template

Membuat template header, sidebar, dan footer agar tampilan halaman lebih terstruktur dan dapat digunakan kembali.

![Template](ss/template.png)

### 6.7 Penerapan Routing

Membuat sistem routing menggunakan parameter `page` untuk memanggil halaman sesuai kebutuhan.

![Routing](ss/routing.png)

### 6.8 Pengujian Halaman 404

Melakukan pengujian dengan memasukkan halaman yang tidak terdaftar untuk memastikan aplikasi menampilkan halaman 404.

![Halaman 404](ss/404.png)

### 6.9 Konfigurasi .htaccess

Menggunakan `.htaccess` untuk mengatur URL agar lebih sederhana dan mudah dibaca.

![Konfigurasi HTACCESS](ss/htaccess.png)

## 7. Pengujian Aplikasi

Pengujian dilakukan melalui browser menggunakan server lokal Laragon.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Class Mobil | Berhasil |
| 2 | Class Mahasiswa | Berhasil |
| 3 | Form OOP | Berhasil |
| 4 | Koneksi database | Berhasil |
| 5 | Tambah User | Berhasil |
| 6 | Tampil User | Berhasil |
| 7 | Hapus User | Berhasil |
| 8 | Routing halaman | Berhasil |
| 9 | Halaman 404 | Berhasil |
| 10 | URL Rewrite | Berhasil |
| 11 | Tampil Barang | Berhasil |
| 12 | Tambah Barang | Berhasil |
| 13 | Edit Barang | Berhasil |
| 14 | Hapus Barang | Berhasil |

## 8. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, konsep OOP pada PHP dapat digunakan untuk membuat program yang lebih terstruktur dan mudah dikembangkan. Penggunaan class database membantu proses pengelolaan data, sedangkan template dan routing membuat aplikasi lebih modular.

Selain itu, fitur CRUD berhasil diterapkan pada data pengguna dan data barang menggunakan database MySQL. Dengan demikian, praktikum ini memberikan pemahaman mengenai dasar pengembangan aplikasi web PHP berbasis OOP dan modular.


---

# PRAKTIKUM 11: AUTHENTICATION DAN SESSION MANAGEMENT

## 1. Deskripsi Praktikum

Praktikum 11 membahas penerapan Authentication dan Session Management pada aplikasi PHP. Praktikum ini merupakan pengembangan dari project Praktikum 10 dengan menambahkan fitur registrasi, login, logout, dashboard, profil pengguna, serta pembatasan hak akses berdasarkan role pengguna.

## 2. Tujuan Praktikum

1. Memahami konsep authentication dan session pada PHP.
2. Membuat fitur registrasi dan login pengguna.
3. Menerapkan password hashing menggunakan `password_hash()` dan `password_verify()`.
4. Mengelola session pengguna.
5. Menerapkan hak akses berdasarkan role admin dan user.
6. Melindungi halaman tertentu agar hanya dapat diakses oleh pengguna yang sudah login.

## 3. Persiapan Database

Database yang digunakan tetap `latihan_oop` dengan tabel `users`.

Terdapat penambahan dua kolom baru, yaitu `password_hash` dan `role`.

Query yang digunakan:

```sql
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Struktur tabel `users` setelah perubahan:

- id
- nama
- email
- password_hash
- role

Password disimpan dalam bentuk hash untuk meningkatkan keamanan data pengguna.

## 4. Penambahan File dan Folder

Pada Praktikum 11 terdapat beberapa file dan folder baru:

```text
class/
└── Auth.php

module/
├── auth/
│   ├── register.php
│   ├── login.php
│   └── logout.php
├── dashboard/
│   └── index.php
├── profile/
│   └── index.php
└── admin/
    └── kelola.php
```

Selain itu, file `Database.php`, `index.php`, dan `template/sidebar.php` diperbarui untuk mendukung fitur authentication dan session management.

## 5. Hasil Praktikum dan Dokumentasi

Dokumentasi hasil pengujian Praktikum 11:

1. Dashboard pengguna dengan role user.
   
   ![Dashboard User](ss/user.png)

2. Dashboard pengguna dengan role admin.
   
   ![Dashboard Admin](ss/admin.png)

3. Halaman khusus admin.
   
   ![Halaman Admin](ss/login%20admin.png)

4. Pengujian akses admin menggunakan akun user yang menghasilkan pesan 404.
   
   ![Akses Admin Ditolak](ss/404%20admin.png)

5. Database yang menampilkan password dalam bentuk hash.
   
   ![Password Hash](ss/pw%20no%20hash.png)

## 6. Pengujian Aplikasi

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Registrasi pengguna | Berhasil |
| 2 | Login menggunakan email dan password | Berhasil |
| 3 | Password tersimpan dalam bentuk hash | Berhasil |
| 4 | Menampilkan dashboard pengguna | Berhasil |
| 5 | Menampilkan profil pengguna | Berhasil |
| 6 | Logout dan mengakhiri session | Berhasil |
| 7 | Melindungi halaman yang membutuhkan login | Berhasil |
| 8 | Akses halaman khusus admin | Berhasil |
| 9 | Membatasi akses berdasarkan role | Berhasil |
| 10 | Menampilkan pesan 403 untuk user yang mengakses halaman admin | Berhasil |

## 7. Kesimpulan

Pada Praktikum 11 telah berhasil diterapkan fitur Authentication dan Session Management pada aplikasi PHP. Aplikasi dapat melakukan registrasi, login, logout, mengelola session, serta membatasi akses berdasarkan role pengguna. Dengan penerapan password hashing dan pembatasan hak

---

# PRAKTIKUM 12 – REST API DAN FETCH API

## 1. Deskripsi Praktikum

Praktikum 12 membahas penerapan REST API pada aplikasi PHP menggunakan format JSON dan Fetch API. Praktikum ini merupakan pengembangan dari project Praktikum 10 dan 11 dengan menambahkan fitur pengelolaan data barang melalui API.

## 2. Tujuan Praktikum

1. Memahami konsep dasar REST API.
2. Menggunakan metode GET, POST, PUT, dan DELETE.
3. Mengirim dan menerima data dalam format JSON.
4. Menggunakan Fetch API pada JavaScript.
5. Menerapkan autentikasi dan pembatasan akses API.

## 3. Teknologi yang Digunakan

- PHP
- MySQL
- JavaScript (Fetch API)
- JSON
- Laragon
- Visual Studio Code
- Apache

## 4. Persiapan Database

Database yang digunakan adalah `latihan01` dengan tabel `data_barang` yang telah dibuat pada praktikum sebelumnya.

Kolom yang digunakan:
- id_barang
- kategori
- nama
- gambar
- harga_beli
- harga_jual
- stok

Database `latihan_oop` tetap digunakan untuk autentikasi pengguna.

## 5. Penambahan File dan Folder

```text
Lab10Web/
├── api/
│   └── barang.php
├── assets/
│   └── js/
│       └── barang-api.js
├── class/
│   ├── Auth.php
│   └── BarangDatabase.php
├── api-test.php
└── README.md
```

File dan folder lainnya dari Praktikum 10 dan 11 tetap digunakan.

## 6. Hasil Praktikum dan Dokumentasi

### 6.1 Pengujian GET

Mengambil dan menampilkan data barang melalui endpoint API dalam format JSON.

![Pengujian GET](ss/tambah.png)

### 6.2 Pengujian POST

Menambahkan data barang baru melalui API menggunakan metode POST.

![Pengujian POST](ss/tambah.png)

### 6.3 Pengujian PUT

Mengubah data barang yang sudah tersimpan di database berdasarkan ID barang.

![Pengujian PUT](ss/ubah%20api.png)

### 6.4 Pengujian DELETE

Menghapus data barang berdasarkan ID melalui API.

![Pengujian DELETE](ss/hapus%20api.png)

### 6.5 Autentikasi API

API menggunakan session login dan pembatasan akses admin untuk melindungi pengelolaan data barang.

## 7. Cara Menjalankan Aplikasi

1. Jalankan Apache dan MySQL melalui Laragon.
2. Pastikan database `latihan01` dan `latihan_oop` tersedia.
3. Buka project melalui browser.
4. Login menggunakan akun admin.
5. Buka halaman `api-test.php`.
6. Lakukan pengujian GET, POST, PUT, dan DELETE.

## 8. Pengujian Aplikasi

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | GET data barang | Berhasil |
| 2 | POST data barang | Berhasil |
| 3 | PUT data barang | Berhasil |
| 4 | DELETE data barang | Berhasil |
| 5 | Respons JSON | Berhasil |

## 9. Kesimpulan

Pada Praktikum 12 telah berhasil diterapkan REST API untuk mengelola data barang menggunakan PHP dan MySQL. Fetch API digunakan untuk mengirim permintaan dan menerima respons dalam format JSON. Autentikasi dan pembatasan akses membantu menjaga keamanan pengelolaan data barang.
