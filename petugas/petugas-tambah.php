<?php include '../koneksi.php';
include '../layout/header.php';
if (isset($_POST['simpan'])) {
    $id_petugas = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    
    // Check if ID already exists
    $cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE id_petugas='$id_petugas'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "ID Petugas sudah digunakan!";
    } else {
        $q = mysqli_query($koneksi, "INSERT INTO petugas (id_petugas, nama_petugas, jabatan) VALUES ('$id_petugas', '$nama_petugas', '$jabatan')");
        if ($q) {
            echo "<script>window.location='petugas-lihat.php?status=success';</script>";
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
                <h3 class="form-title">Tambah Petugas</h3>
                <a href="petugas-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">ID Petugas <span class="text-danger">*</span></label>
                        <input type="text" name="id_petugas" class="form-control" placeholder="Contoh: P009" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Petugas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_petugas" class="form-control" placeholder="Masukkan nama petugas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                        <select name="jabatan" class="form-select" required>
                            <option value="">Pilih jabatan</option>
                            <option value="Kepala Dapur">Kepala Dapur</option>
                            <option value="Ahli Gizi">Ahli Gizi</option>
                            <option value="Petugas Logistik">Petugas Logistik</option>
                            <option value="Staff Logistik">Staff Logistik</option>
                            <option value="Petugas Produksi">Petugas Produksi</option>
                            <option value="Petugas Penyajian">Petugas Penyajian</option>
                            <option value="Petugas Kebersihan">Petugas Kebersihan</option>
                            <option value="Petugas Gudang">Petugas Gudang</option>
                            <option value="Petugas Distribusi">Petugas Distribusi</option>
                            <option value="Quality Control">Quality Control</option>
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