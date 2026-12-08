
<?php
include 'partials/header.php';
include 'koneksi.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Klien Fotografi</h2>
    <div>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Klien</a>
        <a href="cetak_pdf.php" class="btn btn-danger" target="_blank">Cetak PDF</a>
    </div>
</div>

<table class="table table-bordered table-striped" id="tabel_klien">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Booking</th>
            <th>Nama Klien</th>
            <th>Paket Foto</th>
            <th>Tanggal Sesi</th>
            <th>Status Bayar</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM tb_klien");
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) :
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['kode_booking']); ?></td>
            <td><?= htmlspecialchars($row['nama_klien']); ?></td>
            <td><?= htmlspecialchars($row['paket_foto']); ?></td>
            <td><?= htmlspecialchars($row['tgl_sesi']); ?></td>
            <td><?= htmlspecialchars($row['status_bayar']); ?></td>
            <td><?= htmlspecialchars($row['lokasi']); ?></td>
            <td>
                <a href="edit.php?id=<?= $row['kode_booking']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus.php?id=<?= $row['kode_booking']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<script>
$(document).ready(function() {
    $('#tabel_klien').DataTable();
});
</script>
<?php include 'partials/footer.php'; ?>