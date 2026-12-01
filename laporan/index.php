<?php require '../layout/header.php';
$dari = $_GET['dari'] ?? ''; $sampai = $_GET['sampai'] ?? '';
$w = ''; $par = [];
if ($dari!=='' && strtotime($dari))     { $w .= " AND o.tgl_pesan >= ?"; $par[] = $dari; }
if ($sampai!=='' && strtotime($sampai)) { $w .= " AND o.tgl_pesan <= ?"; $par[] = $sampai; }
function ambil($pdo, $sql, $par) { $s = $pdo->prepare($sql); $s->execute($par); return $s->fetchAll(); }
function tampil($judul, $rows, $kolom) { ?>
  <h3><?= e($judul) ?></h3>
  <table><tr><?php foreach ($kolom as $h => $k): ?><th><?= e($h) ?></th><?php endforeach; ?></tr>
  <?php foreach ($rows as $r): ?><tr><?php foreach ($kolom as $k): ?><td><?= is_array($k) ? rupiah($r[$k[0]]) : e($r[$k]) ?></td><?php endforeach; ?></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="<?= count($kolom) ?>">Belum ada data.</td></tr><?php endif; ?></table>
<?php }
$aktif = "o.status_pesanan<>'Dibatalkan'";
$dasar = "FROM pesanan o JOIN detail_pesanan d ON d.id_pesanan=o.id_pesanan JOIN produk p ON p.id_produk=d.id_produk WHERE $aktif $w";
$ringkas = ambil($pdo, "SELECT COUNT(DISTINCT o.id_pesanan) AS pesanan, COALESCE(SUM(d.jumlah),0) AS unit,
  COALESCE(SUM(d.jumlah*d.harga_satuan),0) AS omzet, COALESCE(SUM(d.jumlah*(d.harga_satuan-p.harga_beli)),0) AS untung $dasar", $par)[0];
$harian = ambil($pdo, "SELECT o.tgl_pesan AS hari, COUNT(DISTINCT o.id_pesanan) AS pesanan, SUM(d.jumlah*d.harga_satuan) AS omzet,
  SUM(d.jumlah*(d.harga_satuan-p.harga_beli)) AS untung $dasar GROUP BY o.tgl_pesan ORDER BY o.tgl_pesan DESC", $par);
$laris = ambil($pdo, "SELECT p.nama_produk, SUM(d.jumlah) AS qty, SUM(d.jumlah*d.harga_satuan) AS omzet $dasar
  GROUP BY p.id_produk,p.nama_produk ORDER BY qty DESC, omzet DESC LIMIT 5", $par);
$status = ambil($pdo, "SELECT o.status_pesanan, COUNT(*) AS jumlah FROM pesanan o WHERE 1=1 $w GROUP BY o.status_pesanan ORDER BY jumlah DESC", $par);
$metode = ambil($pdo, "SELECT b.metode_pembayaran, COUNT(*) AS transaksi, SUM(b.jumlah_bayar) AS total
  FROM pembayaran b JOIN pesanan o ON o.id_pesanan=b.id_pesanan WHERE b.status_pembayaran='Lunas' $w GROUP BY b.metode_pembayaran ORDER BY total DESC", $par);
$menipis = $pdo->query("SELECT nama_produk, stok, stok_minimum, satuan FROM produk WHERE status_aktif AND stok<=stok_minimum ORDER BY stok")->fetchAll();
$kasbon = $pdo->query("SELECT c.nama, k.id_pesanan, k.jumlah_utang, k.jatuh_tempo,
  CASE WHEN k.jatuh_tempo<CURRENT_DATE THEN 'Terlambat' ELSE 'Berjalan' END AS ket
  FROM kasbon k JOIN pesanan o ON o.id_pesanan=k.id_pesanan JOIN pelanggan c ON c.id_pelanggan=o.id_pelanggan
  WHERE k.status_kasbon='Belum Lunas' ORDER BY k.jatuh_tempo")->fetchAll();
$totalKasbon = array_sum(array_column($kasbon,'jumlah_utang')); ?>
<h2>Laporan Warung</h2>
<form class="cari"><label style="margin:0;align-self:center">Dari</label><input type="date" name="dari" value="<?= e($dari) ?>">
<label style="margin:0;align-self:center">Sampai</label><input type="date" name="sampai" value="<?= e($sampai) ?>">
<button class="btn">Terapkan</button><a class="btn sec" href="index.php">Reset</a><a class="btn noprint" href="#" onclick="window.print();return false;">Cetak</a></form>
<p class="note">Omzet = jumlah × harga jual saat transaksi. Untung = omzet − (jumlah × harga beli produk saat ini). Pesanan Dibatalkan tidak dihitung.</p>
<div class="kartu"><div>Pesanan aktif<b><?= (int)$ringkas['pesanan'] ?></b></div><div>Unit terjual<b><?= (int)$ringkas['unit'] ?></b></div>
<div>Omzet<b><?= rupiah($ringkas['omzet']) ?></b></div><div>Untung<b><?= rupiah($ringkas['untung']) ?></b></div><div>Kasbon belum lunas<b><?= rupiah($totalKasbon) ?></b></div></div>
<?php
tampil('Omzet dan untung harian', $harian, ['Tanggal'=>'hari','Pesanan'=>'pesanan','Omzet'=>['omzet'],'Untung'=>['untung']]);
tampil('5 barang terlaris', $laris, ['Barang'=>'nama_produk','Terjual'=>'qty','Omzet'=>['omzet']]);
tampil('Kasbon belum lunas', $kasbon, ['Pelanggan'=>'nama','Pesanan'=>'id_pesanan','Utang'=>['jumlah_utang'],'Jatuh tempo'=>'jatuh_tempo','Keterangan'=>'ket']);
tampil('Stok menipis (stok ≤ stok minimum)', $menipis, ['Barang'=>'nama_produk','Stok'=>'stok','Stok minimum'=>'stok_minimum','Satuan'=>'satuan']);
tampil('Pesanan per status', $status, ['Status'=>'status_pesanan','Jumlah'=>'jumlah']);
tampil('Pembayaran lunas per metode', $metode, ['Metode'=>'metode_pembayaran','Transaksi'=>'transaksi','Total'=>['total']]);
require '../layout/footer.php'; ?>
