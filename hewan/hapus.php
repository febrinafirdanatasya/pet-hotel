<?php
include '../config/koneksi.php';
$id = (int) $_GET['id'];

$cek = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM reservasi WHERE id_hewan=$id AND status_reservasi='Aktif'"));

if ($cek['total'] > 0) {
    header("Location: /pet-hotel/hewan/index.php?msg=Hewan tidak bisa dihapus, masih ada reservasi aktif");
} else {
    mysqli_query($conn, "DELETE FROM hewan WHERE id_hewan=$id");
    header("Location: /pet-hotel/hewan/index.php?msg=Hewan berhasil dihapus");
}
exit;
?>
