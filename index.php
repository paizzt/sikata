<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login & apakah dia Mahasiswa?
if($_SESSION['status'] != "login" || $_SESSION['role'] != "Mahasiswa"){
    header("location:login.php?pesan=belum_login");
    exit(); // Stop script
}

// Ambil NIM dari Session Login
$nim_login = $_SESSION['username']; 
$nama_user = $_SESSION['nama'];

// Cek data pendaftaran berdasarkan NIM yang login
$query = mysqli_query($koneksi, "SELECT * FROM tb_pendaftaran WHERE nim = '$nim_login' ORDER BY id_daftar DESC LIMIT 1");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard SIKATA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">SIKATA UNKRIS</a>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">Halo, <?= $nama_user ?></span>
            <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h5 class="card-title">Menu Utama</h5>
                    <div class="d-grid gap-2 mt-3">
                        <a href="daftar.php" class="btn btn-primary">Daftar PKL / TA Baru</a>
                        <a href="#" class="btn btn-outline-secondary">Riwayat Pendaftaran</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Status Pendaftaran Terkini</div>
                <div class="card-body">
                    
                    <?php if($data): ?>
                        <h5><?= $data['jenis_daftar'] ?>: <?= $data['judul_rencana'] ?></h5>
                        <p class="text-muted mb-4">Dosen: <?= $data['dosen_pembimbing'] ?></p>

                        <div class="position-relative m-4">
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 
                                <?php 
                                    if($data['status']=='Menunggu') echo '25%'; 
                                    elseif($data['status']=='Verifikasi') echo '50%'; 
                                    elseif($data['status']=='Disetujui') echo '100%'; 
                                    else echo '10%'; // Revisi
                                ?>;"></div>
                            </div>
                            <button type="button" class="position-absolute top-0 start-0 translate-middle btn btn-sm btn-primary rounded-pill" style="width: 2rem; height:2rem;">1</button>
                            <button type="button" class="position-absolute top-0 start-50 translate-middle btn btn-sm <?php echo ($data['status']!='Menunggu') ? 'btn-primary' : 'btn-secondary'; ?> rounded-pill" style="width: 2rem; height:2rem;">2</button>
                            <button type="button" class="position-absolute top-0 start-100 translate-middle btn btn-sm <?php echo ($data['status']=='Disetujui') ? 'btn-success' : 'btn-secondary'; ?> rounded-pill" style="width: 2rem; height:2rem;">3</button>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-2">
                            <small>Berkas Terkirim</small>
                            <small>Verifikasi Admin</small>
                            <small>Disetujui / Selesai</small>
                        </div>

                        <div class="alert alert-info mt-4">
                            Status Saat Ini: <strong><?= $data['status'] ?></strong>
                        </div>

                    <?php else: ?>
                        <div class="text-center py-5">
                            <h4 class="text-muted">Belum ada pendaftaran aktif.</h4>
                            <p>Silakan klik menu Daftar Baru untuk memulai.</p>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>