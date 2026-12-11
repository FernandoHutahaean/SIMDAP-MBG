<?php 
include '../koneksi.php'; 
include '../layout/header.php'; 
?>

<style>
    .unit-chart-wrapper {
        position: relative;
        height: 230px;
        width: 100%;
    }

    .custom-table th {
        white-space: nowrap;
        vertical-align: middle;
    }

    .custom-table td {
        vertical-align: middle;
    }

    .id-unit {
        font-weight: 700;
        color: #0d6efd;
        white-space: nowrap;
    }

    .unit-name {
        font-weight: 700;
        color: #0f172a;
        line-height: 1.35;
    }

    .wilayah-badge {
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

    .alamat-text {
        max-width: 420px;
        line-height: 1.5;
        color: #334155;
    }

    .pj-text {
        font-weight: 600;
        color: #0f172a;
        line-height: 1.4;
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
            <a href="#">Master Data</a> &gt; <span>Master Unit Dapur</span>
        </div>
        <h2 class="page-title">Data Unit Dapur / SPPG</h2>
        <div class="page-subtitle">
            Kelola data unit dapur Satuan Pelayanan Pemenuhan Gizi (SPPG) di seluruh wilayah.
        </div>
    </div>

    <a href="unit-dapur-tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Unit Dapur / SPPG
    </a>
</div>

<?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Data unit dapur berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Data unit dapur berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] === 'error_fk'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>Data unit dapur tidak dapat dihapus karena masih digunakan pada transaksi logistik atau buffer stock.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Card Stats -->
<div class="row g-4 mb-4" id="stats-container">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-shop"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Unit Dapur</div>
                <h3 id="stat-total">0</h3>
                <div class="stat-subtext">Unit dapur / SPPG terdaftar</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-geo-alt"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Cakupan Wilayah</div>
                <h3 id="stat-wilayah">0</h3>
                <div class="stat-subtext">Wilayah operasional aktif</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="bi bi-patch-check"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Unit Dapur Terbaru</div>
                <h3 id="stat-terbaru" style="font-size: 1.1rem; padding-top: 5px;">-</h3>
                <div class="stat-subtext">Data terbaru ditambahkan</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Unit Dapur -->
<div class="table-card mb-4">
    <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
        <div style="display:flex; gap:10px;">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input 
                    type="text" 
                    id="searchInput" 
                    onkeyup="filterTable()" 
                    placeholder="Cari ID unit, nama SPPG, wilayah, alamat, atau penanggung jawab..."
                >
            </div>
        </div>
    </div>

    <table class="custom-table" id="unitTable">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">ID Unit</th>
                <th width="22%">Nama Unit Dapur / SPPG</th>
                <th width="13%">Wilayah</th>
                <th>Alamat</th>
                <th width="18%">Penanggung Jawab</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM unit_dapur ORDER BY id_unit_dapur ASC");

            if (!$q) {
                echo "
                    <tr>
                        <td colspan='7' class='text-center text-danger'>
                            Query error: " . mysqli_error($koneksi) . "
                        </td>
                    </tr>
                ";
                $total_rows = 0;
            } else {
                $total_rows = mysqli_num_rows($q);
                $no = 1;

                while ($d = mysqli_fetch_assoc($q)):
                    $alamat = htmlspecialchars($d['alamat_unit_dapur']);
                    $alamat = str_replace('Kp Betig', 'Kp. Beting', $alamat);
                    $alamat = str_replace('Kp. Betig', 'Kp. Beting', $alamat);
            ?>
                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <span class="id-unit">
                                <?= htmlspecialchars($d['id_unit_dapur']); ?>
                            </span>
                        </td>

                        <td>
                            <div class="unit-name">
                                <?= htmlspecialchars($d['nama_unit_dapur']); ?>
                            </div>
                        </td>

                        <td>
                            <span class="wilayah-badge">
                                <?= htmlspecialchars($d['wilayah']); ?>
                            </span>
                        </td>

                        <td>
                            <div class="alamat-text">
                                <?= $alamat; ?>
                            </div>
                        </td>

                        <td>
                            <div class="pj-text">
                                <?= !empty($d['penanggung_jawab']) ? htmlspecialchars($d['penanggung_jawab']) : '-'; ?>
                            </div>
                        </td>

                        <td>
                            <div class="aksi-wrapper">
                                <a 
                                    href="unit-dapur-ubah.php?id=<?= urlencode($d['id_unit_dapur']); ?>" 
                                    class="btn-action btn-outline-warning"
                                >
                                    <i class="bi bi-pencil"></i> Ubah
                                </a>

                                <button 
                                    type="button"
                                    class="btn-action btn-outline-danger" 
                                    onclick="konfirmasiHapus(
                                        '<?= htmlspecialchars($d['id_unit_dapur'], ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($d['nama_unit_dapur'], ENT_QUOTES); ?>'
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
                    <td colspan="7" class="text-center text-muted">
                        Belum ada data unit dapur / SPPG.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination-container">
        <div>
            Menampilkan <?= number_format($total_rows, 0, ',', '.'); ?> data unit dapur / SPPG
        </div>
    </div>
</div>

<!-- Grafik Unit Dapur -->
<div class="row g-4 mb-4">
    <div class="col-md-12">
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Jumlah Unit Dapur Berdasarkan Wilayah</h3>
                    <div class="chart-subtitle">
                        Pengelompokan unit dapur / SPPG berdasarkan wilayah operasional
                    </div>
                    <div class="chart-note">
                        Grafik diperbarui secara otomatis berdasarkan data unit dapur yang tersimpan.
                    </div>
                </div>
            </div>

            <div class="unit-chart-wrapper">
                <canvas id="unitChart"></canvas>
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

            <h4 class="custom-modal-title">Hapus Unit Dapur?</h4>

            <p class="custom-modal-text">
                Apakah Anda yakin ingin menghapus unit dapur / SPPG 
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
let unitChart;

function initChart() {
    const ctx = document.getElementById('unitChart').getContext('2d');

    unitChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Jumlah Unit Dapur',
                data: [],
                backgroundColor: '#10B981',
                borderColor: '#059669',
                borderWidth: 1,
                borderRadius: 8,
                maxBarThickness: 95
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 8,
                    right: 12,
                    bottom: 0,
                    left: 8
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Jumlah Unit Dapur: ' + context.raw;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#64748b',
                        font: {
                            size: 12
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    precision: 0,
                    ticks: {
                        stepSize: 1,
                        color: '#64748b'
                    },
                    grid: {
                        color: '#e5e7eb'
                    }
                }
            }
        }
    });
}

function loadUnitData() {
    fetch('/SIMDAP-MBG/ajax/master-unit-chart-data.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('stat-total').innerText =
                Number(data.stats.total_unit || 0).toLocaleString('id-ID');

            document.getElementById('stat-wilayah').innerText =
                Number(data.stats.total_wilayah || 0).toLocaleString('id-ID');

            document.getElementById('stat-terbaru').innerText =
                data.stats.unit_terbaru || '-';

            unitChart.data.labels = data.chart.labels || [];
            unitChart.data.datasets[0].data = data.chart.data || [];
            unitChart.update();
        })
        .catch(err => console.error("Gagal memuat data unit dapur:", err));
}

function konfirmasiHapus(id, nama) {
    document.getElementById('hapus-id').innerText = id;
    document.getElementById('hapus-nama').innerText = '"' + nama + '"';
    document.getElementById('btn-konfirmasi-hapus').href = 'unit-dapur-hapus.php?id=' + encodeURIComponent(id);

    var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
    modal.show();
}

function filterTable() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("unitTable");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var cells = tr[i].getElementsByTagName("td");

        if (cells.length < 6) {
            continue;
        }

        var txtValue =
            (cells[1].textContent || cells[1].innerText) + " " +
            (cells[2].textContent || cells[2].innerText) + " " +
            (cells[3].textContent || cells[3].innerText) + " " +
            (cells[4].textContent || cells[4].innerText) + " " +
            (cells[5].textContent || cells[5].innerText);

        if (txtValue.toLowerCase().indexOf(filter) > -1) {
            tr[i].style.display = "";
        } else {
            tr[i].style.display = "none";
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    initChart();
    loadUnitData();
    setInterval(loadUnitData, 5000);
});
</script>

<?php include '../layout/footer.php'; ?>