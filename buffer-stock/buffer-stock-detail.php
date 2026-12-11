<?php include '../koneksi.php'; include '../layout/header.php';

$id_buffer = mysqli_real_escape_string($koneksi, $_GET['id_buffer'] ?? '');

// Query Header
$header_query = "
    SELECT f.*, p.nama_petugas, p.jabatan as jabatan_petugas, u.nama_unit_dapur, u.wilayah 
    FROM buffer_stock f 
    JOIN petugas p ON f.id_petugas = p.id_petugas 
    JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur 
    WHERE f.id_buffer = '$id_buffer'
";
$h = mysqli_fetch_assoc(mysqli_query($koneksi, $header_query));

if (!$h) {
    echo "<script>window.location='buffer-stock-lihat.php';</script>";
    exit;
}

// Query Details
$detail_query = "
    SELECT d.*, b.nama_bahan, b.jenis_bahan, b.satuan 
    FROM detail_buffer_stock d 
    JOIN bahan b ON d.id_bahan = b.id_bahan 
    WHERE d.id_buffer = '$id_buffer'
";
$details = mysqli_query($koneksi, $detail_query);
?>

<div class="page-title-row">
    <div>
        <div class="breadcrumb">
            <a href="buffer-stock-lihat.php">Checklist Buffer Stock</a> &gt; <span>Detail Checklist</span>
        </div>
        <h2 class="page-title">Detail Checklist Buffer Stock</h2>
        <div class="page-subtitle">Informasi lengkap checklist pemantauan kondisi stok harian bahan logistik.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="buffer-stock-lihat.php" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a href="buffer-stock-edit.php?id_buffer=<?= $h['id_buffer'] ?>" class="btn btn-warning text-white"><i class="bi bi-pencil-square"></i> Edit</a>
        <a href="buffer-stock-cetak.php?id_buffer=<?= $h['id_buffer'] ?>" class="btn btn-success" target="_blank">
            <i class="bi bi-printer"></i> Cetak
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Header Information Card -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0 text-secondary"><i class="bi bi-info-circle me-2"></i>Informasi Header</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless fs-6" style="line-height: 2.2;">
                    <tr>
                        <td width="40%" class="text-muted">Nomor Form</td>
                        <td width="5%">:</td>
                        <td class="fw-bold text-primary"><?= $h['nomor_form'] ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal Cek</td>
                        <td>:</td>
                        <td class="fw-semibold"><?= date('d M Y', strtotime($h['tanggal_cek'])) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Unit Dapur</td>
                        <td>:</td>
                        <td class="fw-semibold"><?= $h['nama_unit_dapur'] ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Wilayah</td>
                        <td>:</td>
                        <td><?= $h['wilayah'] ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Petugas</td>
                        <td>:</td>
                        <td class="fw-semibold"><?= $h['nama_petugas'] ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jabatan</td>
                        <td>:</td>
                        <td><span class="text-muted small"><?= $h['jabatan_petugas'] ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td>:</td>
                        <td><?= !empty($h['keterangan_umum']) ? htmlspecialchars($h['keterangan_umum']) : '-' ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dibuat Pada</td>
                        <td>:</td>
                        <td class="small text-muted"><?= date('d M Y H:i', strtotime($h['created_at'])) ?> WIB</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Detail Items Table -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px; height:100%;">
            <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-secondary"><i class="bi bi-box-seam me-2"></i>Status Buffer Stock Bahan</h5>
                <span class="badge bg-secondary"><?= mysqli_num_rows($details) ?> Item Bahan</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle" style="font-size: 0.9rem;">
                        <thead class="table-light">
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
                            while($d = mysqli_fetch_assoc($details)): 
                                $status = strtoupper($d['status_stok']);
                                if ($status == 'AMAN') {
                                    $badge = 'badge-green';
                                } else if ($status == 'MENIPIS') {
                                    $badge = 'badge-orange';
                                } else {
                                    $badge = 'badge-red';
                                }
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="text-start fw-semibold"><?= htmlspecialchars($d['nama_bahan']) ?></td>
                                <td><?= htmlspecialchars($d['jenis_bahan']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($d['satuan']) ?></span></td>
                                <td class="fw-semibold"><?= (float)$d['stok_saat_ini'] ?></td>
                                <td><?= (float)$d['kebutuhan_harian'] ?></td>
                                <td class="fw-bold"><?= (int)$d['cukup_untuk_hari'] ?> Hari</td>
                                <td><span class="badge-soft <?= $badge ?>"><?= $status ?></span></td>
                                <td><small class="text-muted"><?= !empty($d['keterangan']) ? htmlspecialchars($d['keterangan']) : '-' ?></small></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
