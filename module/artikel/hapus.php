<?php
$id = (int)($_GET["id"] ?? 0);
if ($id > 0) {
    try {
        $db = new Database();
        $db->deleteArticle($id);
        $db->close();
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
header("Location: " . BASE_URL . "/index.php?module=artikel&page=index");
exit;
