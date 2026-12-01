<?php require '../layout/header.php';
$q = trim($_GET['q'] ?? ''); $st = $_GET['status'] ?? '';
$opsi = ['Baru','Disiapkan','Siap Antar/Ambil','Selesai','Dibatalkan'];
$sql = "SELECT o.id_pesanan,o.tgl_pesan,o.status_pesanan,c.nama AS pelanggan,
  COALESCE(SUM(d.jumlah*d.harga_satuan),0) AS total, string_agg(p.nama_produk||' x'||d.jumlah, ', ') AS item,
  (SELECT string_agg(b.status_pembayaran, ', ') FROM pembayaran b WHERE b.id_pesanan=o.id_pesanan) AS bayar,
  (SELECT g.metode_serah FROM pengiriman g WHERE g.id_pesanan=o.id_pesanan) AS serah
  FROM pesanan o JOIN pelanggan c ON c.id_pelanggan=o.id_pelanggan
  LEFT JOIN detail_pesanan d ON d.id_pesanan=o.id_pesanan LEFT JOIN produk p ON p.id_produk=d.id_produk WHERE 1=1"; $par = [];
if ($q!=='') {
  $sql .= " AND (c.nama ILIKE ? OR o.id_pesanan::text = ? OR EXISTS (SELECT 1 FROM detail_pesanan d2 JOIN produk p2 ON p2.id_produk=d2.id_produk
           WHERE d2.id_pesanan=o.id_pesanan AND p2.nama_produk ILIKE ?))";
  array_push($par, "%$q%", ltrim($q,'#'), "%$q%");
}
if ($st!=='') { $sql .= " AND o.status_pesanan=?"; $par[] = $st; }
$s = $pdo->prepare($sql." GROUP BY o.id_pesanan,c.nama ORDER BY o.id_pesanan DESC"); $s->execute($par); $rows = $s->fetchAll(); ?>
<h2>Riwayat Pesanan</h2>
<form class="cari" method="get"><input name="q" placeholder="Cari nama pelanggan, no. pesanan, atau barang..." value="<?= e($q) ?>">
<select name="status"><option value="">Semua status</option>
<?php foreach ($opsi as $o): ?><option <?= $st===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
<button class="btn">Cari</button><a class="btn sec" href="index.php">Reset</a></form>
<p><a class="btn" href="create.php">+ Terima Pesanan</a> <small><?= count($rows) ?> pesanan</small></p>
<table><tr><th>ID</th><th>Tanggal</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th>Bayar</th><th>Serah</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id_pesanan'] ?></td><td><?= e($r['tgl_pesan']) ?></td><td><?= e($r['pelanggan']) ?></td><td><?= e($r['item']) ?></td>
<td><?= rupiah($r['total']) ?></td><td><?= e($r['status_pesanan']) ?></td><td><?= e($r['bayar'] ?: 'Belum') ?></td><td><?= e($r['serah'] ?: '-') ?></td><td>
<a class="btn sec" href="edit.php?id=<?= $r['id_pesanan'] ?>">Status</a>
<form method="post" action="delete.php" style="display:inline" onsubmit="return hapus(this)"><input type="hidden" name="id" value="<?= $r['id_pesanan'] ?>"><button class="btn del">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="9">Tidak ada pesanan yang cocok.</td></tr><?php endif; ?></table>
<?php require '../layout/footer.php'; ?>
