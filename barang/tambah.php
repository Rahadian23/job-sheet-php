<?php
require 'lib/koneksi.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ambil dan trim input
    $item_label = trim($_POST['item_label'] ?? '');
    $qty = trim($_POST['qty'] ?? '');
    $status_condition = trim($_POST['status_condition'] ?? '');
    $location_place = trim($_POST['location_place'] ?? '');

    // validasi manual (tidak HTML5)
    if ($item_label === '') $errors[] = 'Nama barang harus diisi.';
    if ($qty === '' || !ctype_digit($qty)) $errors[] = 'Jumlah harus angka dan tidak kosong.';
    if ($status_condition === '') $errors[] = 'Kondisi harus diisi.';
    if ($location_place === '') $errors[] = 'Lokasi harus diisi.';

    if (empty($errors)) {
        $sql = "INSERT INTO invent_items (item_label, qty, status_condition, location_place) VALUES (:item_label, :qty, :status_condition, :location_place)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                ':item_label' => $item_label,
                ':qty' => (int)$qty,
                ':status_condition' => $status_condition,
                ':location_place' => $location_place
            ]);
            $success = 'Data berhasil ditambahkan.';
            // opsional: kosongkan field setelah sukses
            $item_label = $qty = $status_condition = $location_place = '';
        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan data: ' . $e->getMessage();
        }
    }
}
?>
<!-- HTML -->
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Inventaris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1>Tambah Item Inventaris</h1>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul><?php foreach($errors as $e) echo "<li>$e</li>"; ?></ul>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input class="form-control" name="item_label" value="<?=htmlspecialchars($item_label ?? '')?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input class="form-control" name="qty" value="<?=htmlspecialchars($qty ?? '')?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Kondisi</label>
        <input class="form-control" name="status_condition" value="<?=htmlspecialchars($status_condition ?? '')?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input class="form-control" name="location_place" value="<?=htmlspecialchars($location_place ?? '')?>">
      </div>
      <button class="btn btn-primary" type="submit">Simpan</button>
      <a href="list.php" class="btn btn-secondary">Daftar</a>
    </form>
  </div>
</body>
</html>
