import os

BASE_DIR = r"C:\xampp\htdocs\SIMDAP-MBG"

def create_file(path, content):
    full_path = os.path.join(BASE_DIR, path)
    os.makedirs(os.path.dirname(full_path), exist_ok=True)
    with open(full_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Created: {path}")

def generate_logistik():
    folder = "logistik"
    
    # LIHAT HEADER
    lihat = """<?php include '../koneksi.php'; include '../header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Transaksi Logistik Masuk/Keluar</h2>
    <a href="logistik-tambah.php" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Form</a>
</div>
<div class="card p-3">
    <table class="table table-bordered table-striped">
        <thead>
            <tr><th>No Form</th><th>Tanggal</th><th>Petugas</th><th>Unit Dapur</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur FROM form_logistik f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur ORDER BY f.created_at DESC");
            while($d = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                <td><?= $d['nomor_form'] ?></td>
                <td><?= date('d-m-Y', strtotime($d['tanggal_form'])) ?></td>
                <td><?= $d['nama_petugas'] ?></td>
                <td><?= $d['nama_unit_dapur'] ?></td>
                <td>
                    <a href="logistik-detail-lihat.php?id=<?= $d['id_logistik'] ?>" class="btn btn-sm btn-info text-white">Detail</a>
                    <a href="logistik-ubah.php?id=<?= $d['id_logistik'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                    <a href="logistik-cetak.php?id=<?= $d['id_logistik'] ?>" target="_blank" class="btn btn-sm btn-secondary">Cetak</a>
                    <a href="logistik-hapus.php?id=<?= $d['id_logistik'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus form ini beserta detailnya?');">Hapus</a>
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
    $id = 'LOG'.time();
    $no = mysqli_real_escape_string($koneksi, $_POST['nomor_form']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_form']);
    $pet = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan_umum']);
    mysqli_query($koneksi, "INSERT INTO form_logistik (id_logistik, nomor_form, tanggal_form, id_petugas, id_unit_dapur, keterangan_umum) VALUES ('$id', '$no', '$tgl', '$pet', '$unit', '$ket')");
    echo "<script>window.location='logistik-detail-lihat.php?id=$id';</script>";
}
?>
<h2>Tambah Form Logistik</h2>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        <div class="mb-3"><label>Nomor Form</label><input type="text" name="nomor_form" class="form-control" required></div>
        <div class="mb-3"><label>Tanggal</label><input type="date" name="tanggal_form" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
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
        <a href="logistik-lihat.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # UBAH HEADER
    ubah = """<?php include '../koneksi.php'; include '../header.php';
$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM form_logistik WHERE id_logistik='$id'"));
if(isset($_POST['simpan'])){
    $no = mysqli_real_escape_string($koneksi, $_POST['nomor_form']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_form']);
    $pet = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
    $unit = mysqli_real_escape_string($koneksi, $_POST['id_unit_dapur']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan_umum']);
    mysqli_query($koneksi, "UPDATE form_logistik SET nomor_form='$no', tanggal_form='$tgl', id_petugas='$pet', id_unit_dapur='$unit', keterangan_umum='$ket' WHERE id_logistik='$id'");
    echo "<script>window.location='logistik-lihat.php';</script>";
}
?>
<h2>Ubah Form Logistik</h2>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        <div class="mb-3"><label>Nomor Form</label><input type="text" name="nomor_form" class="form-control" value="<?= $d['nomor_form'] ?>" required></div>
        <div class="mb-3"><label>Tanggal</label><input type="date" name="tanggal_form" class="form-control" value="<?= $d['tanggal_form'] ?>" required></div>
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
        <a href="logistik-lihat.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # HAPUS HEADER
    hapus = "<?php include '../koneksi.php'; mysqli_query($koneksi, 'DELETE FROM form_logistik WHERE id_logistik=\"'.$_GET['id'].'\"'); header('Location: logistik-lihat.php'); ?>"

    # LIHAT DETAIL
    detail_lihat = """<?php include '../koneksi.php'; include '../header.php'; 
$id = $_GET['id'];
$header = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur FROM form_logistik f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur WHERE f.id_logistik='$id'"));
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Detail Logistik: <?= $header['nomor_form'] ?></h2>
    <div>
        <a href="logistik-lihat.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a href="logistik-detail-tambah.php?id=<?= $id ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Bahan</a>
    </div>
</div>
<div class="card p-3 mb-4 bg-light">
    <div class="row">
        <div class="col-md-6">
            <strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($header['tanggal_form'])) ?><br>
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
            <tr><th>No</th><th>Bahan</th><th>Satuan</th><th>Jml Masuk</th><th>Jml Keluar</th><th>Stok Akhir</th><th>Keterangan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $no=1;
            $q = mysqli_query($koneksi, "SELECT d.*, b.nama_bahan, b.satuan FROM detail_logistik d JOIN bahan b ON d.id_bahan=b.id_bahan WHERE d.id_logistik='$id'");
            while($d = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama_bahan'] ?></td>
                <td><?= $d['satuan'] ?></td>
                <td><?= $d['jumlah_masuk'] ?></td>
                <td><?= $d['jumlah_keluar'] ?></td>
                <td><?= $d['stok_akhir'] ?></td>
                <td><?= $d['keterangan'] ?></td>
                <td>
                    <a href="logistik-detail-ubah.php?id=<?= $id ?>&bahan=<?= $d['id_bahan'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                    <a href="logistik-detail-hapus.php?id=<?= $id ?>&bahan=<?= $d['id_bahan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?');">Hapus</a>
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
    $m = mysqli_real_escape_string($koneksi, $_POST['jumlah_masuk']);
    $k = mysqli_real_escape_string($koneksi, $_POST['jumlah_keluar']);
    $s = mysqli_real_escape_string($koneksi, $_POST['stok_akhir']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    $cek = mysqli_query($koneksi, "SELECT * FROM detail_logistik WHERE id_logistik='$id' AND id_bahan='$bahan'");
    if(mysqli_num_rows($cek) > 0){
        $err = "Bahan sudah ada di form ini!";
    } else {
        mysqli_query($koneksi, "INSERT INTO detail_logistik (id_logistik, id_bahan, jumlah_masuk, jumlah_keluar, stok_akhir, keterangan) VALUES ('$id', '$bahan', '$m', '$k', '$s', '$ket')");
        echo "<script>window.location='logistik-detail-lihat.php?id=$id';</script>";
    }
}
?>
<h2>Tambah Detail Bahan</h2>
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
            <div class="col-md-4 mb-3"><label>Jumlah Masuk</label><input type="number" step="0.01" name="jumlah_masuk" class="form-control" value="0" required></div>
            <div class="col-md-4 mb-3"><label>Jumlah Keluar</label><input type="number" step="0.01" name="jumlah_keluar" class="form-control" value="0" required></div>
            <div class="col-md-4 mb-3"><label>Stok Akhir</label><input type="number" step="0.01" name="stok_akhir" class="form-control" value="0" required></div>
        </div>
        <div class="mb-3"><label>Keterangan</label><textarea name="keterangan" class="form-control"></textarea></div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="logistik-detail-lihat.php?id=<?= $id ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # UBAH DETAIL
    detail_ubah = """<?php include '../koneksi.php'; include '../header.php';
$id = $_GET['id'];
$bahan = $_GET['bahan'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM detail_logistik d JOIN bahan b ON d.id_bahan=b.id_bahan WHERE d.id_logistik='$id' AND d.id_bahan='$bahan'"));
if(isset($_POST['simpan'])){
    $m = mysqli_real_escape_string($koneksi, $_POST['jumlah_masuk']);
    $k = mysqli_real_escape_string($koneksi, $_POST['jumlah_keluar']);
    $s = mysqli_real_escape_string($koneksi, $_POST['stok_akhir']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    mysqli_query($koneksi, "UPDATE detail_logistik SET jumlah_masuk='$m', jumlah_keluar='$k', stok_akhir='$s', keterangan='$ket' WHERE id_logistik='$id' AND id_bahan='$bahan'");
    echo "<script>window.location='logistik-detail-lihat.php?id=$id';</script>";
}
?>
<h2>Ubah Detail Bahan</h2>
<div class="card p-4 mt-3" style="max-width: 600px;">
    <form method="post">
        <div class="mb-3"><label>Bahan</label><input type="text" class="form-control" value="<?= $d['nama_bahan'] ?>" readonly></div>
        <div class="row">
            <div class="col-md-4 mb-3"><label>Jumlah Masuk</label><input type="number" step="0.01" name="jumlah_masuk" class="form-control" value="<?= $d['jumlah_masuk'] ?>" required></div>
            <div class="col-md-4 mb-3"><label>Jumlah Keluar</label><input type="number" step="0.01" name="jumlah_keluar" class="form-control" value="<?= $d['jumlah_keluar'] ?>" required></div>
            <div class="col-md-4 mb-3"><label>Stok Akhir</label><input type="number" step="0.01" name="stok_akhir" class="form-control" value="<?= $d['stok_akhir'] ?>" required></div>
        </div>
        <div class="mb-3"><label>Keterangan</label><textarea name="keterangan" class="form-control"><?= $d['keterangan'] ?></textarea></div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="logistik-detail-lihat.php?id=<?= $id ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>"""

    # HAPUS DETAIL
    detail_hapus = "<?php include '../koneksi.php'; mysqli_query($koneksi, 'DELETE FROM detail_logistik WHERE id_logistik=\"'.$_GET['id'].'\" AND id_bahan=\"'.$_GET['bahan'].'\"'); header('Location: logistik-detail-lihat.php?id='.$_GET['id']); ?>"

    # CETAK
    cetak = """<?php include '../koneksi.php'; 
$id = $_GET['id'];
$header = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT f.*, p.nama_petugas, u.nama_unit_dapur FROM form_logistik f JOIN petugas p ON f.id_petugas=p.id_petugas JOIN unit_dapur u ON f.id_unit_dapur=u.id_unit_dapur WHERE f.id_logistik='$id'"));
?>
<!DOCTYPE html>
<html><head><title>Cetak Logistik</title><style>body{font-family:sans-serif;} table{width:100%; border-collapse:collapse; margin-top:20px;} th,td{border:1px solid #000; padding:8px;} .ttd{width:100%; margin-top:50px;} .ttd td{border:none; text-align:center;}</style></head>
<body onload="window.print()">
    <h2 style="text-align:center">FORM LOGISTIK MASUK/KELUAR</h2>
    <table style="border:none;">
        <tr><td style="border:none; width:150px;">Nomor Form</td><td style="border:none;">: <?= $header['nomor_form'] ?></td></tr>
        <tr><td style="border:none;">Tanggal Form</td><td style="border:none;">: <?= date('d-m-Y', strtotime($header['tanggal_form'])) ?></td></tr>
        <tr><td style="border:none;">Nama Petugas</td><td style="border:none;">: <?= $header['nama_petugas'] ?></td></tr>
        <tr><td style="border:none;">Nama Unit Dapur</td><td style="border:none;">: <?= $header['nama_unit_dapur'] ?></td></tr>
        <tr><td style="border:none;">Keterangan</td><td style="border:none;">: <?= $header['keterangan_umum'] ?></td></tr>
    </table>
    <table>
        <tr><th>No</th><th>Nama Bahan</th><th>Satuan</th><th>Jumlah Masuk</th><th>Jumlah Keluar</th><th>Stok Akhir</th><th>Keterangan</th></tr>
        <?php $no=1; $q=mysqli_query($koneksi,"SELECT d.*, b.nama_bahan, b.satuan FROM detail_logistik d JOIN bahan b ON d.id_bahan=b.id_bahan WHERE d.id_logistik='$id'"); while($d=mysqli_fetch_assoc($q)): ?>
        <tr><td><?= $no++ ?></td><td><?= $d['nama_bahan'] ?></td><td><?= $d['satuan'] ?></td><td><?= $d['jumlah_masuk'] ?></td><td><?= $d['jumlah_keluar'] ?></td><td><?= $d['stok_akhir'] ?></td><td><?= $d['keterangan'] ?></td></tr>
        <?php endwhile; ?>
    </table>
    <table class="ttd">
        <tr><td width="50%">Petugas<br><br><br><br>( <?= $header['nama_petugas'] ?> )</td><td width="50%">Kepala Dapur/SPPG<br><br><br><br>( ............................... )</td></tr>
    </table>
</body></html>"""

    create_file(f"{folder}/logistik-lihat.php", lihat)
    create_file(f"{folder}/logistik-tambah.php", tambah)
    create_file(f"{folder}/logistik-ubah.php", ubah)
    create_file(f"{folder}/logistik-hapus.php", hapus)
    create_file(f"{folder}/logistik-detail-lihat.php", detail_lihat)
    create_file(f"{folder}/logistik-detail-tambah.php", detail_tambah)
    create_file(f"{folder}/logistik-detail-ubah.php", detail_ubah)
    create_file(f"{folder}/logistik-detail-hapus.php", detail_hapus)
    create_file(f"{folder}/logistik-cetak.php", cetak)

if __name__ == "__main__":
    generate_logistik()
    print("Logistik files created!")
