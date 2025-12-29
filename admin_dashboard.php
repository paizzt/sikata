<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login & apakah dia ADMIN?
if($_SESSION['status'] != "login" || $_SESSION['role'] != "Admin"){
    header("location:login.php?pesan=belum_login");
    exit();
}

$query = mysqli_query($koneksi, "SELECT * FROM tb_pendaftaran ORDER BY id_daftar DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Dashboard - SIKATA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Panel Admin SIKATA</a>
        <a href="index.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card shadow border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Masuk Pendaftaran PKL & TA</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>NIM</th>
                            <th>Jenis</th>
                            <th>Judul Rencana</th>
                            <th>Status Saat Ini</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_array($query)): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tgl_daftar'])); ?></td>
                            <td><?= $row['nim']; ?></td>
                            <td><span class="badge bg-primary"><?= $row['jenis_daftar']; ?></span></td>
                            <td><?= substr($row['judul_rencana'], 0, 50); ?>...</td>
                            <td>
                                <?php 
                                if($row['status'] == 'Menunggu') echo '<span class="badge bg-secondary">Menunggu</span>';
                                elseif($row['status'] == 'Verifikasi') echo '<span class="badge bg-warning text-dark">Sedang Diverifikasi</span>';
                                elseif($row['status'] == 'Disetujui') echo '<span class="badge bg-success">Disetujui</span>';
                                else echo '<span class="badge bg-danger">Perlu Revisi</span>';
                                ?>
                            </td>
                            <td>
                                <a href="admin_verifikasi.php?id=<?= $row['id_daftar']; ?>" class="btn btn-sm btn-info text-white">
                                    Periksa / Verifikasi
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>