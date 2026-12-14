
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aplikasi Modular PHP</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>

    <!-- HEADER APLIKASI -->
    <header class="site-header">
        <div class="container">
            <h1>Aplikasi Modular PHP</h1>
            <p>
                Praktikum 10 — PHP OOP dan Framework Modular
                <br>
                Praktikum 11 — Autentikasi dan Manajemen Sesi
            </p>
        </div>
    </header>

    <!-- LAYOUT UTAMA -->
    <div class="container layout">

        <!-- SIDEBAR / NAVIGASI -->
        <?php include __DIR__ . "/sidebar.php"; ?>

        <!-- KONTEN HALAMAN -->
        <main class="content">
