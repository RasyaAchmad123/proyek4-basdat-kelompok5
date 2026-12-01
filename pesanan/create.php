<?php require '../layout/header.php';
$pel = $pdo->query("SELECT id_pelanggan,nama,alamat FROM pelanggan ORDER BY nama")->fetchAll();
$prd = $pdo->query("SELECT id_produk,nama_produk,harga_jual,stok,satuan FROM produk WHERE status_aktif AND stok>0 ORDER BY nama_produk")->fetchAll();
$N = 4; $errors = []; $pil = $_POST['id_pelanggan'] ?? '';
$items = $_POST['produk'] ?? array_fill(0,$N,''); $qty = $_POST['jumlah'] ?? array_fill(0,$N,'1');
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $lines = [];
  foreach ($items as $i => $pid) {
    if ($pid==='') continue;
    $q = $qty[$i] ?? '';
    if (!ctype_digit((string)$q) || $q<1) { $errors[]='Jumlah tiap barang minimal 1.'; break; }
    $lines[$pid] = ($lines[$pid] ?? 0) + (int)$q;   // barang sama digabung (PK detail = pesanan + produk)
  }
  if ($pil==='') $errors[]='Pelanggan wajib dipilih.';
  if (!$lines) $errors[]='Pilih minimal satu barang.';
  if (!$errors) {
    try {
      $pdo->beginTransaction();
      $s = $pdo->prepare("INSERT INTO pesanan (id_pelanggan) VALUES (?) RETURNING id_pesanan");
      $s->execute([$pil]); $idPesanan = $s->fetchColumn();
      foreach ($lines as $pid => $q) {
        $c = $pdo->prepare("SELECT nama_produk,harga_jual,stok FROM produk WHERE id_produk=? AND status_aktif FOR UPDATE"); $c->execute([$pid]); $p = $c->fetch();
        if (!$p) throw new Exception('Barang tidak tersedia.');
        if ($p['stok'] < $q) throw new Exception("Stok {$p['nama_produk']} tidak cukup (sisa {$p['stok']}).");
        $pdo->prepare("INSERT INTO detail_pesanan (id_pesanan,id_produk,jumlah,harga_satuan) VALUES (?,?,?,?)")->execute([$idPesanan,$pid,$q,$p['harga_jual']]);
        $pdo->prepare("UPDATE produk SET stok=stok-? WHERE id_produk=?")->execute([$q,$pid]);
      }
      $pdo->commit(); header('Location: index.php?msg='.urlencode("Pesanan #$idPesanan berhasil dicatat")); exit;
    } catch (Exception $ex) { $pdo->rollBack(); $errors[] = $ex->getMessage(); }
  }
} ?>
<h2>Terima Pesanan</h2>
<?php foreach ($errors as $er): ?><div class="err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post">
<label>Pelanggan (pesan lewat WhatsApp)</label><select name="id_pelanggan"><option value="">-- pilih --</option>
<?php foreach ($pel as $x): ?><option value="<?= e($x['id_pelanggan']) ?>" <?= $pil===$x['id_pelanggan']?'selected':'' ?>><?= e($x['nama'].' – '.$x['alamat']) ?></option><?php endforeach; ?></select>
<h3>Barang yang dipesan</h3>
<?php for ($i=0;$i<$N;$i++): ?>
<div style="display:flex;gap:10px"><select name="produk[]" style="flex:3"><option value="">-- barang <?= $i+1 ?> --</option>
<?php foreach ($prd as $p): ?><option value="<?= e($p['id_produk']) ?>" <?= ($items[$i]??'')===$p['id_produk']?'selected':'' ?>><?= e($p['nama_produk']) ?> (<?= rupiah($p['harga_jual']) ?>, stok <?= $p['stok'] ?>)</option><?php endforeach; ?></select>
<input type="number" name="jumlah[]" min="1" value="<?= e($qty[$i] ?? '1') ?>" style="flex:1"></div>
<?php endfor; ?>
<p><button class="btn">Simpan Pesanan</button> <a class="btn sec" href="index.php">Batal</a></p></form>
<?php require '../layout/footer.php'; ?>
