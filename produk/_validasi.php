<?php
$d = array_merge($d, array_intersect_key($_POST, $d));
$d['status_aktif'] = isset($_POST['status_aktif']);
if (trim($d['nama_produk'])==='') $errors[]='Nama produk wajib diisi.';
if (trim($d['satuan'])==='') $errors[]='Satuan wajib diisi.';
if (!is_numeric($d['harga_jual']) || $d['harga_jual']<0) $errors[]='Harga jual harus angka >= 0.';
if (!is_numeric($d['harga_beli']) || $d['harga_beli']<0) $errors[]='Harga beli harus angka >= 0.';
if (!ctype_digit((string)$d['stok'])) $errors[]='Stok harus bilangan bulat >= 0.';
if (!ctype_digit((string)$d['stok_minimum'])) $errors[]='Stok minimum harus bilangan bulat >= 0.';
if ($d['id_kategori']==='') $errors[]='Kategori wajib dipilih.';
if ($d['id_pemasok']==='') $errors[]='Pemasok wajib dipilih.';
