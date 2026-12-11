<?php include '../koneksi.php'; include '../layout/header.php';

function generateNomorBuffer($koneksi) {
    $tahun = date('Y');
    $prefix = "BUF-" . $tahun . "-";
    $q = mysqli_query($koneksi, "SELECT nomor_form FROM buffer_stock WHERE nomor_form LIKE '$prefix%' ORDER BY nomor_form DESC LIMIT 1");
    if (mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        $last = $row['nomor_form'];
        $num = (int)substr($last, 9);
        $next = $num + 1;
    } else {
        $next = 1;
    }
    return $prefix . str_pad($next, 5, '0', STR_PAD_LEFT);
}

$nomor_otomatis = generateNomorBuffer($koneksi);

if(isset($_POST['lanjut'])){
    $no = mysqli_real_escape_string($koneksi, $_POST['nomor_form']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_cek']);
    $unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $pet = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan_umum']);

    if(empty($no) || empty($tgl) || empty($unit) || empty($pet)) {
        $error = "Semua field bertanda bintang wajib diisi!";
    } else {
        // Save header
        $q = mysqli_query($koneksi, "INSERT INTO buffer_stock (nomor_form, tanggal_cek, id_unit_dapur, id_petugas, keterangan_umum) VALUES ('$no', '$tgl', '$unit', '$pet', '$ket')");
        if($q){
            $id_baru = mysqli_insert_id($koneksi);
            echo "<script>window.location='buffer-stock-detail-tambah.php?id_buffer=$id_baru';</script>";
            exit;
        } else {
            $error = "Gagal menyimpan data header: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="form-card mt-4">
            <div class="form-header">
                <h3 class="form-title">Tambah Checklist Buffer Stock (Header)</h3>
                <a href="buffer-stock-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Form <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_form" class="form-control" value="<?= $nomor_otomatis ?>" readonly style="background:#F8FAFC; font-weight:bold;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Cek <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_cek" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Unit Dapur / SPPG <span class="text-danger">*</span></label>
                            <select name="id_unit_dapur" class="form-select" required>
                                <option value="">Pilih unit dapur / SPPG</option>
                                <?php 
                                $qu=mysqli_query($koneksi,"SELECT * FROM unit_dapur ORDER BY nama_unit_dapur ASC"); 
                                while($u=mysqli_fetch_assoc($qu)) {
                                    echo "<option value='{$u['id_unit_dapur']}'>{$u['nama_unit_dapur']}</option>"; 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Petugas Pemeriksa <span class="text-danger">*</span></label>
                            <select name="id_petugas" class="form-select" required>
                                <option value="">Pilih petugas</option>
                                <?php 
                                $qp=mysqli_query($koneksi,"SELECT * FROM petugas ORDER BY nama_petugas ASC"); 
                                while($p=mysqli_fetch_assoc($qp)) {
                                    echo "<option value='{$p['id_petugas']}'>{$p['nama_petugas']} - {$p['jabatan']}</option>"; 
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Keterangan Umum (Opsional)</label>
                        <textarea name="keterangan_umum" class="form-control" rows="2" placeholder="Catatan umum terkait kondisi stok buffer hari ini"></textarea>
                    </div>
                </div>
                <div class="form-footer">
                    <a href="buffer-stock-lihat.php" class="btn btn-light px-4">Batal</a>
                    <button type="submit" name="lanjut" class="btn btn-primary px-4"><i class="bi bi-arrow-right-short me-1"></i> Lanjut ke Detail</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
