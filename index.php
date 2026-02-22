<?php
include "koneksi.php";
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - Kita Kurban</title>
  <link rel="stylesheet" href="login.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
  <div class="background">
    <div class="login-box">
      <form class="login-form" action="aksi/aksi_login.php?op=in" method="POST">
        <label for="nama"> NIK</label>
        <input type="text" id="nama" name="nik" placeholder="Masukkan NIK" />

        <button type="submit">LOGIN</button>
      </form>
    </div>
  </div>
</body>
</html>
