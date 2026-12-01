<?php require '../layout/header.php';
$id = $_GET['id'] ?? '';
$s = $pdo->prepare("SELECT nama,no_whatsapp,alamat FROM pelanggan WHERE id_pelanggan=?"); $s->execute([$id]); $d = $s->fetch();
if (!$d) die('Data tidak ditemukan.'); $errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require '_validasi.php';
  if (!$errors) {
    try {
      $pdo->prepare("UPDATE pelanggan SET nama=?,no_whatsapp=?,alamat=? WHERE id_pelanggan=?")->execute([trim($d['nama']),$d['no_whatsapp'],trim($d['alamat']),$id]);
      header('Location: index.php?msg=Pelanggan+berhasil+diubah'); exit;
    } catch (PDOException $ex) { $errors[] = $ex->getCode()==='23505' ? 'No. WhatsApp sudah dipakai pelanggan lain.' : 'Gagal menyimpan: '.$ex->getMessage(); }
  }
} ?>
<h2>Ubah Pelanggan <?= e($id) ?></h2><?php require '_form.php'; require '../layout/footer.php'; ?>
