<?php include '../koneksi.php'; include '../layout/header.php'; ?>
<div class="page-title-row">
    <div>
        <div class="breadcrumb"><a href="#">Transaksi</a> &gt; <span>Checklist Buffer Stock</span></div>
        <h2 class="page-title">Checklist Buffer Stock</h2>
        <div class="page-subtitle">Pantau kecukupan dan kondisi stok harian bahan di setiap unit dapur/SPPG dapur MBG.</div>
    </div>
    <a href="buffer-stock-tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Checklist</a>
</div>

<!-- Card Stats -->
<div class="row g-4 mb-4" id="stats-container">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Checklist</div>
                <h3 id="stat-total">0</h3>
                <div class="stat-subtext">Semua form tercatat</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card border-success border-2 shadow-sm">
            <div class="stat-icon icon-green"><i class="bi bi-shield-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Item Stok Aman</div>
                <h3 id="stat-aman">0</h3>
                <div class="stat-subtext">Stok cukup &gt; 3 hari</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-yellow"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Item Menipis</div>
                <h3 id="stat-menipis">0</h3>
                <div class="stat-subtext">Stok cukup 1-3 hari</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue" style="background:#FEE2E2;color:#EF4444;"><i class="bi bi-x-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Item Kurang</div>
                <h3 id="stat-kurang" style="color:#EF4444;">0</h3>
                <div class="stat-subtext">Stok kurang &lt; 1 hari</div>
            </div>
        </div>
    </div>
</div>

<div class="table-card mb-4">
    <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
        <div style="display:flex; gap:10px;">
            <div class="search-box"><i class="bi bi-search"></i><input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari nomor form, petugas, atau unit..."></div>
        </div>
    </div>
    <table class="custom-table" id="bufferTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Form</th>
                <th>Tanggal Cek</th>
                <th>Unit Dapur</th>
                <th>Petugas</th>
                <th class="text-center">Total Item</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "
                SELECT f.*, p.nama_petugas, u.nama_unit_dapur,
                       (SELECT COUNT(*) FROM detail_buffer_stock d WHERE d.id_buffer = f.id_buffer) as total_item
                FROM buffer_stock f 
                JOIN petugas p ON f.id_petugas = p.id_petugas 
                JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur 
                ORDER BY f.tanggal_cek DESC
            ");
            $total_rows = mysqli_num_rows($q);
            $no = 1;
            while($d = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td style="font-weight: 600; color:#0D6EFD;"><?= $d['nomor_form'] ?></td>
                <td><?= date('d M Y', strtotime($d['tanggal_cek'])) ?></td>
                <td><?= htmlspecialchars($d['nama_unit_dapur']) ?></td>
                <td><?= htmlspecialchars($d['nama_petugas']) ?></td>
                <td class="text-center fw-bold"><?= $d['total_item'] ?></td>
                <td>
                    <a href="buffer-stock-detail.php?id_buffer=<?= $d['id_buffer'] ?>" class="btn-action badge-blue"><i class="bi bi-eye"></i> Detail</a>
                    <a href="buffer-stock-edit.php?id_buffer=<?= $d['id_buffer'] ?>" class="btn-action btn-outline-warning ms-1"><i class="bi bi-pencil"></i> Edit</a>
                    <button class="btn-action btn-outline-danger ms-1" onclick="konfirmasiHapus('<?= $d['id_buffer'] ?>', '<?= $d['nomor_form'] ?>')"><i class="bi bi-trash"></i> Hapus</button>
                    <a href="buffer-stock-cetak.php?id_buffer=<?= $d['id_buffer'] ?>" target="_blank" class="btn-action btn-success text-white ms-1"><i class="bi bi-printer"></i> Cetak</a>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if($total_rows == 0): ?>
            <tr>
                <td colspan="7" class="text-center text-muted">Belum ada checklist buffer stock.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="pagination-container">
        <div>Menampilkan <?= $total_rows ?> checklist</div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Sebaran Status Stok (Doughnut Chart) -->
    <div class="col-md-4">
        <div class="chart-card" style="height: 100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Sebaran Status Stok</h3>
                    <div class="chart-subtitle">Proporsi status kecukupan bahan</div>
                </div>
            </div>
            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="bufferStatusChart"></canvas>
            </div>
        </div>
    </div>
    <!-- Stok Saat Ini vs Kebutuhan Harian per Bahan (Bar Chart) -->
    <div class="col-md-8">
        <div class="chart-card" style="height: 100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Stok vs Kebutuhan Harian per Bahan</h3>
                    <div class="chart-subtitle">8 Bahan logistik dengan sirkulasi tertinggi</div>
                </div>
            </div>
            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="bufferStokChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content">
            <div class="custom-modal-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h4 class="custom-modal-title">Hapus Checklist?</h4>
            <p class="custom-modal-text">Apakah Anda yakin ingin menghapus form <b id="hapus-nama"></b>?<br>Seluruh data detail item akan ikut terhapus dan tidak dapat dikembalikan.</p>
            <div class="custom-modal-actions">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="btn-konfirmasi-hapus" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<script>
let statusChart, stokChart;

function initCharts() {
    // 1. Doughnut Chart: Sebaran
    const ctxStatus = document.getElementById('bufferStatusChart').getContext('2d');
    statusChart = new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['AMAN', 'MENIPIS', 'KURANG'],
            datasets: [{ data: [0, 0, 0], backgroundColor: ['#10B981', '#F59E0B', '#EF4444'], borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}} }
    });

    // 2. Bar Chart: Stok vs Kebutuhan
    const ctxStok = document.getElementById('bufferStokChart').getContext('2d');
    stokChart = new Chart(ctxStok, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                { label: 'Stok Saat Ini', data: [], backgroundColor: '#10B981', borderRadius: 4 },
                { label: 'Kebutuhan Harian', data: [], backgroundColor: '#3B82F6', borderRadius: 4 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } }
        }
    });
}

function loadBufferData() {
    fetch('/SIMDAP-MBG/ajax/buffer-stock-chart-data.php')
        .then(res => res.json())
        .then(data => {
            // Update Stats
            document.getElementById('stat-total').innerText = data.stats.total_buffer;
            document.getElementById('stat-aman').innerText = data.stats.total_aman;
            document.getElementById('stat-menipis').innerText = data.stats.total_menipis;
            document.getElementById('stat-kurang').innerText = data.stats.total_kurang;

            // Update Doughnut Chart
            statusChart.data.datasets[0].data = data.status.data;
            statusChart.update();

            // Update Bar Chart (Top 8)
            let allLabels = Array.from(new Set([...data.stok.labels, ...data.kebutuhan.labels]));
            stokChart.data.labels = allLabels;
            
            let stokVals = allLabels.map(l => {
                let idx = data.stok.labels.indexOf(l);
                return idx !== -1 ? data.stok.data[idx] : 0;
            });
            
            let kebutVals = allLabels.map(l => {
                let idx = data.kebutuhan.labels.indexOf(l);
                return idx !== -1 ? data.kebutuhan.data[idx] : 0;
            });

            stokChart.data.datasets[0].data = stokVals;
            stokChart.data.datasets[1].data = kebutVals;
            stokChart.update();
        })
        .catch(err => console.error("Gagal memuat data buffer stock:", err));
}

function konfirmasiHapus(id, nama) {
    document.getElementById('hapus-nama').innerText = '"' + nama + '"';
    document.getElementById('btn-konfirmasi-hapus').href = 'buffer-stock-hapus.php?id=' + id;
    var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
    modal.show();
}

function filterTable() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("bufferTable");
    var tr = table.getElementsByTagName("tr");
    
    for (var i = 1; i < tr.length; i++) {
        var tdNoForm = tr[i].getElementsByTagName("td")[1];
        var tdTgl = tr[i].getElementsByTagName("td")[2];
        var tdUnit = tr[i].getElementsByTagName("td")[3];
        var tdPetugas = tr[i].getElementsByTagName("td")[4];
        if (tdNoForm || tdTgl || tdUnit || tdPetugas) {
            var txtValue = (tdNoForm.textContent || tdNoForm.innerText) + " " + 
                           (tdTgl.textContent || tdTgl.innerText) + " " + 
                           (tdUnit.textContent || tdUnit.innerText) + " " + 
                           (tdPetugas.textContent || tdPetugas.innerText);
            if (txtValue.toLowerCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    initCharts();
    loadBufferData();
    setInterval(loadBufferData, 5000);
});
</script>
<?php include '../layout/footer.php'; ?>
