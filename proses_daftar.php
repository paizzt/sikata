<?php
include 'koneksi.php';

// Ambil data dari form
$nim = $_POST['nim'];
$jenis = $_POST['jenis'];
$judul = $_POST['judul'];
$dosen = $_POST['dosen'];

// Proses Upload File Sederhana
$nama_file = $_FILES['berkas']['name'];
$tmp_file = $_FILES['berkas']['tmp_name'];
move_uploaded_file($tmp_file, "uploads/" . $nama_file);

// Simpan ke Database
$sql = "INSERT INTO tb_pendaftaran (nim, jenis_daftar, judul_rencana, dosen_pembimbing, file_bukti, status) 
        VALUES ('$nim', '$jenis', '$judul', '$dosen', '$nama_file', 'Menunggu')";

if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('Pendaftaran Berhasil!'); window.location='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>