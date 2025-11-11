<?php
require 'lib/koneksi.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM invent_items WHERE item_id = :id");
    $stmt->execute([':id' => $id]);
}
header('Location: list.php');
exit;
