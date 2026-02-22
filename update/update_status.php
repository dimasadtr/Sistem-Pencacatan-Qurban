<?php
include '../koneksi.php';

if (isset($_POST['ambil_daging']) && isset($_POST['nik']) && isset($_POST['role'])) {
    $nik = $_POST['nik'];
    $role = $_POST['role'];

    $update = mysqli_query($conn, "UPDATE peserta SET status = 'sudah' WHERE nik = '$nik' AND role = '$role'");

    if ($update) {
        echo "<script>alert('Status berhasil diperbarui'); window.location.href='../dashboard.php?page=peserta';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui status'); window.history.back();</script>";
    }
}
?>
