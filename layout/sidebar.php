<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

// Calculate dynamic relative path to assets folder based on current script folder depth
$root_dir = realpath(__DIR__ . '/..');
$script_dir = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
$path_prefix = '';
if ($script_dir !== $root_dir) {
    $diff = str_replace($root_dir, '', $script_dir);
    $diff = trim($diff, DIRECTORY_SEPARATOR);
    if (!empty($diff)) {
        $levels = count(explode(DIRECTORY_SEPARATOR, $diff));
        $path_prefix = str_repeat('../', $levels);
    }
}
$logo_path = $path_prefix . 'assets/img/logo-bgn.png';
?>
<div class="sidebar">
    <div class="sidebar-header" style="padding: 20px 15px;">
        <img src="<?= $logo_path; ?>" alt="Logo BGN" style="width: 34px; height: 34px; object-fit: contain; border-radius: 50%; margin-right: 12px; flex-shrink: 0;" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\'><circle cx=\'50\' cy=\'50\' r=\\'50\' fill=\'%23FCD34D\'/></svg>'">
        <div>
            <h1 class="sidebar-title">SIMDAP-MBG</h1>
            <div class="sidebar-subtitle">Sistem Informasi Manajemen<br>Dapur MBG</div>
        </div>
    </div>
    
    <div class="sidebar-menu-label">MENU UTAMA</div>
    <a href="/SIMDAP-MBG/dashboard.php" class="menu-item <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-house-door"></i> Dashboard
    </a>
    
    <div class="sidebar-menu-label">MASTER DATA</div>
    <a href="/SIMDAP-MBG/petugas/petugas-lihat.php" class="menu-item <?= $current_folder == 'petugas' ? 'active' : '' ?>">
        <i class="bi bi-person"></i> Master Petugas
    </a>
    <a href="/SIMDAP-MBG/unit-dapur/unit-dapur-lihat.php" class="menu-item <?= $current_folder == 'unit-dapur' ? 'active' : '' ?>">
        <i class="bi bi-shop"></i> Master Unit Dapur
    </a>
    <a href="/SIMDAP-MBG/bahan/bahan-lihat.php" class="menu-item <?= $current_folder == 'bahan' ? 'active' : '' ?>">
        <i class="bi bi-box"></i> Master Bahan
    </a>
    
    <div class="sidebar-menu-label">TRANSAKSI</div>
    <a href="/SIMDAP-MBG/logistik/logistik-lihat.php" class="menu-item <?= $current_folder == 'logistik' ? 'active' : '' ?>">
        <i class="bi bi-truck"></i> Logistik Masuk/Keluar
    </a>
    <a href="/SIMDAP-MBG/buffer-stock/buffer-stock-lihat.php" class="menu-item <?= $current_folder == 'buffer-stock' ? 'active' : '' ?>">
        <i class="bi bi-clipboard-check"></i> Checklist Buffer Stock
    </a>
    
    <div class="sidebar-menu-label">LAPORAN</div>
    <a href="/SIMDAP-MBG/laporan/laporan-logistik.php" class="menu-item <?= $current_page == 'laporan-logistik.php' || $current_page == 'laporan-logistik-detail.php' ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-text"></i> Laporan Logistik
    </a>
    <a href="/SIMDAP-MBG/laporan/laporan-buffer-stock.php" class="menu-item <?= $current_page == 'laporan-buffer-stock.php' || $current_page == 'laporan-buffer-stock-detail.php' ? 'active' : '' ?>">
        <i class="bi bi-clipboard2-data"></i> Laporan Buffer Stock
    </a>
    
    <a href="/SIMDAP-MBG/logout.php" class="menu-item logout">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>