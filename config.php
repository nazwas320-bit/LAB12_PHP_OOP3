
<?php

// Konfigurasi database
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "root",
    "db_name" => "latihan_oop",
    "port" => 8889
];

// URL dasar aplikasi
if (!defined("BASE_URL")) {
    define("BASE_URL", "/LAB12_PHP_OOP3");
}