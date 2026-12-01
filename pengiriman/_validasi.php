<?php
$d = array_merge($d, array_intersect_key($_POST, $d));
if (!in_array($d['metode_serah'], ['Antar','Ambil'], true)) $errors[]='Cara serah tidak valid.';
if ($d['tgl_kirim']==='' || !strtotime($d['tgl_kirim'])) $errors[]='Tanggal wajib diisi.';
if ($d['tgl_diterima']!=='' && !strtotime($d['tgl_diterima'])) $errors[]='Tanggal diterima tidak valid.';
if ($d['tgl_diterima']!=='' && $d['tgl_kirim']!=='' && $d['tgl_diterima'] < $d['tgl_kirim']) $errors[]='Tanggal diterima tidak boleh sebelum tanggal antar.';
if (!is_numeric($d['biaya_antar']) || $d['biaya_antar']<0) $errors[]='Biaya antar harus angka >= 0.';
if ($d['metode_serah']==='Ambil') $d['biaya_antar'] = 0;
