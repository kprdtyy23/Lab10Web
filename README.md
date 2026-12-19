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

![Pengujian GET](ss/menampilkan.png)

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
