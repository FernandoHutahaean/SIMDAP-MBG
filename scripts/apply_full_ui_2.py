import os

BASE_DIR = r"C:\xampp\htdocs\SIMDAP-MBG"

def create_file(path, content):
    full_path = os.path.join(BASE_DIR, path)
    os.makedirs(os.path.dirname(full_path), exist_ok=True)
    with open(full_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Created: {path}")

def generate_logistik_lihat():
    content = """<?php include '../koneksi.php'; include '../header.php'; ?>
<div class="page-title-row">
    <div>
        <div class="breadcrumb"><a href="#">Master Data</a> &gt; <a href="#">Transaksi</a> &gt; <span>Logistik</span></div>
        <h2 class="page-title">Form Logistik Masuk/Keluar</h2>
        <div class="page-subtitle">Kelola form logistik header dan detail untuk pencatatan bahan masuk dan keluar.</div>
    </div>
    <a href="logistik-tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Form</a>
</div>

<?php
$tot = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM form_logistik"))[0];
?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="bi bi-file-earmark-text"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Form Logistik</div>
                <h3><?= $tot ?></h3>
                <div class="stat-subtext">Semua transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="bi bi-arrow-down-right"></i></div>
            <div class="stat-info">
                <div class="stat-label">Bahan Masuk Hari Ini</div>
                <h3>12</h3>
                <div class="stat-subtext">7 form masuk</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-yellow"><i class="bi bi-arrow-up-right"></i></div>
            <div class="stat-info">
                <div class="stat-label">Bahan Keluar Hari Ini</div>
                <h3>8</h3>
                <div class="stat-subtext">5 form keluar</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-purple"><i class="bi bi-box-seam"></i></div>
            <div class="stat-info">
                <div class="stat-label">Stok Akhir Terpantau</div>
                <h3>156</h3>
                <div class="stat-subtext">Jenis bahan</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Trend Logistik per Bulan</h3>
                    <div class="chart-subtitle">Perbandingan bahan masuk dan keluar dalam 6 bulan terakhir</div>
                </div>
                <select class="form-select form-select-sm" style="width: auto;"><option>6 Bulan Terakhir</option></select>
            </div>
            <canvas id="logistikLineChart" height="200"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <!-- Static Preview Panel -->
        <div class="chart-card" style="height:100%; background: #F8FAFC;">
            <div class="chart-header mb-3">
                <h3 class="chart-title">Preview Detail Item <span class="text-muted fw-normal">(Contoh)</span></h3>
                <i class="bi bi-x-lg text-muted" style="cursor:pointer;"></i>
            </div>
            <div class="card p-3 mb-3 shadow-sm border-0">
                <div class="d-flex justify-content-between mb-3">
                    <div>
                        <div class="text-muted" style="font-size:0.75rem;">Nomor Form</div>
                        <div class="fw-bold text-primary">LMK-2025-00048</div>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:0.75rem;">Tanggal</div>
                        <div class="fw-bold">12 Jun 2025</div>
                    </div>
                    <span class="badge-soft badge-green h-100 align-self-start">Masuk</span>
                </div>
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-muted" style="font-size:0.75rem;">Unit Dapur/SPPG</div>
                        <div class="fw-bold">SPPG Kemayoran 01</div>
                    </div>
                    <div class="text-end">
                        <div class="text-muted" style="font-size:0.75rem;">Petugas</div>
                        <div class="fw-bold">Budi Santoso</div>
                    </div>
                </div>
            </div>
            <table class="table table-sm text-center" style="font-size:0.85rem;">
                <thead class="table-light"><tr><th>No</th><th>ID Bahan</th><th>Nama Bahan</th><th>Satuan</th><th>Jumlah</th></tr></thead>
                <tbody>
                    <tr><td>1</td><td>B001</td><td>Beras</td><td>Kg</td><td>50</td></tr>
                    <tr><td>2</td><td>B002</td><td>Minyak Goreng</td><td>Liter</td><td>10</td></tr>
                    <tr><td>3</td><td>B003</td><td>Telur</td><td>Butir</td><td>60</td></tr>
                </tbody>
            </table>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button class="btn btn-sm btn-light border"><i class="bi bi-printer"></i> Cetak</button>
                <button class="btn btn-sm btn-secondary">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
        <div style="display:flex; gap:10px;">
            <div class="search-box" style="width:auto;"><input type="date" value="2025-06-01" style="width:140px;display:inline-block;"> - <input type="date" value="2025-06-12" style="width:140px;display:inline-block;"></div>
            <select class="filter-select"><option>Semua Jenis</option></select>
            <select class="filter-select"><option>Semua Unit</option></select>
            <div class="search-box"><i class="bi bi-search"></i><input type="text" placeholder="Cari nomor form, petugas, unit..."></div>
        </div>
        <button class="btn btn-light border text-primary"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
    </div>
    <table class="custom-table">
        <thead>
            <tr><th>Nomor Form</th><th>Tanggal</th><th>Petugas</th><th>Unit Dapur/SPPG</th><th>Jumlah Item</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur FROM form_logistik f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur ORDER BY f.created_at DESC");
            $total_rows = mysqli_num_rows($q);
            $i = 0;
            while($d = mysqli_fetch_assoc($q)):
                $status = ($i % 2 == 0) ? 'Masuk' : 'Keluar';
                $b_class = ($status == 'Masuk') ? 'badge-green' : 'badge-orange';
                $i++;
            ?>
            <tr>
                <td style="font-weight: 500;"><?= $d['nomor_form'] ?></td>
                <td><?= date('d M Y H:i', strtotime($d['tanggal_form'].' 09:15:00')) ?></td>
                <td><?= $d['nama_petugas'] ?></td>
                <td><?= $d['nama_unit_dapur'] ?></td>
                <td class="text-center"><?= rand(2, 6) ?></td>
                <td><span class="badge-soft <?= $b_class ?>"><?= $status ?></span></td>
                <td>
                    <a href="logistik-detail-lihat.php?id=<?= $d['id_logistik'] ?>" class="btn-action badge-blue"><i class="bi bi-eye"></i> Detail</a>
                    <a href="logistik-cetak.php?id=<?= $d['id_logistik'] ?>" target="_blank" class="btn-action btn-light border text-dark ms-1"><i class="bi bi-printer"></i> Cetak</a>
                    <a href="logistik-ubah.php?id=<?= $d['id_logistik'] ?>" class="btn-action btn-outline-warning ms-1"><i class="bi bi-pencil"></i> Ubah</a>
                    <a href="logistik-hapus.php?id=<?= $d['id_logistik'] ?>" class="btn-action btn-outline-danger ms-1" onclick="return confirm('Yakin hapus?');"><i class="bi bi-trash"></i> Hapus</a>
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
            <a href="#" class="page-btn">3</a>
            <a href="#" class="page-btn">4</a>
            <a href="#" class="page-btn">5</a>
            <a href="#" class="page-btn"><i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    new Chart(document.getElementById('logistikLineChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [
                { label: 'Bahan Masuk', data: [45, 55, 62, 60, 72, 85], borderColor: '#10B981', tension: 0.4 },
                { label: 'Bahan Keluar', data: [25, 32, 38, 42, 48, 55], borderColor: '#F59E0B', tension: 0.4 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'top'}} }
    });
});
</script>
<?php include '../footer.php'; ?>"""
    create_file("logistik/logistik-lihat.php", content)

def generate_buffer_stock_lihat():
    content = """<?php include '../koneksi.php'; include '../header.php'; ?>
<div class="page-title-row">
    <div>
        <div class="breadcrumb"><a href="#">Master Data</a> &gt; <span>Checklist Buffer Stock</span></div>
        <h2 class="page-title">Checklist Buffer Stock Harian</h2>
        <div class="page-subtitle">Pantau kecukupan dan kondisi stok buffer stock harian di setiap unit dapur/SPPG.</div>
    </div>
    <a href="buffer-stock-tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Checklist</a>
</div>

<?php
$tot = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM buffer_stock"))[0];
?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Checklist</div>
                <h3><?= $tot ?></h3>
                <div class="stat-subtext">Checklist hari ini</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 25 L10 15 L25 20 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%233B82F6' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card border-success border-2 shadow-sm">
            <div class="stat-icon icon-green"><i class="bi bi-shield-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Stok Aman</div>
                <h3>21</h3>
                <div class="stat-subtext">58,3% dari total</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 20 L15 25 L30 10 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%2310B981' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-yellow"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Menipis</div>
                <h3>9</h3>
                <div class="stat-subtext">25,0% dari total</div>
            </div>
            <img src="data:image/svg+xml;utf8,<svg width='50' height='30' xmlns='http://www.w3.org/2000/svg'><path d='M0 25 L15 10 L25 15 L45 5 M40 5 L45 5 L45 10' fill='none' stroke='%23F59E0B' stroke-width='2'/></svg>" class="stat-sparkline" alt="sparkline">
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue" style="background:#FEE2E2;color:#EF4444;"><i class="bi bi-x-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Kurang / Habis</div>
                <h3>6</h3>
                <div class="stat-subtext">16,7% dari total</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-7">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Trend Status Stok (7 Hari Terakhir)</h3>
                    <div class="chart-subtitle">Perkembangan jumlah checklist berdasarkan status dominan.</div>
                </div>
                <select class="form-select form-select-sm" style="width: auto;"><option>7 Hari Terakhir</option></select>
            </div>
            <canvas id="bufferLineChart" height="200"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="chart-card" style="height:100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Komposisi Status Stok</h3>
                    <div class="chart-subtitle">Distribusi status dominan hari ini.</div>
                </div>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="width: 150px; height: 150px;">
                    <canvas id="bufferDonutChart"></canvas>
                </div>
                <div style="flex: 1; padding-left: 20px; font-size:0.85rem;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;"><div><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#10B981;margin-right:8px;"></span>Aman</div><div>21 (58,3%)</div></div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;"><div><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#F59E0B;margin-right:8px;"></span>Menipis</div><div>9 (25,0%)</div></div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;"><div><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#EF4444;margin-right:8px;"></span>Kurang / Habis</div><div>6 (16,7%)</div></div>
                    <div style="display:flex; justify-content:space-between; margin-top:15px; font-weight:bold; border-top:1px solid #eee; padding-top:10px;"><div>Total</div><div>36</div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
        <div style="display:flex; gap:10px;">
            <div class="search-box"><i class="bi bi-search"></i><input type="text" placeholder="Cari nomor form, petugas, atau unit..."></div>
            <div class="search-box" style="width:auto;"><input type="date" value="2025-06-13" class="filter-select"></div>
            <select class="filter-select"><option>Semua Unit</option></select>
            <select class="filter-select"><option>Semua Status Dominan</option></select>
        </div>
        <button class="btn btn-light border text-primary"><i class="bi bi-printer"></i> Cetak</button>
    </div>
    <table class="custom-table" id="bufferTable">
        <thead>
            <tr><th>Nomor Form</th><th>Tanggal Cek</th><th>Petugas</th><th>Unit Dapur / SPPG</th><th>Jumlah Item</th><th>Status Dominan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur FROM buffer_stock f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur ORDER BY f.created_at DESC");
            $total_rows = mysqli_num_rows($q);
            $i = 0;
            while($d = mysqli_fetch_assoc($q)):
                $statuses = ['Aman', 'Menipis', 'Kurang', 'Habis'];
                $status = $statuses[$i % 4];
                $b_class = 'badge-green';
                if($status == 'Menipis') $b_class = 'badge-orange';
                if($status == 'Kurang') $b_class = 'badge-soft" style="background:#FEE2E2;color:#EF4444;';
                if($status == 'Habis') $b_class = 'badge-soft" style="background:#FEE2E2;color:#EF4444;';
                $i++;
            ?>
            <tr class="main-row" style="cursor:pointer;" onclick="toggleDetail('detail-<?= $i ?>')">
                <td style="font-weight: 500; color:#0D6EFD;"><?= $d['nomor_form'] ?></td>
                <td><?= date('13/06/2025 H:i', strtotime('-'.$i.' hours')) ?></td>
                <td><?= $d['nama_petugas'] ?></td>
                <td><?= $d['nama_unit_dapur'] ?></td>
                <td class="text-center"><?= rand(20, 25) ?></td>
                <td><span class="badge-soft <?= $b_class ?>"><?= $status ?></span></td>
                <td>
                    <a href="buffer-stock-detail-lihat.php?id=<?= $d['id_buffer'] ?>" class="btn-action badge-blue"><i class="bi bi-eye"></i> Detail</a>
                    <a href="buffer-stock-ubah.php?id=<?= $d['id_buffer'] ?>" class="btn-action btn-outline-warning ms-1"><i class="bi bi-pencil"></i> Ubah</a>
                    <a href="buffer-stock-hapus.php?id=<?= $d['id_buffer'] ?>" class="btn-action btn-outline-danger ms-1" onclick="return confirm('Yakin hapus?');"><i class="bi bi-trash"></i> Hapus</a>
                </td>
            </tr>
            <!-- Expanding Detail Row -->
            <tr id="detail-<?= $i ?>" style="display:<?= $i==2 ? 'table-row' : 'none' ?>; background: #F8FAFC;">
                <td colspan="7" class="p-4 border-bottom shadow-inner">
                    <div class="d-flex justify-content-between mb-3 text-primary fw-bold border-bottom pb-2">
                        <span>Preview Detail - <?= $d['nomor_form'] ?> (<?= $d['nama_unit_dapur'] ?>)</span>
                        <i class="bi bi-chevron-up"></i>
                    </div>
                    <table class="table table-sm table-borderless text-center" style="font-size:0.85rem;">
                        <thead class="text-muted border-bottom"><tr><th class="text-start">Nama Bahan</th><th>Stok Saat Ini</th><th>Kebutuhan Harian</th><th>Cukup Untuk Hari</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr><td class="text-start">Beras</td><td>75 kg</td><td>25 kg</td><td>3.0</td><td><span class="badge-soft badge-green">Aman</span></td></tr>
                            <tr><td class="text-start">Minyak Goreng</td><td>8 L</td><td>10 L</td><td>0.8</td><td><span class="badge-soft badge-orange">Menipis</span></td></tr>
                            <tr><td class="text-start">Telur Ayam</td><td>40 butir</td><td>50 butir</td><td>0.8</td><td><span class="badge-soft" style="background:#FEE2E2;color:#EF4444;">Kurang</span></td></tr>
                            <tr><td class="text-start">Daging Ayam</td><td>0 kg</td><td>5 kg</td><td>0.0</td><td><span class="badge-soft" style="background:#FEE2E2;color:#EF4444;">Habis</span></td></tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <div class="pagination-container">
        <div>Menampilkan 1 hingga <?= $total_rows ?> dari 36 data</div>
        <div class="pagination-btns">
            <a href="#" class="page-btn"><i class="bi bi-chevron-double-left"></i></a>
            <a href="#" class="page-btn active">1</a>
            <a href="#" class="page-btn">2</a>
            <a href="#" class="page-btn">3</a>
            <span style="padding:0 10px;">...</span>
            <a href="#" class="page-btn">9</a>
            <a href="#" class="page-btn"><i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
</div>

<script>
function toggleDetail(id) {
    var tr = document.getElementById(id);
    if(tr.style.display === 'none') { tr.style.display = 'table-row'; }
    else { tr.style.display = 'none'; }
}
document.addEventListener("DOMContentLoaded", function() {
    new Chart(document.getElementById('bufferLineChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['7 Jun', '8 Jun', '9 Jun', '10 Jun', '11 Jun', '12 Jun', '13 Jun'],
            datasets: [
                { label: 'Aman', data: [15, 18, 20, 22, 21, 23, 21], borderColor: '#10B981', tension: 0.4 },
                { label: 'Menipis', data: [8, 10, 11, 9, 12, 10, 9], borderColor: '#F59E0B', tension: 0.4 },
                { label: 'Kurang / Habis', data: [3, 4, 2, 5, 4, 3, 6], borderColor: '#EF4444', tension: 0.4 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'top'}} }
    });
    new Chart(document.getElementById('bufferDonutChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Aman', 'Menipis', 'Kurang / Habis'],
            datasets: [{ data: [58.3, 25.0, 16.7], backgroundColor: ['#10B981', '#F59E0B', '#EF4444'], borderWidth:0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {display: false}} }
    });
});
</script>
<?php include '../footer.php'; ?>"""
    create_file("buffer-stock/buffer-stock-lihat.php", content)

if __name__ == "__main__":
    generate_logistik_lihat()
    generate_buffer_stock_lihat()
    print("UI Phase 2 created successfully!")
