<?php
include '../auth/cek_login.php';
header('Content-Type: application/json');
include '../koneksi.php';

$tahun = date('Y');

// 1. Line Chart: Logistik Masuk & Keluar per Bulan
$line_labels = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
$masuk_data = array_fill(0, 12, 0);
$keluar_data = array_fill(0, 12, 0);

$q_line = mysqli_query($koneksi, "
    SELECT MONTH(f.tanggal_form) as bln, SUM(d.jumlah_masuk) as masuk, SUM(d.jumlah_keluar) as keluar 
    FROM form_logistik f 
    JOIN detail_logistik d ON f.id_form_logistik = d.id_form_logistik 
    WHERE YEAR(f.tanggal_form) = '$tahun'
    GROUP BY MONTH(f.tanggal_form)
");

while ($r = mysqli_fetch_assoc($q_line)) {
    $idx = (int)$r['bln'] - 1;
    if ($idx >= 0 && $idx < 12) {
        $masuk_data[$idx] = (float)$r['masuk'];
        $keluar_data[$idx] = (float)$r['keluar'];
    }
}

// 2. Doughnut Chart: Status Stok Bahan
$aman = 0; $menipis = 0; $kurang = 0;
$q_status = mysqli_query($koneksi, "
    SELECT status_stok, COUNT(*) as qty 
    FROM detail_buffer_stock 
    GROUP BY status_stok
");

while ($r = mysqli_fetch_assoc($q_status)) {
    $st = strtoupper($r['status_stok']);
    if ($st == 'AMAN') $aman = (int)$r['qty'];
    elseif ($st == 'MENIPIS') $menipis = (int)$r['qty'];
    elseif ($st == 'KURANG') $kurang = (int)$r['qty'];
}

// 3. Bar Chart: Transaksi per Unit Dapur
$unit_labels = [];
$unit_data = [];
$q_unit = mysqli_query($koneksi, "
    SELECT u.nama_unit_dapur, 
           ((SELECT COUNT(*) FROM form_logistik f WHERE f.id_unit_dapur = u.id_unit_dapur) + 
            (SELECT COUNT(*) FROM buffer_stock b WHERE b.id_unit_dapur = u.id_unit_dapur)) as total_trx
    FROM unit_dapur u 
    ORDER BY u.nama_unit_dapur ASC
");

while ($r = mysqli_fetch_assoc($q_unit)) {
    $unit_labels[] = $r['nama_unit_dapur'];
    $unit_data[] = (int)$r['total_trx'];
}

// Response
echo json_encode([
    "line" => [
        "labels" => $line_labels,
        "masuk" => $masuk_data,
        "keluar" => $keluar_data
    ],
    "doughnut" => [
        "labels" => ["AMAN", "MENIPIS", "KURANG"],
        "data" => [$aman, $menipis, $kurang]
    ],
    "bar" => [
        "labels" => $unit_labels,
        "data" => $unit_data
    ]
]);
?>
