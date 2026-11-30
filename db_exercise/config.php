<?php
// Konfigurasi koneksi database
$host     = "localhost";
$user     = "root";
$password = "";
$database = "data_mahasiswa";

// Membuat koneksi ke MySQL
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
