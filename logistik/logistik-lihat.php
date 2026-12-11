<?php
include '../koneksi.php';
include '../layout/header.php';

function tanggalIndonesia($tanggal)
{
    if (empty($tanggal)) {
        return '-';
    }

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    $timestamp = strtotime($tanggal);

    if (!$timestamp) {
        return '-';
    }

    $hari = date('d', $timestamp);
    $bulanAngka = (int) date('m', $timestamp);
    $tahun = date('Y', $timestamp);

    return $hari . ' ' . $bulan[$bulanAngka] . ' ' . $tahun;
}
?>

<style>
    .nowrap {
        white-space: nowrap;
    }

    .table-card {
        overflow-x: auto;
    }

    .custom-table th {
        white-space: nowrap;
        vertical-align: middle;
    }

    .custom-table td {
        vertical-align: middle;
    }

    .nomor-form-link {
        font-weight: 700;
        color: #0d6efd;
        text-decoration: none;
        white-space: nowrap;
    }

    .nomor-form-link:hover {
        text-decoration: underline;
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
            <a href="#">Transaksi</a> &gt; <span>Logistik Masuk/Keluar</span>
        </div>
        <h2 class="page-title">Logistik Masuk/Keluar</h2>
        <div class="page-subtitle">
            Kelola dan pantau transaksi logistik bahan makanan masuk dan keluar dapur MBG.
        </div>
    </div>

    <a href="logistik-tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Transaksi
    </a>
</div>

<!-- Card Stats -->
<div class="row g-4 mb-4" id="stats-container">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Transaksi</div>
                <h3 id="stat-total">0</h3>
                <div class="stat-subtext">Form logistik tercatat</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-arrow-down-right"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Bahan Masuk</div>
                <h3 id="stat-masuk">0</h3>
                <div class="stat-subtext">Akumulasi bahan masuk</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-yellow">
                <i class="bi bi-arrow-up-right"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Bahan Keluar</div>
                <h3 id="stat-keluar">0</h3>
                <div class="stat-subtext">Akumulasi bahan keluar</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Item Tersirkulasi</div>
                <h3 id="stat-item">0</h3>
                <div class="stat-subtext">Bahan makanan tercatat</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<div class="table-card mb-4">
    <div class="table-toolbar" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
        <div style="display:flex; gap:10px;">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    id="searchInput"
                    onkeyup="filterTable()"
                    placeholder="Cari nomor form, petugas, SPPG, wilayah, atau jenis logistik..."
                >
            </div>
        </div>
    </div>

    <table class="custom-table" id="logistikTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Form</th>
                <th>Tanggal Form</th>
                <th>Jenis Logistik</th>
                <th>Unit Dapur / SPPG</th>
                <th>Wilayah</th>
                <th>Petugas</th>
                <th class="text-center">Total Item</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $q = mysqli_query($koneksi, "
                SELECT 
                    f.*,
                    p.nama_petugas,
                    u.nama_unit_dapur,
                    u.wilayah,
                    (
                        SELECT COUNT(*) 
                        FROM detail_logistik d 
                        WHERE d.id_form_logistik = f.id_form_logistik
                    ) AS total_item
                FROM form_logistik f
                JOIN petugas p ON f.id_petugas = p.id_petugas
                JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur
                ORDER BY f.tanggal_form DESC, f.id_form_logistik DESC
            ");

            if (!$q) {
                echo "
                    <tr>
                        <td colspan='9' class='text-center text-danger'>
                            Query error: " . mysqli_error($koneksi) . "
                        </td>
                    </tr>
                ";
                $total_rows = 0;
            } else {
                $total_rows = mysqli_num_rows($q);
                $no = 1;

                while ($d = mysqli_fetch_assoc($q)):
                    $jenis_logistik = $d['jenis_logistik'];
                    $badge_class = $jenis_logistik == 'Masuk' ? 'success' : 'warning';
                    $jenis_label = $jenis_logistik == 'Masuk' ? 'Masuk' : 'Keluar';
            ?>
                    <tr>
                        <td><?= $no++; ?></td>

                        <td class="nowrap">
                            <a
                                href="logistik-detail.php?id_form_logistik=<?= $d['id_form_logistik']; ?>"
                                class="nomor-form-link"
                            >
                                <?= htmlspecialchars($d['nomor_form']); ?>
                            </a>
                        </td>

                        <td class="nowrap">
                            <?= tanggalIndonesia($d['tanggal_form']); ?>
                        </td>

                        <td>
                            <span class="badge bg-<?= $badge_class; ?>">
                                <?= htmlspecialchars($jenis_label); ?>
                            </span>
                        </td>

                        <td>
                            <?= htmlspecialchars($d['nama_unit_dapur']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($d['wilayah']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($d['nama_petugas']); ?>
                        </td>

                        <td class="text-center fw-bold">
                            <?= number_format((int) $d['total_item'], 0, ',', '.'); ?>
                        </td>

                        <td>
                            <div class="aksi-wrapper">
                                <a
                                    href="logistik-detail.php?id_form_logistik=<?= $d['id_form_logistik']; ?>"
                                    class="btn-action badge-blue"
                                >
                                    <i class="bi bi-eye"></i> Detail
                                </a>

                                <a
                                    href="logistik-edit.php?id_form_logistik=<?= $d['id_form_logistik']; ?>"
                                    class="btn-action btn-outline-warning"
                                >
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <a
                                    href="logistik-cetak.php?id_form_logistik=<?= $d['id_form_logistik']; ?>"
                                    target="_blank"
                                    class="btn-action btn-success text-white"
                                >
                                    <i class="bi bi-printer"></i> Cetak
                                </a>

                                <button
                                    type="button"
                                    class="btn-action btn-outline-danger"
                                    onclick="konfirmasiHapus('<?= $d['id_form_logistik']; ?>', '<?= htmlspecialchars($d['nomor_form'], ENT_QUOTES); ?>')"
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
                    <td colspan="9" class="text-center text-muted">
                        Belum ada transaksi logistik.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination-container">
        <div>
            Menampilkan <?= number_format($total_rows, 0, ',', '.'); ?> dari <?= number_format($total_rows, 0, ',', '.'); ?> transaksi logistik
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="chart-card" style="height: 100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Tren Logistik Masuk/Keluar</h3>
                    <div class="chart-subtitle">Grafik sirkulasi bahan logistik per bulan</div>
                    <div class="chart-note">Data grafik menyesuaikan transaksi logistik yang sudah tercatat.</div>
                </div>
            </div>

            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="logistikLineChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="chart-card" style="height: 100%;">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Bahan Paling Banyak Masuk & Keluar</h3>
                    <div class="chart-subtitle">5 bahan makanan dengan sirkulasi tertinggi</div>
                    <div class="chart-note">Menampilkan bahan berdasarkan akumulasi jumlah masuk dan keluar.</div>
                </div>
            </div>

            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="logistikBarChart"></canvas>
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

            <h4 class="custom-modal-title">Hapus Form Logistik</h4>

            <p class="custom-modal-text">
                Apakah Anda yakin ingin menghapus form <b id="hapus-nama"></b>?<br>
                Seluruh data detail item akan ikut terhapus dan tidak dapat dikembalikan.
            </p>

            <div class="custom-modal-actions">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="btn-konfirmasi-hapus" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<script>
let lineChart, barChart;

function initCharts() {
    const ctxLine = document.getElementById('logistikLineChart').getContext('2d');

    lineChart = new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'Bahan Masuk',
                    data: [],
                    borderColor: '#10B981',
                    backgroundColor: 'transparent',
                    tension: 0.4
                },
                {
                    label: 'Bahan Keluar',
                    data: [],
                    borderColor: '#EF4444',
                    backgroundColor: 'transparent',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            }
        }
    });

    const ctxBar = document.getElementById('logistikBarChart').getContext('2d');

    barChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'Masuk Terbanyak',
                    data: [],
                    backgroundColor: '#10B981',
                    borderRadius: 4
                },
                {
                    label: 'Keluar Terbanyak',
                    data: [],
                    backgroundColor: '#EF4444',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            }
        }
    });
}

function loadLogistikData() {
    fetch('/SIMDAP-MBG/ajax/logistik-chart-data.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('stat-total').innerText =
                Number(data.stats.total_logistik || 0).toLocaleString('id-ID');

            document.getElementById('stat-masuk').innerText =
                Number(data.stats.total_masuk || 0).toLocaleString('id-ID');

            document.getElementById('stat-keluar').innerText =
                Number(data.stats.total_keluar || 0).toLocaleString('id-ID');

            document.getElementById('stat-item').innerText =
                Number(data.stats.total_item || 0).toLocaleString('id-ID');

            lineChart.data.labels = data.line.labels || [];
            lineChart.data.datasets[0].data = data.line.masuk || [];
            lineChart.data.datasets[1].data = data.line.keluar || [];
            lineChart.update();

            let allLabels = Array.from(new Set([
                ...(data.top_masuk.labels || []),
                ...(data.top_keluar.labels || [])
            ]));

            barChart.data.labels = allLabels;

            let masukVals = allLabels.map(label => {
                let index = (data.top_masuk.labels || []).indexOf(label);
                return index !== -1 ? data.top_masuk.data[index] : 0;
            });

            let keluarVals = allLabels.map(label => {
                let index = (data.top_keluar.labels || []).indexOf(label);
                return index !== -1 ? data.top_keluar.data[index] : 0;
            });

            barChart.data.datasets[0].data = masukVals;
            barChart.data.datasets[1].data = keluarVals;
            barChart.update();
        })
        .catch(err => console.error("Gagal memuat data logistik:", err));
}

function konfirmasiHapus(id, nama) {
    document.getElementById('hapus-nama').innerText = '"' + nama + '"';
    document.getElementById('btn-konfirmasi-hapus').href = 'logistik-hapus.php?id=' + id;

    var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
    modal.show();
}

function filterTable() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("logistikTable");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var cells = tr[i].getElementsByTagName("td");

        if (cells.length < 9) {
            continue;
        }

        var txtValue =
            (cells[1].textContent || cells[1].innerText) + " " +
            (cells[2].textContent || cells[2].innerText) + " " +
            (cells[3].textContent || cells[3].innerText) + " " +
            (cells[4].textContent || cells[4].innerText) + " " +
            (cells[5].textContent || cells[5].innerText) + " " +
            (cells[6].textContent || cells[6].innerText);

        if (txtValue.toLowerCase().indexOf(filter) > -1) {
            tr[i].style.display = "";
        } else {
            tr[i].style.display = "none";
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    initCharts();
    loadLogistikData();
    setInterval(loadLogistikData, 5000);
});
</script>

<?php include '../layout/footer.php'; ?>