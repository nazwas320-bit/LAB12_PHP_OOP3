
<aside class="sidebar">

    <h3>Menu Navigasi</h3>

    <a href="<?= BASE_URL ?>/index.php?module=artikel&page=index">
        Daftar Artikel
    </a>

    <?php if (Auth::check()): ?>

        <a href="<?= BASE_URL ?>/index.php?module=dashboard&page=index">
            Dashboard
        </a>

        <a href="<?= BASE_URL ?>/index.php?module=artikel&page=tambah">
            Tambah Artikel
        </a>

        <a href="<?= BASE_URL ?>/index.php?module=auth&page=logout">
            Logout
        </a>

    <?php else: ?>

        <a href="<?= BASE_URL ?>/index.php?module=auth&page=login">
            Login
        </a>

        <a href="<?= BASE_URL ?>/index.php?module=auth&page=register">
            Registrasi
        </a>

    <?php endif; ?>

</aside>
