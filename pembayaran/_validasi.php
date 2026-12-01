<?php
$d = array_merge($d, array_intersect_key($_POST, $d));
if (!in_array($d['metode_pembayaran'], $metodeOpt, true)) $errors[]='Metode pembayaran tidak valid.';
if ($d['metode_pembayaran']==='Kasbon') {
  if ($d['jatuh_tempo']==='' || !strtotime($d['jatuh_tempo'])) $errors[]='Jatuh tempo kasbon wajib diisi.';
} else {
  if (!in_array($d['status_pembayaran'], ['Menunggu','Lunas','Gagal'], true)) $errors[]='Status pembayaran tidak valid.';
  if (!is_numeric($d['jumlah_bayar']) || $d['jumlah_bayar']<0) $errors[]='Jumlah bayar harus angka >= 0.';
  if ($d['tgl_bayar']!=='' && !strtotime($d['tgl_bayar'])) $errors[]='Tanggal bayar tidak valid.';
  if ($d['status_pembayaran']==='Lunas' && $d['tgl_bayar']==='') $errors[]='Tanggal bayar wajib diisi untuk status Lunas.';
}
