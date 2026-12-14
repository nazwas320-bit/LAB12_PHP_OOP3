<?php
// Endpoint REST API artikel. File ini mengirim JSON murni, tanpa template HTML.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function apiResponse($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function readJsonInput()
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        apiResponse(400, ['success' => false, 'message' => 'Body harus berupa JSON yang valid.']);
    }
    return $data;
}

function requireApiUser()
{
    if (empty($_SESSION['user'])) {
        apiResponse(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
    }
    $sentToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if ($sessionToken === '' || !hash_equals($sessionToken, $sentToken)) {
        apiResponse(403, ['success' => false, 'message' => 'Token CSRF tidak valid. Muat ulang halaman dan coba lagi.']);
    }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$allowed = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
if (!in_array($method, $allowed, true)) {
    header('Allow: ' . implode(', ', $allowed));
    apiResponse(405, ['success' => false, 'message' => 'Method tidak diizinkan.']);
}

try {
    $db = new Database();

    if ($method === 'GET') {
        $data = $db->getAllArticles();
        $db->close();
        apiResponse(200, ['success' => true, 'data' => $data]);
    }

    // Semua operasi yang mengubah data memerlukan login dan token CSRF.
    requireApiUser();

    if ($method === 'POST') {
        $input = readJsonInput();
        $judul = trim((string)($input['judul'] ?? ''));
        $isi = trim((string)($input['isi'] ?? ''));
        if ($judul === '' || $isi === '') {
            apiResponse(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi.']);
        }
        if (mb_strlen($judul) > 255) {
            apiResponse(400, ['success' => false, 'message' => 'Judul maksimal 255 karakter.']);
        }
        $id = $db->createArticleForApi($judul, $isi);
        $db->close();
        apiResponse(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan.', 'id' => $id]);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            apiResponse(400, ['success' => false, 'message' => 'ID tidak valid.']);
        }
        $existing = $db->getArticleById($id);
        if (!$existing) {
            apiResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan.']);
        }
        $input = readJsonInput();
        if ($method === 'PUT' && (!array_key_exists('judul', $input) || !array_key_exists('isi', $input))) {
            apiResponse(400, ['success' => false, 'message' => 'PUT wajib mengirim judul dan isi.']);
        }
        $judul = trim((string)($input['judul'] ?? ($method === 'PATCH' ? $existing['judul'] : '')));
        $isi = trim((string)($input['isi'] ?? ($method === 'PATCH' ? $existing['isi'] : '')));
        if ($judul === '' || $isi === '') {
            apiResponse(400, ['success' => false, 'message' => 'Judul dan isi tidak boleh kosong.']);
        }
        if (mb_strlen($judul) > 255) {
            apiResponse(400, ['success' => false, 'message' => 'Judul maksimal 255 karakter.']);
        }
        $db->updateArticleForApi($id, $judul, $isi);
        $db->close();
        apiResponse(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui.', 'id' => (int)$id]);
    }

    if ($method === 'DELETE') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            apiResponse(400, ['success' => false, 'message' => 'ID tidak valid.']);
        }
        $affected = $db->deleteArticleForApi($id);
        $db->close();
        if ($affected < 1) {
            apiResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan.']);
        }
        apiResponse(200, ['success' => true, 'message' => 'Artikel berhasil dihapus.']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    apiResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server. Periksa koneksi database.']);
}
