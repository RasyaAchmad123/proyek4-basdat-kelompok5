<?php foreach ($errors as $er): ?><div class="err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post">
<label>Pesanan</label>
<?php if ($edit): ?><input value="#<?= (int)$d['id_pesanan'] ?>" disabled>
<?php else: ?><select name="id_pesanan"><option value="">-- pilih pesanan (status Disiapkan, belum diserahkan) --</option>
<?php foreach ($pesananOpt as $p): ?><option value="<?= $p['id_pesanan'] ?>" <?= (string)$d['id_pesanan']===(string)$p['id_pesanan']?'selected':'' ?>>#<?= $p['id_pesanan'] ?> – <?= e($p['nama']) ?> – <?= e($p['alamat']) ?></option><?php endforeach; ?></select><?php endif; ?>
<label>Cara Serah</label><select name="metode_serah"><?php foreach (['Antar','Ambil'] as $o): ?><option <?= $d['metode_serah']===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
<label>Tanggal Antar / Siap Diambil</label><input type="date" name="tgl_kirim" value="<?= e($d['tgl_kirim']) ?>">
<label>Tanggal Diterima (kosongkan jika belum)</label><input type="date" name="tgl_diterima" value="<?= e($d['tgl_diterima']) ?>">
<label>Biaya Antar (0 jika diambil)</label><input type="number" name="biaya_antar" min="0" step="1" value="<?= e($d['biaya_antar']) ?>">
<p class="note">Status pesanan otomatis: "Siap Antar/Ambil" saat dicatat, "Selesai" saat tanggal diterima diisi.</p>
<p><button class="btn">Simpan</button> <a class="btn sec" href="index.php">Batal</a></p></form>
