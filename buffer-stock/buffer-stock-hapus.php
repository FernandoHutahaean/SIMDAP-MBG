<?php
include '../auth/cek_login.php';
include '../koneksi.php';

$id = trim($_GET['id'] ?? '');
if ($id === '') {
    header('Location: buffer-stock-lihat.php');
    exit;
}

$stmt1 = mysqli_prepare($koneksi, "DELETE FROM detail_buffer_stock WHERE id_buffer = ?");
mysqli_stmt_bind_param($stmt1, "s", $id);
mysqli_stmt_execute($stmt1);
mysqli_stmt_close($stmt1);

$stmt2 = mysqli_prepare($koneksi, "DELETE FROM buffer_stock WHERE id_buffer = ?");
mysqli_stmt_bind_param($stmt2, "s", $id);
mysqli_stmt_execute($stmt2);
mysqli_stmt_close($stmt2);

header('Location: buffer-stock-lihat.php?status=deleted');
exit;
