<?php require_once __DIR__ . '/../config/db.php'; $base = '/tokokita'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>TokoKita – Warung Online</title>
<style>
body{font-family:Arial,sans-serif;margin:0;background:#f8edda;color:#111}
nav{background:#111;padding:14px 30px}nav a{color:#f8edda;margin-right:20px;text-decoration:none;font-weight:bold}
main{max-width:1000px;margin:30px auto;padding:0 20px}
table{width:100%;border-collapse:collapse;background:#fff}th,td{padding:10px;border-bottom:1px solid #e3d3b3;text-align:left;vertical-align:top}
th{background:#111;color:#f8edda}
.btn{display:inline-block;padding:6px 12px;border-radius:5px;background:#8b5e34;color:#fff;text-decoration:none;border:0;cursor:pointer;font-size:14px}
.btn.del{background:#a94438}.btn.sec{background:#5e5649}
label{display:block;margin-top:14px;font-weight:bold}input,select,textarea{width:100%;padding:8px;margin-top:4px;box-sizing:border-box}
input[type=checkbox]{width:auto}
.err{background:#fde2e0;padding:10px;margin:10px 0;border-radius:5px}.ok{background:#e3efd9;padding:10px;margin:10px 0;border-radius:5px}
.cari{display:flex;gap:8px;margin:0 0 14px}.cari input,.cari select{width:auto;margin:0}.cari input[name=q]{flex:1}
.kartu{display:flex;gap:14px;margin:14px 0;flex-wrap:wrap}.kartu div{flex:1;min-width:160px;background:#fff;padding:16px;border-radius:8px}.kartu b{display:block;font-size:22px;margin-top:6px}
.warn{color:#a94438;font-weight:bold}.note{color:#5e5649;font-size:13px}h3{margin-top:28px}
@media print{nav,.cari,.noprint{display:none}}
</style></head><body>
<nav><a href="<?= $base ?>/index.php">TokoKita</a><a href="<?= $base ?>/produk/">Produk</a><a href="<?= $base ?>/pelanggan/">Pelanggan</a><a href="<?= $base ?>/pesanan/">Pesanan</a><a href="<?= $base ?>/pembayaran/">Pembayaran</a><a href="<?= $base ?>/pengiriman/">Pengiriman</a><a href="<?= $base ?>/laporan/">Laporan</a></nav><main>
<?php if (!empty($_GET['msg'])): ?><div class="ok"><?= e($_GET['msg']) ?></div><?php endif; ?>
