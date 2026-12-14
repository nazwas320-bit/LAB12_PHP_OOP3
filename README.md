# Praktikum 12 — Integrasi API dan Web Dinamis

Project ini merupakan kelanjutan project Praktikum 10 dan 11. Struktur CRUD artikel, autentikasi, session, dan template sebelumnya tetap dipertahankan. Penambahan Praktikum 12 berada di `api/`, `assets/js/`, serta halaman demo artikel.

## 1. Kebutuhan
- PHP 7.4+ (disarankan PHP 8.x) dengan ekstensi mysqli dan mbstring
- Apache dan MySQL/MariaDB (project sebelumnya menggunakan MAMP)
- Database `latihan_oop` dengan tabel `artikel` dan `users` dari Praktikum 10–11
- Browser modern

## 2. Konfigurasi
Periksa `config.php`. Konfigurasi bawaan mengikuti project sebelumnya:
- Host: `localhost`
- Username: `root`
- Password: `root`
- Database: `latihan_oop`
- Port MySQL: `8889`
- BASE_URL: `/LAB12_PHP_OOP3`

Jika nama folder berbeda, sesuaikan `BASE_URL` dengan nama folder project di `htdocs`. Jangan menghapus `%20` pada URL jika nama folder mengandung spasi.

## 3. Menjalankan aplikasi di MAMP (Mac)
1. Ekstrak folder `LAB12_PHP_OOP3` ke `/Applications/MAMP/htdocs/`.
2. Jalankan server Apache dan MySQL dari MAMP.
3. Pastikan database `latihan_oop` sudah ada dan tabel `artikel` serta `users` dari Praktikum 10–11 tersedia. Jangan membuat tabel duplikat jika sudah ada.
4. Buka `http://localhost:8888/LAB12_PHP_OOP3/`.
5. Login menggunakan akun yang sudah dibuat pada Praktikum 11.
6. Buka menu artikel, lalu klik **Demo REST API & Fetch**.

## 4. Endpoint dan HTTP method
URL endpoint: `http://localhost:8888/LAB12_PHP_OOP3/api/artikel.php`

| Method | Fungsi | Parameter |
|---|---|---|
| GET | Mengambil seluruh artikel | Tidak ada |
| POST | Membuat artikel | JSON `judul`, `isi` |
| PUT | Mengganti judul dan isi artikel | Query `?id=ID`, JSON `judul`, `isi` |
| PATCH | Memperbarui sebagian data artikel | Query `?id=ID`, JSON salah satu/keduanya |
| DELETE | Menghapus artikel | Query `?id=ID` |

GET dapat diakses tanpa login. POST, PUT, PATCH, dan DELETE wajib login serta mengirim token CSRF melalui header `X-CSRF-Token`. Halaman demo menghasilkan token session dan mengirimkannya otomatis.

### Contoh request POST
Header:
- `Content-Type: application/json`
- `X-CSRF-Token: token-dari-session`

Body:
```json
{"judul":"Belajar REST API","isi":"Mencoba Fetch API dengan PHP."}
```

### Contoh response berhasil
```json
{"success":true,"message":"Artikel berhasil ditambahkan.","id":1}
```

### Contoh response GET
```json
{"success":true,"data":[{"id":1,"judul":"Belajar REST API","isi":"Mencoba Fetch API"}]}
```

## 5. File yang ditambahkan/diubah
- `api/artikel.php` — endpoint JSON untuk GET, POST, PUT, PATCH, DELETE.
- `assets/js/artikel-api.js` — Fetch, menampilkan daftar, submit, ubah, dan hapus tanpa reload.
- `module/artikel/api-demo.php` — halaman demo frontend.
- `class/Database.php` — method database khusus API dengan prepared statement; koneksi tetap protected.
- `index.php` — route `artikel/api-demo`.
- `module/artikel/index.php` — tautan ke halaman demo.

## 6. Status HTTP yang digunakan
- 200 OK: GET, update, atau delete berhasil.
- 201 Created: artikel berhasil dibuat.
- 400 Bad Request: JSON, ID, atau input tidak valid.
- 401 Unauthorized: pengguna belum login.
- 403 Forbidden: token CSRF tidak valid.
- 404 Not Found: artikel tidak ditemukan.
- 405 Method Not Allowed: method tidak didukung.
- 500 Internal Server Error: kesalahan server/database.

## 7. Pengujian dan screenshot laporan
1. Buka endpoint GET langsung di browser dan ambil screenshot JSON.
2. Buka halaman demo saat login, ambil screenshot daftar artikel.
3. Tambahkan artikel melalui form, lalu ambil screenshot hasilnya.
4. Buka DevTools → Network, lakukan tambah/ubah/hapus, lalu screenshot request dan response.
5. Logout, coba request POST dari halaman/alat pengujian tanpa session; hasil yang diharapkan 401.
6. Coba kirim judul atau isi kosong; hasil yang diharapkan 400.
7. Periksa data di phpMyAdmin.

Catatan: pengujian POST dari halaman demo memerlukan session login dan token CSRF. Untuk menguji 401, gunakan browser setelah logout atau request tanpa cookie session. Untuk menguji 403, gunakan session login tetapi tanpa token CSRF yang benar.

## 8. Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan API dan REST API?**  
API adalah antarmuka agar dua aplikasi bisa saling berkomunikasi. REST API adalah API yang mengikuti gaya REST, menggunakan resource dan HTTP method seperti GET, POST, PUT, dan DELETE.

**2. Apa fungsi endpoint?**  
Endpoint adalah alamat tujuan request untuk mengakses resource atau menjalankan fungsi tertentu pada API.

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**  
GET mengambil data, POST membuat data baru, PUT mengganti data secara keseluruhan, PATCH mengubah sebagian data, sedangkan DELETE menghapus data.

**4. Mengapa API sering menggunakan JSON?**  
Karena JSON ringan, mudah dibaca, mudah dibuat maupun diproses, dan didukung banyak bahasa pemrograman.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**  
JSON mengirim data dalam format objek JSON dengan `Content-Type: application/json`. Form-urlencoded mengirim pasangan nama dan nilai seperti formulir HTML dengan format `application/x-www-form-urlencoded`.

**6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?**  
Agar program mengetahui apakah status HTTP berhasil. Fetch tidak otomatis menganggap status 400 atau 500 sebagai error jaringan.

**7. Apa fungsi JSON.stringify() dan response.json()?**  
`JSON.stringify()` mengubah objek JavaScript menjadi teks JSON untuk dikirim. `response.json()` membaca body response dan mengubah JSON menjadi objek JavaScript.

**8. Mengapa POST harus divalidasi di server?**  
Karena validasi di browser bisa dilewati. Server harus memeriksa data lagi agar data kosong atau tidak sesuai aturan tidak masuk ke database.

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**  
Karena browser mengirim cookie session secara otomatis. Token CSRF membantu memastikan request perubahan data memang berasal dari halaman aplikasi yang sah.

**10. Apa perbedaan status 401, 403, 404, dan 500?**  
401 berarti belum terautentikasi/login, 403 berarti akses ditolak, 404 berarti resource tidak ditemukan, dan 500 berarti terjadi kesalahan internal server.

## 9. Kendala dan debugging
- Jika URL tidak ditemukan, periksa nama folder dan `BASE_URL` di `config.php`.
- Jika koneksi gagal, periksa Apache/MySQL MAMP, port MySQL, username, password, dan nama database.
- Jika GET menghasilkan 500, pastikan tabel `artikel` memiliki kolom `id`, `judul`, dan `isi`.
- Jika POST menghasilkan 401, login terlebih dahulu.
- Jika POST/PUT/DELETE menghasilkan 403, muat ulang halaman demo untuk mendapatkan token CSRF baru.
- Periksa DevTools → Network dan Console untuk melihat URL, method, status, response, serta error JavaScript.

## 10. Keamanan
Input divalidasi di server, query menggunakan prepared statement, operasi tulis memerlukan login dan token CSRF, output frontend ditampilkan menggunakan `textContent`, dan detail exception hanya dicatat di log server.
