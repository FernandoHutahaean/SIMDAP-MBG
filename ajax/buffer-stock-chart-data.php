<?php
include '../auth/cek_login.php';
header('Content-Type: application/json');
include '../koneksi.php';

// Stats
$total_buffer = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM buffer_stock"))[0] ?? 0;
$total_aman = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM detail_buffer_stock WHERE status_stok='AMAN'"))[0] ?? 0;
$total_menipis = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM detail_buffer_stock WHERE status_stok='MENIPIS'"))[0] ?? 0;
$total_kurang = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM detail_buffer_stock WHERE status_stok='KURANG'"))[0] ?? 0;

// 1. Sebaran Status Stok
$status_labels = ["AMAN", "MENIPIS", "KURANG"];
$status_data = [(int)$total_aman, (int)$total_menipis, (int)$total_kurang];

// 2. Stok Saat Ini per Bahan (Top 8)
$stok_labels = [];
$stok_data = [];
$q_stok = mysqli_query($koneksi, "
    SELECT b.nama_bahan, SUM(d.stok_saat_ini) as total 
    FROM detail_buffer_stock d 
    JOIN bahan b ON d.id_bahan = b.id_bahan 
    GROUP BY d.id_bahan 
    ORDER BY total DESC 
    LIMIT 8
");
while ($r = mysqli_fetch_assoc($q_stok)) {
    $stok_labels[] = $r['nama_bahan'];
    $stok_data[] = (float)$r['total'];
}

// 3. Kebutuhan Harian per Bahan (Top 8)
$kebut_labels = [];
$kebut_data = [];
$q_kebut = mysqli_query($koneksi, "
    SELECT b.nama_bahan, SUM(d.kebutuhan_harian) as total 
    FROM detail_buffer_stock d 
    JOIN bahan b ON d.id_bahan = b.id_bahan 
    GROUP BY d.id_bahan 
    ORDER BY total DESC 
    LIMIT 8
");
while ($r = mysqli_fetch_assoc($q_kebut)) {
    $kebut_labels[] = $r['nama_bahan'];
    $kebut_data[] = (float)$r['total'];
}

echo json_encode([
    "stats" => [
        "total_buffer" => (int)$total_buffer,
        "total_aman" => (int)$total_aman,
        "total_menipis" => (int)$total_menipis,
        "total_kurang" => (int)$total_kurang
    ],
    "status" => [
        "labels" => $status_labels,
        "data" => $status_data
    ],
    "stok" => [
        "labels" => $stok_labels,
        "data" => $stok_data
    ],
    "kebutuhan" => [
        "labels" => $kebut_labels,
        "data" => $kebut_data
    ]
]);
?>
