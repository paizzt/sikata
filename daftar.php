<?php
session_start();
// Cek Login
if($_SESSION['status'] != "login" || $_SESSION['role'] != "Mahasiswa"){
    header("location:login.php?pesan=belum_login");
}
$nim_saya = $_SESSION['username']; // Ambil NIM dari session
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pendaftaran Wizard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .step-section { display: none; }
        .step-section.active { display: block; animation: fadeIn 0.5s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Formulir Pendaftaran PKL/TA</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="proses_daftar.php" method="POST" enctype="multipart/form-data">
                        <div class="step-section active" id="step1">
                            <h5 class="text-primary mb-3">Langkah 1: Data Diri & Judul</h5>
                            <div class="mb-3">
                                <label>NIM</label>
                                <input type="text" name="nim" class="form-control" value="202332033" readonly>
                            </div>
                            <div class="mb-3">
                                <label>Jenis Pendaftaran</label>
                                <select name="jenis" class="form-select">
                                    <option value="PKL">Kerja Praktek (KP)</option>
                                    <option value="TA">Tugas Akhir (TA)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Rencana Judul</label>
                                <textarea name="judul" class="form-control" rows="3" placeholder="Masukkan judul penelitian..." required></textarea>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-primary" onclick="nextStep(2)">Lanjut ></button>
                            </div>
                        </div>

                        <div class="step-section" id="step2">
                            <h5 class="text-primary mb-3">Langkah 2: Dosen Pembimbing</h5>
                            <div class="mb-3">
                                <label>Pilih Dosen</label>
                                <select name="dosen" class="form-select" required>
                                    <option value="">-- Pilih Dosen --</option>
                                    <option value="Dr. Budi Santoso">Dr. Budi Santoso (Sisa Kuota: 5)</option>
                                    <option value="Syafiadi Rizki, M.Kom">Syafiadi Rizki, M.Kom (Sisa Kuota: 2)</option>
                                    <option value="Lydia Darmiyanti, MT">Lydia Darmiyanti, MT (Sisa Kuota: 0 - Penuh)</option>
                                </select>
                                <small class="text-muted">Pastikan memilih dosen yang kuotanya belum penuh.</small>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" onclick="nextStep(1)">< Kembali</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep(3)">Lanjut ></button>
                            </div>
                        </div>

                        <div class="step-section" id="step3">
                            <h5 class="text-primary mb-3">Langkah 3: Upload Berkas</h5>
                            <div class="mb-3">
                                <label>Bukti Pembayaran (.pdf/.jpg)</label>
                                <input type="file" name="berkas" class="form-control" required>
                            </div>
                            <div class="alert alert-warning">
                                Pastikan data yang Anda isi sudah benar sebelum menekan tombol Simpan.
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" onclick="nextStep(2)">< Kembali</button>
                                <button type="submit" class="btn btn-success">Simpan Pendaftaran</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function nextStep(step) {
        // Sembunyikan semua step
        document.querySelectorAll('.step-section').forEach(el => el.classList.remove('active'));
        // Tampilkan step yang diminta
        document.getElementById('step' + step).classList.add('active');
    }
</script>

</body>
</html>