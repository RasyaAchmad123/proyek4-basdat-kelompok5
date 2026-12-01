<?php require '../layout/header.php';
$edit = false; $errors = [];
$pesananOpt = $pdo->query("SELECT o.id_pesanan,c.nama,c.alamat FROM pesanan o JOIN pelanggan c ON c.id_pelanggan=o.id_pelanggan
  WHERE o.status_pesanan='Disiapkan' AND NOT EXISTS (SELECT 1 FROM pengiriman g WHERE g.id_pesanan=o.id_pesanan) ORDER BY o.id_pesanan")->fetchAll();
$d = ['id_pesanan'=>'','metode_serah'=>'Antar','tgl_kirim'=>date('Y-m-d'),'tgl_diterima'=>'','biaya_antar'=>'0'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require '_validasi.php';
  if (!in_array((string)$d['id_pesanan'], array_map('strval', array_column($pesananOpt,'id_pesanan')), true)) $errors[]='Pesanan wajib dipilih.';
  if (!$errors) {
    try {
      $pdo->beginTransaction();
      $pdo->prepare("INSERT INTO pengiriman (id_pesanan,metode_serah,tgl_kirim,tgl_diterima,biaya_antar) VALUES (?,?,?,?,?)")
          ->execute([$d['id_pesanan'],$d['metode_serah'],$d['tgl_kirim'],$d['tgl_diterima']?:null,$d['biaya_antar']]);
      $pdo->prepare("UPDATE pesanan SET status_pesanan=? WHERE id_pesanan=? AND status_pesanan='Disiapkan'")
          ->execute([$d['tgl_diterima']!=='' ? 'Selesai' : 'Siap Antar/Ambil', $d['id_pesanan']]);
      $pdo->commit(); header('Location: index.php?msg=Antar%2FAmbil+berhasil+dicatat'); exit;
    } catch (PDOException $ex) { $pdo->rollBack(); $errors[] = 'Gagal menyimpan: '.$ex->getMessage(); }
  }
} ?>
<h2>Catat Antar / Ambil</h2><?php require '_form.php'; require '../layout/footer.php'; ?>
