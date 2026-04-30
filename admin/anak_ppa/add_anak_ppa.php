<div class="card card-primary">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Tambah Data</h3>
	</div>
	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">
			<div class="form-group row"> 
				<label class="col-sm-2 col-form-label">Nama Anak</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_anak" name="nama_anak" placeholder="" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Tempat Lahir</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Jenis Kelamin</label>
				<div class="col-sm-5">
					<select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
						<option>- Pilih -</option>
						<option>Laki - Laki</option>
						<option>Perempuan</option>
					</select>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Usia</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="usia" name="usia" placeholder="" required>
				</div>
			</div>	
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Alamat</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="alamat" name="alamat" placeholder="" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Tahun Masuk</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="tahun_masuk" name="tahun_masuk" placeholder="" required>
				</div>
			</div>
		<div class="card-footer">
			<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
			<a href="?page=data-anak_ppa" title="Kembali" class="btn btn-secondary">Batal</a>
		</div>
	</form>
</div>
<?php

    if (isset ($_POST['Simpan'])){
        $sql_simpan = "INSERT INTO anak_ppa (nama_anak, tempat_lahir, jenis_kelamin, usia, alamat, tahun_masuk) VALUES (
			'".$_POST['nama_anak']."',
			'".$_POST['tempat_lahir']."',
			'".$_POST['jenis_kelamin']."',
			'".$_POST['usia']."',
			'".$_POST['alamat']."',
			'".$_POST['tahun_masuk']."')";

        $query_simpan = mysqli_query($koneksi, $sql_simpan);
        mysqli_close($koneksi);
// var_dump($_POST);
		

    if ($query_simpan) {
      echo "<script>
      Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=data-anak_ppa';
          }
      })</script>";
      }else{
      echo "<script>
      Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=add-anak_ppa';
          }
      })</script>";
	}
}	
     //selesai proses simpan data
?>
