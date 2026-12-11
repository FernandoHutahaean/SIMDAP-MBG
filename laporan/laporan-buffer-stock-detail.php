<?php
include '../koneksi.php';
include 'functions-laporan.php';
include '../layout/header.php';

if (!isset($_GET['id_buffer']) || empty($_GET['id_buffer'])) {
    echo "<script>window.location='laporan-buffer-stock.php';</script>";
    exit;
}

$id_buffer = mysqli_real_escape_string($koneksi, $_GET['id_buffer']);

// Query Header
$header_query = "
    SELECT 
        f.*,
        p.nama_petugas,
        p.jabatan AS jabatan_petugas,
        u.nama_unit_dapur,
        u.wilayah
    FROM buffer_stock f
    JOIN petugas p ON f.id_petugas = p.id_petugas
    JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur
    WHERE f.id_buffer = '$id_buffer'
";
$header_res = mysqli_query($koneksi, $header_query);

if (!$header_res) {
    echo "<div class='alert alert-danger'>Query header error: " . mysqli_error($koneksi) . "</div>";
    include '../layout/footer.php';
    exit;
}

$h = mysqli_fetch_assoc($header_res);

if (!$h) {
    echo "<div class='alert alert-danger'>Data checklist tidak ditemukan.</div>";
    include '../layout/footer.php';
    exit;
}

// Query Details
$detail_query = "
    SELECT 
        d.*,
        b.nama_bahan,
        b.jenis_bahan,
        b.satuan
    FROM detail_buffer_stock d
    JOIN bahan b ON d.id_bahan = b.id_bahan
    WHERE d.id_buffer = '$id_buffer'
    ORDER BY b.nama_bahan ASC
";
$details = mysqli_query($koneksi, $detail_query);

if (!$details) {
    echo "<div class='alert alert-danger'>Query detail error: " . mysqli_error($koneksi) . "</div>";
    include '../layout/footer.php';
    exit;
}
?>

<style>
    .detail-card {
        border-radius: 14px;
        border: 0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }
    .detail-card .card-header {
        border-radius: 14px 14px 0 0;
    }
    .info-table-detail td {
        padding: 10px 6px;
        vertical-align: top;
        font-size: 0.95rem;
    }
    .info-label {
        color: #64748b;
        width: 42%;
        white-space: nowrap;
        font-weight: 600;
    }
    .info-colon {
        width: 4%;
        color: #334155;
    }
    .info-value {
        color: #0f172a;
    }
    .table-detail-buffer th {
        font-size: 0.88rem;
        color: #334155;
        vertical-align: middle;
        background: #f8fafc;
        padding: 12px;
    }
    .table-detail-buffer td {
        font-size: 0.9rem;
        vertical-align: middle;
        padding: 12px;
    }
    .badge-soft {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        display: inline-block;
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
    .empty-row {
        padding: 32px 0;
        color: #64748b;
    }
    .btn-excel-detail {
        background-color: #15803d;
        color: #fff;
    }
    .btn-excel-detail:hover {
        background-color: #166534;
        color: #fff;
    }
</style>

<div class="page-title-row">
    <div>
        <div class="breadcrumb">
            <a href="laporan-buffer-stock.php">Laporan Buffer Stock</a> &gt; <span>Detail Laporan</span>
        </div>
        <h2 class="page-title">Detail Laporan Buffer Stock</h2>
        <div class="page-subtitle">Informasi lengkap rincian pemeriksaan buffer stock dapur MBG.</div>
    </div>
    
    <div class="d-flex gap-2">
        <a href="laporan-buffer-stock.php" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a href="laporan-buffer-stock-cetak.php?id_buffer=<?= $h['id_buffer']; ?>" class="btn btn-success" target="_blank">
            <i class="bi bi-printer"></i> Cetak
        </a>
        <a href="laporan-buffer-stock-cetak.php?id_buffer=<?= $h['id_buffer']; ?>&pdf=1" class="btn btn-danger" target="_blank">
            <i class="bi bi-file-pdf"></i> Download PDF
        </a>
        <a href="laporan-buffer-stock-export-excel.php?id_buffer=<?= $h['id_buffer']; ?>" class="btn btn-excel-detail text-white">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Informasi Form Buffer Stock -->
    <div class="col-lg-4">
        <div class="card detail-card h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0 text-secondary">
                    <i class="bi bi-info-circle me-2"></i>Informasi Form Checklist
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless info-table-detail mb-0">
                    <tr>
                        <td class="info-label">Nomor Form</td>
                        <td class="info-colon">:</td>
                        <td class="info-value fw-bold text-primary">
                            <?= htmlspecialchars($h['nomor_form']); ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Tanggal Cek</td>
                        <td class="info-colon">:</td>
                        <td class="info-value fw-semibold">
                            <?= tanggalIndonesia($h['tanggal_cek']); ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Unit Dapur / SPPG</td>
                        <td class="info-colon">:</td>
                        <td class="info-value fw-semibold">
                            <?= htmlspecialchars($h['nama_unit_dapur']); ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Wilayah</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">
                            <?= htmlspecialchars($h['wilayah']); ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Petugas Pemeriksa</td>
                        <td class="info-colon">:</td>
                        <td class="info-value fw-semibold">
                            <?= htmlspecialchars($h['nama_petugas']); ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Jabatan Petugas</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">
                            <?= htmlspecialchars($h['jabatan_petugas']); ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Keterangan Umum</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">
                            <?= !empty($h['keterangan_umum']) ? htmlspecialchars($h['keterangan_umum']) : '-'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Dibuat Pada</td>
                        <td class="info-colon">:</td>
                        <td class="info-value text-muted small">
                            <?= tanggalIndonesia($h['created_at'], true); ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Detail Bahan Makanan -->
    <div class="col-lg-8">
        <div class="card detail-card h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-secondary">
                    <i class="bi bi-box-seam me-2"></i>Status Buffer Stock Bahan
                </h5>
                <span class="badge bg-secondary">
                    <?= mysqli_num_rows($details); ?> Item Bahan
                </span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle table-detail-buffer mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th class="text-start">Nama Bahan</th>
                                <th>Jenis Bahan</th>
                                <th>Satuan</th>
                                <th>Stok Saat Ini</th>
                                <th>Kebutuhan Harian</th>
                                <th>Cukup untuk Hari</th>
                                <th>Status Stok</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($details) > 0):
                                while ($d = mysqli_fetch_assoc($details)):
                                    $status = strtoupper($d['status_stok']);
                                    if ($status == 'AMAN') {
                                        $badge = 'badge-aman';
                                    } elseif ($status == 'MENIPIS') {
                                        $badge = 'badge-menipis';
                                    } else {
                                        $badge = 'badge-kurang';
                                    }
                            ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td class="text-start fw-semibold">
                                            <?= htmlspecialchars($d['nama_bahan']); ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($d['jenis_bahan']); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <?= htmlspecialchars($d['satuan']); ?>
                                            </span>
                                        </td>
                                        <td class="fw-semibold">
                                            <?= number_format((float)$d['stok_saat_ini'], 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <?= number_format((float)$d['kebutuhan_harian'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="fw-bold">
                                            <?= (int)$d['cukup_untuk_hari']; ?> Hari
                                        </td>
                                        <td>
                                            <span class="badge-soft <?= $badge; ?>">
                                                <?= $status; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= !empty($d['keterangan']) ? htmlspecialchars($d['keterangan']) : '-'; ?>
                                            </small>
                                        </td>
                                    </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="9" class="text-center empty-row">
                                        Belum ada detail bahan pada checklist ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
