<?php
include '../auth/cek_login.php';
include '../koneksi.php'; 

$id_buffer = mysqli_real_escape_string($koneksi, $_GET['id_buffer'] ?? '');

// Query Header
$header_query = "
    SELECT f.*, p.nama_petugas, p.jabatan as jabatan_petugas, u.nama_unit_dapur, u.wilayah, u.penanggung_jawab 
    FROM buffer_stock f 
    JOIN petugas p ON f.id_petugas = p.id_petugas 
    JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur 
    WHERE f.id_buffer = '$id_buffer'
";
$h = mysqli_fetch_assoc(mysqli_query($koneksi, $header_query));

if (!$h) {
    echo "Data tidak ditemukan.";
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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Form Buffer Stock - <?= $h['nomor_form'] ?></title>
    <!-- html2pdf CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            font-family: "Times New Roman", Times, serif, Arial;
            color: #000;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
            font-size: 11pt;
        }

        .print-actions {
            width: 210mm;
            margin: 20px auto 0 auto;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            background: #ffffff;
            padding: 12px 24px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            font-size: 10pt;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
            cursor: pointer;
            border: none;
            font-family: Arial, sans-serif;
            transition: all 0.2s;
        }
        .btn-secondary {
            background-color: #64748B;
            color: white;
        }
        .btn-success {
            background-color: #10B981;
            color: white;
        }
        .btn-danger {
            background-color: #EF4444;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
        }

        .print-container {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            padding: 20mm 15mm;
            background: #ffffff;
            color: #000000;
            box-sizing: border-box;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        /* Kop Surat Styles */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-bottom: 5px;
        }
        .kop-logo-td {
            width: 90px;
            text-align: left;
            vertical-align: middle;
            border: none;
        }
        .kop-logo {
            width: 85px;
            height: 85px;
            object-fit: contain;
        }
        .kop-text-td {
            text-align: center;
            vertical-align: middle;
            border: none;
            padding-right: 90px; /* offset logo width to keep text perfectly centered */
        }
        .kop-title-1 {
            font-size: 15pt;
            font-weight: bold;
            margin: 0;
            letter-spacing: 1px;
        }
        .kop-title-2 {
            font-size: 12pt;
            font-weight: bold;
            margin: 3px 0 0 0;
        }
        .kop-title-3 {
            font-size: 12pt;
            font-weight: bold;
            margin: 3px 0 0 0;
        }
        .kop-address {
            font-size: 9pt;
            margin: 6px 0 0 0;
            font-weight: normal;
            line-height: 1.3;
        }
        .kop-separator {
            border-top: 3px double #000;
            margin-top: 8px;
            margin-bottom: 20px;
        }

        /* Document Title */
        .doc-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 25px;
            line-height: 1.4;
        }

        /* Form Info Table */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10.5pt;
        }
        .info-table td {
            padding: 4px 6px;
            vertical-align: top;
            border: none;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 9.5pt;
        }
        .items-table th, .items-table td {
            border: 1px solid #000;
            padding: 6px 8px;
        }
        .items-table th {
            background-color: #F2F2F2;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-left {
            text-align: left;
        }

        /* Signatures Section */
        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 40px;
            font-size: 10.5pt;
            page-break-inside: avoid;
        }
        .sig-table td {
            border: none;
            width: 50%;
            vertical-align: top;
        }
        .sig-space {
            height: 70px;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
                background: #fff;
                color: #000;
            }
            .print-container {
                width: 210mm;
                min-height: 297mm;
                margin: auto;
                padding: 15mm;
                box-shadow: none;
                border: none;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>
<body data-jenis="buffer">

    <!-- Input hidden to store form number for JS filename -->
    <input type="hidden" id="nomorFormPdf" value="<?= $h['nomor_form'] ?>">

    <!-- Actions Toolbar -->
    <div class="no-print print-actions">
        <button onclick="window.close()" class="btn btn-secondary">Tutup Halaman</button>
        <button onclick="window.print()" class="btn btn-success">Cetak Dokumen</button>
        <button onclick="downloadPDF()" class="btn btn-danger">Download PDF</button>
    </div>

    <!-- Print Area -->
    <div id="printArea" class="print-container">
        <!-- Kop Surat -->
        <table class="kop-table">
            <tr>
                <td class="kop-logo-td">
                    <img src="../assets/img/logo-bgn.png" alt="Logo BGN" class="kop-logo">
                </td>
                <td class="kop-text-td">
                    <h2 class="kop-title-1">BADAN GIZI NASIONAL</h2>
                    <h3 class="kop-title-2">SATUAN PELAYANAN PEMENUHAN GIZI</h3>
                    <h3 class="kop-title-3">SPPG JAKUT KOJA TUGU UTARA 1</h3>
                    <p class="kop-address">
                        Kp. Beting Remaja No. 36 RT 05 RW 019, Kel. Tugu Utara, Kec. Koja,<br>
                        Jakarta Utara, Daerah Khusus Jakarta
                    </p>
                </td>
            </tr>
        </table>
        
        <div class="kop-separator"></div>

        <!-- Document Title -->
        <div class="doc-title">
            FORM CHECKLIST BUFFER STOCK<br>
            DAPUR MBG
        </div>

        <!-- Info Table -->
        <table class="info-table">
            <tr>
                <td width="18%">Nomor Form</td>
                <td width="2%">:</td>
                <td width="30%"><strong><?= $h['nomor_form'] ?></strong></td>
                <td width="18%">Unit Dapur</td>
                <td width="2%">:</td>
                <td width="30%"><?= htmlspecialchars($h['nama_unit_dapur']) ?></td>
            </tr>
            <tr>
                <td>Tanggal Cek</td>
                <td>:</td>
                <td><?= date('d F Y', strtotime($h['tanggal_cek'])) ?></td>
                <td>Wilayah</td>
                <td>:</td>
                <td><?= htmlspecialchars($h['wilayah']) ?></td>
            </tr>
            <tr>
                <td>Petugas</td>
                <td>:</td>
                <td><?= htmlspecialchars($h['nama_petugas']) ?></td>
                <td>Jabatan Petugas</td>
                <td>:</td>
                <td><?= htmlspecialchars($h['jabatan_petugas']) ?></td>
            </tr>
            <tr>
                <td>Keterangan Umum</td>
                <td>:</td>
                <td><?= !empty($h['keterangan_umum']) ? htmlspecialchars($h['keterangan_umum']) : '-' ?></td>
                <td>Tanggal Cetak</td>
                <td>:</td>
                <td><?= date('d F Y H:i') ?> WIB</td>
            </tr>
        </table>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="25%">Nama Bahan</th>
                    <th width="15%">Jenis Bahan</th>
                    <th width="10%">Satuan</th>
                    <th width="12%">Stok Saat Ini</th>
                    <th width="12%">Kebutuhan Harian</th>
                    <th width="11%">Cukup untuk Hari</th>
                    <th width="10%">Status Stok</th>
                    <th width="10%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($d = mysqli_fetch_assoc($details)): 
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama_bahan']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($d['jenis_bahan']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($d['satuan']) ?></td>
                    <td class="text-center"><?= (float)$d['stok_saat_ini'] ?></td>
                    <td class="text-center"><?= (float)$d['kebutuhan_harian'] ?></td>
                    <td class="text-center" style="font-weight: bold;"><?= (int)$d['cukup_untuk_hari'] ?> Hari</td>
                    <td class="text-center" style="font-weight: bold;"><?= htmlspecialchars(strtoupper($d['status_stok'])) ?></td>
                    <td><?= !empty($d['keterangan']) ? htmlspecialchars($d['keterangan']) : '-' ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Signatures Table -->
        <table class="sig-table">
            <tr>
                <td class="text-left">
                    Mengetahui,<br>
                    Kepala Unit Dapur / Penanggung Jawab
                    <div class="sig-space"></div>
                    <strong><u><?= !empty($h['penanggung_jawab']) ? htmlspecialchars($h['penanggung_jawab']) : '(______________________________)' ?></u></strong><br>
                    Penanggung Jawab Dapur
                </td>
                <td class="text-left" style="padding-left: 80px;">
                    Jakarta, <?= date('d F Y', strtotime($h['tanggal_cek'])) ?><br>
                    Petugas Pemeriksa
                    <div class="sig-space"></div>
                    (______________________________)<br>
                    <strong><?= htmlspecialchars($h['nama_petugas']) ?></strong><br>
                    <?= htmlspecialchars($h['jabatan_petugas']) ?>
                </td>
            </tr>
        </table>
    </div>

    <!-- html2pdf JS function -->
    <script>
    function downloadPDF() {
        const element = document.getElementById('printArea');
        const nomorForm = document.getElementById('nomorFormPdf') 
            ? document.getElementById('nomorFormPdf').value 
            : 'DOKUMEN';

        const filename = 'FORM-CHECKLIST-BUFFER-STOCK-' + nomorForm + '.pdf';

        const opt = {
            margin: 5,
            filename: filename,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: {
                scale: 2.5,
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
    </script>
</body>
</html>
