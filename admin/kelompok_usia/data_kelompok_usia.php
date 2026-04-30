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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelompok Usia</title>
    <link rel="stylesheet" href="path_to_your_css_file.css">
    <script src="path_to_your_js_file.js"></script>
</head>
<body>

<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa fa-table"></i> Data Kelompok Usia
        </h3>
    </div>

    <div class="card-body">
        <div class="table-responsive">
			<div>
                <?php if ($peran == 'Admin' ): ?>
				<a href="?page=add-kelompok_usia" class="btn btn-primary">
					<i class="fa fa-edit"></i> Tambah Data</a>
                    <?php endif; ?>
			</div>
			<br>
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anak</th>
                        <th>Kategori Usia</th>
                        <th>Nama Mentor</th>
                        <?php if ($peran == 'Admin'): ?>
                        <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $no = 1;

                    $query = "SELECT  
                        j.id_kelompok_usia,
                        u.nama_anak,
                        k.nama_mentor AS mentor,
                        j.kategori_usia
                    FROM kelompok_usia j
                    LEFT JOIN anak_ppa u ON j.nama_anak = u.nama_anak
                    LEFT JOIN mentor k ON j.id_mentor = k.id_mentor";

                    $sql = mysqli_query($koneksi, $query);

                    if (!$sql) {
                        die("Query Error: " . mysqli_error($koneksi)); 
                    }

                    while ($data = mysqli_fetch_assoc($sql)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $data['nama_anak']; ?></td>
                        <td><?php echo $data['kategori_usia']; ?></td>
                        <td><?php echo $data['mentor']; ?></td>
                        <?php if ($peran == 'Admin'): ?>
                        <td>
                            <a href="?page=edit-kelompok_usia&kode=<?php echo $data['id_kelompok_usia']; ?>" title="Ubah" class="btn btn-success btn-sm">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="?page=del-kelompok_usia&kode=<?php echo $data['id_kelompok_usia']; ?>" onclick="return confirm('Apakah anda yakin hapus data ini?')"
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
            </table>
        </div>
    </div>
</div>

</body>
</html>
