<?php include '../config/koneksi.php'; ?>
<?php include '../index.php'; ?>

<div class="container">
    <div class="page-header">
        <h2>Data Reservasi</h2>
        <a href="/pet-hotel/reservasi/tambah.php" class="btn btn-primary">+ Tambah Reservasi</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="filter-bar">
        <form method="GET">
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Aktif"   <?= ($_GET['status'] ?? '')==='Aktif'   ? 'selected' : '' ?>>Aktif</option>
                <option value="Selesai" <?= ($_GET['status'] ?? '')==='Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Hewan</th>
            <th>Pemilik</th>
            <th>Kamar</th>
            <th>Tgl Masuk</th>
            <th>Tgl Keluar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $where = "";
        if (!empty($_GET['status'])) {
            $s = mysqli_real_escape_string($conn, $_GET['status']);
            $where = "WHERE r.status_reservasi='$s'";
        }
        $q = mysqli_query($conn, "
            SELECT r.*, h.nama_hewan, p.nama AS nama_pemilik, k.nomor_kamar
            FROM reservasi r
            JOIN hewan h ON r.id_hewan = h.id_hewan
            JOIN pemilik p ON h.id_pemilik = p.id_pemilik
            JOIN kamar k ON r.id_kamar = k.id_kamar
            $where
            ORDER BY r.id_reservasi DESC
        ");
        while ($d = mysqli_fetch_assoc($q)):
            $badge = $d['status_reservasi'] == 'Aktif' ? 'badge-aktif' : 'badge-selesai';
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($d['nama_hewan']) ?></td>
            <td><?= htmlspecialchars($d['nama_pemilik']) ?></td>
            <td><?= htmlspecialchars($d['nomor_kamar']) ?></td>
            <td><?= $d['tgl_masuk'] ?></td>
            <td><?= $d['tgl_keluar'] ?></td>
            <td><span class="badge <?= $badge ?>"><?= $d['status_reservasi'] ?></span></td>
            <td>
                <a href="/pet-hotel/reservasi/edit.php?id=<?= $d['id_reservasi'] ?>" class="btn btn-warning">Edit</a>
                <a href="/pet-hotel/reservasi/hapus.php?id=<?= $d['id_reservasi'] ?>" class="btn btn-danger"
                   onclick="return confirm('Yakin hapus reservasi ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
