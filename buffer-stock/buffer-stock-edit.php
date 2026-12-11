<?php include '../koneksi.php'; include '../layout/header.php';

$id_buffer = mysqli_real_escape_string($koneksi, $_GET['id_buffer'] ?? '');

// Query Header
$header_query = "SELECT * FROM buffer_stock WHERE id_buffer = '$id_buffer'";
$h = mysqli_fetch_assoc(mysqli_query($koneksi, $header_query));

if (!$h) {
    echo "<script>window.location='buffer-stock-lihat.php';</script>";
    exit;
}

// Fetch all current detail rows
$details = mysqli_query($koneksi, "SELECT * FROM detail_buffer_stock WHERE id_buffer = '$id_buffer'");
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
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_cek']);
    $unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $pet = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan_umum']);

    if(empty($tgl) || empty($unit) || empty($pet)) {
        $error = "Semua field bertanda bintang wajib diisi!";
    } else {
        // Update Header
        $u_header = mysqli_query($koneksi, "UPDATE buffer_stock SET tanggal_cek='$tgl', id_unit_dapur='$unit', id_petugas='$pet', keterangan_umum='$ket' WHERE id_buffer='$id_buffer'");
        
        if($u_header) {
            // Delete old details
            mysqli_query($koneksi, "DELETE FROM detail_buffer_stock WHERE id_buffer='$id_buffer'");
            
            // Insert new details
            if(isset($_POST['id_bahan']) && is_array($_POST['id_bahan'])) {
                for($i = 0; $i < count($_POST['id_bahan']); $i++) {
                    $id_bahan = mysqli_real_escape_string($koneksi, $_POST['id_bahan'][$i]);
                    $stok = (float)$_POST['stok_saat_ini'][$i];
                    $kebutuhan = (float)$_POST['kebutuhan_harian'][$i];
                    $cukup = (int)$_POST['cukup_untuk_hari'][$i];
                    $status_stok = mysqli_real_escape_string($koneksi, $_POST['status_stok'][$i]);
                    $ket_det = mysqli_real_escape_string($koneksi, $_POST['keterangan'][$i]);
                    
                    if(!empty($id_bahan)) {
                        mysqli_query($koneksi, "INSERT INTO detail_buffer_stock (id_buffer, id_bahan, stok_saat_ini, kebutuhan_harian, cukup_untuk_hari, status_stok, keterangan) VALUES ('$id_buffer', '$id_bahan', $stok, $kebutuhan, $cukup, '$status_stok', '$ket_det')");
                    }
                }
            }
            echo "<script>window.location='buffer-stock-detail.php?id_buffer=$id_buffer&status=success';</script>";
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
                <h3 class="form-title">Edit Checklist Buffer Stock</h3>
                <a href="buffer-stock-detail.php?id_buffer=<?= $h['id_buffer'] ?>" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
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
                            <label class="form-label">Tanggal Cek <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_cek" class="form-control" value="<?= $h['tanggal_cek'] ?>" required>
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
                                    $sel = ($h['id_unit_dapur'] == $u['id_unit_dapur']) ? 'selected' : '';
                                    echo "<option value='{$u['id_unit_dapur']}' $sel>{$u['nama_unit_dapur']}</option>"; 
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
                                    $sel = ($h['id_petugas'] == $p['id_petugas']) ? 'selected' : '';
                                    echo "<option value='{$p['id_petugas']}' $sel>{$p['nama_petugas']} - {$p['jabatan']}</option>"; 
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Keterangan Umum (Opsional)</label>
                        <textarea name="keterangan_umum" class="form-control" rows="2"><?= htmlspecialchars($h['keterangan_umum']) ?></textarea>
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
                                    <th width="9%">Satuan</th>
                                    <th width="11%">Stok Saat Ini</th>
                                    <th width="11%">Kebutuhan Harian</th>
                                    <th width="11%">Cukup Untuk Hari</th>
                                    <th width="11%">Status Stok</th>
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
                                        <input type="number" name="stok_saat_ini[]" class="form-control form-control-sm text-center stok-ini" value="<?= (float)$row['stok_saat_ini'] ?>" min="0" step="any" required onkeyup="hitungHari(this)" onchange="hitungHari(this)">
                                    </td>
                                    <td>
                                        <input type="number" name="kebutuhan_harian[]" class="form-control form-control-sm text-center kebut-hari" value="<?= (float)$row['kebutuhan_harian'] ?>" min="0.01" step="any" required onkeyup="hitungHari(this)" onchange="hitungHari(this)">
                                    </td>
                                    <td>
                                        <input type="number" name="cukup_untuk_hari[]" class="form-control form-control-sm text-center cukup-hari" value="<?= (int)$row['cukup_untuk_hari'] ?>" readonly style="background:#F1F5F9; font-weight:bold;">
                                    </td>
                                    <td>
                                        <select name="status_stok[]" class="form-select form-select-sm status-stok" required>
                                            <option value="AMAN" <?= $row['status_stok'] == 'AMAN' ? 'selected' : '' ?>>AMAN</option>
                                            <option value="MENIPIS" <?= $row['status_stok'] == 'MENIPIS' ? 'selected' : '' ?>>MENIPIS</option>
                                            <option value="KURANG" <?= $row['status_stok'] == 'KURANG' ? 'selected' : '' ?>>KURANG</option>
                                        </select>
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
                    <a href="buffer-stock-detail.php?id_buffer=<?= $h['id_buffer'] ?>" class="btn btn-light px-4">Batal</a>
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
    hitungHari(selectElement);
}

function hitungHari(inputElement) {
    let tr = inputElement.closest('tr');
    let stok = parseFloat(tr.querySelector('.stok-ini').value) || 0;
    let kebutuhan = parseFloat(tr.querySelector('.kebut-hari').value) || 0;
    let cukupInput = tr.querySelector('.cukup-hari');
    let statusSelect = tr.querySelector('.status-stok');
    
    let cukup = 0;
    if(kebutuhan > 0) {
        cukup = Math.floor(stok / kebutuhan);
    }
    cukupInput.value = cukup;
    
    // Auto status
    if (stok === 0 || cukup < 1) {
        statusSelect.value = 'KURANG';
    } else if (cukup >= 1 && cukup <= 3) {
        statusSelect.value = 'MENIPIS';
    } else {
        statusSelect.value = 'AMAN';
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
            <input type="number" name="stok_saat_ini[]" class="form-control form-control-sm text-center stok-ini" value="0" min="0" step="any" required onkeyup="hitungHari(this)" onchange="hitungHari(this)">
        </td>
        <td>
            <input type="number" name="kebutuhan_harian[]" class="form-control form-control-sm text-center kebut-hari" value="0" min="0.01" step="any" required onkeyup="hitungHari(this)" onchange="hitungHari(this)">
        </td>
        <td>
            <input type="number" name="cukup_untuk_hari[]" class="form-control form-control-sm text-center cukup-hari" value="0" readonly style="background:#F1F5F9; font-weight:bold;">
        </td>
        <td>
            <select name="status_stok[]" class="form-select form-select-sm status-stok" required>
                <option value="AMAN">AMAN</option>
                <option value="MENIPIS">MENIPIS</option>
                <option value="KURANG">KURANG</option>
            </select>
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
        alert('Terdapat bahan yang duplikat pada detail checklist. Harap periksa kembali!');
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
