<?php
include 'koneksi.php';

$id_daftar = $_POST['id_daftar'];
$status    = $_POST['status'];
$catatan   = $_POST['catatan']; // Kolom catatan belum ada di tabel sebelumnya, nanti kita tambah

// Query Update
// Catatan: Pastikan tabel tb_pendaftaran sudah punya kolom 'catatan' ya. 
// Jika belum, jalankan SQL: ALTER TABLE tb_pendaftaran ADD COLUMN catatan TEXT NULL;
$sql = "UPDATE tb_pendaftaran SET status='$status', catatan='$catatan' WHERE id_daftar='$id_daftar'";

if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('Status berhasil diperbarui!'); window.location='admin_dashboard.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>