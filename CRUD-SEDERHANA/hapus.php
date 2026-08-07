<?php
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$nisn = trim($_POST['nisn'] ?? '');

if ($nisn === '') {
    http_response_code(400);
    echo json_encode(['error' => 'NISN tidak valid']);
    exit;
}

$stmt = mysqli_prepare($koneksi, 'DELETE FROM murid WHERE nisn = ?');
mysqli_stmt_bind_param($stmt, 's', $nisn);
$success = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($success) {
    echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal menghapus data']);
}
