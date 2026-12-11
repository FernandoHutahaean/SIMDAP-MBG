<?php
include '../koneksi.php';
include 'functions-laporan.php';
include '../layout/header.php';

// Default values or filter values
$tanggal_awal = isset($_GET['tanggal_awal']) ? mysqli_real_escape_string($koneksi, $_GET['tanggal_awal']) : '';
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? mysqli_real_escape_string($koneksi, $_GET['tanggal_akhir']) : '';
$id_unit_dapur = isset($_GET['id_unit_dapur']) ? mysqli_real_escape_string($koneksi, $_GET['id_unit_dapur']) : '';
$id_petugas = isset($_GET['id_petugas']) ? mysqli_real_escape_string($koneksi, $_GET['id_petugas']) : '';
$status_stok = isset($_GET['status_stok']) ? mysqli_real_escape_string($koneksi, $_GET['status_stok']) : '';
$nomor_form = isset($_GET['nomor_form']) ? mysqli_real_escape_string($koneksi, $_GET['nomor_form']) : '';

$error = '';
if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
    if (strtotime($tanggal_awal) > strtotime($tanggal_akhir)) {
        $error = 'Tanggal Awal tidak boleh lebih besar dari Tanggal Akhir!';
    }
}

// Build query conditions
$conditions = [];
if (!empty($tanggal_awal) && empty($error)) {
    $conditions[] = "f.tanggal_cek >= '$tanggal_awal'";
}
if (!empty($tanggal_akhir) && empty($error)) {
    $conditions[] = "f.tanggal_cek <= '$tanggal_akhir'";
}
if (!empty($id_unit_dapur)) {
    $conditions[] = "f.id_unit_dapur = '$id_unit_dapur'";
}
if (!empty($id_petugas)) {
    $conditions[] = "f.id_petugas = '$id_petugas'";
}
if (!empty($nomor_form)) {
    $conditions[] = "f.nomor_form LIKE '%$nomor_form%'";
}

$where_clause = '';
if (count($conditions) > 0) {
    $where_clause = 'WHERE ' . implode(' AND ', $conditions);
}

// Build having clause for status_stok
$having_clauses = [];
if (!empty($status_stok) && $status_stok !== 'Semua') {
    if ($status_stok == 'AMAN') {
        $having_clauses[] = "jumlah_aman > 0";
    } elseif ($status_stok == 'MENIPIS') {
        $having_clauses[] = "jumlah_menipis > 0";
    } elseif ($status_stok == 'KURANG') {
        $having_clauses[] = "jumlah_kurang > 0";
    }
}

$having_str = '';
if (count($having_clauses) > 0) {
    $having_str = 'HAVING ' . implode(' AND ', $having_clauses);
}

// Main query
$query_str = "
    SELECT 
        f.id_buffer,
        f.nomor_form,
        f.tanggal_cek,
        f.keterangan_umum,
        u.nama_unit_dapur,
        u.wilayah,
        p.nama_petugas,
        p.jabatan AS jabatan_petugas,
        COUNT(d.id_bahan) AS total_item,
        SUM(CASE WHEN UPPER(d.status_stok) = 'AMAN' THEN 1 ELSE 0 END) AS jumlah_aman,
        SUM(CASE WHEN UPPER(d.status_stok) = 'MENIPIS' THEN 1 ELSE 0 END) AS jumlah_menipis,
        SUM(CASE WHEN UPPER(d.status_stok) = 'KURANG' THEN 1 ELSE 0 END) AS jumlah_kurang
    FROM buffer_stock f
    JOIN petugas p ON f.id_petugas = p.id_petugas
    JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur
    LEFT JOIN detail_buffer_stock d ON f.id_buffer = d.id_buffer
    $where_clause
    GROUP BY f.id_buffer
    $having_str
    ORDER BY f.tanggal_cek DESC, f.id_buffer DESC
";

$data_laporan = [];
$total_checklist = 0;
$total_item_bahan = 0;
$total_aman = 0;
$total_menipis = 0;
$total_kurang = 0;

if (empty($error)) {
    $q_res = mysqli_query($koneksi, $query_str);
    if ($q_res) {
        while ($row = mysqli_fetch_assoc($q_res)) {
            $data_laporan[] = $row;
            $total_checklist++;
            $total_item_bahan += (int)$row['total_item'];
            $total_aman += (int)$row['jumlah_aman'];
            $total_menipis += (int)$row['jumlah_menipis'];
            $total_kurang += (int)$row['jumlah_kurang'];
        }
    }
}
?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
    .filter-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 10px rgba(0,0,0,0.01);
    }
    .custom-table th {
        white-space: nowrap;
    }
    .badge-soft {
        padding: 5px 10px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.8rem;
    }
    .badge-aman {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .badge-menipis {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .badge-kurang {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }
    .btn-action-laporan {
        padding: 4px 8px;
        font-size: 0.78rem;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-weight: 600;
    }
    .table-container {
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 10px rgba(0,0,0,0.01);
        padding: 20px;
    }
    .btn-excel {
        background-color: #15803d;
        color: #ffffff;
    }
    .btn-excel:hover {
        background-color: #166534;
        color: #ffffff;
    }
</style>

<div class="page-title-row">
    <div>
        <div class="breadcrumb">
            <a href="#">Laporan</a> &gt; <span>Laporan Buffer Stock</span>
        </div>
        <h2 class="page-title">Laporan Buffer Stock</h2>
        <div class="page-subtitle">Rekapitulasi hasil pemeriksaan buffer stock bahan pada dapur MBG.</div>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div><?= $error ?></div>
    </div>
<?php endif; ?>

<!-- Filter Card -->
<div class="filter-card p-4 mb-4">
    <h5 class="fw-bold mb-3 text-secondary" style="font-size: 1rem;"><i class="bi bi-filter me-2"></i>Filter Laporan</h5>
    <form method="GET" action="">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-bold">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" class="form-control" value="<?= htmlspecialchars($tanggal_awal) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control" value="<?= htmlspecialchars($tanggal_akhir) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Unit Dapur / SPPG</label>
                <select name="id_unit_dapur" class="form-select">
                    <option value="">Semua Unit Dapur</option>
                    <?php
                    $qu = mysqli_query($koneksi, "SELECT id_unit_dapur, nama_unit_dapur FROM unit_dapur ORDER BY nama_unit_dapur ASC");
                    while ($u = mysqli_fetch_assoc($qu)) {
                        $selected = ($id_unit_dapur == $u['id_unit_dapur']) ? 'selected' : '';
                        echo "<option value='{$u['id_unit_dapur']}' $selected>{$u['nama_unit_dapur']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Petugas</label>
                <select name="id_petugas" class="form-select">
                    <option value="">Semua Petugas</option>
                    <?php
                    $qp = mysqli_query($koneksi, "SELECT id_petugas, nama_petugas FROM petugas ORDER BY nama_petugas ASC");
                    while ($p = mysqli_fetch_assoc($qp)) {
                        $selected = ($id_petugas == $p['id_petugas']) ? 'selected' : '';
                        echo "<option value='{$p['id_petugas']}' $selected>{$p['nama_petugas']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Status Stok</label>
                <select name="status_stok" class="form-select">
                    <option value="Semua" <?= ($status_stok == 'Semua' || $status_stok == '') ? 'selected' : '' ?>>Semua</option>
                    <option value="AMAN" <?= ($status_stok == 'AMAN') ? 'selected' : '' ?>>AMAN</option>
                    <option value="MENIPIS" <?= ($status_stok == 'MENIPIS') ? 'selected' : '' ?>>MENIPIS</option>
                    <option value="KURANG" <?= ($status_stok == 'KURANG') ? 'selected' : '' ?>>KURANG</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Nomor Form</label>
                <input type="text" name="nomor_form" class="form-control" placeholder="Contoh: BFS-2026-00001" value="<?= htmlspecialchars($nomor_form) ?>">
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary px-4 w-100"><i class="bi bi-search me-1"></i> Filter</button>
                <a href="laporan-buffer-stock.php" class="btn btn-light border px-4 w-100"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- Summary Cards (No graphics, as requested) -->
<div class="row g-4 mb-4">
    <div class="col-md-2" style="width: 20%;">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Checklist</div>
                <h3><?= number_format($total_checklist, 0, ',', '.') ?></h3>
                <div class="stat-subtext">Checklist terfilter</div>
            </div>
        </div>
    </div>
    <div class="col-md-2" style="width: 20%;">
        <div class="stat-card">
            <div class="stat-icon icon-purple"><i class="bi bi-box-seam"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Item Bahan</div>
                <h3><?= number_format($total_item_bahan, 0, ',', '.') ?></h3>
                <div class="stat-subtext">Item dalam checklist</div>
            </div>
        </div>
    </div>
    <div class="col-md-2" style="width: 20%;">
        <div class="stat-card border-success border-1 shadow-sm">
            <div class="stat-icon icon-green"><i class="bi bi-shield-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Jumlah Bahan Aman</div>
                <h3 class="text-success"><?= number_format($total_aman, 0, ',', '.') ?></h3>
                <div class="stat-subtext">Stok cukup &gt; 3 hari</div>
            </div>
        </div>
    </div>
    <div class="col-md-2" style="width: 20%;">
        <div class="stat-card border-warning border-1 shadow-sm">
            <div class="stat-icon icon-yellow"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Bahan Menipis</div>
                <h3 class="text-warning"><?= number_format($total_menipis, 0, ',', '.') ?></h3>
                <div class="stat-subtext">Stok cukup 1-3 hari</div>
            </div>
        </div>
    </div>
    <div class="col-md-2" style="width: 20%;">
        <div class="stat-card border-danger border-1 shadow-sm">
            <div class="stat-icon icon-blue" style="background:#fee2e2; color:#ef4444;"><i class="bi bi-x-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Bahan Kurang</div>
                <h3 class="text-danger"><?= number_format($total_kurang, 0, ',', '.') ?></h3>
                <div class="stat-subtext">Stok kurang &lt; 1 hari</div>
            </div>
        </div>
    </div>
</div>

<!-- Table Area -->
<div class="table-container">
    <table id="laporanTable" class="table table-striped table-bordered custom-table dt-responsive nowrap" style="width:100%">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th>Nomor Form</th>
                <th>Tanggal Cek</th>
                <th>Unit Dapur</th>
                <th>Wilayah</th>
                <th>Petugas</th>
                <th>Jabatan Petugas</th>
                <th class="text-center">Total Item</th>
                <th class="text-center">Jumlah Aman</th>
                <th class="text-center">Jumlah Menipis</th>
                <th class="text-center">Jumlah Kurang</th>
                <th>Keterangan Umum</th>
                <th width="15%" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($data_laporan) == 0): ?>
                <tr>
                    <td colspan="13" class="text-center text-muted py-4">
                        <?= !empty($error) ? 'Data tidak dapat ditampilkan karena kesalahan filter.' : (count($_GET) > 0 ? 'Data tidak ditemukan' : 'Belum ada data laporan') ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php
                $no = 1;
                foreach ($data_laporan as $row):
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($row['nomor_form']) ?></strong></td>
                        <td><?= tanggalIndonesia($row['tanggal_cek']) ?></td>
                        <td><?= htmlspecialchars($row['nama_unit_dapur']) ?></td>
                        <td><?= htmlspecialchars($row['wilayah']) ?></td>
                        <td><?= htmlspecialchars($row['nama_petugas']) ?></td>
                        <td><small class="text-muted"><?= htmlspecialchars($row['jabatan_petugas']) ?></small></td>
                        <td class="text-center fw-bold"><?= number_format($row['total_item'], 0, ',', '.') ?></td>
                        <td class="text-center text-success fw-bold"><?= number_format($row['jumlah_aman'], 0, ',', '.') ?></td>
                        <td class="text-center text-warning fw-bold"><?= number_format($row['jumlah_menipis'], 0, ',', '.') ?></td>
                        <td class="text-center text-danger fw-bold"><?= number_format($row['jumlah_kurang'], 0, ',', '.') ?></td>
                        <td><small><?= !empty($row['keterangan_umum']) ? htmlspecialchars($row['keterangan_umum']) : '-' ?></small></td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="laporan-buffer-stock-detail.php?id_buffer=<?= $row['id_buffer'] ?>" class="btn btn-primary btn-action-laporan" title="Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="laporan-buffer-stock-cetak.php?id_buffer=<?= $row['id_buffer'] ?>" target="_blank" class="btn btn-success btn-action-laporan" title="Cetak">
                                    <i class="bi bi-printer"></i> Cetak
                                </a>
                                <a href="laporan-buffer-stock-cetak.php?id_buffer=<?= $row['id_buffer'] ?>&pdf=1" target="_blank" class="btn btn-danger btn-action-laporan" title="PDF">
                                    <i class="bi bi-file-pdf"></i> PDF
                                </a>
                                <a href="laporan-buffer-stock-export-excel.php?id_buffer=<?= $row['id_buffer'] ?>" class="btn btn-excel btn-action-laporan" title="Excel">
                                    <i class="bi bi-file-earmark-excel"></i> Excel
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- DataTables Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    <?php if (count($data_laporan) > 0): ?>
    $('#laporanTable').DataTable({
        responsive: true,
        ordering: true,
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.5/i18n/id.json'
        }
    });
    <?php endif; ?>
});
</script>

<?php include '../layout/footer.php'; ?>
