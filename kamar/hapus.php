<?php
include '../config/koneksi.php';
$id = (int) $_GET['id'];

// Cek apakah kamar sedang dipakai reservasi aktif
$cek = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM reservasi WHERE id_kamar=$id AND status_reservasi='Aktif'"));

if ($cek['total'] > 0) {
    header("Location: /pet-hotel/kamar/index.php?msg=Kamar tidak bisa dihapus, masih ada reservasi aktif");
} else {
    mysqli_query($conn, "DELETE FROM kamar WHERE id_kamar=$id");
    header("Location: /pet-hotel/kamar/index.php?msg=Kamar berhasil dihapus");
}
exit;
?>
