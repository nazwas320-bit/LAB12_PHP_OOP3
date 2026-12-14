PROJECT TERINTEGRASI PRAKTIKUM 10 + PRAKTIKUM 11
=================================================

Isi:
- Praktikum 10 tetap dipertahankan: class Database, class Form, modul artikel,
  template, halaman mobil/mahasiswa/user, dan file pendukung.
- Praktikum 11 ditambahkan: registrasi, login, logout, session, dashboard,
  pembatasan akses route, password_hash/password_verify, dan role user.

PENTING UNTUK MAC:
- Nama file class diseragamkan menjadi Database.php dan Form.php.
- File duplikat yang hanya berbeda huruf besar/kecil dibersihkan agar tidak
  bentrok saat diekstrak pada macOS.
- Project menggunakan routing query-string index.php?module=...&page=...
  sehingga .htaccess rewrite tidak dibutuhkan.

CARA MENJALANKAN DENGAN MAMP:
1. Tutup MAMP jika sedang berjalan.
2. Buat backup folder project lama di /Applications/MAMP/htdocs.
3. Ekstrak folder LAB12_PHP_OOP3 ke /Applications/MAMP/htdocs.
4. Buka config.php. Default disetel untuk MAMP:
   host localhost, user root, password root, database latihan_oop, port 8889.
   Jika konfigurasi MAMP berbeda, sesuaikan nilai tersebut.
5. Jalankan MAMP (Apache dan MySQL).
6. Buka phpMyAdmin: http://localhost:8888/phpMyAdmin
7. Pilih database latihan_oop. Pastikan tabel users dan artikel dari Praktikum 10
   masih ada.
8. Jalankan SQL pada database/praktikum11_migrasi.sql untuk menambahkan
   password_hash dan role pada tabel users.
   Catatan: jika SQL gagal karena kolom sudah ada, periksa struktur tabel dahulu
   dan jangan jalankan ALTER TABLE yang sama dua kali.
9. Buka VS Code, pilih File > Open Folder, lalu pilih LAB12_PHP_OOP3.
10. Buka browser:
    http://localhost:8888/LAB12_PHP_OOP3/

PENGUJIAN PRAKTIKUM 11:
1. Klik Registrasi dan buat akun baru.
2. Password minimal 8 karakter dan konfirmasi harus sama.
3. Login menggunakan email dan password yang baru dibuat.
4. Dashboard menampilkan nama, email, dan role.
5. Logout, lalu coba buka dashboard langsung. Seharusnya diarahkan ke login.
6. Coba menu artikel. Tambah, ubah, dan hapus artikel hanya dapat dilakukan
   setelah login.

CATATAN PENTING:
- ZIP ini telah diperiksa dengan php -l untuk seluruh file PHP (tidak ada
  kesalahan sintaks yang terdeteksi).
- Pemeriksaan sintaks bukan pengujian runtime. Koneksi MAMP, nama tabel/kolom
  database, dan operasi CRUD perlu diuji pada komputer pengguna.
- Database tidak disertakan karena database MySQL tersimpan terpisah dari ZIP.
- Jika tabel users sudah berisi akun lama, akun tersebut belum otomatis punya
  password hash. Buat akun baru melalui Registrasi untuk menguji login.
