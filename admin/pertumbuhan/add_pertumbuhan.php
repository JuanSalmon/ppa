<div class="card card-primary">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Tambah Data</h3>
	</div>
	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">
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
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Tinggi</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="tinggi" name="tinggi" placeholder="" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Berat</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="berat" name="berat" placeholder="" required>
				</div>
			</div>
		<div class="card-footer">
			<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
			<a href="?page=data-pertumbuhan" title="Kembali" class="btn btn-secondary">Batal</a>
		</div>
	</form>
</div>
<?php
    if (isset ($_POST['Simpan'])){
		
        $sql_simpan = "INSERT INTO pertumbuhan (nama_anak, tinggi, berat) VALUES (
            '".$_POST['nama_anak']."',
			'".$_POST['tinggi']."',
			'".$_POST['berat']."')";
        $query_simpan = mysqli_query($koneksi, $sql_simpan);
        mysqli_close($koneksi);

    if ($query_simpan) {
      echo "<script>
      Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=data-pertumbuhan';
          }
      })</script>";
      }else{
      echo "<script>
      Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=add-pertumbuhan';
          }
      })</script>";
	}}
	
     //selesai proses simpan data
?>