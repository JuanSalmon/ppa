<?php

if (isset($_GET['kode'])) {
	$sql_cek = "SELECT * FROM pertumbuhan WHERE id_pertumbuhan='" . $_GET['kode'] . "'";
	$query_cek = mysqli_query($koneksi, $sql_cek);
	$data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>

<div class="card card-success">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Ubah Data Pertumbuhan
		</h3>
	</div>
	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Anak</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_anak" name="nama_anak" value="<?php echo $data_cek['nama_anak']; ?>"
						readonly />
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Tinggi</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="tinggi" name="tinggi" value="<?php echo $data_cek['tinggi']; ?>" />
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Berat</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="berat" name="berat" value="<?php echo $data_cek['berat']; ?>" />
				</div>
			</div>
		</div>

		<div class="card-footer">
			<input type="submit" name="Ubah" value="Simpan" class="btn btn-success">
			<a href="?page=data-pertumbuhan" title="Kembali" class="btn btn-secondary">Batal</a>
		</div>
	</form>
</div>

<?php

if (isset($_POST['Ubah'])) {

		$sql_ubah = "UPDATE pertumbuhan SET
			nama_anak='" . $_POST['nama_anak'] . "',
			tinggi='" . $_POST['tinggi'] . "',
			berat='" . $_POST['berat'] . "'
			WHERE nama_anak='" . $_POST['nama_anak'] . "'";
		$query_ubah = mysqli_query($koneksi, $sql_ubah);

	if ($query_ubah) {
		echo "<script>
        Swal.fire({title: 'Ubah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=data-pertumbuhan';
            }
        })</script>";
	} else {
		echo "<script>
        Swal.fire({title: 'Ubah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=data-pertumbuhan';
            }
        })</script>";
	}
}
?>
