<?php
include "koneksi.php";
if (isset($_GET['id_keuangan'])) {
    $id = $_GET['id_keuangan'];
    mysqli_query($conn, "DELETE FROM keuangan WHERE id_keuangan='$id'");
}
header("Location: dashboard.php?page=keuangan");
exit;
?>