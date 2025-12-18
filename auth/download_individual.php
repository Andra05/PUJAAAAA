<?php
session_start();
if (!isset($_SESSION['user']['email'])) {
  header('Location: auth/login.php'); exit;
}

$email   = $_SESSION['user']['email'];
$tanggal = $_GET['tanggal'] ?? null;
if (!$tanggal) die('Parameter tidak lengkap.');

$mysqli = new mysqli('localhost', 'root', '', 'db_login');
if ($mysqli->connect_errno) die($mysqli->connect_error);

$stmt = $mysqli->prepare(
  'SELECT hasil_json FROM hasil_rekomendasi
   WHERE email = ? AND tanggal = ? LIMIT 1'
);
$stmt->bind_param('ss', $email, $tanggal);
$stmt->execute();
$res = $stmt->get_result();
$baris = $res->fetch_assoc();
if (!$baris) die('Data tidak ditemukan.');

$data = json_decode($baris['hasil_json'], true);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=riwayat_' . $tanggal . '.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['Tanggal','Similarity WEM','Similarity SCR','Rekomendasi','Fitur (key:value)'], ';');

$fit=[]; foreach($data['used_features'] as $k=>$v){$fit[]="$k:$v";}
fputcsv($out, [$tanggal,$data['similarity_web'],$data['similarity_scr'],
               $data['recommendation'],implode(' | ',$fit)], ';');
fclose($out);
exit;
