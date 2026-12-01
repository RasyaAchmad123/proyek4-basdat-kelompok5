<?php require '../layout/header.php';
$q = trim($_GET['q'] ?? ''); $st = $_GET['status'] ?? '';
$sql = "SELECT g.*, c.nama, c.alamat FROM pengiriman g JOIN pesanan o ON o.id_pesanan=g.id_pesanan JOIN pelanggan c ON c.id_pelanggan=o.id_pelanggan WHERE 1=1"; $par = [];
if ($q!=='') { $sql .= " AND (c.nama ILIKE ? OR g.id_pesanan::text=?)"; array_push($par,"%$q%",ltrim($q,'#')); }
if ($st==='selesai') $sql .= " AND g.tgl_diterima IS NOT NULL";
if ($st==='proses') $sql .= " AND g.tgl_diterima IS NULL";
if ($st==='Antar' || $st==='Ambil') { $sql .= " AND g.metode_serah=?"; $par[] = $st; }
$s = $pdo->prepare($sql." ORDER BY g.id_pengiriman DESC"); $s->execute($par); $rows = $s->fetchAll(); ?>
<h2>Daftar Antar / Ambil</h2>
<form class="cari" method="get"><input name="q" placeholder="Cari pelanggan atau no. pesanan..." value="<?= e($q) ?>">
<select name="status"><option value="">Semua</option>
<option value="proses" <?= $st==='proses'?'selected':'' ?>>Belum diterima</option><option value="selesai" <?= $st==='selesai'?'selected':'' ?>>Sudah diterima</option>
<option <?= $st==='Antar'?'selected':'' ?>>Antar</option><option <?= $st==='Ambil'?'selected':'' ?>>Ambil</option></select>
<button class="btn">Cari</button><a class="btn sec" href="index.php">Reset</a></form>
<p><a class="btn" href="create.php">+ Catat Antar/Ambil</a> <small><?= count($rows) ?> data</small></p>
<table><tr><th>ID</th><th>Pesanan</th><th>Pelanggan</th><th>Serah</th><th>Tgl Kirim</th><th>Diterima</th><th>Biaya Antar</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id_pengiriman'] ?></td><td>#<?= $r['id_pesanan'] ?></td><td><?= e($r['nama']) ?><br><small><?= e($r['alamat']) ?></small></td><td><?= e($r['metode_serah']) ?></td>
<td><?= e($r['tgl_kirim']) ?></td><td><?= e($r['tgl_diterima'] ?: 'Belum') ?></td><td><?= rupiah($r['biaya_antar']) ?></td><td>
<a class="btn sec" href="edit.php?id=<?= $r['id_pengiriman'] ?>">Edit</a>
<form method="post" action="delete.php" style="display:inline" onsubmit="return hapus(this)"><input type="hidden" name="id" value="<?= $r['id_pengiriman'] ?>"><button class="btn del">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="8">Tidak ada data yang cocok.</td></tr><?php endif; ?></table>
<?php require '../layout/footer.php'; ?>
