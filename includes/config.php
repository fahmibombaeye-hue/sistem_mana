<?php
session_start();
$BASE='/';
$pdo=new PDO('mysql:host=sql307.infinityfree.com;dbname=if0_43381627_db_siakad;charset=utf8mb4','if0_43381627','Siakad7Na2026',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function q($s,$p=[]){global $pdo;$t=$pdo->prepare($s);$t->execute($p);return $t;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function need($role){global $BASE;if(($_SESSION['role']??'')!==$role){header("Location: {$BASE}index.php");exit;}}
function upload($f){
  if(empty($_FILES[$f]['name'])||$_FILES[$f]['error'])return null;
  $x=strtolower(pathinfo($_FILES[$f]['name'],PATHINFO_EXTENSION));
  if(!in_array($x,['jpg','jpeg','png','webp']))return null;
  $n=uniqid('f_').".$x";move_uploaded_file($_FILES[$f]['tmp_name'],__DIR__."/../uploads/$n");return $n;}
function foto($n){global $BASE;return $n?$BASE."uploads/".e($n):$BASE."assets/img/avatar.svg";}
function top($title,$menu){global $BASE;$cur=basename($_SERVER['PHP_SELF']);?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> - SIAKAD MA Nahdlatul Arifin</title><link rel="icon" type="image/png" href="<?=$BASE?>assets/img/logo.png"><link rel="stylesheet" href="<?=$BASE?>assets/css/style.css"></head><body>
<div class="wrap"><nav class="side"><img src="<?=$BASE?>assets/img/logo.png"><h3>SIAKAD<br>MA NAHDLATUL ARIFIN</h3>
<?php foreach($menu as $f=>$l)echo "<a class='".($cur==$f?'on':'')."' href='$f'>$l</a>";?>
<a href="<?=$BASE?>logout.php" style="color:#fca5a5">🚪 Keluar</a></nav><main class="main"><h1><?=e($title)?></h1>
<?php }
function bottom(){echo "</main></div></body></html>";}
$MENU_S=['madrasah.php'=>'🏫 Profil Madrasah','profil.php'=>'👤 Profil Siswa','akademik.php'=>'📚 Akademik','pembayaran.php'=>'💳 Pembayaran','peringkat.php'=>'🏆 Peringkat (SAW)'];
$MENU_A=['index.php'=>'🏠 Dashboard','madrasah.php'=>'🏫 Profil Madrasah','siswa.php'=>'👥 Data Siswa','akademik.php'=>'📚 Mapel & Wali','pembayaran.php'=>'💳 Pembayaran','spk.php'=>'🏆 SPK SAW','pendaftar.php'=>'📝 Pendaftar Baru','blokir.php'=>'⛔ Siswa Diblokir'];
