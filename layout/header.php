<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: /SIMDAP-MBG/auth/login.php");
    exit;
}

$notif_kurang = 0;
if (isset($koneksi)) {
    $q_notif = @mysqli_query($koneksi, "SELECT COUNT(*) FROM detail_buffer_stock WHERE UPPER(status_stok) = 'KURANG'");
    if ($q_notif) {
        $row_notif = mysqli_fetch_row($q_notif);
        $notif_kurang = (int)($row_notif[0] ?? 0);
    }
}
$display_name = $_SESSION['nama_lengkap'] ?? ($_SESSION['username'] ?? 'Admin');
$display_role = $_SESSION['role'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMDAP-MBG</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="/SIMDAP-MBG/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-wrapper">
        <div class="top-navbar">
            <div class="nav-left">
                <button type="button" class="btn-toggle-sidebar" id="btnToggleSidebar" title="Toggle Menu"><i class="bi bi-list"></i></button>
            </div>
            <div class="nav-right">
                <a href="/SIMDAP-MBG/buffer-stock/buffer-stock-lihat.php" class="notification-icon text-decoration-none" title="<?= $notif_kurang > 0 ? $notif_kurang . ' item stok kurang' : 'Semua stok aman' ?>">
                    <i class="bi bi-bell"></i>
                    <?php if ($notif_kurang > 0): ?>
                        <span class="notification-badge" style="background:#EF4444;"><?= $notif_kurang ?></span>
                    <?php endif; ?>
                </a>
                <div class="dropdown">
                    <div class="user-profile" data-bs-toggle="dropdown" aria-expanded="false" style="cursor:pointer;">
                        <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
                        <div class="user-info">
                            <div class="user-name"><?= htmlspecialchars($display_name) ?></div>
                            <div class="user-role"><?= htmlspecialchars($display_role) ?></div>
                        </div>
                        <i class="bi bi-chevron-down ms-2 text-muted" style="font-size: 0.8rem;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li><span class="dropdown-item-text small text-muted">Login sebagai <strong><?= htmlspecialchars($_SESSION['username'] ?? '') ?></strong></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/SIMDAP-MBG/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="page-content">


