<?php
$d = array_merge($d, array_intersect_key($_POST, $d));
$d['no_whatsapp'] = preg_replace('/[\s-]/', '', $d['no_whatsapp']);
if (trim($d['nama'])==='') $errors[]='Nama wajib diisi.';
if (!preg_match('/^\+?[0-9]{9,14}$/', $d['no_whatsapp'])) $errors[]='No. WhatsApp harus 9–14 digit angka (boleh diawali +).';
if (trim($d['alamat'])==='') $errors[]='Alamat wajib diisi.';
