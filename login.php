<?php
session_start();

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', '');     
define('DB_NAME', 'pbl_baru'); 

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id_user, nama_lengkap, password, peran FROM pengguna WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) { 
            
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama'] = $user['nama_lengkap'];
            $_SESSION['peran'] = $user['peran']; 
            $_SESSION['is_logged_in'] = true;

            
            if ($user['peran'] == 'Admin') {
                header("Location: dashbooard.php"); 
            } else {
                header("Location: peserta.php");    
            }
            exit();

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Notulen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; padding: 2rem; border-radius: 10px; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-primary { background-color: #1a2a4b; border: none; }
        .btn-primary:hover { background-color: #0d1a33; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h4 class="fw-bold">Login Sistem</h4>
        <p class="text-muted small">Silakan masuk dengan akun Anda</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="email" class="form-label small fw-bold">Email / Username</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com" required autofocus>
        </div>
        
        <div class="mb-4">
            <label for="password" class="form-label small fw-bold">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
            <div class="form-text mt-2 small">Gunakan password yang telah dibuat oleh Admin.</div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">MASUK</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>