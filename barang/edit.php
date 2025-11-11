<?php
require 'lib/koneksi.php';
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: list.php'); exit;
}

// ambil data awal
$stmt = $pdo->prepare("SELECT * FROM invent_items WHERE item_id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();
if (!$item) { header('Location: list.php'); exit; }

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_label = trim($_POST['item_label'] ?? '');
    $qty = trim($_POST['qty'] ?? '');
    $status_condition = trim($_POST['status_condition'] ?? '');
    $location_place = trim($_POST['location_place'] ?? '');

    if ($item_label === '') $errors[] = 'Nama barang harus diisi.';
    if ($qty === '' || !ctype_digit($qty)) $errors[] = 'Jumlah harus angka dan tidak kosong.';
    if ($status_condition === '') $errors[] = 'Kondisi harus diisi.';
    if ($location_place === '') $errors[] = 'Lokasi harus diisi.';

    if (empty($errors)) {
        $sql = "UPDATE invent_items SET item_label = :item_label, qty = :qty, status_condition = :status_condition, location_place = :location_place WHERE item_id = :id";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                ':item_label'=>$item_label,
                ':qty'=>(int)$qty,
                ':status_condition'=>$status_condition,
                ':location_place'=>$location_place,
                ':id'=>$id
            ]);
            $success = 'Data berhasil diupdate.';
            // refresh data
            $stmt = $pdo->prepare("SELECT * FROM invent_items WHERE item_id = :id");
            $stmt->execute([':id' => $id]);
            $item = $stmt->fetch();
        } catch (PDOException $e) {
            $errors[] = 'Gagal update: ' . $e->getMessage();
        }
    }
}
?>
<!-- HTML mirip tambah.php, prefill dengan $item -->
<!-- (Potong di sini untuk singkat, gunakan pola sama seperti pada tambah.php) -->
