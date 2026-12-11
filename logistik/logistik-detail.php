<?php
include '../koneksi.php';
include '../layout/header.php';

if (!isset($_GET['id_form_logistik']) || empty($_GET['id_form_logistik'])) {
    echo "<script>window.location='logistik-lihat.php';</script>";
    exit;
}

$id_form = mysqli_real_escape_string($koneksi, $_GET['id_form_logistik']);

/* Fungsi format tanggal Indonesia */
function tanggalIndonesia($tanggal, $pakaiJam = false)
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

    $hasil = $hari . ' ' . $bulan[$bulanAngka] . ' ' . $tahun;

    if ($pakaiJam) {
        $hasil .= ' ' . date('H:i', $timestamp) . ' WIB';
    }

    return $hasil;
}

/* Query Header */
$header_query = "
    SELECT 
        f.*,
        p.nama_petugas,
        p.jabatan AS jabatan_petugas,
        u.nama_unit_dapur,
        u.wilayah
    FROM form_logistik f
    JOIN petugas p ON f.id_petugas = p.id_petugas
    JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur
    WHERE f.id_form_logistik = '$id_form'
";

$header_res = mysqli_query($koneksi, $header_query);

if (!$header_res) {
    echo "<div class='alert alert-danger'>Query header error: " . mysqli_error($koneksi) . "</div>";
    include '../layout/footer.php';
    exit;
}

$h = mysqli_fetch_assoc($header_res);

if (!$h) {
    echo "<script>window.location='logistik-lihat.php';</script>";
    exit;
}

/* Query Details */
$detail_query = "
    SELECT 
        d.*,
        b.nama_bahan,
        b.jenis_bahan,
        b.satuan
    FROM detail_logistik d
    JOIN bahan b ON d.id_bahan = b.id_bahan
    WHERE d.id_form_logistik = '$id_form'
    ORDER BY d.id_detail_logistik ASC
";

$details = mysqli_query($koneksi, $detail_query);

if (!$details) {
    echo "<div class='alert alert-danger'>Query detail error: " . mysqli_error($koneksi) . "</div>";
    include '../layout/footer.php';
    exit;
}

$jenis_logistik = $h['jenis_logistik'];
$jenis_label = $jenis_logistik == 'Masuk' ? 'Masuk (Penerimaan Bahan)' : 'Keluar (Pengeluaran Bahan)';
$badge_class = $jenis_logistik == 'Masuk' ? 'success' : 'warning';
?>

<style>
    .detail-card {
        border-radius: 14px;
        border: 0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .detail-card .card-header {
        border-radius: 14px 14px 0 0;
    }

    .info-table-detail td {
        padding: 8px 4px;
        vertical-align: top;
        font-size: 0.95rem;
    }

    .info-label {
        color: #64748b;
        width: 42%;
        white-space: nowrap;
    }

    .info-colon {
        width: 4%;
        color: #334155;
    }

    .info-value {
        color: #0f172a;
    }

    .table-detail-logistik th {
        font-size: 0.88rem;
        color: #334155;
        vertical-align: middle;
        background: #f8fafc;
    }

    .table-detail-logistik td {
        font-size: 0.9rem;
        vertical-align: middle;
    }

    .badge-soft {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #0f172a;
        font-weight: 600;
    }

    .empty-row {
        padding: 32px 0;
        color: #64748b;
    }
</style>

<div class="page-title-row">
    <div>
        <div class="breadcrumb">
            <a href="logistik-lihat.php">Logistik Masuk/Keluar</a> &gt; <span>Detail Transaksi</span>
        </div>
        <h2 class="page-title">Detail Transaksi Logistik</h2>
        <div class="page-subtitle">Informasi lengkap transaksi logistik masuk dan keluar bahan dapur MBG.</div>
    </div>

    <div class="d-flex gap-2">
        <a href="logistik-lihat.php" class="btn btn-light border">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <a href="logistik-edit.php?id_form_logistik=<?= $h['id_form_logistik']; ?>" class="btn btn-warning text-white">
            <i class="bi bi-pencil-square"></i> Edit
        </a>

        <a href="logistik-cetak.php?id_form_logistik=<?= $h['id_form_logistik']; ?>" class="btn btn-success" target="_blank">
            <i class="bi bi-printer"></i> Cetak
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Informasi Form Logistik -->
    <div class="col-lg-4">
        <div class="card detail-card h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0 text-secondary">
                    <i class="bi bi-info-circle me-2"></i>Informasi Form Logistik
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
                        <td class="info-label">Tanggal Form</td>
                        <td class="info-colon">:</td>
                        <td class="info-value fw-semibold">
                            <?= tanggalIndonesia($h['tanggal_form']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td class="info-label">Jenis Logistik</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">
                            <span class="badge bg-<?= $badge_class; ?>">
                                <?= htmlspecialchars($jenis_label); ?>
                            </span>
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
                        <td class="info-label">Petugas</td>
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
                    <i class="bi bi-box-seam me-2"></i>Detail Bahan Makanan
                </h5>

                <span class="badge bg-secondary">
                    <?= mysqli_num_rows($details); ?> Item Bahan
                </span>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle table-detail-logistik mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th class="text-start">Nama Bahan</th>
                                <th>Jenis Bahan</th>
                                <th>Satuan</th>
                                <th>Jumlah Masuk</th>
                                <th>Jumlah Keluar</th>
                                <th>Stok Akhir</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;
                            $tot_masuk = 0;
                            $tot_keluar = 0;
                            $tot_akhir = 0;

                            if (mysqli_num_rows($details) > 0):
                                mysqli_data_seek($details, 0);

                                while ($d = mysqli_fetch_assoc($details)):
                                    $jumlah_masuk = (float) $d['jumlah_masuk'];
                                    $jumlah_keluar = (float) $d['jumlah_keluar'];
                                    $stok_akhir = (float) $d['stok_akhir'];

                                    $tot_masuk += $jumlah_masuk;
                                    $tot_keluar += $jumlah_keluar;
                                    $tot_akhir += $stok_akhir;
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
                                            <span class="badge badge-soft">
                                                <?= htmlspecialchars($d['satuan']); ?>
                                            </span>
                                        </td>
                                        <td class="fw-semibold text-success">
                                            <?= number_format($jumlah_masuk, 0, ',', '.'); ?>
                                        </td>
                                        <td class="fw-semibold text-danger">
                                            <?= number_format($jumlah_keluar, 0, ',', '.'); ?>
                                        </td>
                                        <td class="fw-bold text-primary">
                                            <?= number_format($stok_akhir, 0, ',', '.'); ?>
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
                                    <td colspan="8" class="text-center empty-row">
                                        Belum ada detail bahan pada transaksi ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                        <?php if (mysqli_num_rows($details) > 0): ?>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="4" class="text-end">Total Kumulatif</td>
                                    <td class="text-success">
                                        <?= number_format($tot_masuk, 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-danger">
                                        <?= number_format($tot_keluar, 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-primary">
                                        <?= number_format($tot_akhir, 0, ',', '.'); ?>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>