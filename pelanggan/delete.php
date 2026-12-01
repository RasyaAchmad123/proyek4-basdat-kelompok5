<?php require '../config/db.php';
$m = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try { $pdo->prepare("DELETE FROM pelanggan WHERE id_pelanggan=?")->execute([$_POST['id'] ?? '']); $m='Pelanggan berhasil dihapus'; }
  catch (PDOException $e) { $m='Gagal: pelanggan masih punya pesanan'; }
}
header('Location: index.php?msg='.urlencode($m));
