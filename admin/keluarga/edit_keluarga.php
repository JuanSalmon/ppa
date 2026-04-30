<?php
    if(isset($_GET['kode'])){
        $sql_cek = "SELECT * FROM keluarga WHERE id_keluarga='".$_GET['kode']."'";
        $query_cek = mysqli_query($koneksi, $sql_cek);
        $data_cek = mysqli_fetch_array($query_cek,MYSQLI_BOTH);
    }
?>

<div class="card card-success">
	<div class="card-header">
		<h3 class="card-title"> 
			<i class="fa fa-edit"></i> Ubah Data Keluarga</h3>
	</div>
	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">

						
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Nama Anak</label>
					<div class="col-sm-5">
						<input type="text" class="form-control" id="nama_anak" name="nama_anak" value="<?php echo $data_cek['nama_anak']; ?>"/>
                        <input type="hidden" class="form-control" id="id_keluarga" name="id_keluarga" value="<?php echo $data_cek['id_keluarga']; ?>"
					 	/>
					</div>
				</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Ayah</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_ayah" name="nama_ayah" value="<?php echo $data_cek['nama_ayah']; ?>"
					 />
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Ibu</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_ibu" name="nama_ibu" value="<?php echo $data_cek['nama_ibu']; ?>"
					/>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Alamat</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo $data_cek['alamat']; ?>"
					/>
				</div>
			</div>

		<div class="card-footer">
			<input type="submit" name="Ubah" value="Simpan" class="btn btn-success">
			<a href="?page=data-keluarga" title="Kembali" class="btn btn-secondary">Batal</a>
		</div>
	</form>
</div>

<?php
		if (isset ($_POST['Ubah'])){

        $sql_ubah = "UPDATE keluarga SET
            nama_anak='".$_POST['nama_anak']."',
			nama_ayah='".$_POST['nama_ayah']."',
			nama_ibu='".$_POST['nama_ibu']."',
			alamat='".$_POST['alamat']."'
            WHERE id_keluarga='".$_POST['id_keluarga']."'";
        $query_ubah = mysqli_query($koneksi, $sql_ubah);

    if ($query_ubah) {
        echo "<script>
        Swal.fire({title: 'Ubah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=data-keluarga';
            }
        })</script>";
        }else{
        echo "<script>
        Swal.fire({title: 'Ubah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=data-keluarga';
            }
        })</script>";
    }
}
?>

