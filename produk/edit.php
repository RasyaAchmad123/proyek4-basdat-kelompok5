<?php require '../layout/header.php';
$id = $_GET['id'] ?? '';
$s = $pdo->prepare("SELECT * FROM produk WHERE id_produk=?"); $s->execute([$id]); $d = $s->fetch();
if (!$d) die('Data tidak ditemukan.'); $errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require '_validasi.php';
  if (!$errors) {
    $pdo->prepare("UPDATE produk SET nama_produk=?,satuan=?,harga_jual=?,harga_beli=?,stok=?,stok_minimum=?,status_aktif=?,id_kategori=?,id_pemasok=? WHERE id_produk=?")
        ->execute([trim($d['nama_produk']),trim($d['satuan']),$d['harga_jual'],$d['harga_beli'],$d['stok'],$d['stok_minimum'],$d['status_aktif']?'true':'false',$d['id_kategori'],$d['id_pemasok'],$id]);
    header('Location: index.php?msg=Produk+berhasil+diubah'); exit;
  }
} ?>
<h2>Ubah Produk <?= e($id) ?></h2><?php require '_form.php'; require '../layout/footer.php'; ?>
