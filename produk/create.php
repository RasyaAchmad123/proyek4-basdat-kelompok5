<?php require '../layout/header.php';
$d = ['nama_produk'=>'','satuan'=>'pcs','harga_jual'=>'','harga_beli'=>'','stok'=>'0','stok_minimum'=>'0','id_kategori'=>'','id_pemasok'=>'','status_aktif'=>true]; $errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require '_validasi.php';
  if (!$errors) {
    $id = next_id($pdo,'produk','id_produk','PRD');
    $pdo->prepare("INSERT INTO produk (id_produk,nama_produk,satuan,harga_jual,harga_beli,stok,stok_minimum,status_aktif,id_kategori,id_pemasok) VALUES (?,?,?,?,?,?,?,?,?,?)")
        ->execute([$id,trim($d['nama_produk']),trim($d['satuan']),$d['harga_jual'],$d['harga_beli'],$d['stok'],$d['stok_minimum'],$d['status_aktif']?'true':'false',$d['id_kategori'],$d['id_pemasok']]);
    header('Location: index.php?msg='.urlencode("Produk $id berhasil ditambahkan")); exit;
  }
} ?>
<h2>Tambah Produk</h2><?php require '_form.php'; require '../layout/footer.php'; ?>
