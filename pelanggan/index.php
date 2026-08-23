<?php

require '../config/auth.php';
require '../config/koneksi.php';

$limit = 10;

$page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

$offset = ($page - 1) * $limit;

$keyword = isset($_GET['search'])
    ? trim($_GET['search'])
    : '';

if ($keyword != '') {

    $total = $pdo->prepare("
        SELECT COUNT(*)
        FROM pelanggan
        WHERE nama_pelanggan LIKE ?
    ");

    $total->execute([
        "%$keyword%"
    ]);

    $totalData = $total->fetchColumn();

    $query = $pdo->prepare("
        SELECT *
        FROM pelanggan
        WHERE nama_pelanggan LIKE ?
        ORDER BY id_pelanggan DESC
        LIMIT $limit OFFSET $offset
    ");

    $query->execute([
        "%$keyword%"
    ]);
} else {

    $totalData = $pdo->query(
        "SELECT COUNT(*) FROM pelanggan"
    )->fetchColumn();

    $query = $pdo->prepare("
        SELECT *
        FROM pelanggan
        ORDER BY id_pelanggan DESC
        LIMIT $limit OFFSET $offset
    ");

    $query->execute();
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

        <h1>Data Pelanggan</h1>

        <div class="top-action">

            <a href="tambah.php"
                class="btn btn-primary">
                Tambah Pelanggan
            </a>

            <form method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari pelanggan..."
                    value="<?= htmlspecialchars($keyword) ?>">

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
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No HP</th>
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

                        <td>
                            <?= htmlspecialchars(
                                $row['nama_pelanggan']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['alamat']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['no_hp']
                            ) ?>
                        </td>

                        <td>

                            <a
                                href="edit.php?id=<?= $row['id_pelanggan'] ?>"
                                class="btn btn-warning">
                                Edit
                            </a>

                            <a
                                href="hapus.php?id=<?= $row['id_pelanggan'] ?>"
                                class="btn btn-danger btn-delete">
                                Hapus
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <div class="pagination">

            <?php for (
                $i = 1;
                $i <= $totalPage;
                $i++
            ): ?>

                <a
                    href="?page=<?= $i ?>&search=<?= $keyword ?>"
                    class="<?= ($i == $page)
                                ? 'active'
                                : '' ?>">

                    <?= $i ?>

                </a>

            <?php endfor; ?>

        </div>

    </div>

</div>

<?php include '../templates/footer.php'; ?>