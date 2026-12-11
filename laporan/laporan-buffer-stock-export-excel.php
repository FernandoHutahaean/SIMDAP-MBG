<?php
include '../auth/cek_login.php';
include '../koneksi.php';
include 'functions-laporan.php';

if (!isset($_GET['id_buffer']) || empty($_GET['id_buffer'])) {
    echo "ID form buffer stock tidak ditemukan.";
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
    echo "Query header error: " . mysqli_error($koneksi);
    exit;
}

$h = mysqli_fetch_assoc($header_res);

if (!$h) {
    echo "Data form buffer stock tidak ditemukan.";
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
    echo "Query detail error: " . mysqli_error($koneksi);
    exit;
}

$nomor_form = htmlspecialchars($h['nomor_form']);

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=LAPORAN-BUFFER-STOCK-{$nomor_form}.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th colspan="14" style="text-align: center; font-size: 14pt;">LAPORAN BUFFER STOCK - <?= $nomor_form; ?></th>
        </tr>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th colspan="14" style="text-align: center; font-size: 11pt;">DAPUR MBG</th>
        </tr>
        <tr>
            <th colspan="3">Nomor Form: <?= $nomor_form; ?></th>
            <th colspan="3">Tanggal Cek: <?= date('d-m-Y', strtotime($h['tanggal_cek'])); ?></th>
            <th colspan="4">Unit Dapur/SPPG: <?= htmlspecialchars($h['nama_unit_dapur']); ?> (<?= htmlspecialchars($h['wilayah']); ?>)</th>
            <th colspan="4">Petugas Pemeriksa: <?= htmlspecialchars($h['nama_petugas']); ?> (<?= htmlspecialchars($h['jabatan_petugas']); ?>)</th>
        </tr>
        <tr>
            <th colspan="14">Keterangan Umum: <?= !empty($h['keterangan_umum']) ? htmlspecialchars($h['keterangan_umum']) : '-'; ?></th>
        </tr>
        <tr style="background-color: #0d6efd; color: white; font-weight: bold;">
            <th>No</th>
            <th>Nomor Form</th>
            <th>Tanggal Cek</th>
            <th>Unit Dapur</th>
            <th>Wilayah</th>
            <th>Petugas</th>
            <th>Nama Bahan</th>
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
        while ($d = mysqli_fetch_assoc($details)):
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $nomor_form; ?></td>
                <td><?= date('d-m-Y', strtotime($h['tanggal_cek'])); ?></td>
                <td><?= htmlspecialchars($h['nama_unit_dapur']); ?></td>
                <td><?= htmlspecialchars($h['wilayah']); ?></td>
                <td><?= htmlspecialchars($h['nama_petugas']); ?></td>
                <td><?= htmlspecialchars($d['nama_bahan']); ?></td>
                <td><?= htmlspecialchars($d['jenis_bahan']); ?></td>
                <td><?= htmlspecialchars($d['satuan']); ?></td>
                <td><?= (float)$d['stok_saat_ini']; ?></td>
                <td><?= (float)$d['kebutuhan_harian']; ?></td>
                <td><?= (int)$d['cukup_untuk_hari']; ?> Hari</td>
                <td><?= htmlspecialchars($d['status_stok']); ?></td>
                <td><?= !empty($d['keterangan']) ? htmlspecialchars($d['keterangan']) : '-'; ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
