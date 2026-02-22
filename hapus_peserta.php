<?php

include "koneksi.php";
if (isset($_GET['id_peserta'])) {
    $id = $_GET['id_peserta'];
    mysqli_query($conn, "DELETE FROM peserta WHERE id_peserta='$id'");
}
header("Location: dashboard.php?page=peserta");
exit;
?>