<?php
// Halaman demo Fetch. Halaman ini dirender oleh router dan template utama.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
?>
<h2>Demo Integrasi REST API dan Fetch</h2>
<p>Data artikel diambil dari endpoint JSON. Tambah, ubah, dan hapus dilakukan tanpa memuat ulang halaman.</p>
<div id="api-app"
     data-api-url="<?= htmlspecialchars(BASE_URL . '/api/artikel.php', ENT_QUOTES, 'UTF-8') ?>"
     data-csrf-token="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <h3>Tambah Artikel</h3>
    <form id="form-artikel">
        <label for="judul">Judul</label>
        <input type="text" id="judul" maxlength="255" required>
        <label for="isi">Isi</label>
        <textarea id="isi" rows="5" required></textarea>
        <button type="submit">Simpan Artikel</button>
    </form>
    <p id="pesan-api" role="status" aria-live="polite"></p>
    <h3>Daftar Artikel dari API</h3>
    <div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
</div>
<script src="<?= htmlspecialchars(BASE_URL . '/assets/js/artikel-api.js', ENT_QUOTES, 'UTF-8') ?>" defer></script>
