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
        u.alamat_unit_dapur,
        u.wilayah,
        u.penanggung_jawab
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
$tanggal_form = $h['tanggal_form'];
$jenis_logistik = htmlspecialchars($h['jenis_logistik']);
$nama_unit_dapur = htmlspecialchars($h['nama_unit_dapur']);
$wilayah = htmlspecialchars($h['wilayah']);
$nama_petugas = htmlspecialchars($h['nama_petugas']);
$jabatan_petugas = htmlspecialchars($h['jabatan_petugas']);
$keterangan_umum = !empty($h['keterangan_umum']) ? htmlspecialchars($h['keterangan_umum']) : '-';
$penanggung_jawab = !empty($h['penanggung_jawab']) ? htmlspecialchars($h['penanggung_jawab']) : '______________________________';

$logo_path = "../assets/img/logo-bgn.png?v=" . time();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Logistik - <?= $nomor_form; ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            background: #e5e7eb;
            color: #000;
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
        }
        .toolbar {
            width: 210mm;
            margin: 18px auto 0 auto;
            padding: 12px 16px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn {
            border: none;
            padding: 9px 16px;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 10pt;
            font-weight: bold;
            cursor: pointer;
            color: #ffffff;
        }
        .btn-secondary {
            background: #64748b;
        }
        .btn-success {
            background: #16a34a;
        }
        .btn-danger {
            background: #dc2626;
        }
        .print-container {
            width: 210mm;
            min-height: 297mm;
            margin: 18px auto;
            padding: 15mm 18mm;
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        /* Kop Surat */
        .kop {
            width: 100%;
            display: flex;
            align-items: center;
            margin-top: 0;
            margin-bottom: 10px;
        }
        .kop-logo-area {
            width: 110px;
            min-width: 110px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 20px;
        }
        .kop-logo {
            width: 95px;
            height: 95px;
            object-fit: contain;
        }
        .kop-text {
            flex: 1;
            text-align: left;
            line-height: 1.15;
        }
        .kop-text h1 {
            margin: 0;
            padding: 0;
            font-size: 18pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .kop-text h2 {
            margin: 2px 0 0 0;
            padding: 0;
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }
        .kop-text h3 {
            margin: 2px 0 0 0;
            padding: 0;
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }
        .kop-text p {
            margin: 4px 0 0 0;
            padding: 0;
            font-size: 10pt;
            line-height: 1.2;
        }
        .kop-line {
            width: 100%;
            border-bottom: 4px solid #000;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        
        .doc-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.3;
            margin-bottom: 22px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11pt;
        }
        .info-table td {
            border: none;
            padding: 4px 6px;
            vertical-align: top;
        }
        .info-label {
            width: 18%;
        }
        .info-colon {
            width: 2%;
            text-align: center;
        }
        .info-value {
            width: 30%;
        }
        .text-bold {
            font-weight: bold;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5pt;
            margin-top: 8px;
            margin-bottom: 30px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 6px 6px;
            vertical-align: middle;
        }
        .items-table th {
            background: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 40px;
            font-size: 11pt;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 50%;
            border: none;
            vertical-align: top;
        }
        .signature-space {
            height: 70px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }
        
        @media print {
            body {
                background: #ffffff;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                width: 210mm;
                min-height: 297mm;
                margin: 0 auto;
                padding: 15mm 18mm;
                box-shadow: none;
            }
            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>
<body>

<input type="hidden" id="nomorFormPdf" value="<?= $nomor_form; ?>">

<div class="toolbar no-print">
    <button type="button" onclick="window.close()" class="btn btn-secondary">Tutup Halaman</button>
    <button type="button" onclick="window.print()" class="btn btn-success">Cetak Dokumen</button>
    <button type="button" onclick="downloadPDF()" class="btn btn-danger">Download PDF</button>
</div>

<div id="printArea" class="print-container">

    <!-- KOP SURAT -->
    <div class="kop">
        <div class="kop-logo-area">
            <img src="<?= $logo_path; ?>" alt="Logo Badan Gizi Nasional" class="kop-logo">
        </div>
        <div class="kop-text">
            <h1>BADAN GIZI NASIONAL</h1>
            <h2>SATUAN PELAYANAN PEMENUHAN GIZI</h2>
            <h3>SPPG JAKUT KOJA TUGU UTARA 1</h3>
            <p>
                Kp. Beting Remaja No. 36 RT 05 RW 019, Kel. Tugu Utara, Kec. Koja,<br>
                Jakarta Utara, Daerah Khusus Jakarta
            </p>
        </div>
    </div>

    <div class="kop-line"></div>

    <!-- JUDUL DOKUMEN -->
    <div class="doc-title">
        LAPORAN LOGISTIK<br>
        DAPUR MBG
    </div>

    <!-- INFORMASI FORM -->
    <table class="info-table">
        <tr>
            <td class="info-label">Nomor Form</td>
            <td class="info-colon">:</td>
            <td class="info-value text-bold"><?= $nomor_form; ?></td>

            <td class="info-label">Unit Dapur / SPPG</td>
            <td class="info-colon">:</td>
            <td class="info-value"><?= $nama_unit_dapur; ?></td>
        </tr>
        <tr>
            <td>Tanggal Form</td>
            <td class="info-colon">:</td>
            <td><?= tanggalIndonesia($tanggal_form); ?></td>

            <td>Wilayah</td>
            <td class="info-colon">:</td>
            <td><?= $wilayah; ?></td>
        </tr>
        <tr>
            <td>Jenis Logistik</td>
            <td class="info-colon">:</td>
            <td><?= $jenis_logistik; ?></td>

            <td>Petugas</td>
            <td class="info-colon">:</td>
            <td><?= $nama_petugas; ?></td>
        </tr>
        <tr>
            <td>Keterangan Umum</td>
            <td class="info-colon">:</td>
            <td><?= $keterangan_umum; ?></td>

            <td>Jabatan Petugas</td>
            <td class="info-colon">:</td>
            <td><?= $jabatan_petugas; ?></td>
        </tr>
        <tr>
            <td>Tanggal Cetak</td>
            <td class="info-colon">:</td>
            <td><?= tanggalIndonesia(date('Y-m-d H:i:s'), true); ?></td>

            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <!-- TABEL DETAIL BAHAN -->
    <table class="items-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Bahan</th>
                <th width="15%">Jenis Bahan</th>
                <th width="9%">Satuan</th>
                <th width="12%">Jumlah Masuk</th>
                <th width="12%">Jumlah Keluar</th>
                <th width="10%">Stok Akhir</th>
                <th width="12%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($details) > 0):
                while ($d = mysqli_fetch_assoc($details)):
                    $nama_bahan = htmlspecialchars($d['nama_bahan']);
                    $jenis_bahan = htmlspecialchars($d['jenis_bahan']);
                    $satuan = htmlspecialchars($d['satuan']);
                    $jumlah_masuk = number_format((float)($d['jumlah_masuk'] ?? 0), 0, ',', '.');
                    $jumlah_keluar = number_format((float)($d['jumlah_keluar'] ?? 0), 0, ',', '.');
                    $stok_akhir = number_format((float)($d['stok_akhir'] ?? 0), 0, ',', '.');
                    $keterangan = !empty($d['keterangan']) ? htmlspecialchars($d['keterangan']) : '-';
            ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= $nama_bahan; ?></td>
                        <td class="text-center"><?= $jenis_bahan; ?></td>
                        <td class="text-center"><?= $satuan; ?></td>
                        <td class="text-center"><?= $jumlah_masuk; ?></td>
                        <td class="text-center"><?= $jumlah_keluar; ?></td>
                        <td class="text-center text-bold"><?= $stok_akhir; ?></td>
                        <td><?= $keterangan; ?></td>
                    </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="8" class="text-center">Belum ada detail bahan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Unit Dapur / Penanggung Jawab
                <div class="signature-space"></div>
                <span class="signature-name"><?= $penanggung_jawab; ?></span><br>
                Penanggung Jawab Dapur
            </td>
            <td style="padding-left: 90px;">
                Jakarta, <?= tanggalIndonesia($tanggal_form); ?><br>
                Petugas Logistik
                <div class="signature-space"></div>
                <span class="signature-name"><?= $nama_petugas; ?></span><br>
                <?= $jabatan_petugas; ?>
            </td>
        </tr>
    </table>

</div>

<script>
function downloadPDF() {
    const element = document.getElementById('printArea');
    const nomorForm = document.getElementById('nomorFormPdf').value || 'DOKUMEN';
    const filename = 'LAPORAN-LOGISTIK-' + nomorForm + '.pdf';

    const opt = {
        margin: [10, 10, 10, 10],
        filename: filename,
        image: {
            type: 'jpeg',
            quality: 0.98
        },
        html2canvas: {
            scale: 2.2,
            useCORS: true
        },
        jsPDF: {
            unit: 'mm',
            format: 'a4',
            orientation: 'portrait'
        }
    };

    html2pdf().set(opt).from(element).save();
}

// Auto download PDF if GET parameter pdf is present
<?php if (isset($_GET['pdf']) && $_GET['pdf'] == 1): ?>
window.addEventListener('load', function() {
    downloadPDF();
});
<?php endif; ?>
</script>

</body>
</html>
