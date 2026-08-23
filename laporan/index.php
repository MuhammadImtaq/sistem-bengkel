<?php

require '../config/auth.php';
require '../config/koneksi.php';

$tanggal = $_GET['tanggal'] ?? '';
$bulan    = $_GET['bulan'] ?? '';
$tahun    = $_GET['tahun'] ?? '';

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

    $totalBiaya +=
        $row['biaya_servis'];
}

include '../templates/header.php';
include '../templates/sidebar.php';

?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Laporan Servis</h1>

        <form method="GET" class="form">

            <label>Tanggal</label>

            <input
                type="date"
                name="tanggal"
                value="<?= htmlspecialchars($tanggal) ?>">

            <label>Bulan</label>

            <select name="bulan">

                <option value="">
                    Semua Bulan
                </option>

                <?php for ($i = 1; $i <= 12; $i++): ?>

                    <option
                        value="<?= $i ?>"
                        <?= $bulan == $i ? 'selected' : '' ?>>

                        <?= $i ?>

                    </option>

                <?php endfor; ?>

            </select>

            <label>Tahun</label>

            <select name="tahun">

                <option value="">
                    Semua Tahun
                </option>

                <?php

                for (
                    $i = date('Y');
                    $i >= 2020;
                    $i--
                ):

                ?>

                    <option
                        value="<?= $i ?>"
                        <?= $tahun == $i ? 'selected' : '' ?>>

                        <?= $i ?>

                    </option>

                <?php endfor; ?>

            </select>

            <br><br>

            <button
                class="btn btn-primary">

                Filter

            </button>

            <a
                href="export_pdf.php?tanggal=<?= $tanggal ?>&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
                class="btn btn-warning"
                target="_blank">

                Export PDF

            </a>

            <a
                href="index.php"
                class="btn btn-danger">

                Reset

            </a>

        </form>

        <table class="table">

            <thead>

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

            </thead>

            <tbody>

                <?php

                $no = 1;

                foreach ($data as $row):

                ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= $row['tanggal_servis'] ?></td>

                        <td>
                            <?= htmlspecialchars(
                                $row['nama_pelanggan']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['nomor_polisi']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['nama_mekanik']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['jenis_servis']
                            ) ?>
                        </td>

                        <td>
                            Rp <?= number_format(
                                    $row['biaya_servis'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['status_servis']
                            ) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

            <tfoot>

                <tr>

                    <th colspan="6">

                        Total Biaya Servis

                    </th>

                    <th colspan="2">

                        Rp <?= number_format(
                                $totalBiaya,
                                0,
                                ',',
                                '.'
                            ) ?>

                    </th>

                </tr>

            </tfoot>

        </table>

    </div>

</div>

<?php include '../templates/footer.php'; ?>