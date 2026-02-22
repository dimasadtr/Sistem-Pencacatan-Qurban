<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "qurban";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
