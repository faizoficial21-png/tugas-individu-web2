<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_klien WHERE kode_booking = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_stmt_get_result($stmt)->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_lama = $_POST['kode_lama'];
    $kode      = $_POST['kode_booking'];
    $nama      = $_POST['nama_klien'];
    $paket     = $_POST['paket_foto'];
    $tgl       = $_POST['tgl_sesi'];
    $status    = $_POST['status_bayar'];
    $lokasi    = $_POST['lokasi'];

    $stmt = mysqli_prepare($koneksi, "UPDATE tb_klien SET kode_booking=?, nama_klien=?, paket_foto=?, tgl_sesi=?, status_bayar=?, lokasi=? WHERE kode_booking=?");
    mysqli_stmt_bind_param($stmt, "sssssss", $kode, $nama, $paket, $tgl, $status, $lokasi, $kode_lama);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil diubah'); window.location.href='klien.php';</script>";
        exit;
    } else {
        $error = "Gagal mengubah data: " . mysqli_error($koneksi);
    }
}
include 'partials/header.php';
?>
<h2>Ubah Data Klien</h2>
<?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="post" class="mt-3" style="max-width: 600px;">
    <input type="hidden" name="kode_lama" value="<?= htmlspecialchars($row['kode_booking']); ?>">
    <div class="mb-3">
        <label>Kode Booking</label>
        <input type="text" name="kode_booking" class="form-control" value="<?= htmlspecialchars($row['kode_booking']); ?>" required>
    </div>
    <div class="mb-3">
        <label>Nama Klien</label>
        <input type="text" name="nama_klien" class="form-control" value="<?= htmlspecialchars($row['nama_klien']); ?>" required>
    </div>
    <div class="mb-3">
        <label>Paket Foto</label>
        <select name="paket_foto" class="form-control" required>
            <option value="Graduation" <?= ($row['paket_foto'] === 'Graduation') ? 'selected' : ''; ?>>Graduation</option>
            <option value="Engagement" <?= ($row['paket_foto'] === 'Engagement') ? 'selected' : ''; ?>>Engagement</option>
            <option value="Event / Seminar" <?= ($row['paket_foto'] === 'Event / Seminar') ? 'selected' : ''; ?>>Event / Seminar</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Tanggal Sesi</label>
        <input type="date" name="tgl_sesi" class="form-control" value="<?= htmlspecialchars($row['tgl_sesi']); ?>" required>
    </div>
    <div class="mb-3">
        <label>Status Pembayaran</label><br>
        <input type="radio" name="status_bayar" value="DP" <?= ($row['status_bayar'] === 'DP') ? 'checked' : ''; ?> required> DP &nbsp;
        <input type="radio" name="status_bayar" value="Lunas" <?= ($row['status_bayar'] === 'Lunas') ? 'checked' : ''; ?>> Lunas
    </div>
    <div class="mb-3">
        <label>Lokasi Pemotretan</label>
        <textarea name="lokasi" class="form-control" rows="3" required><?= htmlspecialchars($row['lokasi']); ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="klien.php" class="btn btn-secondary">Kembali</a>
</form>
<?php include 'partials/footer.php'; ?>