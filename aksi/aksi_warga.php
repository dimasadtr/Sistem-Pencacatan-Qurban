<?php
include "../koneksi.php";
session_start();

if (!in_array('admin', explode(',', $_SESSION['role'] ?? ''))) {
    die('Akses ditolak.');
}

$nik = $_POST['nik'] ?? '';
$nama = $_POST['nama'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$no_hp = $_POST['no_hp'] ?? '';
$role = $_POST['role'] ?? 'warga';

if ($nik && $nama) {
    $query = "INSERT INTO user (nik, nama, alamat, no_hp, role) VALUES 
              ('$nik', '$nama', '$alamat', '$no_hp', '$role')";
    mysqli_query($conn, $query);
}

header("Location: ../dashboard.php?page=user");
exit;
