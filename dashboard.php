<?php include 'config/koneksi.php'; ?>
<?php include 'index.php'; ?>

<div class="container">

<?php
$totalHewan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM hewan"))['total'];

$reservasiAktif = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM reservasi WHERE status_reservasi='Aktif'"))['total'];

$kamarTersedia = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM kamar WHERE status='Tersedia'"))['total'];

$pendapatan = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COALESCE(SUM(total_bayar),0) as total FROM pembayaran WHERE status_bayar='Lunas'"))['total'];
?>

<div class="cards">
    <div class="card">
        <p>Total Hewan</p>
        <h2><?= $totalHewan ?></h2>
    </div>
    <div class="card">
        <p>Reservasi Aktif</p>
        <h2><?= $reservasiAktif ?></h2>
    </div>
    <div class="card">
        <p>Kamar Tersedia</p>
        <h2><?= $kamarTersedia ?></h2>
    </div>
    <div class="card">
        <p>Pendapatan</p>
        <h2>Rp <?= number_format($pendapatan, 0, ',', '.') ?></h2>
    </div>
</div>

<div class="page-header">
    <h2>Reservasi Terbaru</h2>
</div>

<table>
    <tr>
        <th>Hewan</th>
        <th>Pemilik</th>
        <th>Kamar</th>
        <th>Tgl Masuk</th>
        <th>Tgl Keluar</th>
        <th>Status</th>
    </tr>
<?php
$query = mysqli_query($conn, "
    SELECT r.*, h.nama_hewan, p.nama AS nama_pemilik, k.nomor_kamar
    FROM reservasi r
    JOIN hewan h ON r.id_hewan = h.id_hewan
    JOIN pemilik p ON h.id_pemilik = p.id_pemilik
    JOIN kamar k ON r.id_kamar = k.id_kamar
    ORDER BY r.id_reservasi DESC
    LIMIT 5
");
while ($d = mysqli_fetch_assoc($query)) {
    $badge = $d['status_reservasi'] == 'Aktif' ? 'badge-aktif' : 'badge-selesai';
?>
    <tr>
        <td><?= htmlspecialchars($d['nama_hewan']) ?></td>
        <td><?= htmlspecialchars($d['nama_pemilik']) ?></td>
        <td><?= htmlspecialchars($d['nomor_kamar']) ?></td>
        <td><?= $d['tgl_masuk'] ?></td>
        <td><?= $d['tgl_keluar'] ?></td>
        <td><span class="badge <?= $badge ?>"><?= $d['status_reservasi'] ?></span></td>
    </tr>
<?php } ?>
</table>

</div>
</body>
</html>
