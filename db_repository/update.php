<?php
include 'config.php';

// Pastikan diakses melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id            = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$npm           = $_POST['npm'];
$nama          = $_POST['nama'];
$program_studi = $_POST['program_studi'];

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Update data mahasiswa
$query = "UPDATE db_mahasiswa SET npm = ?, nama = ?, program_studi = ? WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sssi", $npm, $nama, $program_studi, $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
} else {
    die("Gagal memperbarui data: " . mysqli_error($koneksi));
}
