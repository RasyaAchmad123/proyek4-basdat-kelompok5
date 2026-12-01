<?php require '../layout/header.php';
$q = trim($_GET['q'] ?? ''); $st = $_GET['status'] ?? '';
$sql = "SELECT b.*, c.nama FROM pembayaran b JOIN pesanan o ON o.id_pesanan=b.id_pesanan JOIN pelanggan c ON c.id_pelanggan=o.id_pelanggan WHERE 1=1"; $par = [];
if ($q!=='') { $sql .= " AND (c.nama ILIKE ? OR b.id_pesanan::text=? OR b.metode_pembayaran ILIKE ?)"; array_push($par,"%$q%",ltrim($q,'#'),"%$q%"); }
if ($st!=='') { $sql .= " AND b.status_pembayaran=?"; $par[] = $st; }
$s = $pdo->prepare($sql." ORDER BY b.id_pembayaran DESC"); $s->execute($par); $rows = $s->fetchAll();
$kas = $pdo->query("SELECT k.*, c.nama FROM kasbon k JOIN pesanan o ON o.id_pesanan=k.id_pesanan JOIN pelanggan c ON c.id_pelanggan=o.id_pelanggan
  ORDER BY (k.status_kasbon='Lunas'), k.jatuh_tempo")->fetchAll(); ?>
<h2>Daftar Pembayaran</h2>
<form class="cari" method="get"><input name="q" placeholder="Cari pelanggan, no. pesanan, atau metode..." value="<?= e($q) ?>">
<select name="status"><option value="">Semua status</option>
<?php foreach (['Menunggu','Lunas','Kasbon','Gagal'] as $o): ?><option <?= $st===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
<button class="btn">Cari</button><a class="btn sec" href="index.php">Reset</a></form>
<p><a class="btn" href="create.php">+ Catat Pembayaran</a> <small><?= count($rows) ?> pembayaran</small></p>
<table><tr><th>ID</th><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Jumlah</th><th>Tgl Bayar</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id_pembayaran'] ?></td><td>#<?= $r['id_pesanan'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['metode_pembayaran']) ?></td>
<td><?= rupiah($r['jumlah_bayar']) ?></td><td><?= e($r['tgl_bayar'] ?: '-') ?></td><td><?= e($r['status_pembayaran']) ?></td><td>
<?php if ($r['metode_pembayaran']!=='Kasbon'): ?><a class="btn sec" href="edit.php?id=<?= $r['id_pembayaran'] ?>">Edit</a><?php endif; ?>
<form method="post" action="delete.php" style="display:inline" onsubmit="return hapus(this)"><input type="hidden" name="id" value="<?= $r['id_pembayaran'] ?>"><button class="btn del">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="8">Tidak ada pembayaran yang cocok.</td></tr><?php endif; ?></table>
<h3>Kasbon (utang pelanggan)</h3>
<table><tr><th>ID</th><th>Pesanan</th><th>Pelanggan</th><th>Utang</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($kas as $k): $telat = $k['status_kasbon']==='Belum Lunas' && $k['jatuh_tempo'] < date('Y-m-d'); ?><tr><td><?= $k['id_kasbon'] ?></td><td>#<?= $k['id_pesanan'] ?></td><td><?= e($k['nama']) ?></td>
<td><?= rupiah($k['jumlah_utang']) ?></td><td class="<?= $telat?'warn':'' ?>"><?= e($k['jatuh_tempo']) ?><?= $telat?' (terlambat)':'' ?></td><td><?= e($k['status_kasbon']) ?></td><td>
<?php if ($k['status_kasbon']==='Belum Lunas'): ?><form method="post" action="kasbon_lunas.php" style="display:inline" onsubmit="return confirm('Tandai kasbon ini sudah dilunasi?')"><input type="hidden" name="id" value="<?= $k['id_kasbon'] ?>"><button class="btn sec">Tandai Lunas</button></form><?php else: ?>-<?php endif; ?></td></tr>
<?php endforeach; if (!$kas): ?><tr><td colspan="7">Belum ada kasbon.</td></tr><?php endif; ?></table>
<?php require '../layout/footer.php'; ?>
