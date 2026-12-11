<?php include '../koneksi.php'; include '../layout/header.php';

function generateNomorLogistik($koneksi) {
    $tahun = date('Y');
    $prefix = "LGK-" . $tahun . "-";
    $q = mysqli_query($koneksi, "SELECT nomor_form FROM form_logistik WHERE nomor_form LIKE '$prefix%' ORDER BY nomor_form DESC LIMIT 1");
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

$nomor_otomatis = generateNomorLogistik($koneksi);

if(isset($_POST['lanjut'])){
    $no = mysqli_real_escape_string($koneksi, $_POST['nomor_form']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_form']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_logistik']);
    $unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $pet = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan_umum']);

    // Check if fields are empty
    if(empty($no) || empty($tgl) || empty($jenis) || empty($unit) || empty($pet)) {
        $error = "Semua field bertanda bintang wajib diisi!";
    } else {
        // Save header
        $q = mysqli_query($koneksi, "INSERT INTO form_logistik (nomor_form, tanggal_form, jenis_logistik, id_unit_dapur, id_petugas, keterangan_umum) VALUES ('$no', '$tgl', '$jenis', '$unit', '$pet', '$ket')");
        if($q){
            $id_baru = mysqli_insert_id($koneksi);
            echo "<script>window.location='logistik-detail-tambah.php?id_form_logistik=$id_baru';</script>";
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
                <h3 class="form-title">Tambah Logistik Masuk/Keluar (Header)</h3>
                <a href="logistik-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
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
                            <label class="form-label">Tanggal Form <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_form" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Jenis Logistik <span class="text-danger">*</span></label>
                            <select name="jenis_logistik" class="form-select" required>
                                <option value="Masuk">Masuk (Penerimaan Bahan)</option>
                                <option value="Keluar">Keluar (Pengeluaran Bahan)</option>
                            </select>
                        </div>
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
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Petugas <span class="text-danger">*</span></label>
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
                        <div class="col-md-6">
                            <label class="form-label">Keterangan Umum (Opsional)</label>
                            <textarea name="keterangan_umum" class="form-control" rows="2" placeholder="Contoh: Penerimaan bahan dari pemasok rutin"></textarea>
                        </div>
                    </div>
                </div>
                <div class="form-footer">
                    <a href="logistik-lihat.php" class="btn btn-light px-4">Batal</a>
                    <button type="submit" name="lanjut" class="btn btn-primary px-4"><i class="bi bi-arrow-right-short me-1"></i> Lanjut ke Detail</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
