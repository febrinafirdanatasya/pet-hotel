<?php include '../config/koneksi.php'; ?>
<?php
$id = (int) $_GET['id'];
$hewan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hewan WHERE id_hewan=$id"));
if (!$hewan) { header("Location: /pet-hotel/hewan/index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pemilik = (int) $_POST['id_pemilik'];
    $nama_hewan = mysqli_real_escape_string($conn, $_POST['nama_hewan']);
    $jenis      = mysqli_real_escape_string($conn, $_POST['jenis']);
    $ras        = mysqli_real_escape_string($conn, $_POST['ras']);
    $usia       = (int) $_POST['usia'];

    mysqli_query($conn, "UPDATE hewan SET id_pemilik=$id_pemilik, nama_hewan='$nama_hewan',
                         jenis='$jenis', ras='$ras', usia=$usia WHERE id_hewan=$id");
    header("Location: /pet-hotel/hewan/index.php?msg=Data hewan berhasil diupdate");
    exit;
}
$pemilik_list = mysqli_query($conn, "SELECT * FROM pemilik ORDER BY nama");
?>
<?php include '../index.php'; ?>
<div class="container">
    <div class="page-header">
        <h2>Edit Hewan</h2>
        <a href="/pet-hotel/hewan/index.php" class="btn btn-primary">← Kembali</a>
    </div>
    <div class="form-box">
        <form method="POST">
            <div class="form-group">
                <label>Pemilik</label>
                <select name="id_pemilik" required>
                    <?php while ($p = mysqli_fetch_assoc($pemilik_list)): ?>
                    <option value="<?= $p['id_pemilik'] ?>" <?= $hewan['id_pemilik']==$p['id_pemilik'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nama']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Hewan</label>
                <input type="text" name="nama_hewan" required value="<?= htmlspecialchars($hewan['nama_hewan']) ?>">
            </div>
            <div class="form-group">
                <label>Jenis</label>
                <select name="jenis" required>
                    <?php foreach (['Kucing','Anjing','Kelinci','Hamster','Lainnya'] as $j): ?>
                    <option value="<?= $j ?>" <?= $hewan['jenis']==$j ? 'selected' : '' ?>><?= $j ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Ras</label>
                <input type="text" name="ras" value="<?= htmlspecialchars($hewan['ras']) ?>">
            </div>
            <div class="form-group">
                <label>Usia (tahun)</label>
                <input type="number" name="usia" min="0" max="30" value="<?= $hewan['usia'] ?>">
            </div>
            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
</div>
</body>
</html>
