<?php include '../koneksi.php'; include '../layout/header.php';
$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');
$d = $id !== '' ? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM unit_dapur WHERE id_unit_dapur='$id'")) : null;
if (!$d) {
    echo "<script>window.location='unit-dapur-lihat.php';</script>";
    exit;
}

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_unit_dapur']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat_unit_dapur']);
    $wilayah = mysqli_real_escape_string($koneksi, $_POST['wilayah']);
    $pj = mysqli_real_escape_string($koneksi, $_POST['penanggung_jawab']);

    $q = mysqli_query($koneksi, "UPDATE unit_dapur SET nama_unit_dapur='$nama', alamat_unit_dapur='$alamat', wilayah='$wilayah', penanggung_jawab='$pj' WHERE id_unit_dapur='$id'");
    if ($q) {
        echo "<script>window.location='unit-dapur-lihat.php?status=success';</script>";
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="form-card mt-4">
            <div class="form-header">
                <h3 class="form-title">Ubah Unit Dapur / SPPG</h3>
                <a href="unit-dapur-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">ID Unit Dapur <span class="text-danger">*</span></label>
                        <input type="text" name="id_unit_dapur" class="form-control" value="<?= $d['id_unit_dapur'] ?>" readonly style="background:#F8FAFC;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Unit Dapur / SPPG <span class="text-danger">*</span></label>
                        <input type="text" name="nama_unit_dapur" class="form-control" value="<?= htmlspecialchars($d['nama_unit_dapur']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Wilayah <span class="text-danger">*</span></label>
                        <input type="text" name="wilayah" class="form-control" value="<?= htmlspecialchars($d['wilayah']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                        <input type="text" name="penanggung_jawab" class="form-control" value="<?= htmlspecialchars($d['penanggung_jawab']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat_unit_dapur" class="form-control" rows="3" required><?= htmlspecialchars($d['alamat_unit_dapur']) ?></textarea>
                    </div>
                </div>
                <div class="form-footer">
                    <a href="unit-dapur-lihat.php" class="btn btn-light px-4">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
