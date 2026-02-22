<?php
include "../koneksi.php";

$nik = $_POST['nik'];
$id_hewan = $_POST['id_hewan'];
$jenis = $_POST['jenis'];
$keterangan = $_POST['keterangan'];
$jumlah = $_POST['jumlah'];
$harga = $_POST['harga'];
$total_harga = $jumlah * $harga;
$tanggal = $_POST['tanggal'];
mysqli_query($conn, "INSERT INTO keuangan (nik, jenis, keterangan, id_hewan, jumlah, harga, tanggal) VALUES ('$nik','$jenis', '$keterangan', '$id_hewan','$jumlah', '$harga', '$tanggal')");
header("Location:../dashboard.php?page=keuangan");
exit;
?>