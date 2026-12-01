<?php $kat = $pdo->query("SELECT id_kategori,nama_kategori FROM kategori ORDER BY nama_kategori")->fetchAll();
$pem = $pdo->query("SELECT id_pemasok,nama_pemasok FROM pemasok ORDER BY nama_pemasok")->fetchAll(); ?>
<?php foreach ($errors as $er): ?><div class="err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post">
<label>Nama Produk</label><input name="nama_produk" maxlength="100" value="<?= e($d['nama_produk']) ?>">
<label>Satuan</label><input name="satuan" maxlength="20" value="<?= e($d['satuan']) ?>">
<label>Harga Jual</label><input type="number" name="harga_jual" min="0" value="<?= e($d['harga_jual']) ?>">
<label>Harga Beli (modal dari grosir)</label><input type="number" name="harga_beli" min="0" value="<?= e($d['harga_beli']) ?>">
<label>Stok</label><input type="number" name="stok" min="0" value="<?= e($d['stok']) ?>">
<label>Stok Minimum (batas stok menipis)</label><input type="number" name="stok_minimum" min="0" value="<?= e($d['stok_minimum']) ?>">
<label>Kategori</label><select name="id_kategori"><option value="">-- pilih --</option>
<?php foreach ($kat as $k): ?><option value="<?= e($k['id_kategori']) ?>" <?= $d['id_kategori']===$k['id_kategori']?'selected':'' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach; ?></select>
<label>Pemasok</label><select name="id_pemasok"><option value="">-- pilih --</option>
<?php foreach ($pem as $k): ?><option value="<?= e($k['id_pemasok']) ?>" <?= $d['id_pemasok']===$k['id_pemasok']?'selected':'' ?>><?= e($k['nama_pemasok']) ?></option><?php endforeach; ?></select>
<label><input type="checkbox" name="status_aktif" value="1" <?= $d['status_aktif']?'checked':'' ?>> Produk aktif (dijual)</label>
<p><button class="btn">Simpan</button> <a class="btn sec" href="index.php">Batal</a></p></form>
