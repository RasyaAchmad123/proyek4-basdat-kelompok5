<?php require '../layout/header.php';
$q = trim($_GET['q'] ?? ''); $kat = $_GET['kat'] ?? '';
$sql = "SELECT p.*, k.nama_kategori, s.nama_pemasok FROM produk p
  JOIN kategori k ON k.id_kategori=p.id_kategori JOIN pemasok s ON s.id_pemasok=p.id_pemasok WHERE 1=1"; $par = [];
if ($q!=='') { $sql .= " AND (p.nama_produk ILIKE ? OR p.id_produk ILIKE ?)"; $par[] = "%$q%"; $par[] = "%$q%"; }
if ($kat!=='') { $sql .= " AND p.id_kategori=?"; $par[] = $kat; }
$s = $pdo->prepare($sql." ORDER BY p.id_produk"); $s->execute($par); $rows = $s->fetchAll();
$kats = $pdo->query("SELECT id_kategori,nama_kategori FROM kategori ORDER BY nama_kategori")->fetchAll(); ?>
<h2>Daftar Produk</h2>
<form class="cari" method="get"><input name="q" placeholder="Cari nama atau ID produk..." value="<?= e($q) ?>">
<select name="kat"><option value="">Semua kategori</option>
<?php foreach ($kats as $k): ?><option value="<?= e($k['id_kategori']) ?>" <?= $kat===$k['id_kategori']?'selected':'' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach; ?></select>
<button class="btn">Cari</button><a class="btn sec" href="index.php">Reset</a></form>
<p><a class="btn" href="create.php">+ Tambah Produk</a> <small><?= count($rows) ?> produk</small></p>
<table><tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Pemasok</th><th>Jual</th><th>Beli</th><th>Stok</th><th>Aktif</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): $tipis = $r['status_aktif'] && $r['stok'] <= $r['stok_minimum']; ?><tr><td><?= e($r['id_produk']) ?></td><td><?= e($r['nama_produk']) ?></td><td><?= e($r['nama_kategori']) ?></td><td><?= e($r['nama_pemasok']) ?></td>
<td><?= rupiah($r['harga_jual']) ?></td><td><?= rupiah($r['harga_beli']) ?></td><td class="<?= $tipis?'warn':'' ?>"><?= $r['stok'] ?> <?= e($r['satuan']) ?><?= $tipis?' (menipis)':'' ?></td><td><?= $r['status_aktif']?'Ya':'Tidak' ?></td><td>
<a class="btn sec" href="edit.php?id=<?= urlencode($r['id_produk']) ?>">Edit</a>
<form method="post" action="delete.php" style="display:inline" onsubmit="return hapus(this)"><input type="hidden" name="id" value="<?= e($r['id_produk']) ?>"><button class="btn del">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="9">Tidak ada produk yang cocok.</td></tr><?php endif; ?></table>
<?php require '../layout/footer.php'; ?>
