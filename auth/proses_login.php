<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login'])) {
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    $_SESSION['old_username'] = $username;
    header("Location: login.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id_user, username, password, nama_lengkap, role, status FROM users WHERE username = ? LIMIT 1");
if (!$stmt) {
    $_SESSION['login_error'] = 'Terjadi kesalahan pada server. Silakan coba lagi.';
    header("Location: login.php");
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Username atau password salah.';
    $_SESSION['old_username'] = $username;
    header("Location: login.php");
    exit;
}

if (isset($user['status']) && strtolower($user['status']) !== 'aktif') {
    $_SESSION['login_error'] = 'Akun Anda tidak aktif. Silakan hubungi administrator.';
    $_SESSION['old_username'] = $username;
    header("Location: login.php");
    exit;
}

// Prevent session fixation
session_regenerate_id(true);

$_SESSION['login'] = true;
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['username'] = $user['username'];
$_SESSION['nama_lengkap'] = $user['nama_lengkap'];
$_SESSION['role'] = $user['role'];

unset($_SESSION['login_error'], $_SESSION['old_username']);

header("Location: ../dashboard.php");
exit;
