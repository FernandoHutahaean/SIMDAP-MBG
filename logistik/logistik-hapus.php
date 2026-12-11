<?php
include '../auth/cek_login.php';
include '../koneksi.php';

$id = trim($_GET['id'] ?? '');
if ($id === '') {
    header('Location: logistik-lihat.php');
    exit;
}

$stmt1 = mysqli_prepare($koneksi, "DELETE FROM detail_logistik WHERE id_form_logistik = ?");
mysqli_stmt_bind_param($stmt1, "s", $id);
mysqli_stmt_execute($stmt1);
mysqli_stmt_close($stmt1);

$stmt2 = mysqli_prepare($koneksi, "DELETE FROM form_logistik WHERE id_form_logistik = ?");
mysqli_stmt_bind_param($stmt2, "s", $id);
mysqli_stmt_execute($stmt2);
mysqli_stmt_close($stmt2);

header('Location: logistik-lihat.php?status=deleted');
exit;
