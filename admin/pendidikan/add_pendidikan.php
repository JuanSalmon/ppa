<?php
// Memulai sesi jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Ambil informasi sesi
$id_user = $_SESSION['ses_id'] ?? null;
$nama_user = $_SESSION['ses_nama'] ?? null;
$peran = $_SESSION['ses_level'] ?? null;

// Koneksi ke database
include "inc/koneksi.php";

?>

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa fa-edit"></i> Tambah Data Pendidikan</h3>
    </div>
    <form action="" method="post">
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
                <label class="col-sm-2 col-form-label">Nama Sekolah</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control" id="nama_sekolah" name="nama_sekolah" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Tingkat Pendidikan</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control" id="tingkat_pendidikan" name="tingkat_pendidikan" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Status</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control" id="status" name="status" required>
                </div>
            </div>
        <div class="card-footer">
            <input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
            <a href="?page=data-pendidikan" title="Kembali" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php
    if (isset ($_POST['Simpan'])){
		
        $sql_simpan = "INSERT INTO pendidikan (nama_anak, nama_sekolah, tingkat_pendidikan, status) VALUES (
            '".$_POST['nama_anak']."',
			'".$_POST['nama_sekolah']."',
			'".$_POST['tingkat_pendidikan']."',
			'".$_POST['status']."')";
        $query_simpan = mysqli_query($koneksi, $sql_simpan);
        mysqli_close($koneksi);

    if ($query_simpan) {
      echo "<script>
      Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=data-pendidikan';
          }
      })</script>";
      }else{
      echo "<script>
      Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
      }).then((result) => {if (result.value){
          window.location = 'index.php?page=add-pendidikan';
          }
      })</script>";
	}
	}
     //selesai proses simpan data
?>
