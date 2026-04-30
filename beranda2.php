<?php
include "inc/koneksi.php";

if (isset($_POST['btnLogin'])) {
	$username = mysqli_real_escape_string($koneksi, $_POST['username']);
	$sandi = mysqli_real_escape_string($koneksi, $_POST['sandi']);

	$sql_login = "SELECT * FROM pengguna WHERE BINARY username='$username' AND sandi='$sandi'";
	$query_login = mysqli_query($koneksi, $sql_login);
	$data_login = mysqli_fetch_array($query_login, MYSQLI_BOTH);
	$jumlah_login = mysqli_num_rows($query_login);

	if ($jumlah_login == 1) {
		session_start();
		$_SESSION["ses_id"] = $data_login["id_pengguna"];
		$_SESSION["ses_nama"] = $data_login["nama"];
		$_SESSION["ses_username"] = $data_login["username"];
		$_SESSION["ses_password"] = $data_login["sandi"];
		$_SESSION["ses_level"] = $data_login["level"];

		echo "<script>
			Swal.fire({title: 'Login Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
			}).then((result) => {if (result.value)
				{window.location = 'index.php';}
			})</script>";
	} else {
		echo "<script>
			Swal.fire({title: 'Login Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
			}).then((result) => {if (result.value)
				{window.location = window.location.href;}
			})</script>";
	}
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Beranda | PPA IO-500 EXODUS</title>
	<link rel="icon" href="dist/img/PPA.PNG" />

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />

	<!-- Font Awesome & AdminLTE -->
	<link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css" />
	<link rel="stylesheet" href="dist/css/adminlte.min.css" />
	<!-- SweetAlert -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<style>
		body {
			background-color: #f8f9fa;
			margin: 0;
			padding: 0;
		}

		.hero {
			background-color: #007bff;
			color: white;
			padding: 29px 20px;
			text-align: center;
		}

.visi-misi {
    margin: 30px auto;
    padding: 40px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    min-height: 60vh;
    max-width: 1000px;
}


		footer {
			background-color: #343a40;
			color: white;
			padding: 18px 0;
			text-align: center;
			margin-top: 35px;
		}

		.btn-login {
			background-color: #007bff;
			color: white;
			padding: 11px 40px;
			border-radius: 28px;
			font-weight: bold;
			transition: 0.3s ease;
			text-decoration: none;
			display: inline-block;
			border: 1px solid white;
		}

		.btn-login:hover {
			background-color: white;
			color: #007bff;
			border: 1px solid blue;
		}
	</style>
</head>

<body>

	<!-- Header -->
	<div class="hero">
		<h1>Selamat Datang di PPA IO-500 EXODUS</h1>
		<a href="#" id="btnMasuk" class="btn btn-login" onclick="tampilkanLogin()">Masuk ke Login</a>
	</div>

	<!-- Main Content -->
	<main>
		<div class="container">
			<!-- Visi Misi -->
			<div id="visiMisi" class="visi-misi">
				<h2 class="text-center">Visi & Misi</h2>
				<hr />
				<h4>Visi</h4>
				<p>MENJADI SERUPA DENGAN KRISTUS</p>
				<h4>Misi</h4>
				<ul>
					<li>MENGASIHI TUHAN DENGAN BERIBADAH, MELAYANI, DAN BERSAKSI</li>
					<li>SEHAT DAN TUMBUH SECARA JASMANI DAN ROHANI</li>
					<li>CERDAS, BERKREATIF, BERINOVATIF DAN TIDAK MUDAH MENYERAH</li>
					<li>MENGASIHI DIRIKU, SESAMA DAN LINGKUNGANKU</li>
				</ul>
			</div>

			<!-- Login Form -->
			<div id="formLogin" class="visi-misi" style="display: none;">
				<h2 class="text-center">Login</h2>
				<hr>
				<center><img src="dist/img/PPA.jpeg" width="180px" /></center>
				<br>
				<form action="" method="post">
					<div class="input-group">
						<input type="text" class="form-control" name="username" placeholder="Username" required>
						<div class="input-group-append">
							<div class="input-group-text"><span class="fas fa-user"></span></div>
						</div>
					</div>
					<div class="input-group">
						<input type="password" class="form-control" name="sandi" placeholder="sandi" required>
						<div class="input-group-append">
							<div class="input-group-text"><span class="fas fa-lock"></span></div>
						</div>
					</div>
					<div class="row">
							<button type="submit" name="btnLogin" class="btn btn-primary btn-block">Masuk</button>
						
							<button type="button" class="btn btn-secondary btn-block" onclick="kembaliVisiMisi()">Kembali</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</main>

	<!-- Footer -->
	<footer class="main-footer">
		<div>
			Copyright &copy;
			<a target="_blank" href="https://www.instagram.com/dhynluin_?igsh=dDBsaGN5YW4wM2s=">
				<strong> Dinda</strong>
			</a>
			All rights reserved.
		</div>
		<b>Created 2025</b>
	</footer>

	<!-- Script -->
	<script>
		function tampilkanLogin() {
			document.getElementById("visiMisi").style.display = "none";
			document.getElementById("formLogin").style.display = "block";
			document.getElementById("btnMasuk").style.display = "none";
			window.scrollTo(0, document.getElementById("formLogin").offsetTop);
		}

		function kembaliVisiMisi() {
			document.getElementById("formLogin").style.display = "none";
			document.getElementById("visiMisi").style.display = "block";
			document.getElementById("btnMasuk").style.display = "inline-block";
			window.scrollTo(0, document.getElementById("visiMisi").offsetTop);
		}
	</script>

	<script src="plugins/jquery/jquery.min.js"></script>
	<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="dist/js/adminlte.min.js"></script>
</body>

</html>
