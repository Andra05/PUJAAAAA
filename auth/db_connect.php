<?php
$host = "localhost";   // biasanya localhost
$dbname = "db_login"; // nama database kamu
$user = "root";        // username MySQL, default xampp biasanya root
$pass = "";            // password MySQL, default xampp biasanya kosong

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
// echo "Koneksi berhasil";  // untuk debugging, nanti hapus saja
?>
