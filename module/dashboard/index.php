<?php
$user = Auth::user();
?>
<section class="panel">
    <h2>Dashboard</h2>
    <h3>Selamat datang, <?= htmlspecialchars($user["nama"] ?? "", ENT_QUOTES, "UTF-8") ?>!</h3>
    <p>Email: <?= htmlspecialchars($user["email"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
    <p>Role: <?= htmlspecialchars($user["role"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
    <a class="button-link" href="<?= BASE_URL ?>/index.php?module=artikel&page=index">Lihat Artikel</a>
    <a class="button-link secondary" href="<?= BASE_URL ?>/index.php?module=auth&page=logout">Logout</a>
</section>
