<?php include '../config/koneksi.php'; ?>
<?php
$id = (int) $_GET['id'];
$kamar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kamar WHERE id_kamar=$id"));
if (!$kamar) { header("Location: /pet-hotel/kamar/index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomor  = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
    $tipe   = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga  = (float) $_POST['harga_per_malam'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "UPDATE kamar SET nomor_kamar='$nomor', tipe='$tipe',
                         harga_per_malam='$harga', status='$status'
                         WHERE id_kamar=$id");
    header("Location: /pet-hotel/kamar/index.php?msg=Kamar berhasil diupdate");
    exit;
}
?>
<?php include '../index.php'; ?>
<div class="container">
    <div class="page-header">
        <h2>Edit Kamar</h2>
        <a href="/pet-hotel/kamar/index.php" class="btn btn-primary">← Kembali</a>
    </div>
    <div class="form-box">
        <form method="POST">
            <div class="form-group">
                <label>Nomor Kamar</label>
                <input type="text" name="nomor_kamar" required value="<?= htmlspecialchars($kamar['nomor_kamar']) ?>">
            </div>
            <div class="form-group">
                <label>Tipe</label>
                <select name="tipe" required>
                    <?php foreach (['Standard','Deluxe','VIP'] as $t): ?>
                    <option value="<?= $t ?>" <?= $kamar['tipe']==$t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Harga per Malam (Rp)</label>
                <input type="number" name="harga_per_malam" required min="0" value="<?= $kamar['harga_per_malam'] ?>">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Tersedia" <?= $kamar['status']=='Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Terisi"   <?= $kamar['status']=='Terisi'   ? 'selected' : '' ?>>Terisi</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
</div>
</body>
</html>
