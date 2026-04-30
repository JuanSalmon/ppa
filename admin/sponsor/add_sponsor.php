<div class="card card-primary">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Tambah Data
		</h3>
	</div>
	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Sponsor</label>
				<div class="col-sm-5">
					<input type="hidden" class="form-control" id="id_sponsor" name="id_sponsor" placeholder="" required>
					<input type="text" class="form-control" id="nama_sponsor" name="nama_sponsor" placeholder="" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Asal Negara</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="asal_negara" name="asal_negara" placeholder="" required>
				</div>
			</div>
			<!-- Dropdown Nama anak -->
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Anak</label>
				<div class="col-sm-5">
					<select name="nama_anak" id="nama_anak" class="form-control" required>
						<option value="">- Pilih Anak -</option>
						<?php
						$result = mysqli_query($koneksi, "SELECT nama_anak FROM anak_ppa");
						while ($row = mysqli_fetch_assoc($result)) {
							echo "<option value='" . $row['nama_anak'] . "'>" . $row['nama_anak'] . "</option>";
						}
						?>
					</select>
				</div>
			</div>
			<div class="card-footer">
				<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
				<a href="?page=data-sponsor" title="Kembali" class="btn btn-secondary">Batal</a>
			</div>
	</form>
</div>
<?php
if (isset($_POST['Simpan'])) {

	$sql_simpan = "INSERT INTO sponsor (id_sponsor, nama_sponsor, asal_negara, nama_anak) VALUES (
			'" . $_POST['id_sponsor'] . "',
            '" . $_POST['nama_sponsor'] . "',
			'" . $_POST['asal_negara'] . "',
			'" . $_POST['nama_anak'] . "')";
	$query_simpan = mysqli_query($koneksi, $sql_simpan);
	mysqli_close($koneksi);

	if ($query_simpan) {
		echo "<script>
      Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=data-sponsor';
          }
      })</script>";
	} else {
		echo "<script>
      Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=add-sponsor';
          }
      })</script>";
	}
}
	
     //selesai proses simpan data
