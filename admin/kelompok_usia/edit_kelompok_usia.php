<?php
if (isset($_GET['kode'])) {
    $sql_cek = "SELECT * FROM kelompok_usia WHERE id_kelompok_usia='" . $_GET['kode'] . "'";
    $query_cek = mysqli_query($koneksi, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>

<div class="card card-success">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa fa-edit"></i> Ubah Data Kelompok Usia
        </h3>
    </div>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="card-body">

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nama Anak</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control" id="nama_anak" name="nama_anak" value="<?php echo $data_cek['nama_anak']; ?>" readonly />
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Kategori Usia</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control" id="kategori_usia" name="kategori_usia" value="<?php echo $data_cek['kategori_usia']; ?>" />
                </div>
            </div>

            <!-- Dropdown Nama Mentor (simpan id_mentor) -->
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nama Mentor</label>
                <div class="col-sm-5">
                    <select name="id_mentor" id="id_mentor" class="form-control" required>
                        <option value="">- Pilih Mentor -</option>
                        <?php
                        $query_mentor = "SELECT id_mentor, nama_mentor FROM mentor ORDER BY nama_mentor ASC";
                        $result_mentor = mysqli_query($koneksi, $query_mentor);
                        if ($result_mentor) {
                            while ($row = mysqli_fetch_assoc($result_mentor)) {
                                $id_mentor = htmlspecialchars($row['id_mentor'], ENT_QUOTES, 'UTF-8');
                                $nama_mentor = htmlspecialchars($row['nama_mentor'], ENT_QUOTES, 'UTF-8');
                                echo "<option value='$id_mentor'>$nama_mentor</option>";
                            }
                        } else {
                            echo "<option value=''>Gagal memuat data mentor</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="card-footer">
                <input type="submit" name="Ubah" value="Simpan" class="btn btn-success">
                <a href="?page=data-kelompok_usia" title="Kembali" class="btn btn-secondary">Batal</a>
            </div>
    </form>
</div>

<?php
if (isset($_POST['Ubah'])) {

	$nama_anak = mysqli_real_escape_string($koneksi, $_POST['nama_anak']);
	$kategori_usia = mysqli_real_escape_string($koneksi, $_POST['kategori_usia']);
	$id_mentor = mysqli_real_escape_string($koneksi, $_POST['id_mentor']);

$sql_simpan = "UPDATE kelompok_usia SET 
	nama_anak = '$nama_anak',
	kategori_usia = '$kategori_usia',
	id_mentor = '$id_mentor'
	WHERE id_kelompok_usia = '" . $_GET['kode'] . "'";

	$query_simpan = mysqli_query($koneksi, $sql_simpan);
	mysqli_close($koneksi);

	if ($query_simpan) {
		echo "<script>
			Swal.fire({
				title: 'Tambah Data Berhasil',
				icon: 'success',
				confirmButtonText: 'OK'
			}).then((result) => {
				if (result.value) {
					window.location = 'index.php?page=data-kelompok_usia';
				}
			});
		</script>";
	} else {
		echo "<script>
			Swal.fire({
				title: 'Tambah Data Gagal',
				icon: 'error',
				confirmButtonText: 'OK'
			}).then((result) => {
				if (result.value) {
					window.location = 'index.php?page=edit-kelompok_usia';
				}
			});
		</script>";
	}
}
?>