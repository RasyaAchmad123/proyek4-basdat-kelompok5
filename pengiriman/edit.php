<?php require '../layout/header.php';
$edit = true; $errors = []; $id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare("SELECT * FROM pengiriman WHERE id_pengiriman=?"); $s->execute([$id]); $d = $s->fetch();
if (!$d) die('Data tidak ditemukan.');
$d['tgl_kirim'] = (string)$d['tgl_kirim']; $d['tgl_diterima'] = (string)$d['tgl_diterima'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require '_validasi.php';
  if (!$errors) {
    try {
      $pdo->beginTransaction();
      $pdo->prepare("UPDATE pengiriman SET metode_serah=?,tgl_kirim=?,tgl_diterima=?,biaya_antar=? WHERE id_pengiriman=?")
          ->execute([$d['metode_serah'],$d['tgl_kirim'],$d['tgl_diterima']?:null,$d['biaya_antar'],$id]);
      if ($d['tgl_diterima']!=='')
        $pdo->prepare("UPDATE pesanan SET status_pesanan='Selesai' WHERE id_pesanan=? AND status_pesanan='Siap Antar/Ambil'")->execute([$d['id_pesanan']]);
      else
        $pdo->prepare("UPDATE pesanan SET status_pesanan='Siap Antar/Ambil' WHERE id_pesanan=? AND status_pesanan='Selesai'")->execute([$d['id_pesanan']]);
      $pdo->commit(); header('Location: index.php?msg=Antar%2FAmbil+berhasil+diubah'); exit;
    } catch (PDOException $ex) { $pdo->rollBack(); $errors[] = 'Gagal menyimpan: '.$ex->getMessage(); }
  }
} ?>
<h2>Ubah Antar / Ambil #<?= $id ?></h2><?php require '_form.php'; require '../layout/footer.php'; ?>
