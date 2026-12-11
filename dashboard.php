<?php include 'koneksi.php'; include 'layout/header.php'; ?>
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
$tot_kurang = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM detail_buffer_stock WHERE status_stok='KURANG'"))[0] ?? 0;
?>

<div class="row g-3 mb-4" id="stats-container">
    <div class="col-md-2 col-sm-4">
        <div class="stat-card" style="padding: 15px; border-radius: 10px;">
            <div class="stat-icon icon-blue" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-people"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Total Petugas</div>
                <h3 style="font-size:1.2rem;" id="stat-petugas"><?= $tot_petugas ?></h3>
                <div class="stat-subtext text-success" style="font-size: 0.65rem;">100% Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card" style="padding: 15px; border-radius: 10px;">
            <div class="stat-icon icon-blue" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-shop"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Total Unit Dapur</div>
                <h3 style="font-size:1.2rem;" id="stat-unit"><?= $tot_unit ?></h3>
                <div class="stat-subtext text-success" style="font-size: 0.65rem;">SPPG Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card" style="padding: 15px; border-radius: 10px;">
            <div class="stat-icon icon-purple" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-box"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Total Bahan</div>
                <h3 style="font-size:1.2rem;" id="stat-bahan"><?= $tot_bahan ?></h3>
                <div class="stat-subtext text-success" style="font-size: 0.65rem;">Item Terdaftar</div>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card" style="padding: 15px; border-radius: 10px;">
            <div class="stat-icon icon-green" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-truck"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Form Logistik</div>
                <h3 style="font-size:1.2rem;" id="stat-logistik"><?= $tot_logistik ?></h3>
                <div class="stat-subtext text-success" style="font-size: 0.65rem;">Transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card" style="padding: 15px; border-radius: 10px;">
            <div class="stat-icon icon-yellow" style="width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Checklist Buffer</div>
                <h3 style="font-size:1.2rem;" id="stat-buffer"><?= $tot_buffer ?></h3>
                <div class="stat-subtext text-success" style="font-size: 0.65rem;">Form Cek</div>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="stat-card" style="padding: 15px; border-radius: 10px;">
            <div class="stat-icon icon-blue" style="background:#FEE2E2;color:#EF4444;width:40px;height:40px;font-size:1.2rem;margin-right:10px;"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-info">
                <div class="stat-label" style="font-size:0.7rem;">Stok Kurang</div>
                <h3 style="font-size:1.2rem; color:#EF4444;" id="stat-kurang"><?= $tot_kurang ?></h3>
                <div class="stat-subtext text-danger" style="font-size: 0.65rem;">Kritis</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- 1. Trend Logistik (Line Chart) -->
    <div class="col-md-5">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Trend Logistik Masuk/Keluar</h3>
                    <div class="chart-subtitle">Histori bahan masuk dan keluar per bulan</div>
                </div>
            </div>
            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="dashLineChart"></canvas>
            </div>
        </div>
    </div>
    <!-- 2. Status Stok (Doughnut Chart) -->
    <div class="col-md-3">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Status Stok Bahan</h3>
                    <div class="chart-subtitle">Sebaran status stok buffer saat ini</div>
                </div>
            </div>
            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="dashDoughnutChart"></canvas>
            </div>
        </div>
    </div>
    <!-- 3. Transaksi per Unit Dapur (Bar Chart) -->
    <div class="col-md-4">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Transaksi per Unit Dapur</h3>
                    <div class="chart-subtitle">Logistik & Buffer per Unit Dapur</div>
                </div>
            </div>
            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="dashBarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="table-card mb-4">
    <div class="chart-header p-3 mb-0 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h3 class="chart-title">Aktivitas Terbaru</h3>
            <div class="chart-subtitle">5 transaksi logistik dan checklist buffer stock terbaru</div>
        </div>
    </div>
    <table class="custom-table" id="latest-activity-table">
        <thead>
            <tr><th>Waktu Transaksi</th><th>Jenis Transaksi</th><th>Nomor Form</th><th>Unit Dapur</th><th>Dibuat Oleh</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $q_log = mysqli_query($koneksi, "
                (SELECT 'Logistik' as tipe, id_form_logistik as id, tanggal_form as tanggal, nomor_form, u.nama_unit_dapur, p.nama_petugas 
                 FROM form_logistik f JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur JOIN petugas p ON f.id_petugas = p.id_petugas)
                UNION ALL
                (SELECT 'Buffer Stock' as tipe, id_buffer as id, tanggal_cek as tanggal, nomor_form, u.nama_unit_dapur, p.nama_petugas 
                 FROM buffer_stock f JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur JOIN petugas p ON f.id_petugas = p.id_petugas)
                ORDER BY tanggal DESC LIMIT 5
            ");
            if(mysqli_num_rows($q_log) > 0) {
                while($d_log = mysqli_fetch_assoc($q_log)):
                    $is_logistik = ($d_log['tipe'] == 'Logistik');
                    $icon = $is_logistik ? '<i class="bi bi-truck text-primary"></i>' : '<i class="bi bi-clipboard-check text-warning"></i>';
                    
                    $link = $is_logistik 
                        ? "/SIMDAP-MBG/logistik/logistik-detail.php?id_form_logistik=" . $d_log['id'] 
                        : "/SIMDAP-MBG/buffer-stock/buffer-stock-detail.php?id_buffer=" . $d_log['id'];
            ?>
            <tr>
                <td><?= date('d M Y', strtotime($d_log['tanggal'])) ?></td>
                <td><?= $icon ?> <?= $d_log['tipe'] ?></td>
                <td style="font-weight:600; color:#0D6EFD;"><?= $d_log['nomor_form'] ?></td>
                <td><?= htmlspecialchars($d_log['nama_unit_dapur']) ?></td>
                <td><?= htmlspecialchars($d_log['nama_petugas']) ?></td>
                <td><span class="badge-soft badge-green">Tercatat</span></td>
                <td><a href="<?= $link ?>" class="btn-action badge-blue"><i class="bi bi-eye"></i> Detail</a></td>
            </tr>
            <?php 
                endwhile;
            } else {
                echo "<tr><td colspan='7' class='text-center text-muted' style='padding:20px;'>Belum ada aktivitas transaksi terbaru.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
let lineChart, doughnutChart, barChart;

function initCharts() {
    // 1. Line Chart Setup
    const ctxLine = document.getElementById('dashLineChart').getContext('2d');
    lineChart = new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: [],
            datasets: [
                { label: 'Bahan Masuk', data: [], borderColor: '#10B981', backgroundColor: 'transparent', tension: 0.4 },
                { label: 'Bahan Keluar', data: [], borderColor: '#EF4444', backgroundColor: 'transparent', tension: 0.4 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'top'}} }
    });

    // 2. Doughnut Chart Setup
    const ctxDoughnut = document.getElementById('dashDoughnutChart').getContext('2d');
    doughnutChart = new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: ['AMAN', 'MENIPIS', 'KURANG'],
            datasets: [{ data: [0, 0, 0], backgroundColor: ['#10B981', '#F59E0B', '#EF4444'], borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}} }
    });

    // 3. Bar Chart Setup
    const ctxBar = document.getElementById('dashBarChart').getContext('2d');
    barChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{ label: 'Jumlah Transaksi', data: [], backgroundColor: '#0D6EFD', borderRadius: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {display: false}} }
    });
}

function loadChartData() {
    fetch('/SIMDAP-MBG/ajax/dashboard-chart-data.php')
        .then(res => res.json())
        .then(data => {
            // Update Line Chart
            lineChart.data.labels = data.line.labels;
            lineChart.data.datasets[0].data = data.line.masuk;
            lineChart.data.datasets[1].data = data.line.keluar;
            lineChart.update();

            // Update Doughnut Chart
            doughnutChart.data.datasets[0].data = data.doughnut.data;
            doughnutChart.update();

            // Update Bar Chart
            barChart.data.labels = data.bar.labels;
            barChart.data.datasets[0].data = data.bar.data;
            barChart.update();
        })
        .catch(err => console.error("Gagal memuat data grafik dashboard:", err));
}

document.addEventListener("DOMContentLoaded", function() {
    initCharts();
    loadChartData();
    // Refresh data grafik every 5 seconds
    setInterval(loadChartData, 5000);
});
</script>
<?php include 'layout/footer.php'; ?>
