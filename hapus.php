<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tb_klien WHERE kode_booking = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
}
header("Location: klien.php");
exit;
?>