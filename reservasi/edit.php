<?php include '../config/koneksi.php'; ?>
<?php
$id = (int) $_GET['id'];
$res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM reservasi WHERE id_reservasi=$id"));
if (!$res) { header("Location: /pet-hotel/reservasi/index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_hewan   = (int) $_POST['id_hewan'];
    $id_kamar   = (int) $_POST['id_kamar'];
    $tgl_masuk  = mysqli_real_escape_string($conn, $_POST['tgl_masuk']);
    $tgl_keluar = mysqli_real_escape_string($conn, $_POST['tgl_keluar']);
    $status     = mysqli_real_escape_string($conn, $_POST['status_reservasi']);

    $kamar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga_per_malam FROM kamar WHERE id_kamar=$id_kamar"));
    $selisih = (strtotime($tgl_keluar) - strtotime($tgl_masuk)) / 86400;
    $total = max(1, $selisih) * $kamar['harga_per_malam'];

    mysqli_query($conn, "UPDATE reservasi SET id_hewan=$id_hewan, id_kamar=$id_kamar,
                         tgl_masuk='$tgl_masuk', tgl_keluar='$tgl_keluar',
                         status_reservasi='$status', total_bayar=$total
                         WHERE id_reservasi=$id");

    // Update status kamar lama jadi Tersedia, kamar baru jadi Terisi
    if ($res['id_kamar'] != $id_kamar) {
        mysqli_query($conn, "UPDATE kamar SET status='Tersedia' WHERE id_kamar={$res['id_kamar']}");
    }
    if ($status == 'Aktif') {
        mysqli_query($conn, "UPDATE kamar SET status='Terisi' WHERE id_kamar=$id_kamar");
    } else {
        mysqli_query($conn, "UPDATE kamar SET status='Tersedia' WHERE id_kamar=$id_kamar");
    }

    header("Location: /pet-hotel/reservasi/index.php?msg=Reservasi berhasil diupdate");
    exit;
}

$hewan_list = mysqli_query($conn, "
    SELECT h.id_hewan, h.nama_hewan, p.nama AS nama_pemilik
    FROM hewan h JOIN pemilik p ON h.id_pemilik=p.id_pemilik ORDER BY h.nama_hewan");
$kamar_list = mysqli_query($conn, "SELECT * FROM kamar ORDER BY nomor_kamar");
?>
<?php include '../index.php'; ?>
<div class="container">
    <div class="page-header">
        <h2>Edit Reservasi</h2>
        <a href="/pet-hotel/reservasi/index.php" class="btn btn-primary">← Kembali</a>
    </div>
    <div class="form-box">
        <form method="POST">
            <div class="form-group">
                <label>Hewan</label>
                <select name="id_hewan" required>
                    <?php while ($h = mysqli_fetch_assoc($hewan_list)): ?>
                    <option value="<?= $h['id_hewan'] ?>" <?= $res['id_hewan']==$h['id_hewan'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($h['nama_hewan']) ?> (<?= htmlspecialchars($h['nama_pemilik']) ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Kamar</label>
                <select name="id_kamar" required>
                    <?php while ($k = mysqli_fetch_assoc($kamar_list)): ?>
                    <option value="<?= $k['id_kamar'] ?>" <?= $res['id_kamar']==$k['id_kamar'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nomor_kamar']) ?> - <?= $k['tipe'] ?>
                        (Rp <?= number_format($k['harga_per_malam'], 0, ',', '.') ?>/malam)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" name="tgl_masuk" required value="<?= $res['tgl_masuk'] ?>">
            </div>
            <div class="form-group">
                <label>Tanggal Keluar</label>
                <input type="date" name="tgl_keluar" required value="<?= $res['tgl_keluar'] ?>">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status_reservasi">
                    <option value="Aktif"   <?= $res['status_reservasi']=='Aktif'   ? 'selected' : '' ?>>Aktif</option>
                    <option value="Selesai" <?= $res['status_reservasi']=='Selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
</div>
</body>
</html>
