<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    header("Location: " . BASE_URL . "/index.php?module=auth&page=login&registered=1");
                    exit;
                }
                $pesan = "Registrasi gagal. Silakan coba lagi.";
            }
            $db->close();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if (isset($_GET["registered"])): ?><p class="success">Registrasi berhasil. Silakan login.</p><?php endif; ?>
<?php if ($pesan !== ""): ?><p class="notice"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<form method="post" class="form-card">
    <label>Nama</label>
    <input type="text" name="nama" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password (minimal 8 karakter)</label>
    <input type="password" name="password" minlength="8" required>
    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>
    <button type="submit">Daftar</button>
</form>
<p>Sudah punya akun? <a href="<?= BASE_URL ?>/index.php?module=auth&page=login">Login</a></p>
