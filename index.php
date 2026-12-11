<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = (!empty($_SESSION['login']) && $_SESSION['login'] === true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMDAP-MBG - Sistem Informasi Manajemen Dapur MBG</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f3963; /* Biru tua yang elegan */
            --primary-light: #1e5a99;
            --primary-dark: #092440;
            --accent-green: #10b981; /* Hijau aksen */
            --bg-hero: #f4f8fb; /* Biru sangat muda / abu biru muda */
            --text-main: #1e293b;
            --text-muted: #475569;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: var(--text-main);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* 1. Navbar / Header */
        .navbar {
            background-color: #ffffff;
            padding: 1.2rem 0;
            box-shadow: 0 1px 10px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            color: var(--primary);
            font-size: 1.2rem;
            line-height: 1.1;
        }
        .navbar-brand .logo-icon {
            width: 40px;
            height: 40px;
            background-color: var(--primary);
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .navbar-brand small {
            display: block;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-top: 3px;
        }
        .nav-link {
            font-weight: 600;
            color: var(--text-muted);
            margin: 0 1rem;
            font-size: 0.95rem;
            position: relative;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary);
        }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 25px;
            height: 3px;
            background-color: var(--primary);
            border-radius: 2px;
        }
        .btn-login-nav {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(15, 57, 99, 0.15);
        }
        .btn-login-nav:hover {
            background-color: var(--primary-dark);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(15, 57, 99, 0.25);
        }

        /* 2 & 3. Hero Section & Kiri */
        .hero-section {
            background-color: var(--bg-hero);
            padding: 8rem 0 7rem;
            position: relative;
            overflow: hidden;
        }
        /* Subtle background decoration */
        .hero-section::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 60%;
            height: 100%;
            background: radial-gradient(ellipse at center, rgba(30, 90, 153, 0.05) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
        }
        
        .hero-content {
            padding-right: 2rem;
            position: relative;
            z-index: 2;
        }
        .hero-title {
            font-size: 3.2rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.25;
            margin-bottom: 1.2rem;
            letter-spacing: -1px;
        }
        .hero-subtitle {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--accent-green);
            margin-bottom: 1.2rem;
            display: inline-block;
        }
        .hero-desc {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            line-height: 1.7;
            max-width: 95%;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
        }
        .btn-primary-custom {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(15, 57, 99, 0.2);
            border: 1px solid var(--primary);
        }
        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }
        .btn-outline-custom {
            background-color: transparent;
            color: var(--primary);
            font-weight: 600;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            border: 2px solid var(--primary);
        }
        .btn-outline-custom:hover {
            background-color: rgba(15, 57, 99, 0.05);
            color: var(--primary-dark);
        }

        /* 4. Hero Kanan - Mockup Dashboard */
        .hero-mockup-wrapper {
            position: relative;
            z-index: 2;
        }
        .dashboard-mockup {
            background: #f8fafc;
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(15, 57, 99, 0.15);
            border: 1px solid rgba(15, 57, 99, 0.05);
            overflow: hidden;
            display: flex;
            height: 420px;
            transform: perspective(1200px) rotateY(-5deg) rotateX(2deg);
            transition: transform 0.5s ease;
        }
        .dashboard-mockup:hover {
            transform: perspective(1200px) rotateY(0deg) rotateX(0deg);
        }
        
        /* Sidebar Mockup */
        .mockup-sidebar {
            width: 32%;
            background-color: #0b1727;
            padding: 1.2rem 0.5rem;
            display: flex;
            flex-direction: column;
            gap: 2px;
            border-right: 1px solid rgba(255,255,255,0.05);
        }
        .ms-header {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 8px 12px 8px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 10px;
        }
        .ms-header img {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            object-fit: contain;
        }
        .ms-header-text {
            line-height: 1.1;
        }
        .ms-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0;
        }
        .ms-subtitle {
            font-size: 0.5rem;
            color: #94a3b8;
            margin: 0;
            white-space: nowrap;
        }
        .ms-label {
            font-size: 0.5rem;
            font-weight: 700;
            color: #475569;
            padding: 6px 8px 2px 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .ms-menu-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 8px;
            border-radius: 6px;
            color: #94a3b8;
            font-size: 0.65rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .ms-menu-item.active {
            background-color: #0d6efd;
            color: #ffffff;
        }
        .ms-menu-item i {
            font-size: 0.75rem;
            width: 12px;
            text-align: center;
        }
        .ms-menu-item.logout {
            color: #ef4444;
            margin-top: auto;
        }
        
        /* Main Content Mockup */
        .mockup-main {
            flex: 1;
            background-color: #f8fafc;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        /* Top Header Mockup */
        .mm-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
            margin-bottom: 2px;
        }
        .mm-header-left {
            display: flex;
            align-items: center;
            color: #1e293b;
            font-size: 0.8rem;
        }
        .mm-profile {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.6rem;
            color: #475569;
        }
        .mm-avatar {
            width: 20px;
            height: 20px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.6rem;
        }
        
        .mm-page-title-row {
            margin-bottom: 2px;
        }
        .mm-page-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .mm-page-subtitle {
            font-size: 0.6rem;
            color: #64748b;
            margin: 0;
        }
        
        /* Cards Mockup */
        .mm-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
        }
        .mm-card {
            background: #ffffff;
            border-radius: 6px;
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .mm-card-icon {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            flex-shrink: 0;
        }
        .mm-card-info {
            line-height: 1.1;
        }
        .mm-card-label {
            font-size: 0.45rem;
            color: #64748b;
            font-weight: 600;
        }
        .mm-card-value {
            font-size: 0.7rem;
            font-weight: 700;
            color: #1e293b;
            margin: 2px 0 0 0;
        }
        .mm-card-subtext {
            font-size: 0.4rem;
            font-weight: 600;
        }
        
        /* Charts area in mockup */
        .mm-charts-row {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 6px;
            flex-grow: 1;
        }
        .mm-chart-card {
            background: #ffffff;
            border-radius: 6px;
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .mm-chart-title {
            font-size: 0.6rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .mm-chart-subtitle {
            font-size: 0.45rem;
            color: #64748b;
            margin: 0;
        }

        /* 5. Statistik Ringkas di Bawah Hero */
        .stats-wrapper {
            margin-top: -3.5rem;
            position: relative;
            z-index: 10;
            padding: 0 1rem;
        }
        .stats-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(15, 57, 99, 0.08);
            padding: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .stat-item {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            flex: 1;
            padding: 0 1rem;
            border-right: 1px solid #f1f5f9;
        }
        .stat-item:last-child {
            border-right: none;
        }
        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            flex-shrink: 0;
        }
        .stat-icon.blue {
            background-color: var(--bg-hero);
            color: var(--primary);
        }
        .stat-icon.green {
            background-color: #ecfdf5;
            color: var(--accent-green);
        }
        .stat-text h4 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-main);
            margin: 0 0 0.2rem 0;
            letter-spacing: -0.5px;
        }
        .stat-text p {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin: 0;
            font-weight: 500;
        }

        @media (max-width: 991px) {
            .hero-section { padding: 7rem 0 5rem; }
            .hero-title { font-size: 2.4rem; }
            .dashboard-mockup { height: 300px; margin-top: 3rem; transform: none; }
            .stats-container { flex-wrap: wrap; gap: 2rem; padding: 1.5rem; }
            .stat-item { flex: 1 1 40%; border-right: none; }
        }
        @media (max-width: 767px) {
            .hero-buttons { flex-direction: column; }
            .stat-item { flex: 1 1 100%; }
        }
    </style>
</head>
<body>

    <!-- 1. Navbar / Header -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logo-bgn.png" alt="Logo BGN" style="height: 40px; margin-right: 10px; border-radius: 50%; object-fit: contain;">
                <div>
                    SIMDAP-MBG
                    <small>Sistem Informasi Manajemen Dapur MBG</small>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Modul</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Alur Kerja</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Tentang</a></li>
                </ul>
                <div class="d-flex mt-3 mt-lg-0">
                    <?php if($is_logged_in): ?>
                        <a href="dashboard.php" class="btn-login-nav">
                            Masuk ke Dashboard <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    <?php else: ?>
                        <a href="auth/login.php" class="btn-login-nav">
                            Masuk ke SIMDAP <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- 2, 3, 4. Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- 3. Hero Kiri -->
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">
                        Kelola Dapur MBG<br>
                        Secara Terintegrasi,<br>
                        Efisien & Akuntabel
                    </h1>
                    <div class="hero-subtitle">
                        Satu Data, Satu Sistem, Dukung Gizi Indonesia
                    </div>
                    <p class="hero-desc">
                        SIMDAP-MBG membantu pengelolaan dapur, produksi, logistik, distribusi, hingga penerimaan manfaat dalam satu platform terintegrasi untuk mendukung Program Makan Bergizi Gratis.
                    </p>
                    <div class="hero-buttons">
                        <?php if($is_logged_in): ?>
                            <a href="dashboard.php" class="btn-primary-custom">
                                Masuk Sistem <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        <?php else: ?>
                            <a href="auth/login.php" class="btn-primary-custom">
                                Masuk Sistem <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                        <a href="#" class="btn-outline-custom">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                
                <!-- 4. Hero Kanan -->
                <div class="col-lg-6 hero-mockup-wrapper">
                    <div class="dashboard-mockup">
                        <!-- Sidebar -->
                        <div class="mockup-sidebar">
                            <div class="ms-header">
                                <img src="assets/img/logo-bgn.png" alt="Logo BGN">
                                <div class="ms-header-text">
                                    <div class="ms-title">SIMDAP-MBG</div>
                                    <div class="ms-subtitle">Sistem Informasi Dapur</div>
                                </div>
                            </div>
                            <div class="ms-label">Menu Utama</div>
                            <a href="#" class="ms-menu-item active">
                                <i class="fa-solid fa-house"></i> Dashboard
                            </a>
                            <div class="ms-label">Master Data</div>
                            <a href="#" class="ms-menu-item">
                                <i class="fa-solid fa-user"></i> Petugas
                            </a>
                            <a href="#" class="ms-menu-item">
                                <i class="fa-solid fa-shop"></i> Unit Dapur
                            </a>
                            <a href="#" class="ms-menu-item">
                                <i class="fa-solid fa-box"></i> Bahan
                            </a>
                            <div class="ms-label">Transaksi</div>
                            <a href="#" class="ms-menu-item">
                                <i class="fa-solid fa-truck"></i> Logistik
                            </a>
                            <a href="#" class="ms-menu-item">
                                <i class="fa-solid fa-clipboard-list"></i> Buffer Stock
                            </a>
                            <a href="#" class="ms-menu-item logout">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </a>
                        </div>
                        <!-- Main -->
                        <div class="mockup-main">
                            <div class="mm-header">
                                <div class="mm-header-left">
                                    <i class="fa-solid fa-bars me-2"></i>
                                </div>
                                <div class="mm-profile">
                                    <i class="fa-solid fa-bell text-muted me-2"></i>
                                    <div class="mm-avatar"><i class="fa-solid fa-user"></i></div>
                                    <span>Admin</span>
                                </div>
                            </div>
                            <div class="mm-page-title-row">
                                <h3 class="mm-page-title">Dashboard</h3>
                                <p class="mm-page-subtitle">Pantau ringkasan data dapur secara real-time.</p>
                            </div>
                            <!-- 6 Stat Cards -->
                            <div class="mm-cards">
                                <div class="mm-card">
                                    <div class="mm-card-icon" style="background:#EFF6FF;color:#3B82F6;"><i class="fa-solid fa-users"></i></div>
                                    <div class="mm-card-info">
                                        <div class="mm-card-label">Petugas</div>
                                        <div class="mm-card-value">3</div>
                                        <div class="mm-card-subtext text-success">100%</div>
                                    </div>
                                </div>
                                <div class="mm-card">
                                    <div class="mm-card-icon" style="background:#EFF6FF;color:#3B82F6;"><i class="fa-solid fa-shop"></i></div>
                                    <div class="mm-card-info">
                                        <div class="mm-card-label">Unit Dapur</div>
                                        <div class="mm-card-value">2</div>
                                        <div class="mm-card-subtext text-success">Aktif</div>
                                    </div>
                                </div>
                                <div class="mm-card">
                                    <div class="mm-card-icon" style="background:#F3E8FF;color:#8B5CF6;"><i class="fa-solid fa-box"></i></div>
                                    <div class="mm-card-info">
                                        <div class="mm-card-label">Bahan</div>
                                        <div class="mm-card-value">6</div>
                                        <div class="mm-card-subtext text-success">Item</div>
                                    </div>
                                </div>
                                <div class="mm-card">
                                    <div class="mm-card-icon" style="background:#DCFCE7;color:#10B981;"><i class="fa-solid fa-truck"></i></div>
                                    <div class="mm-card-info">
                                        <div class="mm-card-label">Logistik</div>
                                        <div class="mm-card-value">2</div>
                                        <div class="mm-card-subtext text-success">Form</div>
                                    </div>
                                </div>
                                <div class="mm-card">
                                    <div class="mm-card-icon" style="background:#FEF3C7;color:#F59E0B;"><i class="fa-solid fa-clipboard-check"></i></div>
                                    <div class="mm-card-info">
                                        <div class="mm-card-label">Buffer Cek</div>
                                        <div class="mm-card-value">3</div>
                                        <div class="mm-card-subtext text-success">Form</div>
                                    </div>
                                </div>
                                <div class="mm-card" style="background:#FEF2F2;">
                                    <div class="mm-card-icon" style="background:#FEE2E2;color:#EF4444;"><i class="fa-solid fa-exclamation-triangle"></i></div>
                                    <div class="mm-card-info">
                                        <div class="mm-card-label" style="color:#EF4444;">Stok Kurang</div>
                                        <div class="mm-card-value" style="color:#EF4444;">0</div>
                                        <div class="mm-card-subtext text-danger">Kritis</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 2 Charts Grid inside Mockup -->
                            <div class="mm-charts-row">
                                <div class="mm-chart-card">
                                    <div class="mm-chart-title">Trend Logistik Masuk/Keluar</div>
                                    <div style="flex:1; position:relative; min-height:60px;">
                                        <!-- Mini SVG Chart -->
                                        <svg viewBox="0 0 200 60" style="width:100%; height:100%; stroke:#10B981; stroke-width:2; fill:none;">
                                            <!-- Green path -->
                                            <path d="M 0 50 Q 30 20 60 40 T 120 10 T 180 50" />
                                            <!-- Red path -->
                                            <path d="M 0 52 Q 30 25 60 42 T 120 15 T 180 52" style="stroke:#EF4444;" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="mm-chart-card" style="align-items: center; justify-content: center;">
                                    <div class="mm-chart-title" style="align-self: flex-start;">Status Stok</div>
                                    <div style="width: 32px; height: 32px; border: 6px solid #F59E0B; border-radius: 50%; position: relative; display: flex; align-items: center; justify-content: center; margin: 2px 0;">
                                        <!-- Doughnut circle representation -->
                                    </div>
                                    <div class="mm-chart-subtitle" style="font-size:0.4rem; font-weight:700; color: #f59e0b;">AMAN | MENIPIS</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Statistik Ringkas -->
    <section class="stats-wrapper">
        <div class="container">
            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-icon blue">
                        <i class="fa-regular fa-building"></i>
                    </div>
                    <div class="stat-text">
                        <h4>1.285+</h4>
                        <p>Dapur Terdaftar</p>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="stat-text">
                        <h4>1,19 M+</h4>
                        <p>Penerima Manfaat</p>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div class="stat-text">
                        <h4>1,24 M+</h4>
                        <p>Distribusi Tersalurkan</p>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon green">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <div class="stat-text">
                        <h4>98,6%</h4>
                        <p>Kepatuhan Digital</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar shadow effect on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 10) {
                navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.08)';
            } else {
                navbar.style.boxShadow = '0 1px 10px rgba(0,0,0,0.03)';
            }
        });
    </script>
</body>
</html>
