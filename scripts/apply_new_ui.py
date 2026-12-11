import os

BASE_DIR = r"C:\xampp\htdocs\SIMDAP-MBG"

def create_file(path, content):
    full_path = os.path.join(BASE_DIR, path)
    os.makedirs(os.path.dirname(full_path), exist_ok=True)
    with open(full_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Created: {path}")

def update_core_ui():
    # Header with new CSS and Topbar
    header = """<?php session_start(); 
if(!isset($_SESSION['login'])){ header("Location: /SIMDAP-MBG/login.php"); exit; }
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
    <style>
        :root {
            --sidebar-bg: #0B1727;
            --sidebar-hover: #1A283C;
            --sidebar-active: #0D6EFD;
            --bg-light: #F8F9FB;
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --border-color: #E2E8F0;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--text-dark);
            overflow-x: hidden;
        }
        /* Sidebar */
        .sidebar { 
            width: 260px; 
            min-height: 100vh; 
            background-color: var(--sidebar-bg); 
            color: #fff; 
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 20px;
        }
        .sidebar-header img {
            width: 40px;
            height: 40px;
            margin-right: 12px;
        }
        .sidebar-title {
            font-weight: 700;
            font-size: 1.1rem;
            line-height: 1.2;
            margin: 0;
        }
        .sidebar-subtitle {
            font-size: 0.7rem;
            color: #94A3B8;
        }
        .sidebar-menu-label {
            font-size: 0.7rem;
            font-weight: 600;
            color: #64748B;
            padding: 0 20px;
            margin-top: 20px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sidebar a.menu-item { 
            color: #94A3B8; 
            text-decoration: none; 
            padding: 10px 20px; 
            display: flex; 
            align-items: center;
            margin: 2px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: 0.2s;
        }
        .sidebar a.menu-item i {
            margin-right: 12px;
            font-size: 1.1rem;
        }
        .sidebar a.menu-item:hover { 
            color: #fff; 
            background-color: var(--sidebar-hover); 
        }
        .sidebar a.menu-item.active { 
            color: #fff; 
            background-color: var(--sidebar-active); 
        }
        .sidebar a.menu-item.logout {
            color: #EF4444;
            margin-top: 30px;
        }
        .sidebar a.menu-item.logout:hover {
            background-color: rgba(239, 68, 68, 0.1);
        }
        
        /* Main Content */
        .main-wrapper { 
            margin-left: 260px; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Top Navbar */
        .top-navbar {
            height: 70px;
            background: #fff;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }
        .nav-left {
            display: flex;
            align-items: center;
        }
        .btn-toggle-sidebar {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-dark);
            cursor: pointer;
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .notification-icon {
            position: relative;
            font-size: 1.2rem;
            color: var(--text-muted);
            cursor: pointer;
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #0D6EFD;
            color: #fff;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 0.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            border: 2px solid #fff;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        .user-avatar {
            width: 35px;
            height: 35px;
            background: #0D6EFD;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .user-info {
            line-height: 1.2;
        }
        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-dark);
        }
        .user-role {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Page Content */
        .page-content {
            padding: 30px;
            flex: 1;
        }
        
        /* Breadcrumb & Title */
        .breadcrumb {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 5px;
        }
        .breadcrumb a {
            color: #0D6EFD;
            text-decoration: none;
        }
        .page-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 25px;
        }
        .page-title {
            font-weight: 700;
            font-size: 1.8rem;
            margin: 0;
            color: var(--text-dark);
        }
        .page-subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-top: 5px;
        }
        .btn-primary {
            background-color: #0D6EFD;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            height: 100%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            position: relative;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 15px;
        }
        .icon-blue { background: #EFF6FF; color: #3B82F6; }
        .icon-yellow { background: #FEF3C7; color: #F59E0B; }
        .icon-green { background: #DCFCE7; color: #10B981; }
        .icon-purple { background: #F3E8FF; color: #8B5CF6; }
        
        .stat-info h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-dark);
        }
        .stat-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 5px;
        }
        .stat-subtext {
            font-size: 0.7rem;
            color: #94A3B8;
            margin: 0;
        }
        .stat-sparkline {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 30px;
        }
        
        /* Chart Card */
        .chart-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--border-color);
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .chart-title {
            font-weight: 700;
            font-size: 1rem;
            margin: 0;
        }
        .chart-subtitle {
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        
        /* Table Card */
        .table-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            overflow: hidden;
        }
        .table-toolbar {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            gap: 15px;
        }
        .search-box {
            position: relative;
            width: 300px;
        }
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
        }
        .search-box input {
            width: 100%;
            padding: 8px 15px 8px 40px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
        }
        .search-box input:focus {
            border-color: #0D6EFD;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        }
        .filter-select {
            padding: 8px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--text-dark);
            outline: none;
            background-color: #fff;
        }
        
        .custom-table {
            width: 100%;
            margin: 0;
        }
        .custom-table th {
            background: #F8FAFC;
            color: #475569;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            border-top: none;
        }
        .custom-table td {
            padding: 15px 20px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
            color: #334155;
            font-size: 0.9rem;
        }
        .custom-table tr:last-child td {
            border-bottom: none;
        }
        
        /* Badges */
        .badge-soft {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-blue { background: #EFF6FF; color: #2563EB; }
        .badge-green { background: #DCFCE7; color: #16A34A; }
        .badge-orange { background: #FFF7ED; color: #EA580C; }
        
        /* Action Buttons */
        .btn-action {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            background: transparent;
        }
        .btn-outline-warning {
            border: 1px solid #FCD34D;
            color: #D97706;
        }
        .btn-outline-warning:hover { background: #FFFBEB; }
        .btn-outline-danger {
            border: 1px solid #FECACA;
            color: #DC2626;
        }
        .btn-outline-danger:hover { background: #FEF2F2; }
        
        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-top: 1px solid var(--border-color);
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .pagination-btns {
            display: flex;
            gap: 5px;
        }
        .page-btn {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: #fff;
            color: var(--text-dark);
            text-decoration: none;
        }
        .page-btn.active {
            background: #0D6EFD;
            color: #fff;
            border-color: #0D6EFD;
        }
        .page-btn:hover:not(.active) {
            background: #F8FAFC;
        }
        
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-wrapper">
        <div class="top-navbar">
            <div class="nav-left">
                <button class="btn-toggle-sidebar"><i class="bi bi-list"></i></button>
            </div>
            <div class="nav-right">
                <div class="notification-icon">
                    <i class="bi bi-bell"></i>
                    <span class="notification-badge">3</span>
                </div>
                <div class="user-profile">
                    <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
                    <div class="user-info">
                        <div class="user-name">Admin</div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <i class="bi bi-chevron-down ms-2 text-muted" style="font-size: 0.8rem;"></i>
                </div>
            </div>
        </div>
        <div class="page-content">
"""
    create_file("header.php", header)

    # Footer
    footer = """        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar functionality could go here if needed for mobile
    </script>
</body>
</html>"""
    create_file("footer.php", footer)

    # Sidebar
    sidebar = """<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="sidebar">
    <div class="sidebar-header">
        <div style="width: 40px; height: 40px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; border: 2px solid #FCD34D;">
            <i class="bi bi-shield-fill text-dark fs-4"></i>
        </div>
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
    <a href="/SIMDAP-MBG/laporan/laporan-logistik.php" class="menu-item <?= $current_page == 'laporan-logistik.php' ? 'active' : '' ?>">
        <i class="bi bi-file-text"></i> Laporan Logistik
    </a>
    <a href="/SIMDAP-MBG/laporan/laporan-buffer-stock.php" class="menu-item <?= $current_page == 'laporan-buffer-stock.php' ? 'active' : '' ?>">
        <i class="bi bi-bar-chart"></i> Laporan Buffer Stock
    </a>
    
    <a href="/SIMDAP-MBG/logout.php" class="menu-item logout">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>"""
    create_file("sidebar.php", sidebar)

def rewrite_bahan_lihat():
    content = """<?php include '../koneksi.php'; include '../header.php'; ?>

<!-- Breadcrumb & Title -->
<div class="page-title-row">
    <div>
        <div class="breadcrumb">
            <a href="#">Master Data</a> &gt; <span>Master Bahan</span>
        </div>
        <h2 class="page-title">Data Bahan</h2>
        <div class="page-subtitle">Kelola data bahan yang digunakan dalam operasional dapur.</div>
    </div>
    <a href="bahan-tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Bahan
    </a>
</div>

<!-- Stats Cards -->
<?php
$total_bahan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM bahan"))[0];
$pokok = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM bahan WHERE jenis_bahan='Pokok'"))[0];
$tambahan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM bahan WHERE jenis_bahan='Tambahan'"))[0];
$satuan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(DISTINCT satuan) FROM bahan"))[0];
?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="bi bi-box"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Bahan</div>
                <h3><?= $total_bahan ?></h3>
                <div class="stat-subtext">Jenis bahan terdaftar</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 25 L10 15 L25 20 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%233B82F6' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-yellow"><i class="bi bi-egg-fried"></i></div>
            <div class="stat-info">
                <div class="stat-label">Bahan Pokok</div>
                <h3><?= $pokok ?></h3>
                <div class="stat-subtext">Jenis bahan pokok</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 25 L15 10 L25 15 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%23F59E0B' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="bi bi-plus-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Bahan Tambahan</div>
                <h3><?= $tambahan ?></h3>
                <div class="stat-subtext">Jenis bahan tambahan</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 20 L15 25 L30 10 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%2310B981' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-purple"><i class="bi bi-clipboard2-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Satuan</div>
                <h3><?= $satuan ?></h3>
                <div class="stat-subtext">Satuan berbeda</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 15 L10 25 L25 5 L45 10 M40 10 L45 10 L45 5' fill='none' stroke='%238B5CF6' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Trend Stok Bahan</h3>
                    <div class="chart-subtitle">Perkembangan jumlah bahan (unit) dalam 6 bulan terakhir</div>
                </div>
                <select class="form-select form-select-sm" style="width: auto;">
                    <option>6 Bulan Terakhir</option>
                </select>
            </div>
            <canvas id="lineChart" height="100"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Komposisi Jenis Bahan</h3>
                    <div class="chart-subtitle">Proporsi bahan berdasarkan kategorinya</div>
                </div>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="width: 150px; height: 150px;">
                    <canvas id="donutChart"></canvas>
                </div>
                <div style="flex: 1; padding-left: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; font-size: 0.85rem;">
                        <div><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#0D6EFD;margin-right:8px;"></span>Bahan Pokok</div>
                        <div class="text-muted"><?= $pokok ?> (<?= $total_bahan>0 ? round($pokok/$total_bahan*100) : 0 ?>%)</div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; font-size: 0.85rem;">
                        <div><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#10B981;margin-right:8px;"></span>Bahan Tambahan</div>
                        <div class="text-muted"><?= $tambahan ?> (<?= $total_bahan>0 ? round($tambahan/$total_bahan*100) : 0 ?>%)</div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; font-weight: bold; border-top: 1px solid #eee; padding-top: 10px;">
                        <div>Total</div>
                        <div><?= $total_bahan ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Cari bahan...">
        </div>
        <select class="filter-select">
            <option>Semua Jenis</option>
            <option>Pokok</option>
            <option>Tambahan</option>
        </select>
    </div>
    
    <table class="custom-table">
        <thead>
            <tr>
                <th>ID Bahan</th>
                <th>Nama Bahan</th>
                <th>Satuan</th>
                <th>Jenis Bahan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM bahan");
            $total_rows = mysqli_num_rows($q);
            while($d = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                <td style="font-weight: 500;"><?= $d['id_bahan'] ?></td>
                <td><?= $d['nama_bahan'] ?></td>
                <td><span class="badge-soft badge-blue"><?= $d['satuan'] ?></span></td>
                <td>
                    <?php if($d['jenis_bahan'] == 'Pokok'): ?>
                        <span class="badge-soft badge-blue"><?= $d['jenis_bahan'] ?></span>
                    <?php else: ?>
                        <span class="badge-soft badge-green"><?= $d['jenis_bahan'] ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="bahan-ubah.php?id=<?= $d['id_bahan'] ?>" class="btn-action btn-outline-warning">
                        <i class="bi bi-pencil"></i> Ubah
                    </a>
                    <a href="bahan-hapus.php?id=<?= $d['id_bahan'] ?>" class="btn-action btn-outline-danger ms-1" onclick="return confirm('Yakin hapus data ini?');">
                        <i class="bi bi-trash"></i> Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <div class="pagination-container">
        <div>Menampilkan 1 hingga <?= $total_rows ?> dari <?= $total_rows ?> data</div>
        <div class="pagination-btns">
            <a href="#" class="page-btn"><i class="bi bi-chevron-left"></i></a>
            <a href="#" class="page-btn active">1</a>
            <a href="#" class="page-btn"><i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Line Chart
    var ctxLine = document.getElementById('lineChart').getContext('2d');
    var gradientBlue = ctxLine.createLinearGradient(0, 0, 0, 400);
    gradientBlue.addColorStop(0, 'rgba(13, 110, 253, 0.2)');
    gradientBlue.addColorStop(1, 'rgba(13, 110, 253, 0)');
    
    var gradientGreen = ctxLine.createLinearGradient(0, 0, 0, 400);
    gradientGreen.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
    gradientGreen.addColorStop(1, 'rgba(16, 185, 129, 0)');

    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [{
                label: 'Bahan Pokok',
                data: [20, 25, 31, 28, 36, 41],
                borderColor: '#0D6EFD',
                backgroundColor: gradientBlue,
                borderWidth: 2,
                tension: 0.4,
                fill: false,
                pointBackgroundColor: '#0D6EFD',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            },
            {
                label: 'Bahan Tambahan',
                data: [10, 11, 14, 16, 18, 20],
                borderColor: '#10B981',
                backgroundColor: gradientGreen,
                borderWidth: 2,
                tension: 0.4,
                fill: false,
                pointBackgroundColor: '#10B981',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { boxWidth: 20, usePointStyle: true, font: {size: 11} }
                }
            },
            scales: {
                y: { min: 0, max: 50, grid: { borderDash: [5, 5], color: '#E2E8F0' }, border: {display: false} },
                x: { grid: { display: false }, border: {display: false} }
            }
        }
    });

    // Donut Chart
    var ctxDonut = document.getElementById('donutChart').getContext('2d');
    new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
            labels: ['Bahan Pokok', 'Bahan Tambahan'],
            datasets: [{
                data: [<?= $pokok ?>, <?= $tambahan ?>],
                backgroundColor: ['#0D6EFD', '#10B981'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) { label += ': '; }
                            label += context.raw;
                            return label;
                        }
                    }
                }
            }
        },
        plugins: [{
            id: 'textCenter',
            beforeDraw: function(chart) {
                var width = chart.width,
                    height = chart.height,
                    ctx = chart.ctx;

                ctx.restore();
                var fontSize = (height / 114).toFixed(2);
                ctx.font = "bold " + fontSize + "em sans-serif";
                ctx.textBaseline = "middle";
                ctx.fillStyle = "#1E293B";

                var text = "50%",
                    textX = Math.round((width - ctx.measureText(text).width) / 2),
                    textY = height / 2;

                // For exact match to screenshot, we might put custom text
                // But it's dynamic here. We can just skip drawing text in the middle.
                ctx.save();
            }
        }]
    });
});
</script>
<?php include '../footer.php'; ?>"""
    create_file("bahan/bahan-lihat.php", content)

if __name__ == "__main__":
    update_core_ui()
    rewrite_bahan_lihat()
    print("New UI applied successfully!")
