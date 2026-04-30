<div class="card card-primary">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Tambah Data Mentor</h3>
	</div>
	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_mentor" name="nama_mentor" placeholder="" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Jenis Kelamin</label>
				<div class="col-sm-5">
					<select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
						<option>- Pilih -</option>
						<option>Laki - laki</option>
						<option>Perempuan</option>
					</select>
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
			<a href="?page=data-mentor" title="Kembali" class="btn btn-secondary">Batal</a>
		</div>
	</form>
</div>
<?php
    if (isset ($_POST['Simpan'])){
		
        $sql_simpan = "INSERT INTO mentor (nama_mentor, jenis_kelamin, alamat, tahun_masuk) VALUES (
            '".$_POST['nama_mentor']."',
			'".$_POST['jenis_kelamin']."',
			'".$_POST['alamat']."',
			'".$_POST['tahun_masuk']."')";
        $query_simpan = mysqli_query($koneksi, $sql_simpan);
        mysqli_close($koneksi);

    if ($query_simpan) {
      echo "<script>
      Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=data-mentor';
          }
      })</script>";
      }else{
      echo "<script>
      Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=add-mentor';
          }
      })</script>";
	}
	}
     //selesai proses simpan data
?>