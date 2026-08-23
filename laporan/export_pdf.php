<?php

require '../config/auth.php';
require '../config/koneksi.php';

require '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$tanggal = $_GET['tanggal'] ?? '';
$bulan   = $_GET['bulan'] ?? '';
$tahun   = $_GET['tahun'] ?? '';

$sql = "
SELECT
s.*,
p.nama_pelanggan,
k.nomor_polisi,
m.nama_mekanik

FROM servis s

JOIN kendaraan k
ON s.id_kendaraan = k.id_kendaraan

JOIN pelanggan p
ON k.id_pelanggan = p.id_pelanggan

JOIN mekanik m
ON s.id_mekanik = m.id_mekanik

WHERE 1=1
";

$params = [];

if ($tanggal != '') {

    $sql .= "
    AND DATE(s.tanggal_servis)=?
    ";

    $params[] = $tanggal;
}

if ($bulan != '') {

    $sql .= "
    AND MONTH(s.tanggal_servis)=?
    ";

    $params[] = $bulan;
}

if ($tahun != '') {

    $sql .= "
    AND YEAR(s.tanggal_servis)=?
    ";

    $params[] = $tahun;
}

$sql .= "
ORDER BY s.tanggal_servis DESC
";

$query = $pdo->prepare($sql);
$query->execute($params);

$data = $query->fetchAll();

$totalBiaya = 0;

foreach ($data as $row) {

    $totalBiaya += $row['biaya_servis'];
}

$html = '

<h2 style="text-align:center;">
LAPORAN SERVIS BENGKEL
</h2>

<table
width="100%"
border="1"
cellpadding="8"
cellspacing="0">

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Pelanggan</th>
<th>Kendaraan</th>
<th>Mekanik</th>
<th>Jenis Servis</th>
<th>Biaya</th>
<th>Status</th>

</tr>

';

$no = 1;

foreach ($data as $row) {

    $html .= '

<tr>

<td>' . $no++ . '</td>

<td>' . $row['tanggal_servis'] . '</td>

<td>' . $row['nama_pelanggan'] . '</td>

<td>' . $row['nomor_polisi'] . '</td>

<td>' . $row['nama_mekanik'] . '</td>

<td>' . $row['jenis_servis'] . '</td>

<td>Rp ' . number_format(
        $row['biaya_servis'],
        0,
        ",",
        "."
    ) . '</td>

<td>' . $row['status_servis'] . '</td>

</tr>

';
}

$html .= '

<tr>

<td colspan="6">

<b>Total Biaya</b>

</td>

<td colspan="2">

<b>
Rp ' . number_format(
    $totalBiaya,
    0,
    ",",
    "."
) . '
</b>

</td>

</tr>

</table>

';

$options = new Options();

$options->set(
    'isRemoteEnabled',
    true
);

$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);

$dompdf->setPaper(
    'A4',
    'landscape'
);

$dompdf->render();

$dompdf->stream(
    "Laporan_Servis.pdf",
    [
        "Attachment" => false
    ]
);
