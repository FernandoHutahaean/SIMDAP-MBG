<?php
include '../auth/cek_login.php';
include '../koneksi.php';

$id = trim($_GET['id'] ?? '');
if ($id === '') {
    header("Location: unit-dapur-lihat.php");
    exit;
}

try {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM unit_dapur WHERE id_unit_dapur = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        header("Location: unit-dapur-lihat.php?status=deleted");
    } else {
        header("Location: unit-dapur-lihat.php?status=error_fk");
    }
} catch (mysqli_sql_exception $e) {
    header("Location: unit-dapur-lihat.php?status=error_fk");
}
exit;
