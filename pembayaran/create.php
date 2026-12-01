<?php require '../layout/header.php';
$edit = false; $errors = []; $metodeOpt = ['Tunai','Transfer','QRIS','Kasbon'];
$pesananOpt = $pdo->query("SELECT o.id_pesanan,o.status_pesanan,c.nama,COALESCE(SUM(d.jumlah*d.harga_satuan),0) AS total
  FROM pesanan o JOIN pelanggan c ON c.id_pelanggan=o.id_pelanggan LEFT JOIN detail_pesanan d ON d.id_pesanan=o.id_pesanan
  WHERE o.status_pesanan<>'Dibatalkan' AND NOT EXISTS (SELECT 1 FROM pembayaran b WHERE b.id_pesanan=o.id_pesanan AND b.status_pembayaran IN ('Lunas','Kasbon'))
  GROUP BY o.id_pesanan,c.nama ORDER BY o.id_pesanan DESC")->fetchAll();
$d = ['id_pesanan'=>'','metode_pembayaran'=>'Tunai','jumlah_bayar'=>'','tgl_bayar'=>date('Y-m-d'),'status_pembayaran'=>'Lunas','jatuh_tempo'=>date('Y-m-d',strtotime('+7 days'))];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require '_validasi.php';
  if (!in_array((string)$d['id_pesanan'], array_map('strval', array_column($pesananOpt,'id_pesanan')), true)) $errors[]='Pesanan wajib dipilih.';
  if (!$errors) {
    try {
      $pdo->beginTransaction();
      $kasbon = $d['metode_pembayaran']==='Kasbon';
      if ($kasbon) {
        $t = $pdo->prepare("SELECT COALESCE(SUM(jumlah*harga_satuan),0) FROM detail_pesanan WHERE id_pesanan=?"); $t->execute([$d['id_pesanan']]); $total = $t->fetchColumn();
        $pdo->prepare("INSERT INTO pembayaran (id_pesanan,metode_pembayaran,jumlah_bayar,tgl_bayar,status_pembayaran) VALUES (?,'Kasbon',0,NULL,'Kasbon')")->execute([$d['id_pesanan']]);
        $pdo->prepare("INSERT INTO kasbon (id_pesanan,jumlah_utang,jatuh_tempo,status_kasbon) VALUES (?,?,?,'Belum Lunas')")->execute([$d['id_pesanan'],$total,$d['jatuh_tempo']]);
      } else {
        $pdo->prepare("INSERT INTO pembayaran (id_pesanan,metode_pembayaran,jumlah_bayar,tgl_bayar,status_pembayaran) VALUES (?,?,?,?,?)")
            ->execute([$d['id_pesanan'],$d['metode_pembayaran'],$d['jumlah_bayar'],$d['tgl_bayar']?:null,$d['status_pembayaran']]);
      }
      if ($kasbon || $d['status_pembayaran']==='Lunas')
        $pdo->prepare("UPDATE pesanan SET status_pesanan='Disiapkan' WHERE id_pesanan=? AND status_pesanan='Baru'")->execute([$d['id_pesanan']]);
      $pdo->commit(); header('Location: index.php?msg=Pembayaran+berhasil+dicatat'); exit;
    } catch (PDOException $ex) { $pdo->rollBack(); $errors[] = 'Gagal menyimpan: '.$ex->getMessage(); }
  }
} ?>
<h2>Catat Pembayaran</h2><?php require '_form.php'; require '../layout/footer.php'; ?>
