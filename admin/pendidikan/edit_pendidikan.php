<?php

    if(isset($_GET['kode'])){
        $sql_cek = "SELECT * FROM pendidikan WHERE id_pendidikan='".$_GET['kode']."'";
        $query_cek = mysqli_query($koneksi, $sql_cek);
        $data_cek = mysqli_fetch_array($query_cek,MYSQLI_BOTH);
    }
?>

<div class="card card-success">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Ubah Data Pendidikan</h3>
	</div> 
	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Anak</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_anak" name="nama_anak" value="<?php echo $data_cek['nama_anak']; ?>"
					 readonly/>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Sekolah</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_sekolah" name="nama_sekolah" value="<?php echo $data_cek['nama_sekolah']; ?>"
					/>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Tingkat Pendidikan</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="tingkat_pendidikan" name="tingkat_pendidikan" value="<?php echo $data_cek['tingkat_pendidikan']; ?>"
					/>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Status</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="status" name="status" value="<?php echo $data_cek['status']; ?>"
					/>
				</div>
			</div>
		</div>

		<div class="card-footer">
			<input type="submit" name="Ubah" value="Simpan" class="btn btn-success">
			<a href="?page=data-pendidikan" title="Kembali" class="btn btn-secondary">Batal</a>
		</div>
	</form>
</div>

<?php

	
if (isset ($_POST['Ubah'])){

        $sql_ubah = "UPDATE pendidikan SET
			nama_anak='".$_POST['nama_anak']."',
			nama_sekolah='".$_POST['nama_sekolah']."',
			tingkat_pendidikan='".$_POST['tingkat_pendidikan']."',
			status='".$_POST['status']."'
            WHERE nama_anak='".$_POST['nama_anak']."'";
        $query_ubah = mysqli_query($koneksi, $sql_ubah);

    if ($query_ubah) {
        echo "<script>
        Swal.fire({title: 'Ubah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=data-pendidikan';
            }
        })</script>";
        }else{
        echo "<script>
        Swal.fire({title: 'Ubah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=data-pendidikan';
            }
        })</script>";
    }
}
?>

