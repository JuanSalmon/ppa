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
			<i class="fa fa-table"></i> Data Anak</h3>
	</div>
	<!-- /.card-header -->
	<div class="card-body">
		<div class="table-responsive">
			
			<div>
				<?php if ($peran == 'Admin'): ?>
				<a href="?page=add-anak_ppa" class="btn btn-primary">
					<i class="fa fa-edit"></i> Tambah Data</a>
				<?php endif; ?>
			</div>
			
			<br>
			<table id="example1" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>No</th>
						<th>Nama Anak</th>
						<th>Tempat Lahir</th>
						<th>Jenis Kelamin</th>
						<th>Usia</th>
						<th>Alamat</th>
						<th>Tahun Masuk</th>
						<?php if ($peran == 'Admin'): ?>
						<th>Aksi</th>
						<?php endif; ?>
					</tr>
				</thead>
				<tbody>

					<?php
              $no = 1;
			  $sql = $koneksi->query("SELECT * from anak_ppa");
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
							<?php echo $data['tempat_lahir']; ?>
						</td>
						<td> 
							<?php echo $data['jenis_kelamin']; ?>
						</td>
						<td>
							<?php echo $data['usia']; ?>
						</td>
						<td>
							<?php echo $data['alamat']; ?>
						</td>
						<td>
							<?php echo $data['tahun_masuk']; ?>
						</td>
						<?php if ($peran == 'Admin'): ?>
						<td>
							<a href="?page=edit-anak_ppa&kode=<?php echo $data['nama_anak']; ?>" title="Ubah" class="btn btn-success btn-sm">
								<i class="fa fa-edit"></i>
							</a>
							<a href="?page=del-anak_ppa&kode=<?php echo $data['nama_anak']; ?>" onclick="return confirm('Apakah anda yakin hapus data ini ?')"
							 title="Hapus" class="btn btn-danger btn-sm">
								<i class="fa fa-trash"></i>
			  				</a>
						</td>
						<?php endif; ?>
					</tr>

					<?php
              }
            ?>
				</tbody>
				</tfoot>
			</table>
		</div>
	</div>
	<!-- /.card-body -->