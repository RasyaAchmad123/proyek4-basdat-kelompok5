<?php foreach ($errors as $er): ?><div class="err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post">
<label>Nama</label><input name="nama" maxlength="100" value="<?= e($d['nama']) ?>">
<label>No. WhatsApp (mis. 081234567890)</label><input name="no_whatsapp" maxlength="15" value="<?= e($d['no_whatsapp']) ?>">
<label>Alamat</label><input name="alamat" maxlength="200" value="<?= e($d['alamat']) ?>">
<p><button class="btn">Simpan</button> <a class="btn sec" href="index.php">Batal</a></p></form>
