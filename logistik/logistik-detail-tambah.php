<?php include '../koneksi.php'; include '../layout/header.php';

$id_form = mysqli_real_escape_string($koneksi, $_GET['id_form_logistik'] ?? '');
$header = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT f.*, u.nama_unit_dapur, p.nama_petugas 
    FROM form_logistik f
    JOIN unit_dapur u ON f.id_unit_dapur = u.id_unit_dapur
    JOIN petugas p ON f.id_petugas = p.id_petugas
    WHERE f.id_form_logistik = '$id_form'
"));

if(!$header) {
    echo "<script>window.location='logistik-lihat.php';</script>";
    exit;
}

// Fetch materials catalog for select and AJAX lookup
$q_bahan = mysqli_query($koneksi, "SELECT * FROM bahan ORDER BY nama_bahan ASC");
$bahan_arr = [];
$bahan_options = "";
while($b = mysqli_fetch_assoc($q_bahan)) {
    $bahan_arr[$b['id_bahan']] = [
        'nama' => $b['nama_bahan'],
        'jenis' => $b['jenis_bahan'],
        'satuan' => $b['satuan']
    ];
    $bahan_options .= "<option value='{$b['id_bahan']}'>{$b['nama_bahan']}</option>";
}
$bahan_json = json_encode($bahan_arr);

if(isset($_POST['simpan'])){
    if(isset($_POST['id_bahan']) && is_array($_POST['id_bahan']) && count($_POST['id_bahan']) > 0) {
        $has_valid_item = false;
        
        // Remove existing details first if any (for safety)
        mysqli_query($koneksi, "DELETE FROM detail_logistik WHERE id_form_logistik = '$id_form'");
        
        for($i = 0; $i < count($_POST['id_bahan']); $i++) {
            $id_bahan = mysqli_real_escape_string($koneksi, $_POST['id_bahan'][$i]);
            $masuk = (float)$_POST['jumlah_masuk'][$i];
            $keluar = (float)$_POST['jumlah_keluar'][$i];
            $stok = (float)$_POST['stok_akhir'][$i];
            $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan'][$i]);
            
            if(!empty($id_bahan)) {
                $q_ins = mysqli_query($koneksi, "INSERT INTO detail_logistik (id_form_logistik, id_bahan, jumlah_masuk, jumlah_keluar, stok_akhir, keterangan) VALUES ('$id_form', '$id_bahan', $masuk, $keluar, $stok, '$ket')");
                if($q_ins) {
                    $has_valid_item = true;
                }
            }
        }
        
        if($has_valid_item) {
            echo "<script>window.location='logistik-lihat.php?status=success';</script>";
            exit;
        } else {
            $error = "Minimal harus menambahkan satu baris bahan yang valid!";
        }
    } else {
        $error = "Belum ada baris bahan yang ditambahkan!";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-11">
        <div class="form-card mt-4">
            <div class="form-header">
                <h3 class="form-title">Input Detail Logistik Masuk/Keluar</h3>
                <a href="logistik-lihat.php" class="text-muted text-decoration-none"><i class="bi bi-x-lg"></i></a>
            </div>
            <form method="post" onsubmit="return validateForm()">
                <div class="form-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <!-- Header Info Card -->
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body py-3 px-4 row g-3">
                            <div class="col-md-3 col-sm-6">
                                <small class="text-muted d-block">Nomor Form</small>
                                <span class="fw-bold text-primary" style="font-size: 1.1rem;"><?= $header['nomor_form'] ?></span>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <small class="text-muted d-block">Tanggal Form</small>
                                <span class="fw-semibold"><?= date('d M Y', strtotime($header['tanggal_form'])) ?></span>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <small class="text-muted d-block">Jenis Logistik</small>
                                <span class="badge bg-primary"><?= $header['jenis_logistik'] ?></span>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <small class="text-muted d-block">Unit Dapur & Petugas</small>
                                <span class="fw-semibold d-block text-truncate" title="<?= $header['nama_unit_dapur'] ?>"><?= $header['nama_unit_dapur'] ?></span>
                                <span class="text-muted small"><?= $header['nama_petugas'] ?></span>
                            </div>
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
                                <!-- Baris Pertama Default -->
                                <tr>
                                    <td class="baris-no">1</td>
                                    <td>
                                        <select name="id_bahan[]" class="form-select form-select-sm select-bahan" required onchange="handleBahanChange(this)">
                                            <option value="">-- Pilih Bahan --</option>
                                            <?= $bahan_options ?>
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
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="form-footer">
                    <a href="logistik-lihat.php" class="btn btn-light px-4">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-success px-4"><i class="bi bi-check-circle me-1"></i> Simpan Detail</button>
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
