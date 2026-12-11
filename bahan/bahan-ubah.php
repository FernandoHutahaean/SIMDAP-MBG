<?php include '../koneksi.php'; include '../layout/header.php';
$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');
$d = $id !== '' ? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM bahan WHERE id_bahan='$id'")) : null;
if (!$d) {
    echo "<script>window.location='bahan-lihat.php';</script>";
    exit;
}

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_bahan']);
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_bahan']);

    $q = mysqli_query($koneksi, "UPDATE bahan SET nama_bahan='$nama', satuan='$satuan', jenis_bahan='$jenis' WHERE id_bahan='$id'");
    if ($q) {
        echo "<script>window.location='bahan-lihat.php?status=success';</script>";
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="form-card mt-4">
            <div class="form-header">
                <h3 class="form-title">Ubah Bahan</h3>
                <a href="bahan-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">ID Bahan <span class="text-danger">*</span></label>
                        <input type="text" name="id_bahan" class="form-control" value="<?= $d['id_bahan'] ?>" readonly style="background:#F8FAFC;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Bahan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bahan" class="form-control" value="<?= htmlspecialchars($d['nama_bahan']) ?>" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select" required>
                                <?php
                                $satuans = ['Kg', 'Liter', 'Butir', 'Pcs', 'Dus'];
                                if (!empty($d['satuan']) && !in_array($d['satuan'], $satuans)) {
                                    $satuans[] = $d['satuan'];
                                }
                                foreach($satuans as $s){
                                    $sel = ($d['satuan'] == $s) ? 'selected' : '';
                                    $s_esc = htmlspecialchars($s);
                                    echo "<option value='$s_esc' $sel>$s_esc</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Bahan <span class="text-danger">*</span></label>
                            <select name="jenis_bahan" class="form-select" required>
                                <?php
                                $jenis_bahans = ['Bahan Pokok', 'Protein Hewani', 'Protein Nabati', 'Sayuran', 'Bumbu / Lain-lain'];
                                if (!empty($d['jenis_bahan']) && !in_array($d['jenis_bahan'], $jenis_bahans)) {
                                    $jenis_bahans[] = $d['jenis_bahan'];
                                }
                                foreach($jenis_bahans as $j){
                                    $sel = ($d['jenis_bahan'] == $j) ? 'selected' : '';
                                    $j_esc = htmlspecialchars($j);
                                    echo "<option value='$j_esc' $sel>$j_esc</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-footer">
                    <a href="bahan-lihat.php" class="btn btn-light px-4">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include '../layout/footer.php'; ?>
