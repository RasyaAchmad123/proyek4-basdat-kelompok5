<?php require '../layout/header.php';
$id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare("SELECT * FROM pesanan WHERE id_pesanan=?"); $s->execute([$id]); $d = $s->fetch();
if (!$d) die('Data tidak ditemukan.');
$opsi = ['Baru','Disiapkan','Siap Antar/Ambil','Selesai','Dibatalkan']; $errors = []; $old = $d['status_pesanan'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $new = $_POST['status'] ?? '';
  if (!in_array($new, $opsi, true)) $errors[]='Status tidak valid.';
  else {
    try {
      $pdo->beginTransaction();
      if ($new==='Dibatalkan' && $old!=='Dibatalkan') {      // batal: stok dikembalikan
        $pdo->prepare("UPDATE produk p SET stok=p.stok+d.jumlah FROM detail_pesanan d WHERE d.id_produk=p.id_produk AND d.id_pesanan=?")->execute([$id]);
      } elseif ($old==='Dibatalkan' && $new!=='Dibatalkan') { // aktifkan lagi: stok dikurangi
        $k = $pdo->prepare("SELECT p.nama_produk FROM detail_pesanan d JOIN produk p ON p.id_produk=d.id_produk WHERE d.id_pesanan=? AND p.stok<d.jumlah");
        $k->execute([$id]); $kurang = $k->fetchColumn();
        if ($kurang) throw new Exception("Stok $kurang tidak cukup untuk mengaktifkan pesanan ini lagi.");
        $pdo->prepare("UPDATE produk p SET stok=p.stok-d.jumlah FROM detail_pesanan d WHERE d.id_produk=p.id_produk AND d.id_pesanan=?")->execute([$id]);
      }
      $pdo->prepare("UPDATE pesanan SET status_pesanan=? WHERE id_pesanan=?")->execute([$new,$id]);
      $pdo->commit(); header('Location: index.php?msg=Status+pesanan+diubah'); exit;
    } catch (Exception $ex) { $pdo->rollBack(); $errors[] = $ex->getMessage(); }
  }
} ?>
<h2>Ubah Status Pesanan #<?= $id ?></h2>
<?php foreach ($errors as $er): ?><div class="err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post"><label>Status</label><select name="status">
<?php foreach ($opsi as $o): ?><option <?= $old===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
<p class="note">Dibatalkan = stok barang dikembalikan. Status juga berubah otomatis dari modul Pembayaran dan Pengiriman.</p>
<p><button class="btn">Simpan</button> <a class="btn sec" href="index.php">Batal</a></p></form>
<?php require '../layout/footer.php'; ?>
