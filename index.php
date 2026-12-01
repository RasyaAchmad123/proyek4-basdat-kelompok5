<?php require 'layout/header.php';
$baru = $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status_pesanan='Baru'")->fetchColumn();
$tipis = $pdo->query("SELECT COUNT(*) FROM produk WHERE status_aktif AND stok<=stok_minimum")->fetchColumn();
$utang = $pdo->query("SELECT COALESCE(SUM(jumlah_utang),0) FROM kasbon WHERE status_kasbon='Belum Lunas'")->fetchColumn(); ?>
<h1>TokoKita – Warung Online</h1>
<p>Dashboard Owner Warung. Proses utama: <b>Pemesanan &amp; Status Pesanan</b> (terima pesanan → pembayaran → siapkan → antar/ambil → selesai).</p>
<div class="kartu"><div>Pesanan baru<b><?= (int)$baru ?></b></div><div>Stok menipis<b><?= (int)$tipis ?></b></div><div>Kasbon belum lunas<b><?= rupiah($utang) ?></b></div></div>
<p><a class="btn" href="pesanan/create.php">+ Terima Pesanan</a> <a class="btn" href="produk/">Produk</a> <a class="btn" href="pelanggan/">Pelanggan</a>
<a class="btn" href="pesanan/">Pesanan</a> <a class="btn" href="pembayaran/">Pembayaran</a> <a class="btn" href="pengiriman/">Pengiriman</a> <a class="btn sec" href="laporan/">Laporan</a></p>
<?php require 'layout/footer.php'; ?>
