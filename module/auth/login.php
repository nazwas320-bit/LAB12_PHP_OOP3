<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);
        $db->close();
        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => (int)$user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];
            header("Location: " . BASE_URL . "/index.php?module=dashboard&page=index");
            exit;
        }
        $pesan = "Email atau password tidak sesuai.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login. Periksa koneksi database.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?><p class="notice"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<form method="post" class="form-card">
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
<p>Belum punya akun? <a href="<?= BASE_URL ?>/index.php?module=auth&page=register">Daftar</a></p>
