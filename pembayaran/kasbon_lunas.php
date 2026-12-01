<?php require '../config/db.php';
if ($_SERVER['REQUEST_METHOD']==='POST')
  $pdo->prepare("UPDATE kasbon SET status_kasbon='Lunas' WHERE id_kasbon=?")->execute([(int)($_POST['id'] ?? 0)]);
header('Location: index.php?msg='.urlencode('Kasbon ditandai lunas'));
