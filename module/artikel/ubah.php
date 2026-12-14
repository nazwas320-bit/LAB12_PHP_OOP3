
<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = (int) ($_GET['id'] ?? 0);
$data = $db->getArticleById($id);

$pesan = '';

if (!$data) {
    echo "<h2>Artikel tidak ditemukan.</h2>";
    $db->close();
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi wajib diisi.';
    } else {
        if ($db->updateArticle($id, $judul, $isi)) {
            $pesan = 'Artikel berhasil diperbarui!';
            $data = $db->getArticleById($id);
        } else {
            $pesan = 'Artikel gagal diperbarui.';
        }
    }
}

$db->close();
?>

<h2>Ubah Artikel</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>

<form method="post">
    <label>Judul Artikel</label><br>
    <input
        type="text"
        name="judul"
        value="<?= htmlspecialchars($data['judul'], ENT_QUOTES, 'UTF-8') ?>"
        required
    ><br><br>

    <label>Isi Artikel</label><br>
    <textarea name="isi" rows="6" cols="40" required><?= htmlspecialchars($data['isi'], ENT_QUOTES, 'UTF-8') ?></textarea><br><br>

    <button type="submit">Simpan Perubahan</button>
</form>
