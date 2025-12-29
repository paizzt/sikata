<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_pendaftaran WHERE id_daftar = '$id'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Verifikasi Berkas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Verifikasi Pendaftaran #<?= $data['id_daftar'] ?></h5>
                </div>
                <div class="card-body">
                    
                    <form action="proses_verifikasi.php" method="POST">
                        <input type="hidden" name="id_daftar" value="<?= $data['id_daftar'] ?>">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="fw-bold">NIM</label>
                                <p><?= $data['nim'] ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold">Jenis Pendaftaran</label>
                                <p><?= $data['jenis_daftar'] ?></p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Judul Rencana</label>
                            <div class="p-2 bg-light border rounded">
                                <?= $data['judul_rencana'] ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Dosen Pembimbing Pilihan</label>
                            <p><?= $data['dosen_pembimbing'] ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">File Bukti Pembayaran</label><br>
                            <a href="uploads/<?= $data['file_bukti'] ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                📄 Lihat File Upload (<?= $data['file_bukti'] ?>)
                            </a>
                        </div>

                        <hr>
                        <h5 class="text-primary">Keputusan Admin</h5>

                        <div class="mb-3">
                            <label class="fw-bold">Update Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Menunggu" <?= ($data['status']=='Menunggu')?'selected':'' ?>>Menunggu</option>
                                <option value="Verifikasi" <?= ($data['status']=='Verifikasi')?'selected':'' ?>>Sedang Diverifikasi</option>
                                <option value="Revisi" <?= ($data['status']=='Revisi')?'selected':'' ?>>Tolak / Perlu Revisi</option>
                                <option value="Disetujui" <?= ($data['status']=='Disetujui')?'selected':'' ?>>Setujui (Acc)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Catatan / Komentar (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="3" placeholder="Tulis catatan jika ada revisi..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="admin_dashboard.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>