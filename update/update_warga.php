<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
     $role = $_POST['role'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    $query = "UPDATE namatable SET nama='$nama', role='$role', alamat='$alamat', no_hp='$no_hp', WHERE nik='$nik'";
    if (mysqli_query($conn, $query)) {
         header("Location: ../dashboard.php?page=user");
        exit();
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>
