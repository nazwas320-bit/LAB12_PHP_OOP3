
<?php
require_once __DIR__ . '/../../class/Database.php';

$artikel = [];
$pesan = '';

try {
    $db = new Database();
    $artikel = $db->getAllArticles();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = 'Data artikel belum dapat ditampilkan.';
}
?>

<h2>Daftar Artikel</h2>

<p>Berikut adalah daftar artikel yang tersimpan di database.</p>

<a href="<?= BASE_URL ?>/index.php?module=artikel&page=tambah">
    + Tambah Artikel
</a>
&nbsp; | &nbsp;
<a href="<?= BASE_URL ?>/index.php?module=artikel&page=api-demo">
    Demo REST API &amp; Fetch
</a>

<br><br>

<?php if ($pesan !== ''): ?>

    <p><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>

<?php elseif (empty($artikel)): ?>

    <p>Belum ada artikel.</p>

<?php else: ?>

<table border="1" cellpadding="8" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Judul Artikel</th>
        <th>Isi Artikel</th>
        <th>Tanggal Dibuat</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($artikel as $i => $row): ?>

    <tr>
        <td><?= $i + 1 ?></td>

        <td>
            <?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?>
        </td>

        <td>
            <?= nl2br(htmlspecialchars($row['isi'], ENT_QUOTES, 'UTF-8')) ?>
        </td>

        <td>
            <?= htmlspecialchars($row['tanggal_dibuat'], ENT_QUOTES, 'UTF-8') ?>
        </td>

        <td>
            <a href="<?= BASE_URL ?>/index.php?module=artikel&page=ubah&id=<?= (int)$row['id'] ?>">
                Ubah
            </a>

            |

            <a
                href="<?= BASE_URL ?>/index.php?module=artikel&page=hapus&id=<?= (int)$row['id'] ?>"
                onclick="return confirm('Yakin ingin menghapus artikel ini?')"
            >
                Hapus
            </a>
        </td>
    </tr>

    <?php endforeach; ?>

</table>

<?php endif; ?>
