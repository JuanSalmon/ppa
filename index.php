<?php
//Mulai Sesion
session_start();
if (isset($_SESSION["ses_username"]) == "") {
	header("location: beranda.php");
} else {
	$data_id = $_SESSION["ses_id"];
	$data_nama = $_SESSION["ses_nama"];
	$data_user = $_SESSION["ses_username"];
	$data_level = $_SESSION["ses_level"];
}

//KONEKSI DB
include "inc/koneksi.php";

$sql = $koneksi->query("SELECT * from profil");
while ($data = $sql->fetch_assoc()) {

	$nama = $data['nama'];
}
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>PPA IO-500 EXODUS</title>
	<link rel="icon" href="dist/img/PPA.jpeg">
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Font Awesome -->
	<link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
	<!-- Ionicons -->
	<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
	<!-- DataTables -->
	<link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.css">
	<!-- overlayScrollbars -->
	<link rel="stylesheet" href="dist/css/adminlte.min.css">
	<!-- Select2 -->
	<link rel="stylesheet" href="plugins/select2/css/select2.min.css">
	<link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
	<!-- Google Font: Source Sans Pro -->
	<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
	<!-- Alert -->
	<script src="plugins/alert.js"></script>
</head>

<body class="hold-transition sidebar-mini">
	<!-- Site wrapper -->
	<div class="wrapper">
		<!-- Navbar -->
		<nav class="main-header navbar navbar-expand navbar-blue navbar-light">
			<!-- Left navbar links -->
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" data-widget="pushmenu" href="#">
						<i class="fas fa-bars text-white"></i>
					</a>
				</li>

			</ul>

			<!-- SEARCH FORM -->
			<ul class="navbar-nav ml-auto">

				<li class="nav-item d-none d-sm-inline-block">
					<a href="index.php" class="nav-link">
						<font color="white">
							<b>
								<?php echo $nama; ?>
							</b>
						</font>
					</a>
				</li>
			</ul>
		</nav>
		<!-- /.navbar -->

		<!-- Main Sidebar Container -->
		<aside class="main-sidebar sidebar-dark-primary elevation-4">
			<!-- Brand Logo -->
			<a href="#" class="brand-link">
				<img src="dist/img/gambar.png" alt="gambar.png" class="brand-image" style="opacity: .8">
				<span class="brand-text">PPA IO-500 EXODUS</span>
			</a>
			<!-- Sidebar -->
			<div class="sidebar">
				<!-- Sidebar user (optional) -->
				<div class="user-panel mt-2 pb-2 mb-2 d-flex">
					<div class="image">
						<img src="dist/img/user.png" class="img-circle elevation-1" alt="User Image">
					</div>
					<div class="info">
						<a href="?page=Admin" class="d-block">
							<?php echo $data_nama; ?>
						</a>
						<span class="badge badge-success">
							<?php echo $data_level; ?>
						</span>
					</div>
				</div>
				<!-- Sidebar Menu -->
				<nav class="mt-2">
					<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
						<!-- Level  -->
						<?php
						if ($data_level == "Admin") {
						?>
							<li class="nav-item">
								<a href="?page=Admin" class="nav-link">
									<i class="nav-icon fas fa-tachometer-alt"></i>
									<p>
										Dashboard
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-anak_ppa" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Anak PPA
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-keluarga" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Keluarga
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-sponsor" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Sponsor
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-pendidikan" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Pendidikan
									</p>
								</a>
							</li>
			
							<li class="nav-item">
								<a href="?page=data-pertumbuhan" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Pertumbuhan
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-mentor" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Mentor
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-kelompok_usia" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Kelompok Usia
									</p>
								</a>
							</li>
							<br>
							<br>
						<?php
						} elseif ($data_level == "Mentor") {
						?>
							<li class="nav-item">
								<a href="?page=Admin" class="nav-link">
									<i class="nav-icon fas fa-tachometer-alt"></i>
									<p>
										Dashboard
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-anak_ppa" class="nav-link">
									<i class="nav-icon far fa-user"></i>
									<p>
										Anak PPA
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-keluarga" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Keluarga
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-sponsor" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Sponsor
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-pendidikan" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Pendidikan
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-pertumbuhan" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Pertumbuhan
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-mentor" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Mentor
									</p>
								</a>
							</li> 
							<li class="nav-item">
								<a href="?page=data-kelompok_usia" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Kelompok Usia
									</p>
								</a>
							</li>
							<br>
							<br>
						<?php
						} elseif ($data_level == "YCI") {
						?>
							<li class="nav-item">
								<a href="?page=Admin" class="nav-link">
									<i class="nav-icon fas fa-tachometer-alt"></i>
									<p>
										Dashboard
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-anak_ppa" class="nav-link">
									<i class="nav-icon far fa-user"></i>
									<p>
										Anak PPA
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-keluarga" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Keluarga
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-sponsor" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Sponsor
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-pendidikan" class="nav-link">
									<i class="nav-icon far fa fa-users"></i>
									<p>
										Pendidikan
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-pertumbuhan" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Pertumbuhan
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-mentor" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Mentor
									</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="?page=data-kelompok_usia" class="nav-link">
									<i class="nav-icon far fa fa-flag"></i>
									<p>
										Kelompok Usia
									</p>
								</a>
							</li>
							<br>
							<br>
						<?php
						}
						?>
						<li class="nav-item">
							<a href="logout.php" id="btnLogout" class="nav-link">
								<i class="nav-icon far fa-circle text-danger"></i>
								<p>Logout</p>
							</a>
						</li>
						<!-- <li class="nav-item">
							<a onclick="konfirmasiLogout(event)" href="logout.php" class="nav-link">
								<i class="nav-icon far fa-circle text-danger"></i>
								<p>Logout</p>
							</a>
						</li> -->
						</u>
				</nav>
				<!-- /.sidebar-menu -->
			</div>
			<!-- /.sidebar -->
		</aside>

		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper">
			<!-- Content Header (Page header) -->
			<section class="content-header">
			</section>

			<!-- Main content -->
			<section class="content">
				<!-- /. WEB DINAMIS DISINI ############################################################################### -->
				<div class="container-fluid">

					<?php
					if (isset($_GET['page'])) {
						$hal = $_GET['page'];

						switch ($hal) {
							//Klik Halaman Home pegawai
							case 'Admin':
								include "home/admin.php";
								break;
							// case 'sekretaris':
							//   include "home/sekretaris.php";
							//   break;
							case 'mentor':
								include "home/anak_ppa.php";
								break;
							case 'yci':
								include "home/yci.php";
								break;

							//anak ppa
							case 'data-anak_ppa':
								include "admin/anak_ppa/data_anak_ppa.php";
								break;
							case 'add-anak_ppa':
								include "admin/anak_ppa/add_anak_ppa.php";
								break;
							case 'edit-anak_ppa':
								include "admin/anak_ppa/edit_anak_ppa.php";
								break;
							case 'view-anak_ppa':
								include "admin/anak_ppa/view_anak_ppa.php";
								break;
							case 'del-anak_ppa':
								include "admin/anak_ppa/del_anak_ppa.php";
								break;

								//keluarga
							case 'add-keluarga':
								include "admin/keluarga/add_keluarga.php";
								break;
							case 'data-keluarga':
								include "admin/keluarga/data_keluarga.php";
								break;
							case 'edit-keluarga':
								include "admin/keluarga/edit_keluarga.php";
								break;
							case 'del-keluarga':
								include "admin/keluarga/del_keluarga.php";
								break;
							case 'view-keluarga':
								include "admin/keluarga/keluarga.php";
								break;
							
							//kelompok usia
							case 'data-kelompok_usia':
								include "admin/kelompok_usia/data_kelompok_usia.php";
								break;
							case 'add-kelompok_usia':
								include "admin/kelompok_usia/add_kelompok_usia.php";
								break;
							case 'edit-kelompok_usia':
								include "admin/kelompok_usia/edit_kelompok_usia.php";
								break;
							case 'del-kelompok_usia':
								include "admin/kelompok_usia/del_kelompok_usia.php";
								break;
							case 'view-kelompok_usia':
								include "admin/kelompok_usia/view_kelompok_usia.php";
								break;

							//penugasan
							case 'data-mentor':
								include "admin/mentor/data_mentor.php";
								break;
							case 'add-mentor':
								include "admin/mentor/add_mentor.php";
								break;
							case 'edit-mentor':
								include "admin/mentor/edit_mentor.php";
								break;
							case 'del-mentor':
								include "admin/mentor/del_mentor.php";
								break;
							case 'view-mentor':
								include "admin/mentor/view_mentor.php";
								break;

							//laporan
							case 'data-pendidikan':
								include "admin/pendidikan/data_pendidikan.php";
								break;
							case 'add-pendidikan':
								include "admin/pendidikan/add_pendidikan.php";
								break;
							case 'edit-pendidikan':
								include "admin/pendidikan/edit_pendidikan.php";
								break;
							case 'del-pendidikan':
								include "admin/pendidikan/del_pendidikan.php";
								break;
							case 'view-pendidikan':
								include "admin/pendidikan/view_pendidikan.php";
								break;

							//laporan
							case 'data-sponsor':
								include "admin/sponsor/data_sponsor.php";
								break;
							case 'add-sponsor':
								include "admin/sponsor/add_sponsor.php";
								break;
							case 'edit-sponsor':
								include "admin/sponsor/edit_sponsor.php";
								break;
							case 'del-sponsor':
								include "admin/sponsor/del_sponsor.php";
								break;
							case 'view-sponsor':
								include "admin/sponsor/view_sponsor.php";
								break;

							// laporan pertumbuhan
  							  case 'data-pertumbuhan':
							include "admin/pertumbuhan/data_pertumbuhan.php";
							break;
						case 'add-pertumbuhan':
							include "admin/pertumbuhan/add_pertumbuhan.php";
							break;
						case 'edit-pertumbuhan':
							include "admin/pertumbuhan/edit_pertumbuhan.php";
							break;
						case 'del-pertumbuhan':
							include "admin/pertumbuhan/del_pertumbuhan.php";
							break;
						case 'view-pertumbuhan':
							include "admin/pertumbuhan/view_pertumbuhan.php";
							break;

							//Profil
							case 'data-profil':
								include "admin/profil/data_profil.php";
								break;
							case 'edit-profil':
								include "admin/profil/edit_profil.php";
							break;


							//default
							default:
								echo "<center><h1> ERROR !</h1></center>";
								break;
						}
					} else {
						// Auto Halaman Home 
						if ($data_level == "Admin") {
							include "home/admin.php";
						} elseif ($data_level == "Mentor") {
							include "home/admin.php";
						} elseif ($data_level == "YCI") {
							include "home/admin.php";
						}
					}
					?>

				</div>
			</section>
			<!-- /.content -->
		</div>
		<!-- /.content-wrapper -->

		<footer class="main-footer">
			<div class="float-right d-none d-sm-block">
				Copyright &copy;
				<a target="_blank" href="https://www.instagram.com/dhynluin_?igsh=dDBsaGN5YW4wM2s=">
					<strong> Dinda</strong>
				</a>
				All rights reserved.
			</div>
			<b>Created 2025</b>
		</footer>

		<!-- Control Sidebar -->
		<aside class="control-sidebar control-sidebar-dark">
			<!-- Control sidebar content goes here -->
		</aside>
		<!-- /.control-sidebar -->
	</div>
	<!-- ./wrapper -->

	<!-- jQuery -->
	<script src="plugins/jquery/jquery.min.js"></script>
	<!-- Bootstrap 4 -->
	<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
	<!-- SweetAlert — harus SETELAH jQuery -->
	<script src="plugins/alert.js"></script>
	<!-- Select2 -->
	<script src="plugins/select2/js/select2.full.min.js"></script>
	<!-- DataTables -->
	<script src="plugins/datatables/jquery.dataTables.js"></script>
	<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
	<!-- AdminLTE -->
	<script src="dist/js/adminlte.min.js"></script>
	<script src="dist/js/demo.js"></script>
	<!-- Export buttons -->
	<script src="plugins/jquery-datatable/extensions/export/dataTables.buttons.min.js"></script>
	<script src="plugins/jquery-datatable/extensions/export/buttons.flash.min.js"></script>
	<script src="plugins/jquery-datatable/extensions/export/jszip.min.js"></script>
	<script src="plugins/jquery-datatable/extensions/export/pdfmake.min.js"></script>
	<script src="plugins/jquery-datatable/extensions/export/vfs_fonts.js"></script>
	<script src="plugins/jquery-datatable/extensions/export/buttons.html5.min.js"></script>
	<script src="plugins/jquery-datatable/extensions/export/buttons.print.min.js"></script>

	<script>
	$(function() {
		$("#example1").DataTable();
		$('#example2').DataTable({
		"paging": true,
		"lengthChange": false,
		"searching": false,
		"ordering": true,
		"info": true,
		"autoWidth": false,
		});

		// Select2
		$('.select2').select2();
		$('.select2bs4').select2({ theme: 'bootstrap4' });
	});
	</script>

	<script>
	function konfirmasiLogout(e) {
		e.preventDefault();
		Swal.fire({
		title: 'Konfirmasi Logout',
		text: 'Apakah Anda yakin ingin keluar?',
		icon: 'question',
		showCancelButton: true,
		confirmButtonText: 'Ya, Keluar',
		cancelButtonText: 'Batal',
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#6c757d'
		}).then((result) => {
		if (result.isConfirmed) {
			window.location = 'logout.php';
		}
		});
	}
	</script>
</body>

</html>