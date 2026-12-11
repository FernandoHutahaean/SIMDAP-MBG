import os

BASE_DIR = r"C:\xampp\htdocs\SIMDAP-MBG"

# Database connection
KONEKSI_PHP = """<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_dapur_mbg";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>"""

# SQL Schema
SQL_SCHEMA = """
CREATE DATABASE IF NOT EXISTS db_dapur_mbg;
USE db_dapur_mbg;

CREATE TABLE IF NOT EXISTS petugas (
    id_petugas VARCHAR(20) PRIMARY KEY,
    nama_petugas VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS unit_dapur (
    id_unit_dapur VARCHAR(20) PRIMARY KEY,
    nama_unit_dapur VARCHAR(100) NOT NULL,
    alamat_unit_dapur TEXT NOT NULL,
    wilayah VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS bahan (
    id_bahan VARCHAR(20) PRIMARY KEY,
    nama_bahan VARCHAR(100) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    jenis_bahan VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS form_logistik (
    id_logistik VARCHAR(20) PRIMARY KEY,
    nomor_form VARCHAR(50) NOT NULL,
    tanggal_form DATE NOT NULL,
    id_petugas VARCHAR(20) NOT NULL,
    id_unit_dapur VARCHAR(20) NOT NULL,
    keterangan_umum TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas),
    FOREIGN KEY (id_unit_dapur) REFERENCES unit_dapur(id_unit_dapur)
);

CREATE TABLE IF NOT EXISTS detail_logistik (
    id_logistik VARCHAR(20) NOT NULL,
    id_bahan VARCHAR(20) NOT NULL,
    jumlah_masuk DECIMAL(10,2) NOT NULL DEFAULT 0,
    jumlah_keluar DECIMAL(10,2) NOT NULL DEFAULT 0,
    stok_akhir DECIMAL(10,2) NOT NULL DEFAULT 0,
    keterangan TEXT,
    PRIMARY KEY (id_logistik, id_bahan),
    FOREIGN KEY (id_logistik) REFERENCES form_logistik(id_logistik) ON DELETE CASCADE,
    FOREIGN KEY (id_bahan) REFERENCES bahan(id_bahan)
);

CREATE TABLE IF NOT EXISTS buffer_stock (
    id_buffer VARCHAR(20) PRIMARY KEY,
    nomor_form VARCHAR(50) NOT NULL,
    tanggal_cek DATE NOT NULL,
    id_petugas VARCHAR(20) NOT NULL,
    id_unit_dapur VARCHAR(20) NOT NULL,
    keterangan_umum TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas),
    FOREIGN KEY (id_unit_dapur) REFERENCES unit_dapur(id_unit_dapur)
);

CREATE TABLE IF NOT EXISTS detail_buffer_stock (
    id_buffer VARCHAR(20) NOT NULL,
    id_bahan VARCHAR(20) NOT NULL,
    stok_saat_ini DECIMAL(10,2) NOT NULL DEFAULT 0,
    kebutuhan_harian DECIMAL(10,2) NOT NULL DEFAULT 0,
    cukup_untuk_hari INT NOT NULL DEFAULT 0,
    status_stok VARCHAR(20) NOT NULL,
    keterangan TEXT,
    PRIMARY KEY (id_buffer, id_bahan),
    FOREIGN KEY (id_buffer) REFERENCES buffer_stock(id_buffer) ON DELETE CASCADE,
    FOREIGN KEY (id_bahan) REFERENCES bahan(id_bahan)
);

-- Insert dummy data
INSERT IGNORE INTO petugas (id_petugas, nama_petugas, jabatan) VALUES ('P001', 'Budi Santoso', 'Kepala Dapur'), ('P002', 'Siti Aminah', 'Staff Logistik');
INSERT IGNORE INTO unit_dapur (id_unit_dapur, nama_unit_dapur, alamat_unit_dapur, wilayah) VALUES ('UD001', 'SPPG Jakut Koja Tugu Utara 1', 'Kp Beling Remaja No. 36 RT 05 RW 019, Kel. Tugu Utara, Kec. Koja, Jakarta Utara', 'Jakarta Utara');
INSERT IGNORE INTO bahan (id_bahan, nama_bahan, satuan, jenis_bahan) VALUES ('B001', 'Beras', 'Kg', 'Pokok'), ('B002', 'Minyak Goreng', 'Liter', 'Tambahan');
"""

def create_file(path, content):
    full_path = os.path.join(BASE_DIR, path)
    os.makedirs(os.path.dirname(full_path), exist_ok=True)
    with open(full_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Created: {path}")

def generate_core_files():
    create_file("koneksi.php", KONEKSI_PHP)
    create_file("db_dapur_mbg.sql", SQL_SCHEMA)

    # Header
    header = """<?php session_start(); 
if(!isset($_SESSION['login'])){ header("Location: /SIMDAP-MBG/login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMDAP-MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background-color: #1a222b; color: #fff; padding-top: 20px;}
        .sidebar a { color: #a5b0be; text-decoration: none; padding: 10px 20px; display: block; transition: 0.3s;}
        .sidebar a:hover { color: #fff; background-color: #2c3b4e; }
        .sidebar .navbar-brand { color: #fff; padding: 0 20px; font-weight: bold; margin-bottom: 20px; display: block;}
        .sidebar .sub-brand { color: #a5b0be; padding: 0 20px; font-size: 0.8rem; margin-top: -15px; margin-bottom: 20px; display: block;}
        .main-content { padding: 20px; }
        .card { border: none; box-shadow: 0 0 10px rgba(0,0,0,0.05); border-radius: 8px;}
        .card-header { background-color: #fff; border-bottom: 1px solid #edf2f9; font-weight: bold; }
        .btn-primary { background-color: #0d6efd; border: none; }
    </style>
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1">
"""
    create_file("header.php", header)

    # Footer
    footer = """    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>"""
    create_file("footer.php", footer)

    # Sidebar
    sidebar = """<div class="sidebar" style="width: 250px;">
    <a href="/SIMDAP-MBG/dashboard.php" class="navbar-brand fs-4">SIMDAP-MBG</a>
    <span class="sub-brand">Sistem Informasi Manajemen<br>Dapur MBG</span>
    
    <a href="/SIMDAP-MBG/dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    
    <div class="px-3 mt-3 mb-1 text-muted"><small>MASTER DATA</small></div>
    <a href="/SIMDAP-MBG/petugas/petugas-lihat.php"><i class="bi bi-person me-2"></i> Master Petugas</a>
    <a href="/SIMDAP-MBG/unit-dapur/unit-dapur-lihat.php"><i class="bi bi-shop me-2"></i> Master Unit Dapur</a>
    <a href="/SIMDAP-MBG/bahan/bahan-lihat.php"><i class="bi bi-box-seam me-2"></i> Master Bahan</a>
    
    <div class="px-3 mt-3 mb-1 text-muted"><small>TRANSAKSI</small></div>
    <a href="/SIMDAP-MBG/logistik/logistik-lihat.php"><i class="bi bi-truck me-2"></i> Logistik Masuk/Keluar</a>
    <a href="/SIMDAP-MBG/buffer-stock/buffer-stock-lihat.php"><i class="bi bi-clipboard-check me-2"></i> Checklist Buffer Stock</a>
    
    <div class="px-3 mt-3 mb-1 text-muted"><small>LAPORAN</small></div>
    <a href="/SIMDAP-MBG/laporan/laporan-logistik.php"><i class="bi bi-file-earmark-text me-2"></i> Laporan Logistik</a>
    <a href="/SIMDAP-MBG/laporan/laporan-buffer-stock.php"><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan Buffer Stock</a>
    
    <hr class="border-secondary mx-3">
    <a href="/SIMDAP-MBG/logout.php" class="text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
</div>"""
    create_file("sidebar.php", sidebar)

    # Index
    create_file("index.php", "<?php header('Location: dashboard.php'); exit; ?>")

    # Login
    login = """<?php
session_start();
if(isset($_SESSION['login'])){ header("Location: dashboard.php"); exit; }
if(isset($_POST['login'])){
    $_SESSION['login'] = true;
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMDAP-MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; }</style>
</head>
<body>
<div class="card p-4 shadow-sm" style="width: 400px;">
    <h3 class="text-center mb-1">SIMDAP-MBG</h3>
    <p class="text-center text-muted mb-4"><small>Sistem Informasi Manajemen Dapur MBG</small></p>
    <form method="post">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="admin" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" value="admin" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body>
</html>"""
    create_file("login.php", login)

    # Logout
    create_file("logout.php", "<?php session_start(); session_destroy(); header('Location: login.php'); exit; ?>")

    # Dashboard
    dashboard = """<?php
include 'koneksi.php';
include 'header.php';

$p = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM petugas"))[0];
$u = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM unit_dapur"))[0];
$b = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM bahan"))[0];
$l = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM form_logistik"))[0];
$bs = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM buffer_stock"))[0];

$kurang = mysqli_query($koneksi, "SELECT bs.nomor_form, b.nama_bahan, d.status_stok FROM detail_buffer_stock d JOIN buffer_stock bs ON d.id_buffer = bs.id_buffer JOIN bahan b ON d.id_bahan = b.id_bahan WHERE d.status_stok IN ('Kurang', 'Habis') ORDER BY bs.created_at DESC LIMIT 5");
?>
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3 bg-primary text-white"><h5>Petugas</h5><h2><?= $p ?></h2></div></div>
    <div class="col-md-4"><div class="card p-3 bg-success text-white"><h5>Unit Dapur</h5><h2><?= $u ?></h2></div></div>
    <div class="col-md-4"><div class="card p-3 bg-info text-white"><h5>Bahan</h5><h2><?= $b ?></h2></div></div>
    <div class="col-md-6"><div class="card p-3 bg-warning text-dark"><h5>Form Logistik</h5><h2><?= $l ?></h2></div></div>
    <div class="col-md-6"><div class="card p-3 bg-danger text-white"><h5>Buffer Stock</h5><h2><?= $bs ?></h2></div></div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Stok Kurang / Habis</div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th>No Form</th><th>Bahan</th><th>Status</th></tr>
                    <?php while($row = mysqli_fetch_assoc($kurang)): ?>
                    <tr><td><?= $row['nomor_form'] ?></td><td><?= $row['nama_bahan'] ?></td><td><span class="badge bg-danger"><?= $row['status_stok'] ?></span></td></tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>"""
    create_file("dashboard.php", dashboard)

def generate_master_crud(folder, table, pk, columns, label):
    # columns = [(col_name, col_label, type)]
    
    # LIHAT
    lihat = f"""<?php include '../koneksi.php'; include '../header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data {label}</h2>
    <a href="{folder}-tambah.php" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah</a>
</div>
<div class="card p-3">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                {''.join(f'<th>{c[1]}</th>' for c in columns)}
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM {table}");
            while($d = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                {''.join(f"<td><?= $d['{c[0]}'] ?></td>" for c in columns)}
                <td>
                    <a href="{folder}-ubah.php?id=<?= $d['{pk}'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                    <a href="{folder}-hapus.php?id=<?= $d['{pk}'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../footer.php'; ?>"""

    # TAMBAH
    # TAMBAH
    tambah_inputs = ""
    for c in columns:
        tag_start = "<textarea" if c[2] == "text" else 'input type="text"'
        tag_end = "</textarea>" if c[2] == "text" else ""
        tambah_inputs += '<div class="mb-3"><label>' + c[1] + '</label><' + tag_start + ' name="' + c[0] + '" class="form-control" required>' + tag_end + '</div>\n'

    post_vars = "\\n".join('$' + c[0] + ' = mysqli_real_escape_string($koneksi, $_POST[\'' + c[0] + '\']);' for c in columns)
    tambah_inserts = ", ".join(c[0] for c in columns)
    tambah_vals = ", ".join("'$" + c[0] + "'" for c in columns)
    
    tambah = f"""<?php include '../koneksi.php'; include '../header.php';
if(isset($_POST['simpan'])){{
    {post_vars}
    mysqli_query($koneksi, "INSERT INTO {table} ({tambah_inserts}) VALUES ({tambah_vals})");
    echo "<script>window.location='{folder}-lihat.php';</script>";
}}
?>
<h2>Tambah {label}</h2>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        {tambah_inputs}
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="{folder}-lihat.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # UBAH
    ubah_inputs = ""
    for c in columns:
        tag_start = "<textarea" if c[2] == "text" else 'input type="text"'
        readonly = "readonly" if c[0] == pk else "required"
        if c[2] == "text":
            ubah_inputs += '<div class="mb-3"><label>' + c[1] + '</label><textarea name="' + c[0] + '" class="form-control" ' + readonly + '><?= $d[\'' + c[0] + '\'] ?></textarea></div>\n'
        else:
            ubah_inputs += '<div class="mb-3"><label>' + c[1] + '</label><input type="text" name="' + c[0] + '" class="form-control" value="<?= $d[\'' + c[0] + '\'] ?>" ' + readonly + '></div>\n'

    update_set = ", ".join(c[0] + "='$" + c[0] + "'" for c in columns if c[0]!=pk)
    
    ubah = f"""<?php include '../koneksi.php'; include '../header.php';
$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM {table} WHERE {pk}='$id'"));
if(isset($_POST['simpan'])){{
    {post_vars}
    mysqli_query($koneksi, "UPDATE {table} SET {update_set} WHERE {pk}='$id'");
    echo "<script>window.location='{folder}-lihat.php';</script>";
}}
?>
<h2>Ubah {label}</h2>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        {ubah_inputs}
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="{folder}-lihat.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # HAPUS
    hapus = f"""<?php
include '../koneksi.php';
mysqli_query($koneksi, "DELETE FROM {table} WHERE {pk}='$_GET[id]'");
header("Location: {folder}-lihat.php");
?>"""

    create_file(f"{folder}/{folder}-lihat.php", lihat)
    create_file(f"{folder}/{folder}-tambah.php", tambah)
    create_file(f"{folder}/{folder}-ubah.php", ubah)
    create_file(f"{folder}/{folder}-hapus.php", hapus)

if __name__ == "__main__":
    generate_core_files()
    generate_master_crud("petugas", "petugas", "id_petugas", [("id_petugas", "ID Petugas", "varchar"), ("nama_petugas", "Nama Petugas", "varchar"), ("jabatan", "Jabatan", "varchar")], "Petugas")
    generate_master_crud("unit-dapur", "unit_dapur", "id_unit_dapur", [("id_unit_dapur", "ID Unit", "varchar"), ("nama_unit_dapur", "Nama Unit", "varchar"), ("alamat_unit_dapur", "Alamat", "text"), ("wilayah", "Wilayah", "varchar")], "Unit Dapur")
    generate_master_crud("bahan", "bahan", "id_bahan", [("id_bahan", "ID Bahan", "varchar"), ("nama_bahan", "Nama Bahan", "varchar"), ("satuan", "Satuan", "varchar"), ("jenis_bahan", "Jenis Bahan", "varchar")], "Bahan")

    print("Master files created!")
