
<?php

require_once __DIR__ . '/../../class/Database.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {

        $pesan = "Judul dan isi artikel wajib diisi.";

    } else {

        try {
            $db = new Database();

            if ($db->insertArticle($judul, $isi)) {
                $pesan = "Artikel berhasil disimpan!";
            } else {
                $pesan = "Artikel gagal disimpan.";
            }

            $db->close();

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    }
}

?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<form method="post">

    <label>Judul Artikel</label>
    <br>

    <input
        type="text"
        name="judul"
        placeholder="Masukkan judul artikel"
        required
    >

    <br><br>

    <label>Isi Artikel</label>
    <br>

    <textarea
        name="isi"
        rows="6"
        cols="40"
        placeholder="Masukkan isi artikel"
        required
    ></textarea>

    <br><br>

    <button type="submit">Simpan</button>

</form>
