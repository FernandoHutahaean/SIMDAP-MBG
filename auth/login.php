<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!empty($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: ../dashboard.php");
    exit;
}
$login_error = $_SESSION['login_error'] ?? '';
$old_username = $_SESSION['old_username'] ?? '';
unset($_SESSION['login_error'], $_SESSION['old_username']);
$logout_success = (isset($_GET['status']) && $_GET['status'] === 'logout');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMDAP-MBG</title>
    <!-- Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0a4282; /* Deep blue from Badan Gizi Nasional */
            --primary-light: #1664c0;
            --primary-hover: #083366;
            --secondary: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg-body: #f1f5f9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Split Layout Container */
        .login-wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* Left Side: Brand & Illustration */
        .login-brand-side {
            flex: 1.2;
            background: linear-gradient(135deg, #f0f7ff 0%, #e0efff 100%);
            position: relative;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
        }
        
        .login-brand-side::before {
            content: '';
            position: absolute;
            top: -20%;
            left: -10%;
            width: 70%;
            height: 70%;
            background: radial-gradient(circle, rgba(22,100,192,0.1) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
        }

        .login-brand-side::after {
            content: '';
            position: absolute;
            bottom: -20%;
            right: -10%;
            width: 80%;
            height: 80%;
            background: radial-gradient(circle, rgba(10,66,130,0.1) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .brand-logo-mock {
            width: 60px;
            height: 60px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 2px solid var(--primary);
        }
        .brand-logo-mock i {
            color: var(--primary);
            font-size: 1.8rem;
        }

        .brand-title h1 {
            font-weight: 800;
            color: var(--primary);
            margin: 0;
            font-size: 2.5rem;
            letter-spacing: -0.5px;
        }
        .brand-title p {
            margin: 0;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 1.1rem;
        }

        .brand-desc {
            font-size: 1.15rem;
            color: var(--text-main);
            margin-bottom: 3rem;
            line-height: 1.6;
            max-width: 80%;
        }
        .brand-desc strong {
            color: #22c55e;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            max-width: 90%;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 1.25rem;
            border-radius: 1rem;
            border: 1px solid rgba(255,255,255,0.5);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-3px);
        }
        .feature-icon {
            width: 45px;
            height: 45px;
            background: var(--primary-light);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .feature-text h4 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-main);
        }
        .feature-text p {
            margin: 0;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* Right Side: Login Form */
        .login-form-side {
            flex: 1;
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .login-card-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .login-card-header .center-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(10, 66, 130, 0.1);
            border: 2px solid var(--primary-light);
        }
        .login-card-header .center-logo i {
            font-size: 2.5rem;
            color: var(--primary);
        }
        
        .login-card-header h2 {
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }
        .login-card-header p {
            color: var(--text-muted);
        }

        .form-label {
            font-weight: 600;
            color: var(--text-main);
            font-size: 0.9rem;
        }

        .input-group-text {
            background-color: transparent;
            border-right: none;
            color: var(--text-muted);
        }
        .form-control {
            border-left: none;
            padding-left: 0;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(22, 100, 192, 0.25);
            border-radius: 0.375rem;
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: var(--primary-light);
        }

        .btn-toggle-password {
            background: transparent;
            border: 1px solid #dee2e6;
            border-left: none;
            color: var(--text-muted);
            cursor: pointer;
        }
        .input-group:focus-within .btn-toggle-password {
            border-color: var(--primary-light);
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        .login-options a {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 600;
        }
        .login-options a:hover {
            text-decoration: underline;
        }

        .btn-login {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            border: none;
            color: white;
            padding: 0.8rem;
            font-weight: 600;
            border-radius: 0.5rem;
            width: 100%;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(10, 66, 130, 0.3);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(10, 66, 130, 0.4);
            color: white;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
            color: #22c55e;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .footer-banner {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--primary);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            z-index: 10;
        }

        @media (max-width: 991px) {
            .login-brand-side {
                display: none;
            }
            .footer-banner {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <!-- Left Side -->
        <div class="login-brand-side">
            <div class="brand-content">
                <div class="brand-header">
                    <div class="brand-logo-mock" style="overflow: hidden; padding: 2px;">
                        <img src="../assets/img/logo-bgn.png" alt="Logo BGN" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    </div>
                    <div class="brand-title">
                        <h1>SIMDAP-MBG</h1>
                        <p>Sistem Informasi Manajemen Dapur MBG</p>
                    </div>
                </div>

                <p class="brand-desc">
                    Kelola dapur, distribusi, dan penerima manfaat secara terintegrasi untuk mendukung pemenuhan <strong>gizi nasional</strong> yang lebih baik.
                </p>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon" style="background-color: #3b82f6;">
                            <i class="fa-solid fa-network-wired"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Terintegrasi</h4>
                            <p>Semua proses terhubung</p>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" style="background-color: #10b981;">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Real-time</h4>
                            <p>Data selalu terbaru</p>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" style="background-color: #8b5cf6;">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Aman</h4>
                            <p>Sistem terenkripsi</p>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" style="background-color: #f59e0b;">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Transparan</h4>
                            <p>Monitoring & Laporan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div class="login-form-side">
            <div class="login-card">
                <div class="login-card-header">
                    <div class="center-logo" style="overflow: hidden; padding: 5px;">
                        <img src="../assets/img/logo-bgn.png" alt="Logo BGN" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    </div>
                    <h2>Selamat Datang Kembali</h2>
                    <p>Silakan masuk untuk melanjutkan</p>
                </div>

                <?php if ($login_error !== ''): ?>
                    <div class="alert alert-danger d-flex align-items-center py-2 px-3 mb-3" role="alert" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <div><?= htmlspecialchars($login_error) ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($logout_success): ?>
                    <div class="alert alert-success d-flex align-items-center py-2 px-3 mb-3" role="alert" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        <div>Anda berhasil keluar dari sistem.</div>
                    </div>
                <?php endif; ?>

                <form action="proses_login.php" method="post" autocomplete="off">
                    <div class="mb-4">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username Anda" value="<?= htmlspecialchars($old_username) ?>" autocomplete="username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group" id="show_hide_password">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" autocomplete="current-password" required>
                            <button type="button" class="btn-toggle-password" tabindex="-1">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="login-options">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe">
                            <label class="form-check-label text-muted" for="rememberMe">
                                Ingat saya
                            </label>
                        </div>
                        <a href="javascript:void(0)" onclick="alert('Silakan hubungi Administrator SIMDAP-MBG untuk reset password akun Anda.');">Lupa Password?</a>
                    </div>

                    <button type="submit" name="login" class="btn btn-login">
                        Masuk <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="secure-badge">
                    <i class="fa-solid fa-shield-check"></i> Sistem aman dan terenkripsi
                </div>
            </div>
        </div>
        
        <!-- Footer Banner (like in screenshot) -->
        <div class="footer-banner">
            <div>
                <i class="fa-solid fa-shield" style="margin-right: 5px;"></i> SIMDAP-MBG mendukung terwujudnya generasi Indonesia yang sehat, cerdas, dan produktif.
            </div>
            <div>
                &copy; 2026 Badan Gizi Nasional. Semua hak dilindungi.
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#show_hide_password button").on('click', function(event) {
                event.preventDefault();
                if($('#show_hide_password input').attr("type") == "text"){
                    $('#show_hide_password input').attr('type', 'password');
                    $('#show_hide_password i.fa-eye-slash').addClass( "fa-eye" ).removeClass( "fa-eye-slash" );
                }else if($('#show_hide_password input').attr("type") == "password"){
                    $('#show_hide_password input').attr('type', 'text');
                    $('#show_hide_password i.fa-eye').removeClass( "fa-eye" ).addClass( "fa-eye-slash" );
                }
            });
        });
    </script>
</body>
</html>
