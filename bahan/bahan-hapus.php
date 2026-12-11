<?php
include '../auth/cek_login.php';
include '../koneksi.php';

$id = trim($_GET['id'] ?? '');
if ($id === '') {
    header("Location: bahan-lihat.php");
    exit;
}

try {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM bahan WHERE id_bahan = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        header("Location: bahan-lihat.php?status=deleted");
    } else {
        header("Location: bahan-lihat.php?status=error_fk");
    }
} catch (mysqli_sql_exception $e) {
    header("Location: bahan-lihat.php?status=error_fk");
}
exit;
