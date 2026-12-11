<?php
include '../auth/cek_login.php';
header('Content-Type: application/json');
include '../koneksi.php';

// Stats
$total_unit = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM unit_dapur"))[0] ?? 0;
$total_wilayah = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(DISTINCT wilayah) FROM unit_dapur"))[0] ?? 0;

$q_latest = mysqli_query($koneksi, "SELECT nama_unit_dapur FROM unit_dapur ORDER BY id_unit_dapur DESC LIMIT 1");
$latest = mysqli_fetch_assoc($q_latest);
$unit_terbaru = $latest ? $latest['nama_unit_dapur'] : "-";

// Chart: Unit Dapur berdasarkan wilayah
$labels = [];
$data = [];
$q_wil = mysqli_query($koneksi, "SELECT wilayah, COUNT(*) as qty FROM unit_dapur GROUP BY wilayah ORDER BY qty DESC");
while ($r = mysqli_fetch_assoc($q_wil)) {
    $labels[] = $r['wilayah'];
    $data[] = (int)$r['qty'];
}

echo json_encode([
    "stats" => [
        "total_unit" => (int)$total_unit,
        "total_wilayah" => (int)$total_wilayah,
        "unit_terbaru" => $unit_terbaru
    ],
    "chart" => [
        "labels" => $labels,
        "data" => $data
    ]
]);
?>
