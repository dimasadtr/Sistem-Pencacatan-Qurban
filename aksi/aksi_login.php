<?php
session_start();
include "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nik'])) {
    $nik = $_POST['nik'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE nik='$nik'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        $_SESSION['nik'] = $user['nik'];
        $_SESSION['role'] = $user['role'];
        $roles = array_map('trim', explode(',', $user['role']));
        if (in_array('admin', $roles)) {
            header("Location: ../dashboard.php?page=user");
        } elseif (in_array('panitia', $roles)) {
            header("Location: ../dashboard.php?page=peserta");
        } elseif (in_array('pengqurban', $roles)) {
            header("Location: ../dashboard.php?page=peserta");
        } elseif (in_array('warga', $roles)) {
            header("Location: ../dashboard.php?page=identitas");
        } else {
            header("Location: ../index.php?error=NIK tidak ditemukan");
        }
        exit;
    } else {
        echo "Login gagal. NIK tidak ditemukan.";
    }
} else {

    header("Location: ../index.php?error=akses error");
    exit;
}
