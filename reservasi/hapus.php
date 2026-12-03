<?php
include '../config/koneksi.php';
$id = (int) $_GET['id'];

$res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_kamar FROM reservasi WHERE id_reservasi=$id"));
if ($res) {
    mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi=$id");
    // Bebaskan kamar
    mysqli_query($conn, "UPDATE kamar SET status='Tersedia' WHERE id_kamar={$res['id_kamar']}");
    header("Location: /pet-hotel/reservasi/index.php?msg=Reservasi berhasil dihapus");
} else {
    header("Location: /pet-hotel/reservasi/index.php");
}
exit;
?>
