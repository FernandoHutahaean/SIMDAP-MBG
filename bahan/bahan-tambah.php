<?php include '../koneksi.php'; include '../layout/header.php';
if(isset($_POST['simpan'])){
    $id = mysqli_real_escape_string($koneksi, $_POST['id_bahan']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_bahan']);
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_bahan']);

    // Check if ID already exists
    $cek = mysqli_query($koneksi, "SELECT * FROM bahan WHERE id_bahan='$id'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "ID Bahan sudah digunakan!";
    } else {
        $q = mysqli_query($koneksi, "INSERT INTO bahan (id_bahan, nama_bahan, jenis_bahan, satuan) VALUES ('$id', '$nama', '$jenis', '$satuan')");
        if ($q) {
            echo "<script>window.location='bahan-lihat.php?status=success';</script>";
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
                <h3 class="form-title">Tambah Bahan</h3>
                <a href="bahan-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">ID Bahan <span class="text-danger">*</span></label>
                        <input type="text" name="id_bahan" class="form-control" placeholder="Contoh: B007" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Bahan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bahan" class="form-control" placeholder="Masukkan nama bahan" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select" required>
                                <option value="">Pilih satuan</option>
                                <option value="Kg">Kg</option>
                                <option value="Liter">Liter</option>
                                <option value="Butir">Butir</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Dus">Dus</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Bahan <span class="text-danger">*</span></label>
                            <select name="jenis_bahan" class="form-select" required>
                                <option value="">Pilih jenis bahan</option>
                                <option value="Bahan Pokok">Bahan Pokok</option>
                                <option value="Protein Hewani">Protein Hewani</option>
                                <option value="Protein Nabati">Protein Nabati</option>
                                <option value="Sayuran">Sayuran</option>
                                <option value="Bumbu / Lain-lain">Bumbu / Lain-lain</option>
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
