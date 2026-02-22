<?php
include "koneksi.php";
session_start();
$role = $_SESSION['role'] ?? '';
$roleList = array_map('trim', explode(',', $role));
$nik = $_SESSION['nik'] ?? '';
$nama = '';
if ($nik) {
	$result = mysqli_query($conn, "SELECT nama FROM user WHERE nik = '$nik'");
	if ($row = mysqli_fetch_assoc($result)) {
		$nama = $row['nama'];
	}
	$result_status = mysqli_query($conn, "SELECT status FROM peserta WHERE nik = '$nik'");
	$row_status = mysqli_fetch_assoc($result_status);
	$status = $row_status['status'] ?? 'belum';
}

$nik = $_SESSION['nik'] ?? '';
$role = $_SESSION['role'] ?? '';
$roleList = array_map('trim', explode(',', $role));
$selectedRole = $roleList[0] ?? '';

// Ambil data user
$sql = "SELECT * FROM user WHERE nik = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nik);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !is_array($user)) {
	die("Data user tidak ditemukan atau rusak.");
}

$nama = $user['nama'];
$alamat = $user['alamat'];
$no_hp = $user['no_hp'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (isset($_POST['role'])) {
		$selectedRole = $_POST['role'];
	}

	if (isset($_POST['ambil_daging'])) {
		mysqli_query($conn, "UPDATE peserta SET status = 'sudah' WHERE nik = '$nik' AND role = '$selectedRole'");
	}
}

//pembagian total dag
$queryPembagian = mysqli_query($conn, "
    SELECT 
        SUM(CASE WHEN jd.id_hewan = 1 THEN jd.jumlah_kg ELSE 0 END) AS total_sapi_bagi,
        SUM(CASE WHEN jd.id_hewan = 2 THEN jd.jumlah_kg ELSE 0 END) AS total_kambing_bagi
    FROM peserta p
    JOIN jumlah_daging jd ON p.id_jumlah = jd.id_jumlah
");

$dataBagi = mysqli_fetch_assoc($queryPembagian);
$totalSapiBagi = $dataBagi['total_sapi_bagi'] ?? 0;
$totalKambingBagi = $dataBagi['total_kambing_bagi'] ?? 0;
$totalDagingBagi = $totalSapiBagi + $totalKambingBagi;

// Ambil data peserta
$peserta_query = mysqli_query($conn, "SELECT status, qr_code, id_jumlah FROM peserta WHERE nik = '$nik' AND role = '$selectedRole' LIMIT 1");
$jumlah_daging_kg = 0;
$status = 'belum';
$qr_code_value = '';

if ($peserta_row = mysqli_fetch_assoc($peserta_query)) {
	$status = $peserta_row['status'] ?? 'belum';
	$jumlah_daging_kg = $peserta_row['jumlah_daging'] ?? 0;

	// Generate QR Code otomatis berisi informasi lengkap
	$qr_code_value = "$nik\n$nama\n$selectedRole\n$no_hp\n$alamat\nDaging yang didapat : {$jumlah_daging_kg} kg";


}

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<!-- My CSS -->
	<link rel="stylesheet" href="style.css">
</head>

<body>


	<!-- SIDEBAR -->
	<section id="sidebar">
		<a class="logo">
			<img src="gambar/logo.png" alt="Logo" style="max-width: 160px;">
		</a>
		<ul class="side-menu top">
			<!-- Dashboard
			<?php if (array_intersect($roleList, ['panitia', 'admin'])): ?>
				<li <?php if (!isset($_GET['page']) || $_GET['page'] == 'dashboard')
					echo 'class="active"'; ?>>
					<a href="dashboard.php?page=dashboard">
						<i class='bx bxs-dashboard'></i>
						<span class="text">Dashboard</span>
					</a>
				</li>
			<?php endif; ?> -->

			<!-- identitas -->
			<?php if (array_intersect($roleList, ['panitia', 'warga', 'pengqurban'])): ?>
				<li <?php if (!isset($_GET['page']) || $_GET['page'] == 'identitas')
					echo 'class="active"'; ?>>
					<a href="dashboard.php?page=identitas">
						<i class='bx  bx-user'></i>
						<span class="text">Identitas</span>
					</a>
				</li>
			<?php endif; ?>

			<!-- Data Warga: admin -->
			<?php if (in_array('admin', $roleList)): ?>
				<li <?php if (isset($_GET['page']) && $_GET['page'] == 'user')
					echo 'class="active"'; ?>>
					<a href="dashboard.php?page=user">
						<i class='bx bxs-shopping-bag-alt'></i>
						<span class="text">Data Warga</span>
					</a>
				</li>
			<?php endif; ?>

			<!-- Pembagian Daging: pengqurban, panitia, admin -->
			<?php if (array_intersect($roleList, ['pengqurban', 'panitia', 'admin'])): ?>
				<li <?php if (isset($_GET['page']) && $_GET['page'] == 'peserta')
					echo 'class="active"'; ?>>
					<a href="dashboard.php?page=peserta">
						<i class='bx bxs-doughnut-chart'></i>
						<span class="text">Pembagian Daging</span>
					</a>
				</li>
			<?php endif; ?>

			<!-- Keuangan: panitia dan admin -->
			<?php if (array_intersect($roleList, ['panitia', 'admin'])): ?>
				<li <?php if (isset($_GET['page']) && $_GET['page'] == 'keuangan')
					echo 'class="active"'; ?>>
					<a href="dashboard.php?page=keuangan">
						<i class='bx bxs-message-dots'></i>
						<span class="text">Keuangan</span>
					</a>
				</li>
			<?php endif; ?>

			<!-- Qurban: panitia dan admin -->
			<!-- <?php if (array_intersect($roleList, ['panitia', 'admin'])): ?>
				<li <?php if (isset($_GET['page']) && $_GET['page'] == 'qurban')
					echo 'class="active"'; ?>>
					<a href="dashboard.php?page=qurban">
						<i class='bx bxs-group'></i>
						<span class="text">Qurban</span>
					</a>
				</li>
			<?php endif; ?>
			</div>
		</ul> -->

			<ul class="side-menu">
				<input type="checkbox" id="switch-mode" hidden>
				<label for="switch-mode" class="switch-mode"></label>
				<li>
					<a href="logout.php" class="logout">
						<i class='bx bxs-log-out-circle'></i>
						<span class="text">Logout</span>
					</a>
				</li>
			</ul>
	</section>
	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<div class="user-profile">
				<div class="profile-info">
					<?php echo htmlspecialchars($nama); ?><br>
					<small style="font-weight: normal; margin-top: 3px;"><?php echo htmlspecialchars($nik); ?></small>
				</div>
				<i class='bx bxs-user-circle'></i>
			</div>
		</nav>
		<!-- NAVBAR -->

		<!-- MAIN -->
		<main>
			<!-- Tambahan: QR Code dan Dropdown Role -->
			<?php
			if (isset($_GET['page']) && $_GET['page'] == 'identitas' && array_intersect($roleList, ['warga', 'pengqurban', 'panitia'])) {
				include 'koneksi.php';
				?>
				<div
					style="background-color: white;box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); padding: 20px; border-radius: 10px; display: flex; align-items: flex-start;">
					<!-- Kolom Kiri: Biodata -->
					<table style="width: 100%; border-collapse: collapse; font-size: 18px; line-height: 1.6;">
						<tr>
							<td style="border-bottom: 1px solid #000; font-weight: bold; padding: 12px 10px;">NIK</td>
							<td style="border-bottom: 1px solid #000; padding: 12px 10px;"><?= htmlspecialchars($nik) ?>
							</td>
						</tr>
						<tr>
							<td style="border-bottom: 1px solid #000; font-weight: bold; padding: 12px 10px;">Nama</td>
							<td style="border-bottom: 1px solid #000; padding: 12px 10px;"><?= htmlspecialchars($nama) ?>
							</td>
						</tr>
						<tr>
							<td style="border-bottom: 1px solid #000; font-weight: bold; padding: 12px 10px;">Role</td>
							<td style="border-bottom: 1px solid #000; padding: 12px 10px;"><?= htmlspecialchars($role) ?>
							</td>
						</tr>
						<tr>
							<td style="border-bottom: 1px solid #000; font-weight: bold; padding: 12px 10px;">Alamat</td>
							<td style="border-bottom: 1px solid #000; padding: 12px 10px;"><?= htmlspecialchars($alamat) ?>
							</td>
						</tr>
						<tr>
							<td style="border-bottom: 1px solid #000; font-weight: bold; padding: 12px 10px;">No. HP</td>
							<td style="border-bottom: 1px solid #000; padding: 12px 10px;"><?= htmlspecialchars($no_hp) ?>
							</td>
						</tr>
					</table>


					<!-- Kolom Kanan: QR Code dan Form Role -->
					<div
						style="width: 500px; background:rgb(255, 255, 255); padding: 20px; border: 1px solid #ccc; border-radius: 12px; margin-left:15px">
						<form method="POST" action="dashboard.php?page=identitas">
							<input type="hidden" name="nik" value="<?= htmlspecialchars($nik) ?>">

							<!-- QR Code -->
							<div style="text-align: center; margin-bottom: auto;">
								<?php if (!empty($qr_code_value)): ?>
									<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($qr_code_value) ?>"
										alt="QR Code">
								<?php else: ?>
									<p style="color: gray;">QR belum tersedia</p>
								<?php endif; ?>
							</div>

							<!-- Dropdown Role -->
							<label for="role-select" style="font-weight: bold;">Pilih Peran Anda:</label>
							<select id="role-select" name="role"
								style="width: 100%; padding: 8px; margin-bottom: 15px; font-size: 16px;">
								<?php foreach ($roleList as $r): ?>
									<option value="<?= htmlspecialchars($r) ?>" <?= ($selectedRole == $r ? 'selected' : '') ?>>
										<?= htmlspecialchars(ucfirst($r)) ?>
									</option>
								<?php endforeach; ?>
							</select>

							<!-- Tombol -->
							<button type="submit" name="ambil_daging"
								style="padding: 12px; width: 100%; background-color: green; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;"
								<?= $status === 'sudah' ? 'disabled' : '' ?>>
								<?= $status === 'sudah' ? 'Daging Sudah Diambil' : 'Ambil Daging' ?>
							</button>
						</form>
					</div>

				</div>
			<?php } ?>

			<!--DATA WARGA-->
			<?php
			if (isset($_GET['page']) && $_GET['page'] == 'user') {
				include 'koneksi.php';
				?>
				<div class="table-data">
					<?php if (in_array('admin', $roleList)): ?>

						<div id="form_warga">
							<!-- form Tambah Data Warga -->
							<h4>Tambah Data Warga</h4>
							<form action="aksi/aksi_keuangan.php" method="POST">
								<select name="nik" required>
									<option value="">NIK</option>
									<?php
									$queryNik = mysqli_query($conn, "SELECT nik, nama FROM user");
									while ($row = mysqli_fetch_assoc($queryNik)) {
										echo '<option value="' . htmlspecialchars($row['nik']) . '">' . htmlspecialchars($row['nik']) . ' - ' . htmlspecialchars($row['nama']) . '</option>';
									}
									?>
									<input type="text" name="nama" placeholder="Nama" required><br>
									<input type="text" name="alamat" placeholder="Alamat"><br>
									<input type="text" name="no_hp" placeholder="No HP"><br>
									<select name="role">
										<option value="warga">Warga</option>
										<option value="pengqurban">Pengqurban</option>
										<option value="panitia">Panitia</option>
									</select>
									<button type="submit">Simpan</button>
							</form>
						</div>
						<!-- // Ambil data jumlah warga, pengqurban, dan panitia -->
						<?php
						$queryCount = mysqli_query($conn, "SELECT
							(SELECT COUNT(*) FROM user WHERE role LIKE '%warga%') AS total_warga,
							(SELECT COUNT(*) FROM user WHERE role LIKE '%pengqurban%') AS total_pengqurban,
							(SELECT COUNT(*) FROM user WHERE role LIKE '%panitia%') AS total_panitia,
							(SELECT COUNT(*) FROM user WHERE role = 'admin') AS total_admin");
						$dataCount = mysqli_fetch_assoc($queryCount);
						?>
						<ul class="box-info">
							<li>
								<i class='bx bxs-group'></i>
								<span class="text">
									<h3><?= $dataCount['total_warga']; ?></h3>
									<p>Warga</p>
								</span>
							</li>
							<li>
								<i class='bx bx-donate-heart' style="font-size: 70px;"></i>
								<span class="text">
									<h3><?= $dataCount['total_pengqurban']; ?></h3>
									<p>pequrban</p>
								</span>
							</li>
							<li>
								<i class='bx bx-user-voice'></i>
								<span class="text">
									<h3><?= $dataCount['total_panitia']; ?></h3>
									<p>Panitia</p>
								</span>
							</li>
							<li>
								<i class='bx bxs-user'></i>
								<span class="text">
									<h3><?= $dataCount['total_admin']; ?></h3>
									<p>Admin</p>
								</span>
							</li>
						</ul>
					<?php endif; ?>


					<!-- Tabel Data Warga -->
					<div class="order">
						<div class="head">
							<h3>Data Warga</h3>
							<div style="display: flex; align-items: center; gap: 10px;">
								<i class='bx bx-search' style="font-size: 25px;"></i>
								<input type="text" class="input-search" placeholder="Cari...">
							</div>
						</div>
						<table>
							<thead>
								<tr>
									<th>No</th>
									<th>NIK</th>
									<th>Nama</th>
									<th>Role</th>
									<th>Alamat</th>
									<th>No HP</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query($conn, "SELECT * FROM user");
								$no = 1;
								while ($data = mysqli_fetch_assoc($query)) {
									echo "<tr>";
									echo "<td>" . $no++ . "</td>";
									echo "<td>" . htmlspecialchars($data['nik']) . "</td>";
									echo "<td>" . htmlspecialchars($data['nama']) . "</td>";
									echo "<td>" . htmlspecialchars($data['role']) . "</td>";
									echo "<td>" . htmlspecialchars($data['alamat']) . "</td>";
									echo "<td>" . htmlspecialchars($data['no_hp']) . "</td>";
									echo "<td>
									<button class='btn btn-warning btn-sm' data-toggle='modal' data-target='#edituser" . $data['nik'] . "'><i class='bx bx-edit' style='font-size: 18px; color: green; background-color: transparent;'></i></button>
										<a href='hapus_user.php?nik=" . urlencode($data['nik']) . "' class='hapus-link' onclick=\"return confirm('hapus?')\"><i class='bx bx-trash'  style='font-size: 18px; color: red;'></i></a>
									</td>";
									echo "</tr>";
									// Modal edit warga
									$nikOptions = '';
									$queryNik = mysqli_query($conn, "SELECT nik, nama FROM user");
									while ($rowNik = mysqli_fetch_assoc($queryNik)) {
										$selected = ($rowNik['nik'] == $data['nik']) ? "selected" : "";
										$nikOptions .= "<option value='" . htmlspecialchars($rowNik['nik']) . "' $selected>" . htmlspecialchars($rowNik['nik']) . " - " . htmlspecialchars($rowNik['nama']) . "</option>";
									}

									echo "
								<div id='edituser" . $data['nik'] . "' class='modal-overlay' style='display: none;'>
									<div class='modal-box'>
										<div class='modal-header'>
											<div class='modal-header-buttons'>
												<h4>Edit Warga</h4>
											</div>
											<span class='modal-close' onclick='closeModal(\"edituser" . $data['nik'] . "\")'>&times;</span>
										</div>

										<form method='POST' action='update/update_warga.php' class='modal-form-content'>
											<input type='hidden' name='nik' value='" . $data['nik'] . "'>

											<div class='form-group'>
											
												<select name='nik' class='form-control' required>
													" . $nikOptions . "
												</select>
											</div>

											<div class='form-group'>
												
												<input type='text' name='nama' class='form-control' value='" . htmlspecialchars($data['nama']) . "' required>
											</div>

											<div class='form-group'>
											
												<select name='role' class='form-control' required>
													<option value='warga' " . ($data['role'] == 'warga' ? 'selected' : '') . ">Warga</option>
													<option value='panitia' " . ($data['role'] == 'panitia' ? 'selected' : '') . ">Panitia</option>
													<option value='pengqurban' " . ($data['role'] == 'pengqurban' ? 'selected' : '') . ">Pengqurban</option>
												</select>
											</div>

											<div class='form-group'>
												
												<input type='text' name='alamat' class='form-control' value='" . htmlspecialchars($data['alamat']) . "' required>
											</div>

											<div class='form-group'>
												
												<input type='text' name='no_hp' class='form-control' value='" . htmlspecialchars($data['no_hp']) . "' required>
											</div>

											<input type='submit' value='SIMPAN' class='submit-btn'>
										</form>
									</div>
								</div>";
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
				<?php
			}
			?>

			<!-- tabel pembagian Daging -->
			<?php
			if (isset($_GET['page']) && $_GET['page'] == 'peserta') {
				include 'koneksi.php';
				?>
				<div class="table-data">
					<?php if (in_array('admin', $roleList)): ?>
						<div class="form-statistik-container">
							<div id="form_warga">
								<!-- Form Tambah Peserta -->
								<h4>Tambah Peserta</h4>
								<form class="kolom-input" action="aksi/aksi_peserta.php" method="POST">
									<select name="nik" required>
										<option value="">NIK</option>
										<?php

										$queryNik = mysqli_query($conn, "SELECT nik, nama FROM user");
										while ($row = mysqli_fetch_assoc($queryNik)) {
											echo '<option value="' . htmlspecialchars($row['nik']) . '">' . htmlspecialchars($row['nik']) . ' - ' . htmlspecialchars($row['nama']) . '</option>';
										}
										?>
									</select>
									<select name="role" required>
										<option value="">-- Pilih Role --</option>
										<option value="warga">Warga</option>
										<option value="panitia">Panitia</option>
										<option value="pengqurban">Pengqurban</option>
									</select>
									<select name="id_hewan" required>
										<option value="">-- Pilih Hewan --</option>
										<option value="1">sapi</option>
										<option value="2">kambing</option>
									</select>

									<button type="submit">Simpan</button>
								</form>
							</div>


							<!-- TOTAL DAGING -->
							<?php
							// Ambil total daging dari jumlah_daging
							$queryTotal = mysqli_query($conn, "
						SELECT 
							SUM(CASE WHEN id_hewan = 1 THEN jumlah_total ELSE 0 END) AS total_sapi,
							SUM(CASE WHEN id_hewan = 2 THEN jumlah_total ELSE 0 END) AS total_kambing
						FROM hewan");
							$dataTotal = mysqli_fetch_assoc($queryTotal);
							$totalSapi = $dataTotal['total_sapi'] ?? 0;
							$totalKambing = $dataTotal['total_kambing'] ?? 0;

							$queryBagi = mysqli_query($conn, "
							SELECT 
								SUM(CASE WHEN jd.id_hewan = 1 THEN jd.jumlah_kg ELSE 0 END) AS diterima_sapi,
								SUM(CASE WHEN jd.id_hewan = 2 THEN jd.jumlah_kg ELSE 0 END) AS diterima_kambing
							FROM peserta p
							JOIN jumlah_daging jd ON p.id_jumlah = jd.id_jumlah
							WHERE p.status = 'sudah'");

							$dataBagi = mysqli_fetch_assoc($queryBagi);
							$diterimaSapi = $dataBagi['diterima_sapi'] ?? 0;
							$diterimaKambing = $dataBagi['diterima_kambing'] ?? 0;

							// Ambil peserta terakhir
							$queryTerakhir = mysqli_query($conn, "
						-- Ambil nama dan role peserta terakhir
						SELECT u.nama, p.role 
						FROM peserta p
						JOIN user u ON p.nik = u.nik
						ORDER BY p.id_peserta DESC
						LIMIT 1	");
							$dataTerakhir = mysqli_fetch_assoc($queryTerakhir);
							$namaTerakhir = $dataTerakhir['nama'] ?? 'Belum ada pembagian';
							$roleTerakhir = $dataTerakhir['role'] ?? '';

							?>
							<div class="statistik-daging">
								<div class="hewan-card">
									<img src="gambar/sapi2.png" alt="Sapi" style="width: 100px; height: 100px;" padding:0px;
										margin:0px;>
									<div class="info">
										<div><strong>Total</strong><br><?= number_format($totalSapi, 2, ',', '.') ?> Kg</div>
										<div><strong>Terbagi</strong><br><?= number_format($diterimaSapi, 2, ',', '.') ?> Kg
										</div>
									</div>
								</div>

								<div class="hewan-card">
									<img src="gambar/goat.png" alt="Kambing" style="width: 60px; height: 60px;">
									<div class="info">
										<div><strong>Total</strong><br><?= number_format($totalKambing, 2, ',', '.') ?> Kg</div>
										<div><strong>Terbagi</strong><br><?= number_format($diterimaKambing, 2, ',', '.') ?> Kg
										</div>
									</div>
								</div>

								<div class="penerima-terakhir">
									<h3>Penerima Daging terakhir:</h3>
									<p><?= htmlspecialchars($namaTerakhir) ?></p>
									<p><?= htmlspecialchars($roleTerakhir) ?></p>
								</div>
							</div>
						</div>
					<?php endif; ?>
					<!-- Total Daging -->

					<!-- Table peserta -->
					<div class="order">
						<div class="head" style="display: flex; align-items: center; gap: 10px;">
							<h3>Peserta</h3>
							<div style="display: flex; align-items: center; gap: 10px; margin-left: 20px;">
								<i class='bx bx-search' style="font-size: 25px;"></i>
								<input type="text" class="input-search" placeholder="Cari...">
							</div>
						</div>
						<table>
							<thead>
								<tr>
									<th>ID</th>
									<th>NIK</th>
									<th>Nama</th>
									<th>Role</th>
									<th>Hewan</th>
									<th>Jumlah Daging /Kg</th>
									<th>Status</th>
									<th>Qr Code</th>
									<?php if (in_array('admin', $roleList)): ?>
										<th>Aksi</th>
									<?php endif; ?>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query(
									$conn,
									"SELECT 
									peserta.id_peserta, 
									peserta.nik, 
									user.nama,
									peserta.role,
									peserta.id_hewan, 
									peserta.status,
									peserta.qr_code,
									hewan.nama_hewan,
									jumlah_daging.id_jumlah,
									jumlah_daging.jumlah_kg
								FROM peserta 
								JOIN jumlah_daging ON peserta.id_jumlah = jumlah_daging.id_jumlah
								JOIN user ON peserta.nik = user.nik
								JOIN hewan ON peserta.id_hewan = hewan.id_hewan"
								);
								while ($data = mysqli_fetch_assoc($query)) {
									echo "<tr>";
									echo "<td>" . htmlspecialchars($data['id_peserta']) . "</td>";
									echo "<td>" . htmlspecialchars($data['nik']) . "</td>";
									echo "<td>" . htmlspecialchars($data['nama']) . "</td>";
									echo "<td>" . htmlspecialchars($data['role']) . "</td>";
									echo "<td>" . htmlspecialchars($data['nama_hewan']) . "</td>";
									echo "<td>" . htmlspecialchars($data['jumlah_kg']) . "</td>";
									echo "<td>" . htmlspecialchars($data['status']) . "</td>";
									echo "<td>" . htmlspecialchars($data['qr_code']) . "</td>";
									echo "<td>";
									if (in_array('admin', $roleList)) {
										echo "<a href='hapus_peserta.php?id_peserta=" . urlencode($data['id_peserta']) . "' class='hapus-link' onclick=\"return confirm('hapus?')\"><i class='bx bx-trash' style='font-size: 18px; color: red;'></i></a>";
									}
									echo "</td>";
									echo "</tr>";


								}
								?>
							</tbody>
						</table>

					</div>

				</div>
				<?php
			}
			?>

			<!--KEUANGAN -->
			<?php
			if (isset($_GET['page']) && $_GET['page'] == 'keuangan') {
				include 'koneksi.php';
				?>
				<div class="table-data" style="position: relative;">
					<?php if (in_array('admin', $roleList)): ?>
						<div id="form_warga">
							<!-- Form Tambah Data Keuangan -->
							<h4>Tambah Data Keuangan</h4>
							<form class="kolom-input" action="aksi/aksi_keuangan.php" method="POST">
								<select name="nik" required>
									<option value="">Pilih NIK</option>
									<?php
									$queryNik = mysqli_query($conn, "SELECT nik, nama FROM user");
									while ($row = mysqli_fetch_assoc($queryNik)) {
										echo '<option value="' . htmlspecialchars($row['nik']) . '">' . htmlspecialchars($row['nik']) . ' - ' . htmlspecialchars($row['nama']) . '</option>';
									}
									?>
								</select>

								<select name="jenis" required>
									<option value="">Jenis Transaksi</option>
									<option value="pemasukan">Pemasukan</option>
									<option value="pengeluaran">Pengeluaran</option>
								</select>

								<select name="id_hewan" required>
									<option value="">Pilih Hewan</option>
									<option value="1">Sapi</option>
									<option value="2">Kambing</option>
									<option value="3">-</option>
								</select>

								<input type="text" name="keterangan" placeholder="Keterangan" required>
								<input type="text" name="jumlah" placeholder="Jumlah" required>
								<input type="text" name="harga" placeholder="Harga" required>
								<input type="date" name="tanggal" placeholder="Tanggal" required>

								<button type="submit">Simpan</button>
							</form>
						</div>
						<!-- Kotak Pemasukan, Pengeluaran, Saldo -->
						<?php
						$queryPemasukan = mysqli_query($conn, "SELECT SUM(total_harga) AS total_masuk FROM keuangan
							WHERE jenis = 'pemasukan'");
						$dataMasuk = mysqli_fetch_assoc($queryPemasukan);


						$queryPengeluaran = mysqli_query($conn, "SELECT SUM(total_harga) AS total_keluar FROM keuangan
							WHERE jenis = 'pengeluaran'");
						$dataKeluar = mysqli_fetch_assoc($queryPengeluaran);

						$queryTerakhir = mysqli_query($conn, "SELECT k.*, u.nama FROM keuangan k 
							JOIN user u ON k.nik = u.nik 
							ORDER BY k.tanggal DESC, k.id_keuangan DESC LIMIT 1");

						$dataTerakhir = mysqli_fetch_assoc($queryTerakhir);

						?>
						<div class="keuangan-kanan">
							<div class="card-keuangan">
								<div class="card-box card-pemasukan">
									<h4>Pemasukan</h4>
									<p>Rp <?= number_format($dataMasuk['total_masuk'] ?? 0, 0, '.', '.') ?></p>
								</div>
								<div class="card-box card-pengeluaran">
									<h4>Pengeluaran</h4>
									<p>Rp <?= number_format($dataKeluar['total_keluar'] ?? 0, 0, '.', '.') ?></p>
								</div>
								<div class="card-box card-saldo">
									<h4>Saldo Utama</h4>
									<p>Rp
										<?= number_format(($dataMasuk['total_masuk'] ?? 0) - ($dataKeluar['total_keluar'] ?? 0), 0, ',', '.') ?>
									</p>
								</div>
								<div class="card-box card-terakhir">
									<h4>Transaksi Terakhir</h4>
									<?php if ($dataTerakhir): ?>
										<p><strong><?= htmlspecialchars($dataTerakhir['nama']) ?></strong></p>
										<p><?= ucfirst(htmlspecialchars($dataTerakhir['jenis'])) ?> - Rp
											<?= number_format($dataTerakhir['total_harga'], 0, ',', '.') ?>
										</p>
										<p><?= date('d-m-Y', strtotime($dataTerakhir['tanggal'])) ?></p>
									<?php else: ?>
										<p>Belum ada transaksi.</p>
									<?php endif; ?>
								</div>

							</div>
						</div>
					<?php endif; ?>
					<!-- Tabel Keuangan -->
					<div class="order">
						<div class="head" style="display: flex; align-items: center; gap: 10px;">
							<h3>Keuangan</h3>
							<div style="display: flex; align-items: center; gap: 10px; margin-left: 20px;">
								<i class='bx bx-search' style="font-size: 25px;"></i>
								<input type="text" class="input-search" placeholder="Cari...">
							</div>
						</div>
						<table>
							<thead>
								<tr>
									<th>ID</th>
									<th>NIK</th>
									<th>Jenis</th>
									<th>Hewan</th>
									<th>Keterangan</th>
									<th>Jumlah</th>
									<th>Harga</th>
									<th>Total Harga</th>
									<th>Tanggal</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query(
									$conn,
									"SELECT 
									keuangan.*, 
									hewan.nama_hewan 
								FROM keuangan
								JOIN hewan ON keuangan.id_hewan = hewan.id_hewan"
								);

								while ($data = mysqli_fetch_assoc($query)) {
									echo "<tr>";
									echo "<td>" . htmlspecialchars($data['id_keuangan']) . "</td>";
									echo "<td>" . htmlspecialchars($data['nik']) . "</td>";
									echo "<td>" . htmlspecialchars($data['jenis']) . "</td>";
									echo "<td>" . htmlspecialchars($data["nama_hewan"] ?? '-') . "</td>";
									echo "<td>" . htmlspecialchars($data['keterangan']) . "</td>";
									echo "<td>" . htmlspecialchars($data['jumlah']) . "</td>";
									echo "<td>" . htmlspecialchars($data['harga']) . "</td>";
									echo "<td>" . htmlspecialchars($data['total_harga']) . "</td>";
									echo "<td>" . htmlspecialchars($data['tanggal']) . "</td>";
									echo "<td>
										<button class='btn btn-warning btn-sm' data-toggle='modal' data-target='#edituser" . $data['nik'] . "'><i class='bx bx-edit' style='font-size: 18px; color: green; background-color: transparent;'></i></button>
									";
									echo "<a href='hapus_keuangan.php?id_keuangan=" . urlencode($data['id_keuangan']) . "' class='hapus-link' onclick=\"return confirm('hapus?')\"><i class='bx bx-trash'  style='font-size: 18px; color: red;'></i></a>
									";
									echo "</td>";
									echo "</tr>";

									// Modal edit keuangan
									$nikOptions = '';
									$queryNik = mysqli_query($conn, "SELECT nik, nama FROM user");
									while ($rowNik = mysqli_fetch_assoc($queryNik)) {
										$selected = ($rowNik['nik'] == $data['nik']) ? "selected" : "";
										$nikOptions .= "<option value='" . htmlspecialchars($rowNik['nik']) . "' $selected>" . htmlspecialchars($rowNik['nik']) . " - " . htmlspecialchars($rowNik['nama']) . "</option>";
									}

									echo "
									<div id='edituser" . $data['nik'] . "' class='modal-overlay' style='display: none;'>
									<div class='modal-box'>
										<div class='modal-header'>
											<div class='modal-header-buttons'>
												<h4>Edit Keuangan</h4>
											</div>
											<span class='modal-close' onclick='closeModal(\"edituser" . $data['nik'] . "\")'>&times;</span>
										</div>

										<form method='POST' action='update/update_keuangan.php' class='modal-form-content'>
											<input type='hidden' name='nik' value='" . $data['nik'] . "'>

											<div class='form-group'>
											
												<select name='nik' class='form-control' required>
													" . $nikOptions . "
												</select>
											</div>

											<div class='form-group'>
												
												<select name='jenis' class='form-control' required>
													<option value='pemasukan' " . ($data['jenis'] == 'pemasukan' ? 'selected' : '') . ">Pemasukan</option>
													<option value='pengeluaran' " . ($data['jenis'] == 'pengeluaran' ? 'selected' : '') . ">Pengeluaran</option>
												</select>
											</div>

											<di class='form-group'>
												
												<select name='id_hewan' class='form-control' required>
													<option value='1' " . ($data['id_hewan'] == '1' ? 'selected' : '') . ">Sapi</option>
													<option value='2' " . ($data['id_hewan'] == '2' ? 'selected' : '') . ">Kambing</option>
													<option value='3' " . ($data['id_hewan'] == '3' ? 'selected' : '') . ">-</option>
												</select>
											</di>

											<div class='form-group'>												
												<input type='text' name='keterangan' class='form-control' value='" . htmlspecialchars($data['keterangan']) . "' required>

											</div>

											<div class='form-group'>												
												<input type='text' name='jumlah' class='form-control' value='" . htmlspecialchars($data['jumlah']) . "' required>
											</div>
											<div class='form-group'>
												<input type='text' name='harga' class='form-control' value='" . htmlspecialchars($data['harga']) . "' required>
											</div>

											<div class='form-group'>	
												<input type='date' name='tanggal' class='form-control' value='" . htmlspecialchars($data['tanggal']) . "' required>
											</div>
										

											<input type='submit' value='SIMPAN' class='submit-btn'>
										</form>
									</div>
								</div>";

								}
								?>
							</tbody>
						</table>
					</div>
				</div>

				<?php
			}
			?>

		</main>
		<!-- MAIN -->
	</section>
	<!-- CONTENT -->

	<script>
		// Tampilkan modal
		document.querySelectorAll("[data-toggle='modal']").forEach(button => {
			button.addEventListener("click", function () {
				const targetId = this.getAttribute("data-target");
				const modal = document.querySelector(targetId);
				if (modal) {
					modal.style.display = "block";
				}
			});
		});

		// Tutup modal jika klik tombol close
		document.querySelectorAll(".modal-edit .close, .modal-edit [data-dismiss='modal']").forEach(btn => {
			btn.addEventListener("click", function () {
				const modal = this.closest(".modal-edit");
				if (modal) {
					modal.style.display = "none";
				}
			});
		});

		// Tutup modal 
		window.addEventListener("click", function (event) {
			document.querySelectorAll(".modal-edit").forEach(modal => {
				if (event.target === modal) {
					modal.style.display = "none";
				}
			});
		});
	</script>


	<script src="script.js"></script>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const dropdown = document.getElementById('role-select');
			const inputRole = document.getElementById('selected-role');

			if (dropdown && inputRole) {
				dropdown.addEventListener('change', function () {
					inputRole.value = this.value;
				});
				// isi awal saat load
				inputRole.value = dropdown.value;
			}
		});
	</script>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			var btnTambah = document.getElementById('btn-tambah');
			var formTambah = document.getElementById('form_warga');
			if (btnTambah && formTambah) {
				btnTambah.addEventListener('click', function () {
					formTambah.scrollIntoView({ behavior: 'instant' });
				});
			}
		});
	</script>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			document.querySelectorAll('.input-search').forEach(function (input) {
				input.addEventListener('keyup', function () {
					var filter = input.value.toLowerCase();
					// Cari table terdekat dari input
					var table = input.closest('.order').querySelector('table');
					var rows = table.querySelectorAll('tbody tr');
					rows.forEach(function (row) {
						row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
					});
				});
			});
		});
	</script>

	<script>

		function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}
	</script>
</body>

</html>