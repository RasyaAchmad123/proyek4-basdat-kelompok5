<?php require '../config/db.php';
$m = ''; $id = (int)($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    $pdo->beginTransaction();
    $s = $pdo->prepare("SELECT id_pesanan,metode_pembayaran FROM pembayaran WHERE id_pembayaran=?"); $s->execute([$id]); $p = $s->fetch();
    if ($p && $p['metode_pembayaran']==='Kasbon') $pdo->prepare("DELETE FROM kasbon WHERE id_pesanan=?")->execute([$p['id_pesanan']]);
    $pdo->prepare("DELETE FROM pembayaran WHERE id_pembayaran=?")->execute([$id]);
    $pdo->commit(); $m = 'Pembayaran berhasil dihapus';
  } catch (PDOException $e) { $pdo->rollBack(); $m = 'Gagal menghapus pembayaran'; }
}
header('Location: index.php?msg='.urlencode($m));
