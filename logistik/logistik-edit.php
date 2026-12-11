<?php include '../koneksi.php'; include '../layout/header.php';

$id_form = mysqli_real_escape_string($koneksi, $_GET['id_form_logistik'] ?? '');

// Query Header
$header_query = "SELECT * FROM form_logistik WHERE id_form_logistik = '$id_form'";
$h = mysqli_fetch_assoc(mysqli_query($koneksi, $header_query));

if (!$h) {
    echo "<script>window.location='logistik-lihat.php';</script>";
    exit;
}

// Fetch all current detail rows
$details = mysqli_query($koneksi, "SELECT * FROM detail_logistik WHERE id_form_logistik = '$id_form'");
$detail_rows = [];
while($row = mysqli_fetch_assoc($details)) {
    $detail_rows[] = $row;
}

// Fetch materials catalog for select and JSON lookup
$q_bahan = mysqli_query($koneksi, "SELECT * FROM bahan ORDER BY nama_bahan ASC");
$bahan_arr = [];
$bahan_options = "";
while($b = mysqli_fetch_assoc($q_bahan)) {
    $bahan_arr[$b['id_bahan']] = [
        'nama' => $b['nama_bahan'],
        'jenis' => $b['jenis_bahan'],
        'satuan' => $b['satuan']
    ];
}
$bahan_json = json_encode($bahan_arr);

if(isset($_POST['simpan'])){
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_form']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_logistik']);
    $unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $pet = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan_umum']);

    if(empty($tgl) || empty($jenis) || empty($unit) || empty($pet)) {
        $error = "Semua field bertanda bintang wajib diisi!";
    } else {
        // Update Header
        $u_header = mysqli_query($koneksi, "UPDATE form_logistik SET tanggal_form='$tgl', jenis_logistik='$jenis', id_unit_dapur='$unit', id_petugas='$pet', keterangan_umum='$ket' WHERE id_form_logistik='$id_form'");
        
        if($u_header) {
            // Delete old details
            mysqli_query($koneksi, "DELETE FROM detail_logistik WHERE id_form_logistik='$id_form'");
            
            // Insert new details
            if(isset($_POST['id_bahan']) && is_array($_POST['id_bahan'])) {
                for($i = 0; $i < count($_POST['id_bahan']); $i++) {
                    $id_bahan = mysqli_real_escape_string($koneksi, $_POST['id_bahan'][$i]);
                    $masuk = (float)$_POST['jumlah_masuk'][$i];
                    $keluar = (float)$_POST['jumlah_keluar'][$i];
                    $stok = (float)$_POST['stok_akhir'][$i];
                    $ket_det = mysqli_real_escape_string($koneksi, $_POST['keterangan'][$i]);
                    
                    if(!empty($id_bahan)) {
                        mysqli_query($koneksi, "INSERT INTO detail_logistik (id_form_logistik, id_bahan, jumlah_masuk, jumlah_keluar, stok_akhir, keterangan) VALUES ('$id_form', '$id_bahan', $masuk, $keluar, $stok, '$ket_det')");
                    }
                }
            }
            echo "<script>window.location='logistik-detail.php?id_form_logistik=$id_form&status=success';</script>";
            exit;
        } else {
            $error = "Gagal memperbarui header: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-11">
        <div class="form-card mt-4">
            <div class="form-header">
                <h3 class="form-title">Edit Transaksi Logistik</h3>
                <a href="logistik-detail.php?id_form_logistik=<?= $h['id_form_logistik'] ?>" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post" onsubmit="return validateForm()">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <h5 class="fw-bold mb-3 text-secondary" style="font-size: 1rem; border-bottom: 1px solid #E2E8F0; padding-bottom: 10px;"><i class="bi bi-info-circle me-1"></i>Informasi Header</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Form <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_form" class="form-control" value="<?= $h['nomor_form'] ?>" readonly style="background:#F8FAFC; font-weight:bold;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Form <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_form" class="form-control" value="<?= $h['tanggal_form'] ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Jenis Logistik <span class="text-danger">*</span></label>
                            <select name="jenis_logistik" class="form-select" required>
                                <option value="Masuk" <?= $h['jenis_logistik'] == 'Masuk' ? 'selected' : '' ?>>Masuk (Penerimaan Bahan)</option>
                                <option value="Keluar" <?= $h['jenis_logistik'] == 'Keluar' ? 'selected' : '' ?>>Keluar (Pengeluaran Bahan)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit Dapur / SPPG <span class="text-danger">*</span></label>
                            <select name="id_unit_dapur" class="form-select" required>
                                <option value="">Pilih unit dapur / SPPG</option>
                                <?php 
                                $qu=mysqli_query($koneksi,"SELECT * FROM unit_dapur ORDER BY nama_unit_dapur ASC"); 
                                while($u=mysqli_fetch_assoc($qu)) {
                                    $sel = ($h['id_unit_dapur'] == $u['id_unit_dapur']) ? 'selected' : '';
                                    echo "<option value='{$u['id_unit_dapur']}' $sel>{$u['nama_unit_dapur']}</option>"; 
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Petugas <span class="text-danger">*</span></label>
                            <select name="id_petugas" class="form-select" required>
                                <option value="">Pilih petugas</option>
                                <?php 
                                $qp=mysqli_query($koneksi,"SELECT * FROM petugas ORDER BY nama_petugas ASC"); 
                                while($p=mysqli_fetch_assoc($qp)) {
                                    $sel = ($h['id_petugas'] == $p['id_petugas']) ? 'selected' : '';
                                    echo "<option value='{$p['id_petugas']}' $sel>{$p['nama_petugas']} - {$p['jabatan']}</option>"; 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Keterangan Umum (Opsional)</label>
                            <textarea name="keterangan_umum" class="form-control" rows="2"><?= htmlspecialchars($h['keterangan_umum']) ?></textarea>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0 text-secondary" style="font-size: 1.05rem;"><i class="bi bi-box-seam me-2"></i>Daftar Item Bahan</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary px-3" onclick="tambahBaris()"><i class="bi bi-plus-lg me-1"></i> Tambah Baris</button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered text-center align-middle" id="tabel-detail" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="4%">No</th>
                                    <th width="24%">Nama Bahan</th>
                                    <th width="14%">Jenis Bahan</th>
                                    <th width="10%">Satuan</th>
                                    <th width="11%">Jml Masuk</th>
                                    <th width="11%">Jml Keluar</th>
                                    <th width="11%">Stok Akhir</th>
                                    <th width="11%">Keterangan</th>
                                    <th width="4%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach($detail_rows as $row): 
                                ?>
                                <tr>
                                    <td class="baris-no"><?= $no++ ?></td>
                                    <td>
                                        <select name="id_bahan[]" class="form-select form-select-sm select-bahan" required onchange="handleBahanChange(this)">
                                            <option value="">-- Pilih Bahan --</option>
                                            <?php 
                                            foreach($bahan_arr as $bid => $binfo) {
                                                $sel = ($row['id_bahan'] == $bid) ? 'selected' : '';
                                                echo "<option value='$bid' $sel>{$binfo['nama']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm text-center jenis-bahan" value="<?= htmlspecialchars($bahan_arr[$row['id_bahan']]['jenis'] ?? '') ?>" readonly style="background:#F1F5F9;">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm text-center satuan-bahan" value="<?= htmlspecialchars($bahan_arr[$row['id_bahan']]['satuan'] ?? '') ?>" readonly style="background:#F1F5F9;">
                                    </td>
                                    <td>
                                        <input type="number" name="jumlah_masuk[]" class="form-control form-control-sm text-center" value="<?= (float)$row['jumlah_masuk'] ?>" min="0" step="any" required>
                                    </td>
                                    <td>
                                        <input type="number" name="jumlah_keluar[]" class="form-control form-control-sm text-center" value="<?= (float)$row['jumlah_keluar'] ?>" min="0" step="any" required>
                                    </td>
                                    <td>
                                        <input type="number" name="stok_akhir[]" class="form-control form-control-sm text-center" value="<?= (float)$row['stok_akhir'] ?>" min="0" step="any" required>
                                    </td>
                                    <td>
                                        <input type="text" name="keterangan[]" class="form-control form-control-sm" value="<?= htmlspecialchars($row['keterangan'] ?? '') ?>" placeholder="Opsional">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="hapusBaris(this)"><i class="bi bi-trash-fill" style="font-size:1.1rem;"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="form-footer">
                    <a href="logistik-detail.php?id_form_logistik=<?= $h['id_form_logistik'] ?>" class="btn btn-light px-4">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const bahanCatalog = <?= $bahan_json ?>;
let bahanOptions = "";
for (let bid in bahanCatalog) {
    bahanOptions += `<option value="${bid}">${bahanCatalog[bid].nama}</option>`;
}

function handleBahanChange(selectElement) {
    let tr = selectElement.closest('tr');
    let id_bahan = selectElement.value;
    let jenisInput = tr.querySelector('.jenis-bahan');
    let satuanInput = tr.querySelector('.satuan-bahan');
    
    if(id_bahan && bahanCatalog[id_bahan]) {
        jenisInput.value = bahanCatalog[id_bahan].jenis;
        satuanInput.value = bahanCatalog[id_bahan].satuan;
    } else {
        jenisInput.value = '';
        satuanInput.value = '';
    }
}

function tambahBaris() {
    let tbody = document.querySelector('#tabel-detail tbody');
    let rowCount = tbody.rows.length;
    let tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="baris-no">${rowCount + 1}</td>
        <td>
            <select name="id_bahan[]" class="form-select form-select-sm select-bahan" required onchange="handleBahanChange(this)">
                <option value="">-- Pilih Bahan --</option>
                ${bahanOptions}
            </select>
        </td>
        <td>
            <input type="text" class="form-control form-control-sm text-center jenis-bahan" readonly style="background:#F1F5F9;">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm text-center satuan-bahan" readonly style="background:#F1F5F9;">
        </td>
        <td>
            <input type="number" name="jumlah_masuk[]" class="form-control form-control-sm text-center" value="0" min="0" step="any" required>
        </td>
        <td>
            <input type="number" name="jumlah_keluar[]" class="form-control form-control-sm text-center" value="0" min="0" step="any" required>
        </td>
        <td>
            <input type="number" name="stok_akhir[]" class="form-control form-control-sm text-center" value="0" min="0" step="any" required>
        </td>
        <td>
            <input type="text" name="keterangan[]" class="form-control form-control-sm" placeholder="Opsional">
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="hapusBaris(this)"><i class="bi bi-trash-fill" style="font-size:1.1rem;"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    updateNomorBaris();
}

function hapusBaris(btn) {
    let tbody = document.querySelector('#tabel-detail tbody');
    if (tbody.rows.length > 1) {
        btn.closest('tr').remove();
        updateNomorBaris();
    } else {
        alert('Minimal harus ada 1 item bahan detail.');
    }
}

function updateNomorBaris() {
    let rows = document.querySelectorAll('#tabel-detail tbody tr');
    rows.forEach((row, index) => {
        row.querySelector('.baris-no').innerText = index + 1;
    });
}

function validateForm() {
    let selects = document.querySelectorAll('.select-bahan');
    let selectedValues = [];
    let hasDuplicate = false;
    
    selects.forEach(select => {
        if(select.value) {
            if(selectedValues.includes(select.value)) {
                hasDuplicate = true;
            } else {
                selectedValues.push(select.value);
            }
        }
    });
    
    if(hasDuplicate) {
        alert('Terdapat bahan yang duplikat pada detail transaksi. Harap periksa kembali!');
        return false;
    }
    
    if(selectedValues.length === 0) {
        alert('Harap pilih minimal satu bahan!');
        return false;
    }
    
    return true;
}
</script>

<?php include '../layout/footer.php'; ?>
