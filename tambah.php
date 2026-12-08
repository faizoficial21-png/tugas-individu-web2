<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode   = $_POST['kode_booking'];
    $nama   = $_POST['nama_klien'];
    $paket  = $_POST['paket_foto'];
    $tgl    = $_POST['tgl_sesi'];
    $status = $_POST['status_bayar'];
    $lokasi = $_POST['lokasi'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_klien VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $kode, $nama, $paket, $tgl, $status, $lokasi);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil disimpan'); window.location.href='klien.php';</script>";
        exit;
    } else {
        $error = "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}
include 'partials/header.php';
?>
<h2>Tambah Data Klien</h2>
<?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="post" class="mt-3" style="max-width: 600px;">
    <div class="mb-3">
        <label>Kode Booking</label>
        <input type="text" name="kode_booking" class="form-control" placeholder="Contoh: BK-003" required>
    </div>
    <div class="mb-3">
        <label>Nama Klien</label>
        <input type="text" name="nama_klien" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Paket Foto</label>
        <select name="paket_foto" class="form-control" required>
            <option value="">-- Pilih Paket --</option>
            <option value="Graduation">Graduation</option>
            <option value="Engagement">Engagement</option>
            <option value="Event / Seminar">Event / Seminar</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Tanggal Sesi</label>
        <input type="date" name="tgl_sesi" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Status Pembayaran</label><br>
        <input type="radio" name="status_bayar" value="DP" required> DP &nbsp;
        <input type="radio" name="status_bayar" value="Lunas"> Lunas
    </div>
    <div class="mb-3">
        <label>Lokasi Pemotretan</label>
        <textarea name="lokasi" class="form-control" rows="3" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="klien.php" class="btn btn-secondary">Kembali</a>
</form>
<?php include 'partials/footer.php'; ?>