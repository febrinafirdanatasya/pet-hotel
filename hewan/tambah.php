<?php include '../config/koneksi.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil input
    $nama_pemilik = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);
    $no_telp      = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $nama_hewan   = mysqli_real_escape_string($conn, $_POST['nama_hewan']);
    $jenis        = mysqli_real_escape_string($conn, $_POST['jenis']);
    $ras          = mysqli_real_escape_string($conn, $_POST['ras']);
    $usia         = (int) $_POST['usia'];

    // ===============================
    // CEK PEMILIK SUDAH ADA ATAU BELUM
    // ===============================
    $cek = mysqli_query($conn, "SELECT id_pemilik FROM pemilik WHERE nama = '$nama_pemilik'");
    $data = mysqli_fetch_assoc($cek);

    if ($data) {
        // Kalau sudah ada → pakai ID lama
        $id_pemilik = $data['id_pemilik'];

        // OPTIONAL: update no_telp jika kosong / berubah
        mysqli_query($conn, "UPDATE pemilik SET no_telp='$no_telp' WHERE id_pemilik=$id_pemilik");

    } else {
        // Kalau belum ada → insert baru
        mysqli_query($conn, "INSERT INTO pemilik (nama, no_telp) VALUES ('$nama_pemilik', '$no_telp')");
        $id_pemilik = mysqli_insert_id($conn);
    }

    // ===============================
    // INSERT DATA HEWAN
    // ===============================
    mysqli_query($conn, "INSERT INTO hewan (id_pemilik, nama_hewan, jenis, ras, usia)
                         VALUES ($id_pemilik, '$nama_hewan', '$jenis', '$ras', $usia)");

    header("Location: /pet-hotel/hewan/index.php?msg=Hewan berhasil ditambahkan");
    exit;
}
?>

<?php include '../index.php'; ?>

<div class="container">
    <div class="page-header">
        <h2>Tambah Hewan</h2>
        <a href="/pet-hotel/hewan/index.php" class="btn btn-primary">← Kembali</a>
    </div>

    <div class="form-box">
        <form method="POST">

            <div class="form-group">
                <label>Nama Pemilik</label>
                <input type="text" name="nama_pemilik" required placeholder="Contoh: Budi">
            </div>

            <div class="form-group">
                <label>No. Telp</label>
                <input type="text" name="no_telp" required placeholder="Contoh: 08123456789">
            </div>

            <div class="form-group">
                <label>Nama Hewan</label>
                <input type="text" name="nama_hewan" required placeholder="Contoh: Mochi">
            </div>

            <div class="form-group">
                <label>Jenis</label>
                <select name="jenis" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Kucing">Kucing</option>
                    <option value="Anjing">Anjing</option>
                    <option value="Kelinci">Kelinci</option>
                    <option value="Hamster">Hamster</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label>Ras</label>
                <input type="text" name="ras" placeholder="Contoh: Persian">
            </div>

            <div class="form-group">
                <label>Usia</label>
                <input type="text" name="usia" required placeholder="Contoh: 6 bulan">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>