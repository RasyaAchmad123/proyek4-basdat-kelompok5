<?php foreach ($errors as $er): ?><div class="err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post">
<label>Pesanan</label>
<?php if ($edit): ?><input value="#<?= (int)$d['id_pesanan'] ?>" disabled>
<?php else: ?><select name="id_pesanan" onchange="var t=this.selectedOptions[0].dataset.total; if(t) document.getElementById('jml').value=t;"><option value="">-- pilih pesanan --</option>
<?php foreach ($pesananOpt as $p): ?><option value="<?= $p['id_pesanan'] ?>" data-total="<?= e($p['total']) ?>" <?= (string)$d['id_pesanan']===(string)$p['id_pesanan']?'selected':'' ?>>#<?= $p['id_pesanan'] ?> – <?= e($p['nama']) ?> – <?= rupiah($p['total']) ?> (<?= e($p['status_pesanan']) ?>)</option><?php endforeach; ?></select><?php endif; ?>
<label>Metode Pembayaran</label><select name="metode_pembayaran" onchange="tog(this.value)">
<?php foreach ($metodeOpt as $o): ?><option <?= $d['metode_pembayaran']===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
<div id="bayar">
<label>Jumlah Bayar</label><input type="number" id="jml" name="jumlah_bayar" min="0" step="1" value="<?= e($d['jumlah_bayar']) ?>">
<label>Tanggal Bayar</label><input type="date" name="tgl_bayar" value="<?= e($d['tgl_bayar']) ?>">
<label>Status Pembayaran</label><select name="status_pembayaran">
<?php foreach (['Menunggu','Lunas','Gagal'] as $o): ?><option <?= $d['status_pembayaran']===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
</div>
<div id="kasbon" style="display:none">
<label>Jatuh Tempo Kasbon</label><input type="date" name="jatuh_tempo" value="<?= e($d['jatuh_tempo']) ?>">
<p class="note">Kasbon: utang dicatat sebesar total pesanan dan bisa ditandai lunas di daftar Kasbon.</p>
</div>
<p class="note">Pembayaran Lunas atau Kasbon mengubah pesanan "Baru" menjadi "Disiapkan".</p>
<p><button class="btn">Simpan</button> <a class="btn sec" href="index.php">Batal</a></p></form>
<script>
function tog(v){document.getElementById('bayar').style.display=v==='Kasbon'?'none':'block';document.getElementById('kasbon').style.display=v==='Kasbon'?'block':'none';}
tog(document.querySelector('[name=metode_pembayaran]').value);
</script>
