<?php include '../config/koneksi.php'; ?>
<?php include '../index.php'; ?>

<div class="container">
    <div class="page-header">
        <h2>Data Kamar</h2>
        <a href="/pet-hotel/kamar/tambah.php" class="btn btn-primary">+ Tambah Kamar</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>No</th>
            <th>Nomor Kamar</th>
            <th>Tipe</th>
            <th>Harga/Malam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "SELECT * FROM kamar ORDER BY id_kamar");
        while ($d = mysqli_fetch_assoc($q)):
            $badge = $d['status'] == 'Tersedia' ? 'badge-tersedia' : 'badge-terisi';
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($d['nomor_kamar']) ?></td>
            <td><?= htmlspecialchars($d['tipe']) ?></td>
            <td>Rp <?= number_format($d['harga_per_malam'], 0, ',', '.') ?></td>
            <td><span class="badge <?= $badge ?>"><?= $d['status'] ?></span></td>
            <td>
                <a href="/pet-hotel/kamar/edit.php?id=<?= $d['id_kamar'] ?>" class="btn btn-warning">Edit</a>
                <a href="/pet-hotel/kamar/hapus.php?id=<?= $d['id_kamar'] ?>" class="btn btn-danger"
                   onclick="return confirm('Yakin hapus kamar ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
