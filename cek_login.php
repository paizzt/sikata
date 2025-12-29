<?php
// Mengaktifkan session php
session_start();
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Menyeleksi data admin dengan username dan password yang sesuai
$data = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE username='$username' AND password='$password'");

// Menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);

if($cek > 0){
    $row = mysqli_fetch_assoc($data);

    // Cek Role
    if($row['role'] == "Admin"){
        // Buat Session Admin
        $_SESSION['username'] = $username;
        $_SESSION['nama'] = $row['nama_lengkap'];
        $_SESSION['role'] = "Admin";
        $_SESSION['status'] = "login";
        
        // Alihkan ke halaman dashboard admin
        header("location:admin_dashboard.php");

    } else if($row['role'] == "Mahasiswa"){
        // Buat Session Mahasiswa
        $_SESSION['username'] = $username; // Ini isinya NIM
        $_SESSION['nama'] = $row['nama_lengkap'];
        $_SESSION['role'] = "Mahasiswa";
        $_SESSION['status'] = "login";
        
        // Alihkan ke halaman dashboard mahasiswa
        header("location:index.php");
    } else {
         // Jika role tidak dikenali
         header("location:login.php?pesan=gagal");
    }
} else {
    // Jika username/password tidak ditemukan
    header("location:login.php?pesan=gagal");
}
?>