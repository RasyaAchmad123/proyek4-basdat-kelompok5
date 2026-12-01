<?php require '../layout/header.php';
$d = ['nama'=>'','no_whatsapp'=>'','alamat'=>'']; $errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require '_validasi.php';
  if (!$errors) {
    try {
      $id = next_id($pdo,'pelanggan','id_pelanggan','PLG');
      $pdo->prepare("INSERT INTO pelanggan (id_pelanggan,nama,no_whatsapp,alamat) VALUES (?,?,?,?)")->execute([$id,trim($d['nama']),$d['no_whatsapp'],trim($d['alamat'])]);
      header('Location: index.php?msg='.urlencode("Pelanggan $id berhasil ditambahkan")); exit;
    } catch (PDOException $ex) { $errors[] = $ex->getCode()==='23505' ? 'No. WhatsApp sudah terdaftar.' : 'Gagal menyimpan: '.$ex->getMessage(); }
  }
} ?>
<h2>Tambah Pelanggan</h2><?php require '_form.php'; require '../layout/footer.php'; ?>
