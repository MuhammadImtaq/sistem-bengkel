<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id = $_GET['id'];

$query = $pdo->prepare("
SELECT *
FROM kendaraan
WHERE id_kendaraan=?
");

$query->execute([$id]);

$data = $query->fetch();

$pelanggan = $pdo->query("
SELECT *
FROM pelanggan
ORDER BY nama_pelanggan
")->fetchAll();

include '../templates/header.php';
include '../templates/sidebar.php';

?>

<div class="main-content">

<?php include '../templates/navbar.php'; ?>

<div class="content">

<h1>Edit Kendaraan</h1>

<form
action="update.php"
method="POST"
class="form">

<input
type="hidden"
name="id_kendaraan"
value="<?= $data['id_kendaraan'] ?>">

<label>Pelanggan</label>

<select
name="id_pelanggan"
required>

<?php foreach($pelanggan as $p): ?>

<option
value="<?= $p['id_pelanggan'] ?>"
<?= ($p['id_pelanggan']==$data['id_pelanggan']) ? 'selected':'' ?>>

<?= htmlspecialchars($p['nama_pelanggan']) ?>

</option>

<?php endforeach; ?>

</select>

<label>Nomor Polisi</label>

<input
type="text"
name="nomor_polisi"
value="<?= htmlspecialchars($data['nomor_polisi']) ?>"
required>

<label>Merk</label>

<input
type="text"
name="merk"
value="<?= htmlspecialchars($data['merk']) ?>"
required>

<label>Tipe</label>

<input
type="text"
name="tipe"
value="<?= htmlspecialchars($data['tipe']) ?>"
required>

<label>Tahun</label>

<input
type="number"
name="tahun"
value="<?= htmlspecialchars($data['tahun']) ?>"
required>

<button
type="submit"
class="btn btn-primary">

Update

</button>

<a
href="index.php"
class="btn btn-danger">

Batal

</a>

</form>

</div>

</div>

<?php include '../templates/footer.php'; ?>