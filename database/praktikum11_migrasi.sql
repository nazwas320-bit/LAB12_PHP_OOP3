-- Jalankan pada database latihan_oop melalui phpMyAdmin.
-- Praktikum 11 menambahkan kolom autentikasi pada tabel users Praktikum 10.
-- Jika tabel users sudah berisi data, password_hash dibuat NULL terlebih dahulu
-- agar data lama tidak gagal saat migrasi. Akun lama perlu registrasi ulang
-- dengan email baru atau diberi password hash secara aman sebelum kolom diwajibkan.

ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Setelah semua akun lama memiliki password_hash yang valid, jalankan:
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- Pastikan email tidak duplikat sebelum menambahkan indeks UNIQUE:
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);
