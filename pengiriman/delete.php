<?php require '../config/db.php';
$m = ''; $id = (int)($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    $pdo->beginTransaction();
    $s = $pdo->prepare("SELECT id_pesanan FROM pengiriman WHERE id_pengiriman=?"); $s->execute([$id]); $po = $s->fetchColumn();
    $pdo->prepare("DELETE FROM pengiriman WHERE id_pengiriman=?")->execute([$id]);
    if ($po) $pdo->prepare("UPDATE pesanan SET status_pesanan='Disiapkan' WHERE id_pesanan=? AND status_pesanan IN ('Siap Antar/Ambil','Selesai')")->execute([$po]);
    $pdo->commit(); $m = 'Data antar/ambil berhasil dihapus';
  } catch (PDOException $e) { $pdo->rollBack(); $m = 'Gagal menghapus data'; }
}
header('Location: index.php?msg='.urlencode($m));
