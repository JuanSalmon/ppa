<div class="card card-primary">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Tambah Data
		</h3>
	</div>

	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">

			<!-- Dropdown Nama Anak -->
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Anak</label>
				<div class="col-sm-5">
					<select name="nama_anak" id="nama_anak" class="form-control" required>
						<option value="">- Pilih Anak -</option>
						<?php
						$query_anak = "SELECT nama_anak FROM anak_ppa ORDER BY nama_anak ASC";
						$result_anak = mysqli_query($koneksi, $query_anak);
						if ($result_anak) {
							while ($row = mysqli_fetch_assoc($result_anak)) {
								$nama_anak = htmlspecialchars($row['nama_anak'], ENT_QUOTES, 'UTF-8');
								echo "<option value='$nama_anak'>$nama_anak</option>";
							}
						} else {
							echo "<option value=''>Gagal memuat data anak</option>";
						}
						?>
					</select>
				</div> 
			</div>

			<!-- Input Kategori Usia -->
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Kategori Usia</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="kategori_usia" name="kategori_usia" required>
				</div>
			</div>

			<!-- Dropdown Nama Mentor (simpan id_mentor) -->
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Mentor</label>
				<div class="col-sm-5">
					<select name="id_mentor" id="id_mentor" class="form-control" required>
						<option value="">- Pilih Mentor -</option>
						<?php
						$query_mentor = "SELECT id_mentor, nama_mentor FROM mentor ORDER BY nama_mentor ASC";
						$result_mentor = mysqli_query($koneksi, $query_mentor);
						if ($result_mentor) {
							while ($row = mysqli_fetch_assoc($result_mentor)) {
								$id_mentor = htmlspecialchars($row['id_mentor'], ENT_QUOTES, 'UTF-8');
								$nama_mentor = htmlspecialchars($row['nama_mentor'], ENT_QUOTES, 'UTF-8');
								echo "<option value='$id_mentor'>$nama_mentor</option>";
							}
						} else {
							echo "<option value=''>Gagal memuat data mentor</option>";
						}
						?>
					</select>
				</div>
			</div>

			<!-- Tombol Simpan -->
			<div class="card-footer">
				<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
				<a href="?page=data-kelompok_usia" class="btn btn-secondary">Batal</a>
			</div>
	</form>
</div>

<!-- Proses Simpan Data -->
<?php
if (isset($_POST['Simpan'])) {

	$nama_anak = mysqli_real_escape_string($koneksi, $_POST['nama_anak']);
	$kategori_usia = mysqli_real_escape_string($koneksi, $_POST['kategori_usia']);
	$id_mentor = mysqli_real_escape_string($koneksi, $_POST['id_mentor']);

	$sql_simpan = "INSERT INTO kelompok_usia (nama_anak, kategori_usia, id_mentor) VALUES (
		'$nama_anak',
		'$kategori_usia',
		'$id_mentor'
	)";
	$query_simpan = mysqli_query($koneksi, $sql_simpan);
	mysqli_close($koneksi);

	if ($query_simpan) {
		echo "<script>
			Swal.fire({
				title: 'Tambah Data Berhasil',
				icon: 'success',
				confirmButtonText: 'OK'
			}).then((result) => {
				if (result.value) {
					window.location = 'index.php?page=data-kelompok_usia';
				}
			});
		</script>";
	} else {
		echo "<script>
			Swal.fire({
				title: 'Tambah Data Gagal',
				icon: 'error',
				confirmButtonText: 'OK'
			}).then((result) => {
				if (result.value) {
					window.location = 'index.php?page=add-kelompok_usia';
				}
			});
		</script>";
	}
}
?>
