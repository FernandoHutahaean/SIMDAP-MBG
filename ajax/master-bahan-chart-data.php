<?php
include '../auth/cek_login.php';
header('Content-Type: application/json');
include '../koneksi.php';

// Stats
$total_bahan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM bahan"))[0] ?? 0;
$total_jenis = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(DISTINCT jenis_bahan) FROM bahan"))[0] ?? 0;

$q_latest = mysqli_query($koneksi, "SELECT nama_bahan FROM bahan ORDER BY id_bahan DESC LIMIT 1");
$latest = mysqli_fetch_assoc($q_latest);
$bahan_terbaru = $latest ? $latest['nama_bahan'] : "-";

// Chart: Bahan berdasarkan jenis
$labels = [];
$data = [];
$q_jen = mysqli_query($koneksi, "SELECT jenis_bahan, COUNT(*) as qty FROM bahan GROUP BY jenis_bahan ORDER BY qty DESC");
while ($r = mysqli_fetch_assoc($q_jen)) {
    $labels[] = $r['jenis_bahan'];
    $data[] = (int)$r['qty'];
}

echo json_encode([
    "stats" => [
        "total_bahan" => (int)$total_bahan,
        "total_jenis" => (int)$total_jenis,
        "bahan_terbaru" => $bahan_terbaru
    ],
    "chart" => [
        "labels" => $labels,
        "data" => $data
    ]
]);
?>
