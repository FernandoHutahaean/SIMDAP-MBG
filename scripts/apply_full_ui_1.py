import os

BASE_DIR = r"C:\xampp\htdocs\SIMDAP-MBG"

def create_file(path, content):
    full_path = os.path.join(BASE_DIR, path)
    os.makedirs(os.path.dirname(full_path), exist_ok=True)
    with open(full_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Created: {path}")

def generate_dashboard():
    content = """<?php include 'koneksi.php'; include 'header.php'; ?>
<div class="page-title-row">
    <div>
        <div class="breadcrumb">
            <a href="#">Dashboard</a>
        </div>
        <h2 class="page-title">Dashboard</h2>
        <div class="page-subtitle">Pantau ringkasan data dan aktivitas operasional dapur secara real-time.</div>
    </div>
</div>

<?php
$tot_petugas = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM petugas"))[0];
$tot_unit = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM unit_dapur"))[0];
$tot_bahan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM bahan"))[0];
$tot_logistik = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM form_logistik"))[0];
$tot_buffer = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM buffer_stock"))[0];
$tot_kurang = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM detail_buffer_stock WHERE status_stok IN ('Kurang','Habis')"))[0];
?>

<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="stat-card" style="padding: 15px;">
            <div class="stat-icon icon-blue" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-people"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Total Petugas</div>
                <h3 style="font-size:1.2rem;"><?= $tot_petugas ?></h3>
                <div class="stat-subtext" style="color:#10B981;">+2 dari bulan lalu</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="padding: 15px;">
            <div class="stat-icon icon-blue" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-building"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Total Unit Dapur</div>
                <h3 style="font-size:1.2rem;"><?= $tot_unit ?></h3>
                <div class="stat-subtext" style="color:#10B981;">+1 dari bulan lalu</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="padding: 15px;">
            <div class="stat-icon icon-purple" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-box"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Total Bahan</div>
                <h3 style="font-size:1.2rem;"><?= $tot_bahan ?></h3>
                <div class="stat-subtext" style="color:#10B981;">+8 dari bulan lalu</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="padding: 15px;">
            <div class="stat-icon icon-green" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-truck"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Form Logistik<br>Bulan Ini</div>
                <h3 style="font-size:1.2rem;"><?= $tot_logistik ?></h3>
                <div class="stat-subtext" style="color:#10B981;">+12 dari bulan lalu</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="padding: 15px;">
            <div class="stat-icon icon-yellow" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Checklist Buffer<br>Stock</div>
                <h3 style="font-size:1.2rem;"><?= $tot_buffer ?></h3>
                <div class="stat-subtext" style="color:#10B981;">+9 dari bulan lalu</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="padding: 15px;">
            <div class="stat-icon icon-blue" style="background:#FEE2E2;color:#EF4444;width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Status Stok<br>Kurang/Habis</div>
                <h3 style="font-size:1.2rem;"><?= $tot_kurang ?></h3>
                <div class="stat-subtext" style="color:#10B981;">-3 dari bulan lalu</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-5">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Trend Logistik Masuk/Keluar</h3>
                    <div class="chart-subtitle">Perbandingan jumlah logistik masuk dan keluar per bulan</div>
                </div>
                <select class="form-select form-select-sm" style="width: auto;"><option>Bulan Terakhir</option></select>
            </div>
            <canvas id="dashLineChart" height="200"></canvas>
        </div>
    </div>
    <div class="col-md-3">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Komposisi Jenis Bahan</h3>
                    <div class="chart-subtitle">Proporsi bahan berdasarkan kategori</div>
                </div>
            </div>
            <canvas id="dashDonutChart" height="200"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Status Stok Bahan</h3>
                    <div class="chart-subtitle">Ringkasan status stok saat ini</div>
                </div>
            </div>
            <canvas id="dashBarChart" height="200"></canvas>
        </div>
    </div>
</div>

<div class="table-card mb-4">
    <div class="chart-header p-3 mb-0 border-bottom">
        <div>
            <h3 class="chart-title">Aktivitas Terbaru</h3>
            <div class="chart-subtitle">Log terbaru dari form logistik dan checklist buffer stock</div>
        </div>
        <button class="btn btn-sm btn-outline-primary">Lihat Semua</button>
    </div>
    <table class="custom-table">
        <thead>
            <tr><th>Waktu</th><th>Jenis Form</th><th>Nomor Form</th><th>Unit Dapur</th><th>Dibuat Oleh</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>12 Jun 2025 09:45</td>
                <td><i class="bi bi-truck text-primary"></i> Logistik Masuk</td>
                <td style="font-weight:500;">LM-2025-06-0128</td>
                <td>Unit Dapur 03 - Bandung</td>
                <td>Siti Aisyah</td>
                <td><span class="badge-soft badge-green">Disetujui</span></td>
                <td><a href="#" class="btn-action badge-blue"><i class="bi bi-eye"></i> Lihat</a></td>
            </tr>
            <tr>
                <td>12 Jun 2025 08:30</td>
                <td><i class="bi bi-truck text-success"></i> Logistik Keluar</td>
                <td style="font-weight:500;">LK-2025-06-0094</td>
                <td>Unit Dapur 01 - Jakarta</td>
                <td>Budi Santoso</td>
                <td><span class="badge-soft badge-green">Disetujui</span></td>
                <td><a href="#" class="btn-action badge-blue"><i class="bi bi-eye"></i> Lihat</a></td>
            </tr>
            <tr>
                <td>11 Jun 2025 16:20</td>
                <td><i class="bi bi-clipboard-check text-warning"></i> Checklist Buffer Stock</td>
                <td style="font-weight:500;">CBS-2025-06-0071</td>
                <td>Unit Dapur 02 - Surabaya</td>
                <td>Dewi Lestari</td>
                <td><span class="badge-soft badge-orange">Menipis</span></td>
                <td><a href="#" class="btn-action badge-blue"><i class="bi bi-eye"></i> Lihat</a></td>
            </tr>
            <tr>
                <td>11 Jun 2025 10:15</td>
                <td><i class="bi bi-truck text-primary"></i> Logistik Masuk</td>
                <td style="font-weight:500;">LM-2025-06-0119</td>
                <td>Unit Dapur 04 - Makassar</td>
                <td>Andi Rahman</td>
                <td><span class="badge-soft badge-green">Disetujui</span></td>
                <td><a href="#" class="btn-action badge-blue"><i class="bi bi-eye"></i> Lihat</a></td>
            </tr>
            <tr>
                <td>10 Jun 2025 14:05</td>
                <td><i class="bi bi-clipboard-check text-warning"></i> Checklist Buffer Stock</td>
                <td style="font-weight:500;">CBS-2025-06-0068</td>
                <td>Unit Dapur 05 - Yogyakarta</td>
                <td>Rina Wahyuni</td>
                <td><span class="badge-soft" style="background:#FEE2E2;color:#EF4444;">Kurang</span></td>
                <td><a href="#" class="btn-action badge-blue"><i class="bi bi-eye"></i> Lihat</a></td>
            </tr>
        </tbody>
    </table>
    <div class="pagination-container">
        <div>Menampilkan 1 hingga 5 dari 5 aktivitas terbaru</div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Line Chart
    new Chart(document.getElementById('dashLineChart'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
            datasets: [
                { label: 'Logistik Masuk', data: [40, 55, 68, 62, 78, 90], borderColor: '#0D6EFD', tension: 0.4 },
                { label: 'Logistik Keluar', data: [22, 30, 35, 38, 48, 62], borderColor: '#10B981', tension: 0.4 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'top'}} }
    });
    // Donut Chart
    new Chart(document.getElementById('dashDonutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Bahan Pokok','Bahan Tambahan','Bumbu & Rempah','Protein Hewani','Lain-lain'],
            datasets: [{ data: [36, 28, 18, 12, 6], backgroundColor: ['#0D6EFD','#10B981','#F59E0B','#8B5CF6','#06B6D4'] }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'right'}} }
    });
    // Bar Chart
    new Chart(document.getElementById('dashBarChart'), {
        type: 'bar',
        data: {
            labels: ['Aman', 'Menipis', 'Kurang', 'Habis'],
            datasets: [{ label: 'Stok', data: [89, 42, 18, 7], backgroundColor: ['#10B981', '#F59E0B', '#F97316', '#EF4444'], borderRadius: 5 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {display: false}} }
    });
});
</script>
<?php include 'footer.php'; ?>"""
    create_file("dashboard.php", content)

def generate_petugas_lihat():
    content = """<?php include '../koneksi.php'; include '../header.php'; ?>
<div class="page-title-row">
    <div>
        <div class="breadcrumb"><a href="#">Master Data</a> &gt; <span>Master Petugas</span></div>
        <h2 class="page-title">Data Petugas</h2>
        <div class="page-subtitle">Kelola data petugas yang bertugas dalam operasional dapur.</div>
    </div>
    <a href="petugas-tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Petugas</a>
</div>

<?php
$tot = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM petugas"))[0];
?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="bi bi-people"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Petugas</div>
                <h3><?= $tot ?></h3>
                <div class="stat-subtext">Semua petugas terdaftar</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 25 L10 15 L25 20 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%233B82F6' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="bi bi-person-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Petugas Aktif</div>
                <h3><?= $tot > 0 ? $tot - 1 : 0 ?></h3>
                <div class="stat-subtext">85,7% dari total petugas</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 20 L15 25 L30 10 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%2310B981' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-purple"><i class="bi bi-briefcase"></i></div>
            <div class="stat-info">
                <div class="stat-label">Jumlah Jabatan</div>
                <h3>8</h3>
                <div class="stat-subtext">Jenis jabatan tersedia</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 15 L10 25 L25 5 L45 10 M40 10 L45 10 L45 5' fill='none' stroke='%238B5CF6' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-yellow"><i class="bi bi-file-earmark-plus"></i></div>
            <div class="stat-info">
                <div class="stat-label">Data Baru Bulan Ini</div>
                <h3>9</h3>
                <div class="stat-subtext">Petugas baru ditambahkan</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 25 L15 10 L25 15 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%23F59E0B' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
</div>

<div class="chart-card">
    <div class="chart-header">
        <div>
            <h3 class="chart-title">Trend Petugas</h3>
            <div class="chart-subtitle">Perkembangan jumlah petugas dalam 6 bulan terakhir</div>
        </div>
        <select class="form-select form-select-sm" style="width: auto;"><option>6 Bulan Terakhir</option></select>
    </div>
    <canvas id="petugasLineChart" height="80"></canvas>
</div>

<div class="table-card">
    <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
        <div style="display:flex; gap:10px;">
            <div class="search-box"><i class="bi bi-search"></i><input type="text" placeholder="Cari petugas..."></div>
            <select class="filter-select"><option>Semua Status</option></select>
            <select class="filter-select"><option>Semua Jabatan</option></select>
            <select class="filter-select"><option>Semua Periode</option></select>
        </div>
        <button class="btn btn-light border"><i class="bi bi-arrow-counterclockwise"></i> Reset Filter</button>
    </div>
    <table class="custom-table">
        <thead>
            <tr><th>ID Petugas</th><th>Nama Petugas</th><th>Jabatan</th><th>No. Telepon</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM petugas");
            $total_rows = mysqli_num_rows($q);
            $i = 0;
            while($d = mysqli_fetch_assoc($q)):
                $status = ($i % 5 == 4) ? 'Tidak Aktif' : 'Aktif';
                $badge_class = ($status == 'Aktif') ? 'badge-green' : 'badge-soft text-muted bg-light border';
                $i++;
            ?>
            <tr>
                <td style="font-weight: 500;"><?= $d['id_petugas'] ?></td>
                <td><?= $d['nama_petugas'] ?></td>
                <td><?= $d['jabatan'] ?></td>
                <td>0812-<?= rand(1000,9999) ?>-<?= rand(1000,9999) ?></td>
                <td><span class="badge-soft <?= $badge_class ?>"><?= $status ?></span></td>
                <td>
                    <a href="petugas-ubah.php?id=<?= $d['id_petugas'] ?>" class="btn-action btn-outline-warning"><i class="bi bi-pencil"></i> Ubah</a>
                    <a href="petugas-hapus.php?id=<?= $d['id_petugas'] ?>" class="btn-action btn-outline-danger ms-1" onclick="return confirm('Yakin hapus data ini?');"><i class="bi bi-trash"></i> Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <div class="pagination-container">
        <div>Menampilkan 1 hingga <?= $total_rows ?> dari <?= $total_rows ?> data</div>
        <div class="pagination-btns">
            <a href="#" class="page-btn"><i class="bi bi-chevron-double-left"></i></a>
            <a href="#" class="page-btn active">1</a>
            <a href="#" class="page-btn">2</a>
            <a href="#" class="page-btn">3</a>
            <span style="padding:0 10px;">...</span>
            <a href="#" class="page-btn"><i class="bi bi-chevron-double-right"></i></a>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    new Chart(document.getElementById('petugasLineChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [{
                label: 'Petugas',
                data: [60, 65, 68, 70, 75, 84],
                borderColor: '#0D6EFD',
                borderWidth: 2,
                tension: 0.4,
                fill: false,
                pointBackgroundColor: '#0D6EFD',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { min: 0, max: 100, grid: { borderDash: [5, 5], color: '#E2E8F0' }, border: {display: false} },
                x: { grid: { display: false }, border: {display: false} }
            }
        }
    });
});
</script>
<?php include '../footer.php'; ?>"""
    create_file("petugas/petugas-lihat.php", content)

def generate_unit_dapur_lihat():
    content = """<?php include '../koneksi.php'; include '../header.php'; ?>
<div class="page-title-row">
    <div>
        <div class="breadcrumb"><a href="#">Master Data</a> &gt; <span>Master Unit Dapur</span></div>
        <h2 class="page-title">Data Unit Dapur / SPPG</h2>
        <div class="page-subtitle">Kelola data unit dapur dan lokasi SPPG penerima manfaat.</div>
    </div>
    <a href="unit-dapur-tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Unit Dapur</a>
</div>

<?php
$tot = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM unit_dapur"))[0];
?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="bi bi-building"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Unit Dapur</div>
                <h3><?= $tot ?></h3>
                <div class="stat-subtext">Unit terdaftar</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 25 L10 15 L25 20 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%233B82F6' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="bi bi-geo-alt"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Wilayah</div>
                <h3>32</h3>
                <div class="stat-subtext">Provinsi/Kab/Kota</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 20 L15 25 L30 10 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%2310B981' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-purple"><i class="bi bi-people"></i></div>
            <div class="stat-info">
                <div class="stat-label">SPPG Aktif</div>
                <h3><?= $tot ?></h3>
                <div class="stat-subtext">Unit aktif</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 15 L10 25 L25 5 L45 10 M40 10 L45 10 L45 5' fill='none' stroke='%238B5CF6' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-yellow"><i class="bi bi-plus-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Data Baru (Bulan Ini)</div>
                <h3>8</h3>
                <div class="stat-subtext">Unit baru</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 25 L15 10 L25 15 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%23F59E0B' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-7">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Distribusi Unit Dapur per Wilayah</h3>
                    <div class="chart-subtitle">Sebaran unit dapur / SPPG per provinsi</div>
                </div>
            </div>
            <canvas id="wilayahBarChart" height="200"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Ringkasan Status Unit Dapur</h3>
                    <div class="chart-subtitle">Klasifikasi status operasional unit dapur</div>
                </div>
            </div>
            <canvas id="statusDonutChart" height="200"></canvas>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
        <div style="display:flex; gap:10px;">
            <div class="search-box"><i class="bi bi-search"></i><input type="text" placeholder="Cari unit dapur / SPPG..."></div>
            <select class="filter-select"><option>Semua Provinsi</option></select>
            <select class="filter-select"><option>Semua Wilayah</option></select>
            <select class="filter-select"><option>Semua Status</option></select>
        </div>
        <button class="btn btn-light border"><i class="bi bi-arrow-counterclockwise"></i> Reset Filter</button>
    </div>
    <table class="custom-table">
        <thead>
            <tr><th>ID Unit</th><th>Nama Unit Dapur / SPPG</th><th>Wilayah</th><th>Alamat</th><th>Penanggung Jawab</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM unit_dapur");
            $total_rows = mysqli_num_rows($q);
            $i = 0;
            while($d = mysqli_fetch_assoc($q)):
                $statuses = ['Aktif', 'Aktif', 'Dalam Persiapan', 'Aktif', 'Tidak Aktif'];
                $status = $statuses[$i % 5];
                $b_class = 'badge-green';
                if($status == 'Dalam Persiapan') $b_class = 'badge-blue';
                if($status == 'Tidak Aktif') $b_class = 'badge-orange';
                $i++;
            ?>
            <tr>
                <td style="font-weight: 500;"><?= $d['id_unit_dapur'] ?></td>
                <td><?= $d['nama_unit_dapur'] ?></td>
                <td><div style="font-weight:500;"><?= $d['wilayah'] ?></div><div class="text-muted" style="font-size:0.75rem;">Kota Jakarta</div></td>
                <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $d['alamat_unit_dapur'] ?></td>
                <td><div style="font-weight:500;">Budi Santoso</div><div class="text-muted" style="font-size:0.75rem;">0812-3456-7890</div></td>
                <td><span class="badge-soft <?= $b_class ?>"><?= $status ?></span></td>
                <td>
                    <a href="unit-dapur-ubah.php?id=<?= $d['id_unit_dapur'] ?>" class="btn-action btn-outline-warning"><i class="bi bi-pencil"></i> Ubah</a>
                    <a href="unit-dapur-hapus.php?id=<?= $d['id_unit_dapur'] ?>" class="btn-action btn-outline-danger ms-1" onclick="return confirm('Yakin hapus data ini?');"><i class="bi bi-trash"></i> Hapus</a>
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
            <a href="#" class="page-btn">2</a>
            <a href="#" class="page-btn"><i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    new Chart(document.getElementById('wilayahBarChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'Banten', 'Sumatera Utara'],
            datasets: [{
                label: 'Jumlah Unit',
                data: [24, 21, 18, 16, 11, 9],
                backgroundColor: '#0D6EFD',
                borderRadius: 4
            }]
        },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}} }
    });
    new Chart(document.getElementById('statusDonutChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Dalam Persiapan', 'Tidak Aktif', 'Non Aktif'],
            datasets: [{ data: [112, 8, 5, 3], backgroundColor: ['#10B981', '#0D6EFD', '#F59E0B', '#94A3B8'] }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'right'}} }
    });
});
</script>
<?php include '../footer.php'; ?>"""
    create_file("unit-dapur/unit-dapur-lihat.php", content)

if __name__ == "__main__":
    generate_dashboard()
    generate_petugas_lihat()
    generate_unit_dapur_lihat()
    print("UI Phase 1 created successfully!")
