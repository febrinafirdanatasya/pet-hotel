<?php include '../config/koneksi.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_hewan   = (int) $_POST['id_hewan'];
    $id_kamar   = (int) $_POST['id_kamar'];
    $tgl_masuk  = mysqli_real_escape_string($conn, $_POST['tgl_masuk']);
    $tgl_keluar = mysqli_real_escape_string($conn, $_POST['tgl_keluar']);
    $metode     = mysqli_real_escape_string($conn, $_POST['metode']); // Tambahan Baru

    // Hitung total bayar otomatis
    $kamar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga_per_malam FROM kamar WHERE id_kamar=$id_kamar"));
    $selisih = (strtotime($tgl_keluar) - strtotime($tgl_masuk)) / 86400;
    $total = max(1, $selisih) * $kamar['harga_per_malam'];

    // 1. Simpan ke tabel reservasi
    $query_reservasi = "INSERT INTO reservasi (id_hewan, id_kamar, tgl_masuk, tgl_keluar, status_reservasi, total_bayar) 
                        VALUES ($id_hewan, $id_kamar, '$tgl_masuk', '$tgl_keluar', 'Aktif', $total)";
    
    if (mysqli_query($conn, $query_reservasi)) {
        $id_reservasi_baru = mysqli_insert_id($conn); // Ambil ID reservasi yang baru saja dibuat
        $tgl_bayar = date('Y-m-d');

        // 2. Simpan ke tabel pembayaran otomatis
        mysqli_query($conn, "INSERT INTO pembayaran (id_reservasi, total_bayar, metode, tgl_bayar, status_bayar) 
                             VALUES ($id_reservasi_baru, $total, '$metode', '$tgl_bayar', 'Lunas')");

        // 3. Update status kamar jadi Terisi
        mysqli_query($conn, "UPDATE kamar SET status='Terisi' WHERE id_kamar=$id_kamar");

        header("Location: /pet-hotel/reservasi/index.php?msg=Reservasi dan Pembayaran Berhasil");
        exit;
    }
}

// Ambil data untuk dropdown
$hewan_list = mysqli_query($conn, "
    SELECT h.id_hewan, h.nama_hewan, p.nama AS nama_pemilik 
    FROM hewan h JOIN pemilik p ON h.id_pemilik=p.id_pemilik ORDER BY h.nama_hewan");
$kamar_list = mysqli_query($conn, "SELECT * FROM kamar WHERE status='Tersedia' ORDER BY nomor_kamar");
?>
<?php include '../index.php'; ?>
<div class="container">
    <div class="page-header">
        <h2>Tambah Reservasi</h2>
        <a href="/pet-hotel/reservasi/index.php" class="btn btn-primary">← Kembali</a>
    </div>
    <div class="form-box">
        <form method="POST">
            <div class="form-group">
                <label>Hewan</label>
                <select name="id_hewan" required>
                    <option value="">-- Pilih Hewan --</option>
                    <?php while ($h = mysqli_fetch_assoc($hewan_list)): ?>
                    <option value="<?= $h['id_hewan'] ?>">
                        <?= htmlspecialchars($h['nama_hewan']) ?> (<?= htmlspecialchars($h['nama_pemilik']) ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Kamar (Tersedia)</label>
                <select name="id_kamar" required>
                    <option value="">-- Pilih Kamar --</option>
                    <?php while ($k = mysqli_fetch_assoc($kamar_list)): ?>
                    <option value="<?= $k['id_kamar'] ?>">
                        <?= htmlspecialchars($k['nomor_kamar']) ?> - <?= $k['tipe'] ?> 
                        (Rp <?= number_format($k['harga_per_malam'], 0, ',', '.') ?>/malam)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" name="tgl_masuk" required>
            </div>
            <div class="form-group">
                <label>Tanggal Keluar</label>
                <input type="date" name="tgl_keluar" required>
            </div>
            <div class="form-group"> <label>Metode Pembayaran</label>
                <select name="metode" required>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan & Bayar</button>
        </form>
    </div>
</div>
</body>
</html>