<?php
include "../koneksi.php";

$nik = $_POST['nik'];
$role = $_POST['role'];
$id_hewan = $_POST['id_hewan'];

$status = 'belum';

// Ambil ID jumlah daging berdasarkan role
$jumlah_query = mysqli_query($conn, "
    SELECT id_jumlah, jumlah_kg 
    FROM jumlah_daging 
    WHERE role = '$role' AND id_hewan = '$id_hewan'
    LIMIT 1
");
$data = mysqli_fetch_assoc($jumlah_query);
$id_jumlah = $data['id_jumlah'] ?? null;

// Generate QR Code unik
$qr_code = 'qr-' . bin2hex(random_bytes(5)); // contoh hasil: qr-a3f92bcd81

if ($id_jumlah !== null) {
    // Insert data ke tabel peserta
    $insert = mysqli_query($conn, "INSERT INTO peserta (nik, role, id_hewan, id_jumlah, status, qr_code)
                                   VALUES ('$nik', '$role', '$id_hewan', '$id_jumlah', '$status', '$qr_code')");

    if ($insert) {
        header("Location: ../dashboard.php?page=peserta");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
} else {
    echo "Gagal menemukan data jumlah daging untuk role: $role";
}
?>
