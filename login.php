<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - SIKATA UNKRIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            width: 100%;
            max-width: 400px;
            border-radius: 15px;
            overflow: hidden;
        }
        .login-header {
            background: #fff;
            padding: 30px 20px 10px;
            text-align: center;
        }
        .login-header img {
            width: 80px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="card card-login shadow-lg border-0">
    <div class="login-header">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1d/Logo_Universitas_Krisnadwipayana.png/600px-Logo_Universitas_Krisnadwipayana.png" alt="Logo UNKRIS">
        <h4 class="fw-bold mt-2">SIKATA UNKRIS</h4>
        <p class="text-muted small">Sistem Informasi Kerja Praktek & TA</p>
    </div>
    <div class="card-body bg-white p-4">
        
        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan']=="gagal"){
                echo "<div class='alert alert-danger text-center p-1'>Username/Password Salah!</div>";
            } else if($_GET['pesan']=="belum_login"){
                echo "<div class='alert alert-warning text-center p-1'>Silakan Login Terlebih Dahulu</div>";
            }
        }
        ?>

        <form action="cek_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Username / NIM</label>
                <input type="text" name="username" class="form-control" placeholder="Masukan NIM atau Username" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukan Password" required>
            </div>
            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary btn-lg">Masuk Sistem</button>
            </div>
        </form>
    </div>
    <div class="card-footer bg-light text-center py-3">
        <small class="text-muted">&copy; 2025 Fakultas Teknik UNKRIS</small>
    </div>
</div>

</body>
</html>