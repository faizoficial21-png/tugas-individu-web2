<?php
require_once 'dompdf/autoload.inc.php';
include 'koneksi.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();
ob_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Klien Fotografi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 8px; text-align: center; }
        th { background-color: #e9ecef; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA KLIEN FOTOGRAFI</h2>
        <p>Dicetak pada: <?= date('d-m-Y H:i'); ?> WIB</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Booking</th>
                <th>Nama Klien</th>
                <th>Paket Foto</th>
                <th>Tanggal Sesi</th>
                <th>Status Bayar</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($koneksi, "SELECT * FROM tb_klien");
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>" . $no++ . "</td>
                    <td>{$row['kode_booking']}</td>
                    <td>{$row['nama_klien']}</td>
                    <td>{$row['paket_foto']}</td>
                    <td>{$row['tgl_sesi']}</td>
                    <td>{$row['status_bayar']}</td>
                    <td>{$row['lokasi']}</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?php
$html = ob_get_clean();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('Laporan_Klien_Fotografi.pdf', ["Attachment" => false]);
?>