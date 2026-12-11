<?php
include '../auth/cek_login.php';
header('Content-Type: application/json');
include '../koneksi.php';

// Stats
$total_petugas = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM petugas"))[0] ?? 0;
$total_jabatan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(DISTINCT jabatan) FROM petugas"))[0] ?? 0;

$q_latest = mysqli_query($koneksi, "SELECT nama_petugas, jabatan FROM petugas ORDER BY id_petugas DESC LIMIT 1");
$latest = mysqli_fetch_assoc($q_latest);
$petugas_terbaru = $latest ? $latest['nama_petugas'] . " (" . $latest['jabatan'] . ")" : "-";

// Chart: Petugas berdasarkan jabatan
$labels = [];
$data = [];
$q_jab = mysqli_query($koneksi, "SELECT jabatan, COUNT(*) as qty FROM petugas GROUP BY jabatan ORDER BY qty DESC");
while ($r = mysqli_fetch_assoc($q_jab)) {
    $labels[] = $r['jabatan'];
    $data[] = (int)$r['qty'];
}

echo json_encode([
    "stats" => [
        "total_petugas" => (int)$total_petugas,
        "total_jabatan" => (int)$total_jabatan,
        "petugas_terbaru" => $petugas_terbaru
    ],
    "chart" => [
        "labels" => $labels,
        "data" => $data
    ]
]);
?>
