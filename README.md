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