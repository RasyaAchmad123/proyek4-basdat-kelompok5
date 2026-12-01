<?php
// Koneksi PostgreSQL. Nama database peka huruf besar/kecil: samakan dengan pgAdmin (WarungKita).
$host = 'localhost'; $port = '5432'; $dbname = 'WarungKita';
$user = 'postgres';  $pass = 'GANTI_PASSWORD_POSTGRES';
try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) { die('Koneksi gagal: ' . htmlspecialchars($e->getMessage())); }
function e($s) { return htmlspecialchars((string)$s); }
function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
// ID otomatis, mis. PRD015 / PLG007
function next_id($pdo, $tabel, $kolom, $prefix) {
    $sql = 'SELECT COALESCE(MAX(SUBSTRING(' . $kolom . ' FROM 4)::INT),0)+1 FROM ' . $tabel
         . " WHERE " . $kolom . " ~ '^" . $prefix . "[0-9]+$'";
    $n = $pdo->query($sql)->fetchColumn();
    return $prefix . str_pad($n, 3, '0', STR_PAD_LEFT);
}
