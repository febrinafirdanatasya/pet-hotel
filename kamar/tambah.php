<?php include '../config/koneksi.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomor  = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
    $tipe   = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga  = (float) $_POST['harga_per_malam'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "INSERT INTO kamar (nomor_kamar, tipe, harga_per_malam, status)
                         VALUES ('$nomor', '$tipe', '$harga', '$status')");
    header("Location: /pet-hotel/kamar/index.php?msg=Kamar berhasil ditambahkan");
    exit;
}
?>
<?php include '../index.php'; ?>
<div class="container">
    <div class="page-header">
        <h2>Tambah Kamar</h2>
        <a href="/pet-hotel/kamar/index.php" class="btn btn-primary">← Kembali</a>
    </div>
    <div class="form-box">
        <form method="POST">
            <div class="form-group">
                <label>Nomor Kamar</label>
                <input type="text" name="nomor_kamar" required placeholder="Contoh: K01">
            </div>
            <div class="form-group">
                <label>Tipe</label>
                <select name="tipe" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="Standard">Standard</option>
                    <option value="Deluxe">Deluxe</option>
                    <option value="VIP">VIP</option>
                </select>
            </div>
            <div class="form-group">
                <label>Harga per Malam (Rp)</label>
                <input type="text" name="harga_per_malam" required placeholder="Rp 150.000">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terisi">Terisi</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
        </form>
    </div>
</div>
</body>
</html>
