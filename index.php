<?php
// index.php
error_reporting(E_ALL);
ini_set('display_errors', 1);


require 'includes/db.php';
require 'includes/functions.php';

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi.";
    } else {
        $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];
            $success = "Login berhasil! Redirecting...";
            header('Refresh: 1; URL=dashboard.php');
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Cashier System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
  <div class="auth-box">
    <div class="logo">💰</div>
    <h2>Sistem Kasir</h2>
    
    <?php if(!empty($error)): ?>
      <div class="toast error"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    
    <?php if(!empty($success)): ?>
      <div class="toast success"><?=htmlspecialchars($success)?></div>
    <?php endif; ?>
    
    <form method="post" novalidate id="loginForm">
      <input 
        name="username" 
        type="text"
        placeholder="Nama User" 
        required
        autocomplete="username"
        autofocus
      >
      <input 
        name="password" 
        type="password" 
        placeholder="Password" 
        required
        autocomplete="current-password"
      >
      <button type="submit" id="loginBtn">Login</button>
    </form>
    
    <p class="muted">
      Pertama kali? Jalankan <a href="setup_admin.php">setup_admin.php</a> untuk membuat akun admin.
    </p>
  </div>

  <script>
    // Form enhancement
    const form = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    
    form.addEventListener('submit', function(e) {
      loginBtn.disabled = true;
      loginBtn.textContent = 'Loading...';
    });

    // Auto hide toast after 5 seconds
    const toasts = document.querySelectorAll('.toast');
    toasts.forEach(toast => {
      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-20px)';
        setTimeout(() => toast.remove(), 300);
      }, 5000);
    });

    // Add input animations
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.01)';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
      });
    });
  </script>
</body>
</html>