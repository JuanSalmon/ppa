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
			<i class="fa fa-table"></i> Data Pertumbuhan
		</h3>
	</div>
	<!-- /.card-header -->
	<div class="card-body">
		<div class="table-responsive">
			<div>
				<?php if ($peran == 'Mentor'): ?>
					<a href="?page=add-pertumbuhan" class="btn btn-primary">
						<i class="fa fa-edit"></i> Tambah Data</a>
				<?php endif; ?>
			</div>
			<br>
			<table id="example1" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>No</th>
						<th>Nama Anak</th>
						<th>Tinggi</th>
						<th>Berat</th>
						<?php if ($peran == 'Mentor'): ?>
							<th>Aksi</th>
						<?php endif; ?>
					</tr>
				</thead>
				<tbody>
					<?php
					$no = 1;
					$sql = $koneksi->query("SELECT * FROM pertumbuhan");
					while ($data = $sql->fetch_assoc()) {
					?>
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo $data['nama_anak']; ?></td>
							<td><?php echo $data['tinggi']; ?></td>
							<td><?php echo $data['berat']; ?></td>
							<?php if ($peran ==  'Mentor'): ?>
								<td>
									<a href="?page=edit-pertumbuhan&kode=<?= $data['id_pertumbuhan']; ?>" title="Ubah" class="btn btn-success btn-sm">
										<i class="fa fa-edit"></i>
									</a>
									<a href="?page=del-pertumbuhan&kode=<?= $data['id_pertumbuhan']; ?>" onclick="return confirm('Apakah anda yakin hapus data ini ?')" title="Hapus" class="btn btn-danger btn-sm">
										<i class="fa fa-trash"></i>
									</a>
								</td>
							<?php endif; ?>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>