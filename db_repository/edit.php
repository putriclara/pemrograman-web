<?php
include 'config.php';

// Ambil id dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Ambil data mahasiswa yang akan diedit
$query = "SELECT * FROM db_mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan, kembali ke index
if (!$data) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
</head>
<body>
    <h1>Edit Data Mahasiswa</h1>

    <?php if (!empty($pesan)): ?>
        <p><?= htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="post" action="update.php">
        <input type="hidden" name="id" value="<?= $id; ?>">
        <p>
            <label>NPM</label><br>
            <input type="text" name="npm" value="<?= htmlspecialchars($data['npm']); ?>" required>
        </p>
        <p>
            <label>Nama</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        </p>
        <p>
            <label>Program Studi</label><br>
            <input type="text" name="program_studi" value="<?= htmlspecialchars($data['program_studi']); ?>" required>
        </p>
        <p>
            <button type="submit" name="submit">Update</button>
            <a href="index.php">Batal</a>
        </p>
    </form>
</body>
</html>
