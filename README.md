# PRAKTIKUM 12 — INTEGRASI API DAN WEB DINAMIS

**Nama:** Nazwa Salsabila  
**NIM:** 312510155  
**Mata Kuliah:** Pemrograman Web  
**Project:** LAB12_PHP_OOP3

---

## 1. Deskripsi Project

Praktikum 12 merupakan pengembangan lanjutan dari project Praktikum 10 (PHP OOP dan Framework Modular) dan Praktikum 11 (Autentikasi dan Manajemen Sesi).

Pada praktikum ini, aplikasi dikembangkan dengan mengintegrasikan REST API, JSON, HTTP Method, dan Fetch API (AJAX). Tujuannya agar browser dapat mengambil dan mengirim data artikel ke server tanpa harus memuat ulang seluruh halaman.

Project ini menggunakan PHP, MySQL, JavaScript, dan MAMP sebagai server lokal.

## 2. Tujuan Praktikum

1. Memahami konsep API, REST API, endpoint, request, response, dan JSON.
2. Memahami penggunaan HTTP Method GET, POST, PUT, PATCH, dan DELETE.
3. Membuat endpoint API menggunakan PHP.
4. Menghasilkan respons JSON dengan status HTTP yang sesuai.
5. Mengambil dan menampilkan data menggunakan Fetch API.
6. Mengirim data dari browser ke server tanpa reload halaman.
7. Menerapkan validasi dan autentikasi pada endpoint API.

## 3. Teknologi yang Digunakan

- PHP
- MySQL
- JavaScript
- REST API
- JSON
- Fetch API (AJAX)
- HTML dan CSS
- MAMP
- Visual Studio Code
- Google Chrome



## 4. Konfigurasi Database

Database yang digunakan adalah `latihan_oop`.

Pengaturan koneksi database terdapat pada file `config.php`.

```php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "root",
    "db_name" => "latihan_oop",
    "port" => 8889
];

define("BASE_URL", "/LAB12_PHP_OOP3");
```

Pastikan nama database, username, password, dan port sesuai dengan konfigurasi MAMP yang digunakan.

Database menggunakan tabel `artikel` dan `users` dari project Praktikum 10–11.

## 5. Cara Menjalankan Aplikasi

1. Jalankan aplikasi MAMP.
2. Aktifkan Apache dan MySQL.
3. Pastikan folder project berada di:

   `/Applications/MAMP/htdocs/LAB12_PHP_OOP3`

4. Pastikan database `latihan_oop` sudah tersedia.
5. Buka Google Chrome.
6. Akses halaman aplikasi melalui alamat:

   `http://localhost:8888/LAB12_PHP_OOP3/`

7. Login menggunakan akun yang sudah dibuat pada Praktikum 11.
8. Masuk ke menu artikel.
9. Pilih menu **Demo REST API & Fetch** untuk melakukan pengujian.

## 6. Endpoint REST API

Endpoint yang digunakan pada praktikum ini adalah:

`http://localhost:8888/LAB12_PHP_OOP3/api/artikel.php`

Endpoint tersebut digunakan untuk mengakses data artikel melalui beberapa HTTP Method.

| Method | Fungsi |
|---|---|
| GET | Mengambil seluruh data artikel |
| POST | Menambahkan artikel baru |
| PUT | Memperbarui seluruh data artikel |
| PATCH | Memperbarui sebagian data artikel |
| DELETE | Menghapus artikel |

PUT, PATCH, dan DELETE merupakan fitur pengayaan yang juga diimplementasikan pada project ini.

### A. GET

GET digunakan untuk mengambil seluruh data artikel dari database.

Contoh URL:

`http://localhost:8888/LAB12_PHP_OOP3/api/artikel.php`

Contoh response:

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "judul": "Belajar REST API",
      "isi": "Mencoba Fetch API dengan PHP."
    }
  ]
}
```

### B. POST

POST digunakan untuk menambahkan artikel baru melalui Fetch API.

Contoh request body:

```json
{
  "judul": "Belajar REST API",
  "isi": "Mencoba Fetch API dengan PHP."
}
```

Contoh response berhasil:

```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan.",
  "id": 1
}
```

### C. PUT

PUT digunakan untuk memperbarui seluruh data artikel berdasarkan ID.

Contoh URL:

`api/artikel.php?id=1`

### D. PATCH

PATCH digunakan untuk memperbarui sebagian data artikel berdasarkan ID.

Contoh URL:

`api/artikel.php?id=1`

### E. DELETE

DELETE digunakan untuk menghapus artikel berdasarkan ID.

Contoh URL:

`api/artikel.php?id=1`

## 7. Integrasi Fetch API

File JavaScript yang digunakan adalah:

`assets/js/artikel-api.js`

File tersebut memiliki beberapa fungsi, yaitu:

1. Mengambil data artikel dari endpoint API.
2. Menampilkan data artikel pada halaman.
3. Mengirim artikel baru menggunakan POST.
4. Memperbarui artikel menggunakan PUT.
5. Menghapus artikel menggunakan DELETE.
6. Menampilkan pesan berhasil atau gagal.
7. Memperbarui daftar artikel tanpa memuat ulang seluruh halaman.

Pengambilan data menggunakan `fetch()`, sedangkan `JSON.stringify()` digunakan untuk mengubah data JavaScript menjadi JSON sebelum dikirim ke server.

## 8. Autentikasi dan Keamanan API

Pada project ini, operasi yang mengubah data artikel memerlukan pengguna yang sudah login.

Ketentuan keamanan yang diterapkan:

- GET dapat diakses tanpa login.
- POST, PUT, PATCH, dan DELETE memerlukan autentikasi.
- Request perubahan data menggunakan token CSRF melalui header `X-CSRF-Token`.
- Input diperiksa kembali pada sisi server.
- Query database menggunakan prepared statement.
- Data artikel ditampilkan menggunakan `textContent` untuk mencegah karakter HTML dijalankan sebagai kode.

## 9. Status HTTP

Status HTTP digunakan untuk menunjukkan hasil request API.

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Input atau request tidak valid |
| 401 | Pengguna belum login |
| 403 | Akses ditolak atau token CSRF tidak valid |
| 404 | Data atau halaman tidak ditemukan |
| 405 | HTTP Method tidak diizinkan |
| 500 | Terjadi kesalahan pada server |

## 10. Pengujian Praktikum

Pengujian dilakukan melalui Google Chrome, Developer Tools, Network, Console, dan phpMyAdmin.

Skenario pengujian:

1. Mengakses endpoint GET dan memastikan respons berupa JSON.
2. Mengambil data artikel menggunakan Fetch API.
3. Menambahkan artikel menggunakan POST.
4. Memastikan request POST berhasil dengan status 201.
5. Menguji POST tanpa login dan memastikan status 401.
6. Menguji input kosong dan memastikan status 400.
7. Menguji method yang tidak didukung dan memastikan status 405.
8. Memeriksa data artikel yang tersimpan di database.
9. Memeriksa pesan kesalahan apabila request Fetch mengalami gangguan.
10. Memastikan karakter HTML ditampilkan sebagai teks.


## 11. Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan API dan REST API?**

API adalah penghubung agar dua aplikasi bisa saling berkomunikasi. REST API adalah salah satu jenis API yang menggunakan aturan REST dan HTTP Method untuk mengakses data.

**2. Apa fungsi endpoint?**

Endpoint adalah alamat yang digunakan untuk mengakses resource atau layanan tertentu pada API.

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**

GET digunakan untuk mengambil data, POST untuk menambahkan data, PUT untuk mengganti seluruh data, PATCH untuk mengubah sebagian data, dan DELETE untuk menghapus data.

**4. Mengapa API sering menggunakan JSON?**

Karena JSON memiliki format yang sederhana, ringan, mudah dibaca, dan mudah diproses oleh berbagai bahasa pemrograman.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**

JSON mengirim data dalam format objek JSON, sedangkan form-urlencoded mengirim data dalam bentuk pasangan nama dan nilai seperti formulir HTML.

**6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?**

Karena response.ok digunakan untuk mengetahui apakah request berhasil berdasarkan status HTTP. Jadi, program bisa menangani respons error seperti 400 atau 500.

**7. Apa fungsi JSON.stringify() dan response.json()?**

JSON.stringify() digunakan untuk mengubah objek JavaScript menjadi teks JSON, sedangkan response.json() digunakan untuk membaca dan mengubah respons JSON menjadi objek JavaScript.

**8. Mengapa POST harus divalidasi di server?**

Karena validasi pada browser bisa dilewati. Oleh karena itu, server harus memeriksa kembali data sebelum menyimpannya ke database.

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**

Karena browser mengirim cookie session secara otomatis. Token CSRF digunakan untuk membantu memastikan request perubahan data berasal dari aplikasi yang sah.

**10. Apa perbedaan status 401, 403, 404, dan 500?**

401 berarti pengguna belum login, 403 berarti akses ditolak, 404 berarti data atau halaman tidak ditemukan, sedangkan 500 berarti terjadi kesalahan pada server.

## 12. Kendala dan Solusi

Beberapa kendala yang ditemukan selama pengerjaan praktikum:

1. **Halaman menampilkan Not Found.**  
   Solusi: Memeriksa nama folder project, alamat URL, routing, dan konfigurasi BASE_URL pada config.php.

2. **Artikel gagal ditambahkan karena belum login.**  
   Solusi: Login terlebih dahulu menggunakan akun yang sudah terdaftar, kemudian muat ulang halaman demo.

3. **Koneksi database gagal.**  
   Solusi: Memeriksa konfigurasi database, port MySQL MAMP, username, password, dan nama database.

4. **Request API gagal.**  
   Solusi: Memeriksa tab Network dan Console pada Developer Tools untuk mengetahui status HTTP dan pesan error.

5. **Token CSRF tidak valid.**  
   Solusi: Muat ulang halaman demo agar token session terbaru digunakan.

## 13. Kesimpulan

Berdasarkan Praktikum 12, integrasi REST API dan Fetch API dapat digunakan untuk menghubungkan frontend dengan backend dalam pertukaran data artikel.

Dengan menggunakan JSON dan HTTP Method, aplikasi dapat mengambil, menambahkan, memperbarui, dan menghapus data melalui endpoint API. Penggunaan autentikasi, validasi input, prepared statement, dan token CSRF juga membantu menjaga keamanan aplikasi.

Praktikum ini memberikan pemahaman mengenai cara kerja komunikasi antara browser, server PHP, dan database MySQL tanpa harus selalu memuat ulang halaman.

## 14. Referensi

1. Modul Praktikum 12 — Integrasi API dan Web Dinamis.
2. MDN Web Docs — Using the Fetch API: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch
3. MDN Web Docs — HTTP Request Methods: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Methods
4. PHP Manual — json_encode(): https://www.php.net/manual/en/function.json-encode.php
5. PHP Manual — json_decode(): https://www.php.net/manual/en/function.json-decode.php
6. PHP Manual — MySQLi Prepared Statements: https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php

---

**Praktikum 12 — Integrasi API dan Web Dinamis**  
**Nazwa Salsabila | 312510155**
