<div class="card card-primary">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-edit"></i> Tambah Data Keluarga</h3>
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
				<label class="col-sm-2 col-form-label">Nama Ayah</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_ayah" name="nama_ayah" placeholder="" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Nama Ibu</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="nama_ibu" name="nama_ibu" placeholder="" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-form-label">Alamat</label>
				<div class="col-sm-5">
					<input type="text" class="form-control" id="alamat" name="alamat" placeholder="" required>
				</div>
			</div>
		</div>
		<div class="card-footer">
			<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
			<a href="?page=data-keluarga" title="Kembali" class="btn btn-secondary">Batal</a>
		</div>
	</form>
</div>
<?php

    if (isset ($_POST['Simpan'])){
			$sql_simpan = "INSERT INTO keluarga (nama_anak, nama_ayah, nama_ibu, alamat) VALUES (
				'".$_POST['nama_anak']."',
				'".$_POST['nama_ayah']."',
				'".$_POST['nama_ibu']."',
				'".$_POST['alamat']."')";	
        $query_simpan = mysqli_query($koneksi, $sql_simpan);
        mysqli_close($koneksi);

    if ($query_simpan) { 
      echo "<script>
      Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=data-keluarga';
          }
      })</script>";
      }else{
      echo "<script>
      Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=add-keluarga';
          }
      })</script>";
	}
	}
     ?>
	 <!-- //selesai proses simpan data -->
