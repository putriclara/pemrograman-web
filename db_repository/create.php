<?php
include 'config.php';

// Proses simpan data saat form disubmit
if (isset($_POST['submit'])) {
    $npm           = $_POST['npm'];
    $nama          = $_POST['nama'];
    $program_studi = $_POST['program_studi'];

    $query = "INSERT INTO db_mahasiswa (npm, nama, program_studi) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $npm, $nama, $program_studi);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Query gagal disiapkan: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
</head>
<body>
    <h1>Tambah Data Mahasiswa</h1>

    <?php if (!empty($pesan)): ?>
        <p><?= htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="post" action="create.php">
        <p>
            <label>NPM</label><br>
            <input type="text" name="npm" required>
        </p>
        <p>
            <label>Nama</label><br>
            <input type="text" name="nama" required>
        </p>
        <p>
            <label>Program Studi</label><br>
            <input type="text" name="program_studi" required>
        </p>
        <p>
            <button type="submit" name="submit">Simpan</button>
            <a href="index.php">Batal</a>
        </p>
    </form>
</body>
</html>
