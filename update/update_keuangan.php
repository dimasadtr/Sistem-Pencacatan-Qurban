<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_keuangan = $_POST['id_keuangan'];
    $nik = $_POST['nik'];
    $id_hewan = $_POST['id_hewan'];
    $jenis = $_POST['jenis'];
    $keterangan = $_POST['keterangan'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];
    $total_harga = $jumlah * $harga;
    $tanggal = $_POST['tanggal'];

    $query = "UPDATE keuangan SET id_hewan='$id_hewan', jenis='$jenis', keterangan='$keterangan', jumlah='$jumlah', harga='$harga',  tanggal='$tanggal' WHERE id_keuangan='$id_keuangan'";
    if (mysqli_query($conn, $query)) {
        header("Location: ../dashboard.php?page=keuangan");
        exit();
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>