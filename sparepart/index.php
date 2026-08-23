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
        FROM sparepart
        WHERE nama_sparepart LIKE ?
    ");

    $total->execute([
        "%$search%"
    ]);

    $totalData = $total->fetchColumn();

    $query = $pdo->prepare("
        SELECT *
        FROM sparepart
        WHERE nama_sparepart LIKE ?
        ORDER BY id_sparepart DESC
        LIMIT $limit OFFSET $offset
    ");

    $query->execute([
        "%$search%"
    ]);
} else {

    $totalData = $pdo->query(
        "SELECT COUNT(*) FROM sparepart"
    )->fetchColumn();

    $query = $pdo->query("
        SELECT *
        FROM sparepart
        ORDER BY id_sparepart DESC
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

        <h1>Data Sparepart</h1>

        <div class="top-action">

            <a href="tambah.php"
                class="btn btn-primary">

                Tambah Sparepart

            </a>

            <form method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari sparepart..."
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
                    <th>Nama Sparepart</th>
                    <th>Stok</th>
                    <th>Harga</th>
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

                        <td><?= htmlspecialchars($row['nama_sparepart']) ?></td>

                        <td><?= $row['stok'] ?></td>

                        <td>
                            Rp <?= number_format(
                                    $row['harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                        </td>

                        <td>

                            <a
                                href="edit.php?id=<?= $row['id_sparepart'] ?>"
                                class="btn btn-warning">

                                Edit

                            </a>

                            <a
                                href="hapus.php?id=<?= $row['id_sparepart'] ?>"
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