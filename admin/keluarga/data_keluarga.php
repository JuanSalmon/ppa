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

<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa fa-table"></i> Data Keluarga
        </h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <div class="table-responsive">
		<div class="table-responsive">
			<div>
				<?php if ($peran == 'Admin'): ?>
				<a href="?page=add-keluarga" class="btn btn-primary">
					<i class="fa fa-edit"></i> Tambah Data</a>
			
			<?php endif; ?>
			</div>
			<br>
            <br>
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anak</th>
                        <th>Nama Ayah</th>
                        <th>Nama Ibu</th>
                        <th>Alamat</th>
						<?php if ($peran == 'Admin'): ?>
                        <th>Aksi</th>
						<?php endif; ?>
                    </tr>
                </thead>
                <tbody>

                <?php
              $no = 1;
			  $sql = $koneksi->query("SELECT * from keluarga");
              while ($data= $sql->fetch_assoc()) {
            ?>

					<tr>
						<td>
							<?php echo $no++; ?>
						</td>
						<!-- <td align="center">
							<img src="foto/<?php echo $data['foto']; ?>" width="70px" />
						</td> -->
						<td>
							<?php echo $data['nama_anak']; ?>
						</td>
						<td>
							<?php echo $data['nama_ayah']; ?>
						</td>
						<td> 
							<?php echo $data['nama_ibu']; ?>
						</td>
						<td>
							<?php echo $data['alamat']; ?>
						</td>
						
						<?php if ($peran == 'Admin'): ?>
						<td>
							<a href="?page=edit-keluarga&kode=<?php echo $data['id_keluarga']; ?>" title="Ubah" class="btn btn-success btn-sm">
								<i class="fa fa-edit"></i>
							</a>
							<a href="?page=del-keluarga&kode=<?php echo $data['id_keluarga']; ?>" onclick="return confirm('Apakah anda yakin hapus data ini ?')"
							 title="Hapus" class="btn btn-danger btn-sm">
								<i class="fa fa-trash"></i>
						</td>
						<?php endif; ?>
					</tr>

					<?php
              }
            ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
