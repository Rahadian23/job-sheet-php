<?php
require 'lib/koneksi.php';

// optional: search sederhana
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
  // Some PDO drivers (with emulated prepares disabled) don't support
  // re-using the same named placeholder multiple times. Use two names
  // and bind both to the same value.
  $sql = "SELECT * FROM invent_items WHERE item_label LIKE :s1 OR status_condition LIKE :s2 ORDER BY created_at DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([':s1' => "%$search%", ':s2' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM invent_items ORDER BY created_at DESC");
}
$items = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Inventaris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1>Daftar Inventaris</h1>
    <div class="mb-3">
      <form class="d-flex" method="get">
        <input class="form-control me-2" name="q" placeholder="Cari nama atau kondisi" value="<?=htmlspecialchars($search)?>">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        <a class="btn btn-primary ms-2" href="tambah.php">Tambah Data</a>
      </form>
    </div>

    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th><th>Nama</th><th>Qty</th><th>Kondisi</th><th>Lokasi</th><th>Waktu Input</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?=htmlspecialchars($it['item_id'])?></td>
            <td><?=htmlspecialchars($it['item_label'])?></td>
            <td><?=htmlspecialchars($it['qty'])?></td>
            <td><?=htmlspecialchars($it['status_condition'])?></td>
            <td><?=htmlspecialchars($it['location_place'])?></td>
            <td><?=htmlspecialchars($it['created_at'])?></td>
            <td>
              <a class="btn btn-sm btn-warning" href="edit.php?id=<?= $it['item_id'] ?>">Edit</a>
              <a class="btn btn-sm btn-danger" href="hapus.php?id=<?= $it['item_id'] ?>" onclick="return confirm('Hapus item ini?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?>
          <tr><td colspan="7" class="text-center">Tidak ada data.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
