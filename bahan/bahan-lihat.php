<?php 
include '../koneksi.php'; 
include '../layout/header.php'; 
?>

<style>
    .bahan-chart-wrapper {
        position: relative;
        height: 240px;
        width: 100%;
    }

    .custom-table th {
        white-space: nowrap;
        vertical-align: middle;
    }

    .custom-table td {
        vertical-align: middle;
    }

    .id-bahan {
        font-weight: 700;
        color: #0d6efd;
        white-space: nowrap;
    }

    .nama-bahan {
        font-weight: 700;
        color: #0f172a;
    }

    .jenis-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #047857;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .satuan-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .aksi-wrapper {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn-action {
        white-space: nowrap;
    }

    .chart-note {
        font-size: 0.82rem;
        color: #64748b;
        margin-top: 4px;
    }
</style>

<div class="page-title-row">
    <div>
        <div class="breadcrumb">
            <a href="#">Master Data</a> &gt; <span>Master Bahan</span>
        </div>
        <h2 class="page-title">Data Bahan Dapur</h2>
        <div class="page-subtitle">
            Kelola data bahan makanan dan logistik dapur MBG.
        </div>
    </div>

    <a href="bahan-tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Bahan
    </a>
</div>

<?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Data bahan berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Data bahan berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] === 'error_fk'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>Data bahan tidak dapat dihapus karena masih digunakan pada transaksi logistik atau buffer stock.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Card Stats -->
<div class="row g-4 mb-4" id="stats-container">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Bahan Terdaftar</div>
                <h3 id="stat-total">0</h3>
                <div class="stat-subtext">Item bahan logistik</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-tags"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Jenis Kategori</div>
                <h3 id="stat-jenis">0</h3>
                <div class="stat-subtext">Kategori bahan terdaftar</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="bi bi-patch-check"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Bahan Terbaru</div>
                <h3 id="stat-terbaru" style="font-size: 1.1rem; padding-top: 5px;">-</h3>
                <div class="stat-subtext">Data terbaru ditambahkan</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Tabel Bahan -->
    <div class="col-lg-8">
        <div class="table-card" style="height: 100%;">
            <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
                <div style="display:flex; gap:10px;">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input 
                            type="text" 
                            id="searchInput" 
                            onkeyup="filterTable()" 
                            placeholder="Cari ID bahan, nama bahan, jenis bahan, atau satuan..."
                        >
                    </div>
                </div>
            </div>

            <table class="custom-table" id="bahanTable">
                <thead>
                    <tr>
                        <th width="6%">No</th>
                        <th width="13%">ID Bahan</th>
                        <th>Nama Bahan</th>
                        <th width="20%">Jenis Bahan</th>
                        <th width="12%">Satuan</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT * FROM bahan ORDER BY id_bahan ASC");

                    if (!$q) {
                        echo "
                            <tr>
                                <td colspan='6' class='text-center text-danger'>
                                    Query error: " . mysqli_error($koneksi) . "
                                </td>
                            </tr>
                        ";
                        $total_rows = 0;
                    } else {
                        $total_rows = mysqli_num_rows($q);
                        $no = 1;

                        while ($d = mysqli_fetch_assoc($q)):
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <span class="id-bahan">
                                        <?= htmlspecialchars($d['id_bahan']); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="nama-bahan">
                                        <?= htmlspecialchars($d['nama_bahan']); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="jenis-badge">
                                        <?= htmlspecialchars($d['jenis_bahan']); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="satuan-badge">
                                        <?= htmlspecialchars($d['satuan']); ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="aksi-wrapper">
                                        <a 
                                            href="bahan-ubah.php?id=<?= urlencode($d['id_bahan']); ?>" 
                                            class="btn-action btn-outline-warning"
                                        >
                                            <i class="bi bi-pencil"></i> Ubah
                                        </a>

                                        <button 
                                            type="button"
                                            class="btn-action btn-outline-danger" 
                                            onclick="konfirmasiHapus(
                                                '<?= htmlspecialchars($d['id_bahan'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($d['nama_bahan'], ENT_QUOTES); ?>'
                                            )"
                                        >
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                    <?php 
                        endwhile; 
                    }

                    if ($total_rows == 0): 
                    ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data bahan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="pagination-container">
                <div>
                    Menampilkan <?= number_format($total_rows, 0, ',', '.'); ?> data bahan
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Bahan -->
    <div class="col-lg-4">
        <div class="chart-card" style="height: 100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Komposisi Bahan Berdasarkan Jenis/Kategori</h3>
                    <div class="chart-subtitle">
                        Pengelompokan bahan makanan berdasarkan jenis kategori logistik
                    </div>
                    <div class="chart-note">
                        Grafik diperbarui secara otomatis berdasarkan data bahan yang tersimpan.
                    </div>
                </div>
            </div>

            <div class="bahan-chart-wrapper">
                <canvas id="bahanChart"></canvas>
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

            <h4 class="custom-modal-title">Hapus Bahan?</h4>

            <p class="custom-modal-text">
                Apakah Anda yakin ingin menghapus bahan 
                <b id="hapus-nama"></b> 
                (<span id="hapus-id"></span>)?
                <br>
                Data yang dihapus tidak dapat dikembalikan.
            </p>

            <div class="custom-modal-actions">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Batal
                </button>
                <a href="#" id="btn-konfirmasi-hapus" class="btn btn-danger">
                    Hapus
                </a>
            </div>
        </div>
    </div>
</div>

<script>
let bahanChart;

function initChart() {
    const ctx = document.getElementById('bahanChart').getContext('2d');

    bahanChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    '#3B82F6',
                    '#10B981',
                    '#F59E0B',
                    '#8B5CF6',
                    '#EC4899',
                    '#06B6D4'
                ],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '58%',
            layout: {
                padding: {
                    top: 8,
                    right: 16,
                    bottom: 8,
                    left: 16
                }
            },
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10,
                        boxHeight: 10,
                        padding: 16,
                        color: '#475569',
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.raw + ' bahan';
                        }
                    }
                }
            }
        }
    });
}

function loadBahanData() {
    fetch('/SIMDAP-MBG/ajax/master-bahan-chart-data.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('stat-total').innerText =
                Number(data.stats.total_bahan || 0).toLocaleString('id-ID');

            document.getElementById('stat-jenis').innerText =
                Number(data.stats.total_jenis || 0).toLocaleString('id-ID');

            document.getElementById('stat-terbaru').innerText =
                data.stats.bahan_terbaru || '-';

            bahanChart.data.labels = data.chart.labels || [];
            bahanChart.data.datasets[0].data = data.chart.data || [];
            bahanChart.update();
        })
        .catch(err => console.error("Gagal memuat data bahan:", err));
}

function konfirmasiHapus(id, nama) {
    document.getElementById('hapus-id').innerText = id;
    document.getElementById('hapus-nama').innerText = '"' + nama + '"';
    document.getElementById('btn-konfirmasi-hapus').href = 'bahan-hapus.php?id=' + encodeURIComponent(id);

    var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
    modal.show();
}

function filterTable() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("bahanTable");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var cells = tr[i].getElementsByTagName("td");

        if (cells.length < 5) {
            continue;
        }

        var txtValue =
            (cells[1].textContent || cells[1].innerText) + " " +
            (cells[2].textContent || cells[2].innerText) + " " +
            (cells[3].textContent || cells[3].innerText) + " " +
            (cells[4].textContent || cells[4].innerText);

        if (txtValue.toLowerCase().indexOf(filter) > -1) {
            tr[i].style.display = "";
        } else {
            tr[i].style.display = "none";
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    initChart();
    loadBahanData();
    setInterval(loadBahanData, 5000);
});
</script>

<?php include '../layout/footer.php'; ?>