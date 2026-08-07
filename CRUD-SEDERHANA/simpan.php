<?php
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$originalNisn = trim($_POST['originalNisn'] ?? '');
$nisn = trim($_POST['nisn'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');

if ($nisn === '' || $nama === '' || $kelas === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Semua field harus diisi']);
    exit;
}

if ($originalNisn !== '') {
    $stmt = mysqli_prepare($koneksi, 'UPDATE murid SET nisn = ?, nama = ?, kelas = ? WHERE nisn = ?');
    mysqli_stmt_bind_param($stmt, 'ssss', $nisn, $nama, $kelas, $originalNisn);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Data berhasil diperbarui']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Gagal memperbarui data: ' . mysqli_error($koneksi)]);
    }
    exit;
}

$stmt = mysqli_prepare($koneksi, 'INSERT INTO murid (nisn, nama, kelas) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sss', $nisn, $nama, $kelas);
$success = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($success) {
    echo json_encode(['success' => true, 'message' => 'Data berhasil disimpan']);
} else {
    http_response_code(500);
    $errorMessage = mysqli_errno($koneksi) === 1062 ? 'NISN sudah terdaftar' : 'Gagal menyimpan data: ' . mysqli_error($koneksi);
    echo json_encode(['error' => $errorMessage]);
}
