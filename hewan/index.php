<?php include '../config/koneksi.php'; ?>
<?php include '../index.php'; ?>

<div class="container">
    <div class="page-header">
        <h2>Data Hewan</h2>
        <a href="/pet-hotel/hewan/tambah.php" class="btn btn-primary">+ Tambah Hewan</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Hewan</th>
            <th>Jenis</th>
            <th>Ras</th>
            <th>Usia</th>
            <th>Pemilik</th>
            <th>No. Telp</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "
            SELECT h.*, p.nama AS nama_pemilik, p.no_telp
            FROM hewan h
            JOIN pemilik p ON h.id_pemilik = p.id_pemilik
            ORDER BY h.id_hewan
        ");
        while ($d = mysqli_fetch_assoc($q)):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($d['nama_hewan']) ?></td>
            <td><?= htmlspecialchars($d['jenis']) ?></td>
            <td><?= htmlspecialchars($d['ras']) ?></td>
            <td><?= $d['usia'] ?> tahun</td>
            <td><?= htmlspecialchars($d['nama_pemilik']) ?></td>
            <td><?= htmlspecialchars($d['no_telp']) ?></td>
            <td>
                <a href="/pet-hotel/hewan/edit.php?id=<?= $d['id_hewan'] ?>" class="btn btn-warning">Edit</a>
                <a href="/pet-hotel/hewan/hapus.php?id=<?= $d['id_hewan'] ?>" class="btn btn-danger"
                   onclick="return confirm('Yakin hapus hewan ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
