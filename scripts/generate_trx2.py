import os

BASE_DIR = r"C:\xampp\htdocs\SIMDAP-MBG"

def create_file(path, content):
    full_path = os.path.join(BASE_DIR, path)
    os.makedirs(os.path.dirname(full_path), exist_ok=True)
    with open(full_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Created: {path}")

def generate_buffer_stock():
    folder = "buffer-stock"
    
    # LIHAT HEADER
    lihat = """<?php include '../koneksi.php'; include '../header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Checklist Buffer Stock Harian</h2>
    <a href="buffer-stock-tambah.php" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Form</a>
</div>
<div class="card p-3">
    <table class="table table-bordered table-striped">
        <thead>
            <tr><th>No Form</th><th>Tanggal Cek</th><th>Petugas</th><th>Unit Dapur</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur FROM buffer_stock f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur ORDER BY f.created_at DESC");
            while($d = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                <td><?= $d['nomor_form'] ?></td>
                <td><?= date('d-m-Y', strtotime($d['tanggal_cek'])) ?></td>
                <td><?= $d['nama_petugas'] ?></td>
                <td><?= $d['nama_unit_dapur'] ?></td>
                <td>
                    <a href="buffer-stock-detail-lihat.php?id=<?= $d['id_buffer'] ?>" class="btn btn-sm btn-info text-white">Detail</a>
                    <a href="buffer-stock-ubah.php?id=<?= $d['id_buffer'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                    <a href="buffer-stock-cetak.php?id=<?= $d['id_buffer'] ?>" target="_blank" class="btn btn-sm btn-secondary">Cetak</a>
                    <a href="buffer-stock-hapus.php?id=<?= $d['id_buffer'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus form ini beserta detailnya?');">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../footer.php'; ?>"""

    # TAMBAH HEADER
    tambah = """<?php include '../koneksi.php'; include '../header.php';
if(isset($_POST['simpan'])){
    $id = 'BS'.time();
    $no = mysqli_real_escape_string($koneksi, $_POST['nomor_form']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_cek']);
    $pet = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan_umum']);
    mysqli_query($koneksi, "INSERT INTO buffer_stock (id_buffer, nomor_form, tanggal_cek, id_petugas, id_unit_dapur, keterangan_umum) VALUES ('$id', '$no', '$tgl', '$pet', '$unit', '$ket')");
    echo "<script>window.location='buffer-stock-detail-lihat.php?id=$id';</script>";
}
?>
<h2>Tambah Form Buffer Stock</h2>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        <div class="mb-3"><label>Nomor Form</label><input type="text" name="nomor_form" class="form-control" required></div>
        <div class="mb-3"><label>Tanggal Cek</label><input type="date" name="tanggal_cek" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
        <div class="mb-3"><label>Petugas</label>
            <select name="id_petugas" class="form-select" required>
                <option value="">Pilih Petugas</option>
                <?php $qp=mysqli_query($koneksi,"SELECT * FROM petugas"); while($p=mysqli_fetch_assoc($qp)) echo "<option value='{$p['id_petugas']}'>{$p['nama_petugas']}</option>"; ?>
            </select>
        </div>
        <div class="mb-3"><label>Unit Dapur</label>
            <select name="id_unit_dapur" class="form-select" required>
                <option value="">Pilih Unit Dapur</option>
                <?php $qu=mysqli_query($koneksi,"SELECT * FROM unit_dapur"); while($u=mysqli_fetch_assoc($qu)) echo "<option value='{$u['id_unit_dapur']}'>{$u['nama_unit_dapur']}</option>"; ?>
            </select>
        </div>
        <div class="mb-3"><label>Keterangan Umum</label><textarea name="keterangan_umum" class="form-control"></textarea></div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan & Lanjut ke Detail</button>
        <a href="buffer-stock-lihat.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # UBAH HEADER
    ubah = """<?php include '../koneksi.php'; include '../header.php';
$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM buffer_stock WHERE id_buffer='$id'"));
if(isset($_POST['simpan'])){
    $no = mysqli_real_escape_string($koneksi, $_POST['nomor_form']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_cek']);
    $pet = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan_umum']);
    mysqli_query($koneksi, "UPDATE buffer_stock SET nomor_form='$no', tanggal_cek='$tgl', id_petugas='$pet', id_unit_dapur='$unit', keterangan_umum='$ket' WHERE id_buffer='$id'");
    echo "<script>window.location='buffer-stock-lihat.php';</script>";
}
?>
<h2>Ubah Form Buffer Stock</h2>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        <div class="mb-3"><label>Nomor Form</label><input type="text" name="nomor_form" class="form-control" value="<?= $d['nomor_form'] ?>" required></div>
        <div class="mb-3"><label>Tanggal Cek</label><input type="date" name="tanggal_cek" class="form-control" value="<?= $d['tanggal_cek'] ?>" required></div>
        <div class="mb-3"><label>Petugas</label>
            <select name="id_petugas" class="form-select" required>
                <?php $qp=mysqli_query($koneksi,"SELECT * FROM petugas"); while($p=mysqli_fetch_assoc($qp)){ $s = $d['id_petugas']==$p['id_petugas']?"selected":""; echo "<option value='{$p['id_petugas']}' $s>{$p['nama_petugas']}</option>"; } ?>
            </select>
        </div>
        <div class="mb-3"><label>Unit Dapur</label>
            <select name="id_unit_dapur" class="form-select" required>
                <?php $qu=mysqli_query($koneksi,"SELECT * FROM unit_dapur"); while($u=mysqli_fetch_assoc($qu)){ $s = $d['id_unit_dapur']==$u['id_unit_dapur']?"selected":""; echo "<option value='{$u['id_unit_dapur']}' $s>{$u['nama_unit_dapur']}</option>"; } ?>
            </select>
        </div>
        <div class="mb-3"><label>Keterangan Umum</label><textarea name="keterangan_umum" class="form-control"><?= $d['keterangan_umum'] ?></textarea></div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="buffer-stock-lihat.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # HAPUS HEADER
    hapus = "<?php include '../koneksi.php'; mysqli_query($koneksi, 'DELETE FROM buffer_stock WHERE id_buffer=\"'.$_GET['id'].'\"'); header('Location: buffer-stock-lihat.php'); ?>"

    # LIHAT DETAIL
    detail_lihat = """<?php include '../koneksi.php'; include '../header.php'; 
$id = $_GET['id'];
$header = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur FROM buffer_stock f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur WHERE f.id_buffer='$id'"));
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Detail Buffer Stock: <?= $header['nomor_form'] ?></h2>
    <div>
        <a href="buffer-stock-lihat.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a href="buffer-stock-detail-tambah.php?id=<?= $id ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Bahan</a>
    </div>
</div>
<div class="card p-3 mb-4 bg-light">
    <div class="row">
        <div class="col-md-6">
            <strong>Tanggal Cek:</strong> <?= date('d-m-Y', strtotime($header['tanggal_cek'])) ?><br>
            <strong>Petugas:</strong> <?= $header['nama_petugas'] ?>
        </div>
        <div class="col-md-6">
            <strong>Unit Dapur:</strong> <?= $header['nama_unit_dapur'] ?><br>
            <strong>Keterangan:</strong> <?= $header['keterangan_umum'] ?>
        </div>
    </div>
</div>
<div class="card p-3">
    <table class="table table-bordered table-striped">
        <thead>
            <tr><th>No</th><th>Bahan</th><th>Satuan</th><th>Stok Saat Ini</th><th>Kebutuhan Harian</th><th>Cukup Untuk (Hari)</th><th>Status Stok</th><th>Keterangan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $no=1;
            $q = mysqli_query($koneksi, "SELECT d.*, b.nama_bahan, b.satuan FROM detail_buffer_stock d JOIN bahan b ON d.id_bahan=b.id_bahan WHERE d.id_buffer='$id'");
            while($d = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama_bahan'] ?></td>
                <td><?= $d['satuan'] ?></td>
                <td><?= $d['stok_saat_ini'] ?></td>
                <td><?= $d['kebutuhan_harian'] ?></td>
                <td><?= $d['cukup_untuk_hari'] ?></td>
                <td>
                    <?php 
                    $cls = 'bg-secondary';
                    if($d['status_stok']=='Aman') $cls='bg-success';
                    if($d['status_stok']=='Menipis') $cls='bg-warning text-dark';
                    if($d['status_stok']=='Kurang') $cls='bg-danger';
                    if($d['status_stok']=='Habis') $cls='bg-dark';
                    ?>
                    <span class="badge <?= $cls ?>"><?= $d['status_stok'] ?></span>
                </td>
                <td><?= $d['keterangan'] ?></td>
                <td>
                    <a href="buffer-stock-detail-ubah.php?id=<?= $id ?>&bahan=<?= $d['id_bahan'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                    <a href="buffer-stock-detail-hapus.php?id=<?= $id ?>&bahan=<?= $d['id_bahan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../footer.php'; ?>"""

    # TAMBAH DETAIL
    detail_tambah = """<?php include '../koneksi.php'; include '../header.php';
$id = $_GET['id'];
$err = "";
if(isset($_POST['simpan'])){
    $bahan = mysqli_real_escape_string($koneksi, $_POST['id_bahan']);
    $s = mysqli_real_escape_string($koneksi, $_POST['stok_saat_ini']);
    $k = mysqli_real_escape_string($koneksi, $_POST['kebutuhan_harian']);
    $c = mysqli_real_escape_string($koneksi, $_POST['cukup_untuk_hari']);
    $stat = mysqli_real_escape_string($koneksi, $_POST['status_stok']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    $cek = mysqli_query($koneksi, "SELECT * FROM detail_buffer_stock WHERE id_buffer='$id' AND id_bahan='$bahan'");
    if(mysqli_num_rows($cek) > 0){
        $err = "Bahan sudah ada di form ini!";
    } else {
        mysqli_query($koneksi, "INSERT INTO detail_buffer_stock (id_buffer, id_bahan, stok_saat_ini, kebutuhan_harian, cukup_untuk_hari, status_stok, keterangan) VALUES ('$id', '$bahan', '$s', '$k', '$c', '$stat', '$ket')");
        echo "<script>window.location='buffer-stock-detail-lihat.php?id=$id';</script>";
    }
}
?>
<h2>Tambah Detail Buffer Stock</h2>
<?php if($err) echo "<div class='alert alert-danger'>$err</div>"; ?>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        <div class="mb-3"><label>Bahan</label>
            <select name="id_bahan" class="form-select" required>
                <option value="">Pilih Bahan</option>
                <?php $qb=mysqli_query($koneksi,"SELECT * FROM bahan"); while($b=mysqli_fetch_assoc($qb)) echo "<option value='{$b['id_bahan']}'>{$b['nama_bahan']} ({$b['satuan']})</option>"; ?>
            </select>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3"><label>Stok Saat Ini</label><input type="number" step="0.01" name="stok_saat_ini" class="form-control" value="0" required></div>
            <div class="col-md-4 mb-3"><label>Kebutuhan Harian</label><input type="number" step="0.01" name="kebutuhan_harian" class="form-control" value="0" required></div>
            <div class="col-md-4 mb-3"><label>Cukup Untuk (Hari)</label><input type="number" name="cukup_untuk_hari" class="form-control" value="0" required></div>
        </div>
        <div class="mb-3"><label>Status Stok</label>
            <select name="status_stok" class="form-select" required>
                <option value="">Pilih Status</option>
                <option value="Aman">Aman</option>
                <option value="Menipis">Menipis</option>
                <option value="Kurang">Kurang</option>
                <option value="Habis">Habis</option>
            </select>
        </div>
        <div class="mb-3"><label>Keterangan</label><textarea name="keterangan" class="form-control"></textarea></div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="buffer-stock-detail-lihat.php?id=<?= $id ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # UBAH DETAIL
    detail_ubah = """<?php include '../koneksi.php'; include '../header.php';
$id = $_GET['id'];
$bahan = $_GET['bahan'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM detail_buffer_stock d JOIN bahan b ON d.id_bahan=b.id_bahan WHERE d.id_buffer='$id' AND d.id_bahan='$bahan'"));
if(isset($_POST['simpan'])){
    $s = mysqli_real_escape_string($koneksi, $_POST['stok_saat_ini']);
    $k = mysqli_real_escape_string($koneksi, $_POST['kebutuhan_harian']);
    $c = mysqli_real_escape_string($koneksi, $_POST['cukup_untuk_hari']);
    $stat = mysqli_real_escape_string($koneksi, $_POST['status_stok']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    mysqli_query($koneksi, "UPDATE detail_buffer_stock SET stok_saat_ini='$s', kebutuhan_harian='$k', cukup_untuk_hari='$c', status_stok='$stat', keterangan='$ket' WHERE id_buffer='$id' AND id_bahan='$bahan'");
    echo "<script>window.location='buffer-stock-detail-lihat.php?id=$id';</script>";
}
?>
<h2>Ubah Detail Buffer Stock</h2>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        <div class="mb-3"><label>Bahan</label><input type="text" class="form-control" value="<?= $d['nama_bahan'] ?>" readonly></div>
        <div class="row">
            <div class="col-md-4 mb-3"><label>Stok Saat Ini</label><input type="number" step="0.01" name="stok_saat_ini" class="form-control" value="<?= $d['stok_saat_ini'] ?>" required></div>
            <div class="col-md-4 mb-3"><label>Kebutuhan Harian</label><input type="number" step="0.01" name="kebutuhan_harian" class="form-control" value="<?= $d['kebutuhan_harian'] ?>" required></div>
            <div class="col-md-4 mb-3"><label>Cukup Untuk (Hari)</label><input type="number" name="cukup_untuk_hari" class="form-control" value="<?= $d['cukup_untuk_hari'] ?>" required></div>
        </div>
        <div class="mb-3"><label>Status Stok</label>
            <select name="status_stok" class="form-select" required>
                <option value="Aman" <?= $d['status_stok']=='Aman'?'selected':'' ?>>Aman</option>
                <option value="Menipis" <?= $d['status_stok']=='Menipis'?'selected':'' ?>>Menipis</option>
                <option value="Kurang" <?= $d['status_stok']=='Kurang'?'selected':'' ?>>Kurang</option>
                <option value="Habis" <?= $d['status_stok']=='Habis'?'selected':'' ?>>Habis</option>
            </select>
        </div>
        <div class="mb-3"><label>Keterangan</label><textarea name="keterangan" class="form-control"><?= $d['keterangan'] ?></textarea></div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="buffer-stock-detail-lihat.php?id=<?= $id ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # HAPUS DETAIL
    detail_hapus = "<?php include '../koneksi.php'; mysqli_query($koneksi, 'DELETE FROM detail_buffer_stock WHERE id_buffer=\"'.$_GET['id'].'\" AND id_bahan=\"'.$_GET['bahan'].'\"'); header('Location: buffer-stock-detail-lihat.php?id='.$_GET['id']); ?>"

    # CETAK
    cetak = """<?php include '../koneksi.php'; 
$id = $_GET['id'];
$header = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur FROM buffer_stock f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur WHERE f.id_buffer='$id'"));
?>
<!DOCTYPE html>
<html><head><title>Cetak Buffer Stock</title><style>body{font-family:sans-serif;} table{width:100%; border-collapse:collapse; margin-top:20px;} th,td{border:1px solid #000; padding:8px;} .ttd{width:100%; margin-top:50px;} .ttd td{border:none; text-align:center;}</style></head>
<body onload="window.print()">
    <h2 style="text-align:center">CHECKLIST BUFFER STOCK HARIAN</h2>
    <table style="border:none;">
        <tr><td style="border:none; width:150px;">Nomor Form</td><td style="border:none;">: <?= $header['nomor_form'] ?></td></tr>
        <tr><td style="border:none;">Tanggal Cek</td><td style="border:none;">: <?= date('d-m-Y', strtotime($header['tanggal_cek'])) ?></td></tr>
        <tr><td style="border:none;">Nama Petugas</td><td style="border:none;">: <?= $header['nama_petugas'] ?></td></tr>
        <tr><td style="border:none;">Nama Unit Dapur</td><td style="border:none;">: <?= $header['nama_unit_dapur'] ?></td></tr>
        <tr><td style="border:none;">Keterangan</td><td style="border:none;">: <?= $header['keterangan_umum'] ?></td></tr>
    </table>
    <table>
        <tr><th>No</th><th>Nama Bahan</th><th>Satuan</th><th>Stok Saat Ini</th><th>Kebutuhan Harian</th><th>Cukup Untuk (Hari)</th><th>Status Stok</th><th>Keterangan</th></tr>
        <?php $no=1; $q=mysqli_query($koneksi,"SELECT d.*, b.nama_bahan, b.satuan FROM detail_buffer_stock d JOIN bahan b ON d.id_bahan=b.id_bahan WHERE d.id_buffer='$id'"); while($d=mysqli_fetch_assoc($q)): ?>
        <tr><td><?= $no++ ?></td><td><?= $d['nama_bahan'] ?></td><td><?= $d['satuan'] ?></td><td><?= $d['stok_saat_ini'] ?></td><td><?= $d['kebutuhan_harian'] ?></td><td><?= $d['cukup_untuk_hari'] ?></td><td><?= $d['status_stok'] ?></td><td><?= $d['keterangan'] ?></td></tr>
        <?php endwhile; ?>
    </table>
    <table class="ttd">
        <tr><td width="50%">Petugas<br><br><br><br>( <?= $header['nama_petugas'] ?> )</td><td width="50%">Kepala Dapur/SPPG<br><br><br><br>( ............................... )</td></tr>
    </table>
</body></html>"""

    create_file(f"{folder}/buffer-stock-lihat.php", lihat)
    create_file(f"{folder}/buffer-stock-tambah.php", tambah)
    create_file(f"{folder}/buffer-stock-ubah.php", ubah)
    create_file(f"{folder}/buffer-stock-hapus.php", hapus)
    create_file(f"{folder}/buffer-stock-detail-lihat.php", detail_lihat)
    create_file(f"{folder}/buffer-stock-detail-tambah.php", detail_tambah)
    create_file(f"{folder}/buffer-stock-detail-ubah.php", detail_ubah)
    create_file(f"{folder}/buffer-stock-detail-hapus.php", detail_hapus)
    create_file(f"{folder}/buffer-stock-cetak.php", cetak)

def generate_laporan():
    folder = "laporan"
    
    # LAPORAN LOGISTIK
    laporan_logistik = """<?php include '../koneksi.php'; include '../header.php'; 
$where = "1=1";
if(isset($_GET['filter'])){
    if($_GET['tgl_awal']) $where .= " AND f.tanggal_form >= '".$_GET['tgl_awal']."'";
    if($_GET['tgl_akhir']) $where .= " AND f.tanggal_form <= '".$_GET['tgl_akhir']."'";
    if($_GET['id_unit_dapur']) $where .= " AND f.id_unit_dapur = '".$_GET['id_unit_dapur']."'";
    if($_GET['id_bahan']) $where .= " AND d.id_bahan = '".$_GET['id_bahan']."'";
}
?>
<h2>Laporan Logistik Masuk/Keluar</h2>
<div class="card p-3 mb-4">
    <form method="get" class="row g-3">
        <div class="col-md-2"><label>Tgl Awal</label><input type="date" name="tgl_awal" class="form-control" value="<?= $_GET['tgl_awal'] ?? '' ?>"></div>
        <div class="col-md-2"><label>Tgl Akhir</label><input type="date" name="tgl_akhir" class="form-control" value="<?= $_GET['tgl_akhir'] ?? '' ?>"></div>
        <div class="col-md-3"><label>Unit Dapur</label>
            <select name="id_unit_dapur" class="form-select">
                <option value="">Semua</option>
                <?php $qu=mysqli_query($koneksi,"SELECT * FROM unit_dapur"); while($u=mysqli_fetch_assoc($qu)){ $s=isset($_GET['id_unit_dapur'])&&$_GET['id_unit_dapur']==$u['id_unit_dapur']?"selected":""; echo "<option value='{$u['id_unit_dapur']}' $s>{$u['nama_unit_dapur']}</option>"; } ?>
            </select>
        </div>
        <div class="col-md-3"><label>Bahan</label>
            <select name="id_bahan" class="form-select">
                <option value="">Semua</option>
                <?php $qb=mysqli_query($koneksi,"SELECT * FROM bahan"); while($b=mysqli_fetch_assoc($qb)){ $s=isset($_GET['id_bahan'])&&$_GET['id_bahan']==$b['id_bahan']?"selected":""; echo "<option value='{$b['id_bahan']}' $s>{$b['nama_bahan']}</option>"; } ?>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="filter" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>
<div class="card p-3">
    <button onclick="window.print()" class="btn btn-secondary mb-3" style="width: 150px;"><i class="bi bi-printer"></i> Cetak</button>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr><th>Tgl Form</th><th>No Form</th><th>Petugas</th><th>Unit Dapur</th><th>Bahan</th><th>Jml Masuk</th><th>Jml Keluar</th><th>Stok Akhir</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur, d.*, b.nama_bahan FROM form_logistik f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur JOIN detail_logistik d ON f.id_logistik=d.id_logistik JOIN bahan b ON d.id_bahan=b.id_bahan WHERE $where ORDER BY f.tanggal_form DESC");
                while($d = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td><?= date('d-m-Y', strtotime($d['tanggal_form'])) ?></td>
                    <td><?= $d['nomor_form'] ?></td>
                    <td><?= $d['nama_petugas'] ?></td>
                    <td><?= $d['nama_unit_dapur'] ?></td>
                    <td><?= $d['nama_bahan'] ?></td>
                    <td><?= $d['jumlah_masuk'] ?></td>
                    <td><?= $d['jumlah_keluar'] ?></td>
                    <td><?= $d['stok_akhir'] ?></td>
                    <td><?= $d['keterangan'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../footer.php'; ?>"""

    # LAPORAN BUFFER STOCK
    laporan_buffer = """<?php include '../koneksi.php'; include '../header.php'; 
$where = "1=1";
if(isset($_GET['filter'])){
    if($_GET['tgl_awal']) $where .= " AND f.tanggal_cek >= '".$_GET['tgl_awal']."'";
    if($_GET['tgl_akhir']) $where .= " AND f.tanggal_cek <= '".$_GET['tgl_akhir']."'";
    if($_GET['id_unit_dapur']) $where .= " AND f.id_unit_dapur = '".$_GET['id_unit_dapur']."'";
    if($_GET['id_bahan']) $where .= " AND d.id_bahan = '".$_GET['id_bahan']."'";
    if($_GET['status_stok']) $where .= " AND d.status_stok = '".$_GET['status_stok']."'";
}
?>
<h2>Laporan Buffer Stock Harian</h2>
<div class="card p-3 mb-4">
    <form method="get" class="row g-2">
        <div class="col-md-2"><label>Tgl Awal</label><input type="date" name="tgl_awal" class="form-control" value="<?= $_GET['tgl_awal'] ?? '' ?>"></div>
        <div class="col-md-2"><label>Tgl Akhir</label><input type="date" name="tgl_akhir" class="form-control" value="<?= $_GET['tgl_akhir'] ?? '' ?>"></div>
        <div class="col-md-3"><label>Unit Dapur</label>
            <select name="id_unit_dapur" class="form-select">
                <option value="">Semua</option>
                <?php $qu=mysqli_query($koneksi,"SELECT * FROM unit_dapur"); while($u=mysqli_fetch_assoc($qu)){ $s=isset($_GET['id_unit_dapur'])&&$_GET['id_unit_dapur']==$u['id_unit_dapur']?"selected":""; echo "<option value='{$u['id_unit_dapur']}' $s>{$u['nama_unit_dapur']}</option>"; } ?>
            </select>
        </div>
        <div class="col-md-2"><label>Bahan</label>
            <select name="id_bahan" class="form-select">
                <option value="">Semua</option>
                <?php $qb=mysqli_query($koneksi,"SELECT * FROM bahan"); while($b=mysqli_fetch_assoc($qb)){ $s=isset($_GET['id_bahan'])&&$_GET['id_bahan']==$b['id_bahan']?"selected":""; echo "<option value='{$b['id_bahan']}' $s>{$b['nama_bahan']}</option>"; } ?>
            </select>
        </div>
        <div class="col-md-2"><label>Status</label>
            <select name="status_stok" class="form-select">
                <option value="">Semua</option>
                <option value="Aman" <?= isset($_GET['status_stok'])&&$_GET['status_stok']=='Aman'?'selected':'' ?>>Aman</option>
                <option value="Menipis" <?= isset($_GET['status_stok'])&&$_GET['status_stok']=='Menipis'?'selected':'' ?>>Menipis</option>
                <option value="Kurang" <?= isset($_GET['status_stok'])&&$_GET['status_stok']=='Kurang'?'selected':'' ?>>Kurang</option>
                <option value="Habis" <?= isset($_GET['status_stok'])&&$_GET['status_stok']=='Habis'?'selected':'' ?>>Habis</option>
            </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="submit" name="filter" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>
<div class="card p-3">
    <button onclick="window.print()" class="btn btn-secondary mb-3" style="width: 150px;"><i class="bi bi-printer"></i> Cetak</button>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr><th>Tgl Cek</th><th>No Form</th><th>Petugas</th><th>Unit Dapur</th><th>Bahan</th><th>Stok Kini</th><th>Kebutuhan</th><th>Cukup(Hr)</th><th>Status</th><th>Ket</th></tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur, d.*, b.nama_bahan FROM buffer_stock f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur JOIN detail_buffer_stock d ON f.id_buffer=d.id_buffer JOIN bahan b ON d.id_bahan=b.id_bahan WHERE $where ORDER BY f.tanggal_cek DESC");
                while($d = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td><?= date('d-m-Y', strtotime($d['tanggal_cek'])) ?></td>
                    <td><?= $d['nomor_form'] ?></td>
                    <td><?= $d['nama_petugas'] ?></td>
                    <td><?= $d['nama_unit_dapur'] ?></td>
                    <td><?= $d['nama_bahan'] ?></td>
                    <td><?= $d['stok_saat_ini'] ?></td>
                    <td><?= $d['kebutuhan_harian'] ?></td>
                    <td><?= $d['cukup_untuk_hari'] ?></td>
                    <td><?= $d['status_stok'] ?></td>
                    <td><?= $d['keterangan'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../footer.php'; ?>"""

    create_file(f"{folder}/laporan-logistik.php", laporan_logistik)
    create_file(f"{folder}/laporan-buffer-stock.php", laporan_buffer)

if __name__ == "__main__":
    generate_buffer_stock()
    generate_laporan()
    print("Buffer Stock & Laporan files created!")
