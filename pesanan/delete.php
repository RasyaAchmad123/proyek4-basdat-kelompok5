<?php require '../config/db.php';
$m = ''; $id = (int)($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    $pdo->beginTransaction();
    $st = $pdo->prepare("SELECT status_pesanan FROM pesanan WHERE id_pesanan=? FOR UPDATE"); $st->execute([$id]);
    if ($st->fetchColumn()==='Baru')   // pesanan baru yang belum diproses: stok dikembalikan
      $pdo->prepare("UPDATE produk p SET stok=p.stok+d.jumlah FROM detail_pesanan d WHERE d.id_produk=p.id_produk AND d.id_pesanan=?")->execute([$id]);
    $pdo->prepare("DELETE FROM pesanan WHERE id_pesanan=?")->execute([$id]);
    $pdo->commit(); $m='Pesanan berhasil dihapus';
  } catch (PDOException $e) { $pdo->rollBack(); $m='Gagal: pesanan sudah punya pembayaran/pengiriman/kasbon'; }
}
header('Location: index.php?msg='.urlencode($m));
