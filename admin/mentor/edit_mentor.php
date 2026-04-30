<?php

    if(isset($_GET['kode'])){
        $sql_cek = "SELECT * FROM mentor WHERE id_mentor='".$_GET['kode']."'";
        $query_cek = mysqli_query($koneksi, $sql_cek);
        $data_cek = mysqli_fetch_array($query_cek,MYSQLI_BOTH);
    }
?>

<div class="card card-success">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Ubah Data Mentor</h3>
	</div> 
	<form action="" method="post" enctype="multipart/form-data">
		<div class="card-body">

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Mentor</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_mentor" name="nama_mentor" value="<?php echo $data_cek['nama_mentor']; ?>"
					/>
					<input type="hidden" class="form-control" id="id_mentor" name="id_mentor" value="<?php echo $data_cek['id_mentor']; ?>"/>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Jenis Kelamin</label>
				<div class="col-sm-4">
					<select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
						<option value="">-- Pilih --</option>
						<?php
                			//cek data yg dipilih sebelumnya
                			if ($data_cek['jenis_kelamin'] == "Laki - laki") echo "<option value='Laki - laki' selected>Laki - laki</option>";
                			else echo "<option value='Laki - laki'>Laki - laki</option>";

                			if ($data_cek['jenis_kelamin'] == "Perempuan") echo "<option value='Perempuan' selected>Perempuan</option>";
                			else echo "<option value='Perempuan'>Perempuan</option>";
            				?>
					</select>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Alamat</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo $data_cek['alamat']; ?>"
					/>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Tahun Masuk</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="tahun_masuk" name="tahun_masuk" value="<?php echo $data_cek['tahun_masuk']; ?>"
					/>
				</div>
			</div>
		<div class="card-footer">
			<input type="submit" name="Ubah" value="Simpan" class="btn btn-success">
			<a href="?page=data-mentor" title="Kembali" class="btn btn-secondary">Batal</a>
		</div>
	</form>
</div>

<?php
	
if (isset ($_POST['Ubah'])){

        $sql_ubah = "UPDATE mentor SET
			id_mentor='".$_POST['id_mentor']."',
			nama_mentor='".$_POST['nama_mentor']."',
			jenis_kelamin='".$_POST['jenis_kelamin']."',
			alamat='".$_POST['alamat']."',
			tahun_masuk='".$_POST['tahun_masuk']."'
			WHERE id_mentor='".$_POST['id_mentor']."'";
        $query_ubah = mysqli_query($koneksi, $sql_ubah);

    if ($query_ubah) {
        echo "<script>
        Swal.fire({title: 'Ubah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=data-mentor';
            }
        })</script>";
        }else{
        echo "<script>
        Swal.fire({title: 'Ubah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=data-mentor';
            }
        })</script>";
    }
}
?>

