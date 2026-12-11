<?php include '../koneksi.php'; include '../layout/header.php';
if(isset($_POST['simpan'])){
    $id_unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_unit_dapur']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat_unit_dapur']);
    $wilayah = mysqli_real_escape_string($koneksi, $_POST['wilayah']);
    $pj = mysqli_real_escape_string($koneksi, $_POST['penanggung_jawab']);

    // Check if ID already exists
    $cek = mysqli_query($koneksi, "SELECT * FROM unit_dapur WHERE id_unit_dapur='$id_unit'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "ID Unit Dapur sudah digunakan!";
    } else {
        $q = mysqli_query($koneksi, "INSERT INTO unit_dapur (id_unit_dapur, nama_unit_dapur, alamat_unit_dapur, wilayah, penanggung_jawab) VALUES ('$id_unit', '$nama', '$alamat', '$wilayah', '$pj')");
        if ($q) {
            echo "<script>window.location='unit-dapur-lihat.php?status=success';</script>";
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="form-card mt-4">
            <div class="form-header">
                <h3 class="form-title">Tambah Unit Dapur / SPPG</h3>
                <a href="unit-dapur-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">ID Unit Dapur <span class="text-danger">*</span></label>
                        <input type="text" name="id_unit_dapur" class="form-control" placeholder="Contoh: UD003" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Unit Dapur / SPPG <span class="text-danger">*</span></label>
                        <input type="text" name="nama_unit_dapur" class="form-control" placeholder="Masukkan nama unit dapur" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Wilayah <span class="text-danger">*</span></label>
                        <input type="text" name="wilayah" class="form-control" placeholder="Contoh: Jakarta Utara" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                        <input type="text" name="penanggung_jawab" class="form-control" placeholder="Masukkan nama penanggung jawab" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat_unit_dapur" class="form-control" rows="3" placeholder="Masukkan alamat lengkap unit dapur" required></textarea>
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
