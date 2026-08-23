<?php

require '../config/auth.php';
require '../config/koneksi.php';

$limit = 10;

$page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';

if ($search != '') {

    $total = $pdo->prepare("
        SELECT COUNT(*)
        FROM servis s
        JOIN kendaraan k
        ON s.id_kendaraan=k.id_kendaraan
        JOIN mekanik m
        ON s.id_mekanik=m.id_mekanik
        WHERE nomor_polisi LIKE ?
        OR nama_mekanik LIKE ?
    ");

    $total->execute([
        "%$search%",
        "%$search%"
    ]);

    $totalData = $total->fetchColumn();

    $query = $pdo->prepare("
        SELECT s.*,k.nomor_polisi,m.nama_mekanik
        FROM servis s
        JOIN kendaraan k
        ON s.id_kendaraan=k.id_kendaraan
        JOIN mekanik m
        ON s.id_mekanik=m.id_mekanik
        WHERE nomor_polisi LIKE ?
        OR nama_mekanik LIKE ?
        ORDER BY id_servis DESC
        LIMIT $limit OFFSET $offset
    ");

    $query->execute([
        "%$search%",
        "%$search%"
    ]);
} else {

    $totalData = $pdo->query(
        "SELECT COUNT(*) FROM servis"
    )->fetchColumn();

    $query = $pdo->query("
        SELECT s.*,k.nomor_polisi,m.nama_mekanik
        FROM servis s
        JOIN kendaraan k
        ON s.id_kendaraan=k.id_kendaraan
        JOIN mekanik m
        ON s.id_mekanik=m.id_mekanik
        ORDER BY id_servis DESC
        LIMIT $limit OFFSET $offset
    ");
}

$data = $query->fetchAll();

$totalPage = ceil(
    $totalData / $limit
);

include '../templates/header.php';
include '../templates/sidebar.php';
?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Data Servis</h1>

        <div class="top-action">

            <a href="tambah.php"
                class="btn btn-primary">

                Tambah Servis

            </a>

            <form method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari servis..."
                    value="<?= htmlspecialchars($search) ?>">

                <button
                    class="btn btn-primary">
                    Cari
                </button>

            </form>

        </div>

        <table class="table">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kendaraan</th>
                    <th>Mekanik</th>
                    <th>Jenis Servis</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $no = $offset + 1;

                foreach ($data as $row):

                ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= $row['tanggal_servis'] ?></td>

                        <td><?= htmlspecialchars($row['nomor_polisi']) ?></td>

                        <td><?= htmlspecialchars($row['nama_mekanik']) ?></td>

                        <td><?= htmlspecialchars($row['jenis_servis']) ?></td>

                        <td>
                            Rp <?= number_format(
                                    $row['biaya_servis'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                        </td>

                        <td><?= $row['status_servis'] ?></td>

                        <td>

                            <a
                                href="edit.php?id=<?= $row['id_servis'] ?>"
                                class="btn btn-warning">

                                Edit

                            </a>

                            <a
                                href="hapus.php?id=<?= $row['id_servis'] ?>"
                                class="btn btn-danger btn-delete">

                                Hapus

                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <div class="pagination">

            <?php for ($i = 1; $i <= $totalPage; $i++): ?>

                <a
                    href="?page=<?= $i ?>&search=<?= $search ?>"
                    class="<?= $i == $page ? 'active' : '' ?>">

                    <?= $i ?>

                </a>

            <?php endfor; ?>

        </div>

    </div>

</div>

<?php include '../templates/footer.php'; ?>