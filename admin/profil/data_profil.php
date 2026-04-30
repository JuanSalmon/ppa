<div class="card card-info">
	<div class="card-header">
		<h3 class="card-title">
			<i class="fa fa-table"></i> Data </h3>
	</div>
	<!-- /.card-header -->
	<div class="card-body">
		<div class="table-responsive">
			<table id="" class="table table-bordered table-striped">
				<thead>
					<tr>
					    <th>Id </th>
						<!-- <th>Nama </th> -->
						<th>Tanggal Lahir</th>
						<th>Lokasi</th>
						<th>Deskripsi</th>
					</tr>
				</thead>
				<tbody>

					<?php
              $no = 1;
              $sql = $koneksi->query("SELECT * from tb_");
              while ($data= $sql->fetch_assoc()) {
            ?>
					<tr>
						<td>
							<?php echo $data['id']; ?>
						</td>
						<!-- <td>
							<?php echo $data['nama']; ?>
						</td> -->
						<td>
							<?php echo $data['tanggal']; ?>
						</td>
						<td>
							<?php echo $data['lokasi']; ?>
						</td>
						<td>
							<?php echo $data['deskripsi']; ?>
						</td>
						<td>
							<a href="?page=edit-profil&kode=<?php echo $data['id_profil']; ?>" title="Ubah"
							 class="btn btn-success btn-sm">
								<i class="fa fa-wrench"></i>
							</a>
						</td>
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