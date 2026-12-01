<?php require '../layout/header.php';
$edit = true; $errors = []; $id = (int)($_GET['id'] ?? 0); $metodeOpt = ['Tunai','Transfer','QRIS'];
$s = $pdo->prepare("SELECT * FROM pembayaran WHERE id_pembayaran=?"); $s->execute([$id]); $d = $s->fetch();
if (!$d) die('Data tidak ditemukan.');
if ($d['metode_pembayaran']==='Kasbon') die('Pembayaran kasbon dikelola lewat tabel Kasbon (Tandai Lunas). <a href="index.php">Kembali</a>');
$d['tgl_bayar'] = (string)$d['tgl_bayar']; $d['jatuh_tempo'] = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require '_validasi.php';
  if (!$errors) {
    try {
      $pdo->beginTransaction();
      $pdo->prepare("UPDATE pembayaran SET metode_pembayaran=?,jumlah_bayar=?,tgl_bayar=?,status_pembayaran=? WHERE id_pembayaran=?")
          ->execute([$d['metode_pembayaran'],$d['jumlah_bayar'],$d['tgl_bayar']?:null,$d['status_pembayaran'],$id]);
      if ($d['status_pembayaran']==='Lunas')
        $pdo->prepare("UPDATE pesanan SET status_pesanan='Disiapkan' WHERE id_pesanan=? AND status_pesanan='Baru'")->execute([$d['id_pesanan']]);
      $pdo->commit(); header('Location: index.php?msg=Pembayaran+berhasil+diubah'); exit;
    } catch (PDOException $ex) { $pdo->rollBack(); $errors[] = 'Gagal menyimpan: '.$ex->getMessage(); }
  }
} ?>
<h2>Ubah Pembayaran #<?= $id ?></h2><?php require '_form.php'; require '../layout/footer.php'; ?>
