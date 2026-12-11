<?php include '../koneksi.php'; include '../layout/header.php';
$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');
$d = $id !== '' ? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM petugas WHERE id_petugas='$id'")) : null;
if (!$d) {
    echo "<script>window.location='petugas-lihat.php';</script>";
    exit;
}

if(isset($_POST['simpan'])){
    $nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    
    $q = mysqli_query($koneksi, "UPDATE petugas SET nama_petugas='$nama_petugas', jabatan='$jabatan' WHERE id_petugas='$id'");
    if ($q) {
        echo "<script>window.location='petugas-lihat.php?status=success';</script>";
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="form-card mt-4">
            <div class="form-header">
                <h3 class="form-title">Ubah Petugas</h3>
                <a href="petugas-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">ID Petugas <span class="text-danger">*</span></label>
                        <input type="text" name="id_petugas" class="form-control" value="<?= $d['id_petugas'] ?>" readonly style="background:#F8FAFC;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Petugas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_petugas" class="form-control" value="<?= htmlspecialchars($d['nama_petugas']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                        <select name="jabatan" class="form-select" required>
                            <option value="">Pilih jabatan</option>
                            <?php 
                            $jabatans = ['Kepala Dapur', 'Ahli Gizi', 'Petugas Logistik', 'Staff Logistik', 'Petugas Produksi', 'Petugas Penyajian', 'Petugas Kebersihan', 'Petugas Gudang', 'Petugas Distribusi', 'Quality Control'];
                            if (!empty($d['jabatan']) && !in_array($d['jabatan'], $jabatans)) {
                                $jabatans[] = $d['jabatan'];
                            }
                            foreach($jabatans as $j){
                                $sel = ($d['jabatan'] == $j) ? 'selected' : '';
                                $j_esc = htmlspecialchars($j);
                                echo "<option value='$j_esc' $sel>$j_esc</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="form-footer">
                    <a href="petugas-lihat.php" class="btn btn-light px-4">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
