<?php
include '../auth/cek_login.php';
header('Content-Type: application/json');
include '../koneksi.php';

$tahun = date('Y');

// Stats
$total_logistik = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM form_logistik"))[0] ?? 0;
$total_masuk = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(jumlah_masuk) FROM detail_logistik"))[0] ?? 0;
$total_keluar = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(jumlah_keluar) FROM detail_logistik"))[0] ?? 0;
$total_item = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(DISTINCT id_bahan) FROM detail_logistik"))[0] ?? 0;

// 1. Trend Logistik Masuk/Keluar per Bulan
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

// 2. Bahan Paling Banyak Masuk (Top 5)
$top_masuk_labels = [];
$top_masuk_data = [];
$q_top_masuk = mysqli_query($koneksi, "
    SELECT b.nama_bahan, SUM(d.jumlah_masuk) as total 
    FROM detail_logistik d 
    JOIN bahan b ON d.id_bahan = b.id_bahan 
    GROUP BY d.id_bahan 
    ORDER BY total DESC 
    LIMIT 5
");
while ($r = mysqli_fetch_assoc($q_top_masuk)) {
    $top_masuk_labels[] = $r['nama_bahan'];
    $top_masuk_data[] = (float)$r['total'];
}

// 3. Bahan Paling Banyak Keluar (Top 5)
$top_keluar_labels = [];
$top_keluar_data = [];
$q_top_keluar = mysqli_query($koneksi, "
    SELECT b.nama_bahan, SUM(d.jumlah_keluar) as total 
    FROM detail_logistik d 
    JOIN bahan b ON d.id_bahan = b.id_bahan 
    GROUP BY d.id_bahan 
    ORDER BY total DESC 
    LIMIT 5
");
while ($r = mysqli_fetch_assoc($q_top_keluar)) {
    $top_keluar_labels[] = $r['nama_bahan'];
    $top_keluar_data[] = (float)$r['total'];
}

echo json_encode([
    "stats" => [
        "total_logistik" => (int)$total_logistik,
        "total_masuk" => (float)$total_masuk,
        "total_keluar" => (float)$total_keluar,
        "total_item" => (int)$total_item
    ],
    "line" => [
        "labels" => $line_labels,
        "masuk" => $masuk_data,
        "keluar" => $keluar_data
    ],
    "top_masuk" => [
        "labels" => $top_masuk_labels,
        "data" => $top_masuk_data
    ],
    "top_keluar" => [
        "labels" => $top_keluar_labels,
        "data" => $top_keluar_data
    ]
]);
?>
