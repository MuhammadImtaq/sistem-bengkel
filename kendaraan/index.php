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
        FROM kendaraan k
        JOIN pelanggan p
        ON k.id_pelanggan=p.id_pelanggan
        WHERE nomor_polisi LIKE ?
        OR nama_pelanggan LIKE ?
    ");

    $total->execute([
        "%$search%",
        "%$search%"
    ]);

    $totalData = $total->fetchColumn();

    $query = $pdo->prepare("
        SELECT k.*,p.nama_pelanggan
        FROM kendaraan k
        JOIN pelanggan p
        ON k.id_pelanggan=p.id_pelanggan
        WHERE nomor_polisi LIKE ?
        OR nama_pelanggan LIKE ?
        ORDER BY id_kendaraan DESC
        LIMIT $limit OFFSET $offset
    ");

    $query->execute([
        "%$search%",
        "%$search%"
    ]);
} else {

    $totalData = $pdo->query(
        "SELECT COUNT(*) FROM kendaraan"
    )->fetchColumn();

    $query = $pdo->query("
        SELECT k.*,p.nama_pelanggan
        FROM kendaraan k
        JOIN pelanggan p
        ON k.id_pelanggan=p.id_pelanggan
        ORDER BY id_kendaraan DESC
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

        <h1>Data Kendaraan</h1>

        <div class="top-action">

            <a href="tambah.php"
                class="btn btn-primary">

                Tambah Kendaraan

            </a>

            <form method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari kendaraan..."
                    value="<?= htmlspecialchars($search) ?>">

                <button class="btn btn-primary">
                    Cari
                </button>

            </form>

        </div>

        <table class="table">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Pemilik</th>
                    <th>No Polisi</th>
                    <th>Merk</th>
                    <th>Tipe</th>
                    <th>Tahun</th>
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

                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>

                        <td><?= htmlspecialchars($row['nomor_polisi']) ?></td>

                        <td><?= htmlspecialchars($row['merk']) ?></td>

                        <td><?= htmlspecialchars($row['tipe']) ?></td>

                        <td><?= htmlspecialchars($row['tahun']) ?></td>

                        <td>

                            <a
                                href="edit.php?id=<?= $row['id_kendaraan'] ?>"
                                class="btn btn-warning">
                                Edit
                            </a>

                            <a
                                href="hapus.php?id=<?= $row['id_kendaraan'] ?>"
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