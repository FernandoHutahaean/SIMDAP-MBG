<?php
include '../auth/cek_login.php';
include '../koneksi.php';

$id = trim($_GET['id'] ?? '');
if ($id === '') {
    header("Location: petugas-lihat.php");
    exit;
}

try {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM petugas WHERE id_petugas = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        header("Location: petugas-lihat.php?status=deleted");
    } else {
        header("Location: petugas-lihat.php?status=error_fk");
    }
} catch (mysqli_sql_exception $e) {
    header("Location: petugas-lihat.php?status=error_fk");
}
exit;
