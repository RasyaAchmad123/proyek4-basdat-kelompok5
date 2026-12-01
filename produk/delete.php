<?php require '../config/db.php';
$m = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try { $pdo->prepare("DELETE FROM produk WHERE id_produk=?")->execute([$_POST['id'] ?? '']); $m='Produk berhasil dihapus'; }
  catch (PDOException $e) { $m='Gagal: produk sudah dipakai di pesanan (nonaktifkan lewat Edit)'; }
}
header('Location: index.php?msg='.urlencode($m));
