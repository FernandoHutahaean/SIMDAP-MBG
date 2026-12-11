<?php
include '../auth/cek_login.php';
include '../koneksi.php';
include 'functions-laporan.php';

if (!isset($_GET['id_form_logistik']) || empty($_GET['id_form_logistik'])) {
    echo "ID form logistik tidak ditemukan.";
    exit;
}

$id_form = mysqli_real_escape_string($koneksi, $_GET['id_form_logistik']);

// Query Header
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
    echo "Query header error: " . mysqli_error($koneksi);
    exit;
}

$h = mysqli_fetch_assoc($header_res);

if (!$h) {
    echo "Data form logistik tidak ditemukan.";
    exit;
}

// Query Details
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
    echo "Query detail error: " . mysqli_error($koneksi);
    exit;
}

$nomor_form = htmlspecialchars($h['nomor_form']);

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=LAPORAN-LOGISTIK-{$nomor_form}.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th colspan="14" style="text-align: center; font-size: 14pt;">LAPORAN LOGISTIK - <?= $nomor_form; ?></th>
        </tr>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th colspan="14" style="text-align: center; font-size: 11pt;">DAPUR MBG</th>
        </tr>
        <tr>
            <th colspan="3">Nomor Form: <?= $nomor_form; ?></th>
            <th colspan="3">Tanggal Form: <?= date('d-m-Y', strtotime($h['tanggal_form'])); ?></th>
            <th colspan="3">Jenis Logistik: <?= htmlspecialchars($h['jenis_logistik']); ?></th>
            <th colspan="5">Unit Dapur/SPPG: <?= htmlspecialchars($h['nama_unit_dapur']); ?> (<?= htmlspecialchars($h['wilayah']); ?>)</th>
        </tr>
        <tr>
            <th colspan="3">Petugas: <?= htmlspecialchars($h['nama_petugas']); ?></th>
            <th colspan="3">Jabatan Petugas: <?= htmlspecialchars($h['jabatan_petugas']); ?></th>
            <th colspan="8">Keterangan Umum: <?= !empty($h['keterangan_umum']) ? htmlspecialchars($h['keterangan_umum']) : '-'; ?></th>
        </tr>
        <tr style="background-color: #0d6efd; color: white; font-weight: bold;">
            <th>No</th>
            <th>Nomor Form</th>
            <th>Tanggal Form</th>
            <th>Jenis Logistik</th>
            <th>Unit Dapur</th>
            <th>Wilayah</th>
            <th>Petugas</th>
            <th>Nama Bahan</th>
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
        while ($d = mysqli_fetch_assoc($details)):
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $nomor_form; ?></td>
                <td><?= date('d-m-Y', strtotime($h['tanggal_form'])); ?></td>
                <td><?= htmlspecialchars($h['jenis_logistik']); ?></td>
                <td><?= htmlspecialchars($h['nama_unit_dapur']); ?></td>
                <td><?= htmlspecialchars($h['wilayah']); ?></td>
                <td><?= htmlspecialchars($h['nama_petugas']); ?></td>
                <td><?= htmlspecialchars($d['nama_bahan']); ?></td>
                <td><?= htmlspecialchars($d['jenis_bahan']); ?></td>
                <td><?= htmlspecialchars($d['satuan']); ?></td>
                <td><?= (float)$d['jumlah_masuk']; ?></td>
                <td><?= (float)$d['jumlah_keluar']; ?></td>
                <td><?= (float)$d['stok_akhir']; ?></td>
                <td><?= !empty($d['keterangan']) ? htmlspecialchars($d['keterangan']) : '-'; ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
