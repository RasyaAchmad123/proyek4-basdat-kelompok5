<?php require '../layout/header.php';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM pelanggan WHERE 1=1"; $par = [];
if ($q!=='') { $sql .= " AND (nama ILIKE ? OR no_whatsapp ILIKE ? OR alamat ILIKE ? OR id_pelanggan ILIKE ?)"; array_push($par,"%$q%","%$q%","%$q%","%$q%"); }
$s = $pdo->prepare($sql." ORDER BY id_pelanggan"); $s->execute($par); $rows = $s->fetchAll(); ?>
<h2>Daftar Pelanggan</h2>
<form class="cari" method="get"><input name="q" placeholder="Cari nama, WhatsApp, alamat, atau ID..." value="<?= e($q) ?>">
<button class="btn">Cari</button><a class="btn sec" href="index.php">Reset</a></form>
<p><a class="btn" href="create.php">+ Tambah Pelanggan</a> <small><?= count($rows) ?> pelanggan</small></p>
<table><tr><th>ID</th><th>Nama</th><th>WhatsApp</th><th>Alamat</th><th>Terdaftar</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['id_pelanggan']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['no_whatsapp']) ?></td><td><?= e($r['alamat']) ?></td><td><?= e($r['tgl_daftar']) ?></td><td>
<a class="btn sec" href="edit.php?id=<?= urlencode($r['id_pelanggan']) ?>">Edit</a>
<form method="post" action="delete.php" style="display:inline" onsubmit="return hapus(this)"><input type="hidden" name="id" value="<?= e($r['id_pelanggan']) ?>"><button class="btn del">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6">Tidak ada pelanggan yang cocok.</td></tr><?php endif; ?></table>
<?php require '../layout/footer.php'; ?>
