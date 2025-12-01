<?php
// setup_admin.php
require 'includes/db.php';

$username = 'admin';
$password = 'admin123'; // change after first login
$role = 'admin';

// check exist
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    echo "Admin telah terdaftar. Hapus dari tabel untuk membuat ulang.";
    exit;
} else{
    
echo "Akun Admin telah dibuat (Username: admin, Password: admin123). Silahkan kembali ke halaman login";
echo "<a href=index.php> Beranda </a>";
};

$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
$insert->execute([$username,$hash,$role]);