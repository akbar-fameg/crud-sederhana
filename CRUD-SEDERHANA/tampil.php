<?php
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$nisn = isset($_GET['nisn']) ? trim($_GET['nisn']) : '';

if ($nisn !== '') {
    $stmt = mysqli_prepare($koneksi, 'SELECT nisn, nama, kelas FROM murid WHERE nisn = ?');
    mysqli_stmt_bind_param($stmt, 's', $nisn);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row) {
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Data tidak ditemukan']);
    }
    exit;
}

$result = mysqli_query($koneksi, 'SELECT nisn, nama, kelas FROM murid ORDER BY nisn DESC');
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
