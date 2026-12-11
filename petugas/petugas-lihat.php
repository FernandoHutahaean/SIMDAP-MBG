<?php 
include '../koneksi.php'; 
include '../layout/header.php'; 
?>

<style>
    .petugas-chart-wrapper {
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

    .aksi-wrapper {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn-action {
        white-space: nowrap;
    }

    .id-petugas {
        font-weight: 700;
        color: #0d6efd;
        white-space: nowrap;
    }

    .chart-note {
        font-size: 0.82rem;
        color: #64748b;
        margin-top: 4px;
    }

    .jabatan-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.85rem;
        font-weight: 600;
    }
</style>

<div class="page-title-row">
    <div>
        <div class="breadcrumb">
            <a href="#">Master Data</a> &gt; <span>Master Petugas</span>
        </div>
        <h2 class="page-title">Data Petugas</h2>
        <div class="page-subtitle">
            Kelola data petugas yang bertugas dalam operasional dapur MBG.
        </div>
    </div>

    <a href="petugas-tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Petugas
    </a>
</div>

<?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Data petugas berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Data petugas berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['status'] === 'error_fk'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>Data petugas tidak dapat dihapus karena masih digunakan pada transaksi logistik atau buffer stock.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Card Stats -->
<div class="row g-4 mb-4" id="stats-container">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Petugas</div>
                <h3 id="stat-total">0</h3>
                <div class="stat-subtext">Semua petugas terdaftar</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-briefcase"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Jenis Jabatan</div>
                <h3 id="stat-jabatan">0</h3>
                <div class="stat-subtext">Kategori tugas dapur</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="bi bi-person-plus"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Petugas Terbaru</div>
                <h3 id="stat-terbaru" style="font-size: 1.1rem; padding-top: 5px;">-</h3>
                <div class="stat-subtext">Data terakhir ditambahkan</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Petugas -->
<div class="table-card mb-4">
    <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
        <div style="display:flex; gap:10px;">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input 
                    type="text" 
                    id="searchInput" 
                    onkeyup="filterTable()" 
                    placeholder="Cari ID petugas, nama petugas, atau jabatan..."
                >
            </div>
        </div>
    </div>

    <table class="custom-table" id="petugasTable">
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="15%">ID Petugas</th>
                <th>Nama Petugas</th>
                <th>Jabatan</th>
                <th width="18%">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM petugas ORDER BY id_petugas ASC");

            if (!$q) {
                echo "
                    <tr>
                        <td colspan='5' class='text-center text-danger'>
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
                            <span class="id-petugas">
                                <?= htmlspecialchars($d['id_petugas']); ?>
                            </span>
                        </td>

                        <td class="fw-semibold">
                            <?= htmlspecialchars($d['nama_petugas']); ?>
                        </td>

                        <td>
                            <span class="jabatan-badge">
                                <?= htmlspecialchars($d['jabatan']); ?>
                            </span>
                        </td>

                        <td>
                            <div class="aksi-wrapper">
                                <a 
                                    href="petugas-ubah.php?id=<?= urlencode($d['id_petugas']); ?>" 
                                    class="btn-action btn-outline-warning"
                                >
                                    <i class="bi bi-pencil"></i> Ubah
                                </a>

                                <button 
                                    type="button"
                                    class="btn-action btn-outline-danger" 
                                    onclick="konfirmasiHapus(
                                        '<?= htmlspecialchars($d['id_petugas'], ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($d['nama_petugas'], ENT_QUOTES); ?>'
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
                    <td colspan="5" class="text-center text-muted">
                        Belum ada data petugas.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination-container">
        <div>
            Menampilkan <?= number_format($total_rows, 0, ',', '.'); ?> data petugas
        </div>
    </div>
</div>

<!-- Grafik Petugas -->
<div class="row g-4 mb-4">
    <div class="col-md-12">
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Jumlah Petugas Berdasarkan Jabatan</h3>
                    <div class="chart-subtitle">
                        Pengelompokan jumlah petugas berdasarkan kategori jabatan
                    </div>
                    <div class="chart-note">
                        Grafik diperbarui secara otomatis berdasarkan data petugas yang tersimpan.
                    </div>
                </div>
            </div>

            <div class="petugas-chart-wrapper">
                <canvas id="petugasChart"></canvas>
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

            <h4 class="custom-modal-title">Hapus Petugas?</h4>

            <p class="custom-modal-text">
                Apakah Anda yakin ingin menghapus petugas 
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
let petugasChart;

function initChart() {
    const ctx = document.getElementById('petugasChart').getContext('2d');

    petugasChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Jumlah Petugas',
                data: [],
                backgroundColor: '#3B82F6',
                borderColor: '#2563EB',
                borderWidth: 1,
                borderRadius: 8,
                maxBarThickness: 80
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
                            return 'Jumlah Petugas: ' + context.raw;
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

function loadPetugasData() {
    fetch('/SIMDAP-MBG/ajax/master-petugas-chart-data.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('stat-total').innerText =
                Number(data.stats.total_petugas || 0).toLocaleString('id-ID');

            document.getElementById('stat-jabatan').innerText =
                Number(data.stats.total_jabatan || 0).toLocaleString('id-ID');

            document.getElementById('stat-terbaru').innerText =
                data.stats.petugas_terbaru || '-';

            petugasChart.data.labels = data.chart.labels || [];
            petugasChart.data.datasets[0].data = data.chart.data || [];
            petugasChart.update();
        })
        .catch(err => console.error("Gagal memuat data petugas:", err));
}

function konfirmasiHapus(id, nama) {
    document.getElementById('hapus-id').innerText = id;
    document.getElementById('hapus-nama').innerText = '"' + nama + '"';
    document.getElementById('btn-konfirmasi-hapus').href = 'petugas-hapus.php?id=' + encodeURIComponent(id);

    var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
    modal.show();
}

function filterTable() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("petugasTable");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var cells = tr[i].getElementsByTagName("td");

        if (cells.length < 4) {
            continue;
        }

        var txtValue =
            (cells[1].textContent || cells[1].innerText) + " " +
            (cells[2].textContent || cells[2].innerText) + " " +
            (cells[3].textContent || cells[3].innerText);

        if (txtValue.toLowerCase().indexOf(filter) > -1) {
            tr[i].style.display = "";
        } else {
            tr[i].style.display = "none";
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    initChart();
    loadPetugasData();
    setInterval(loadPetugasData, 5000);
});
</script>

<?php include '../layout/footer.php'; ?>