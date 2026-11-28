<?php require '../includes/config.php';need('admin');top('Dashboard Admin',$MENU_A);
$c=fn($w)=>q("SELECT COUNT(*) c FROM siswa WHERE $w")->fetch()['c'];?>
<div class="grid"><div class="card stat"><b><?=$c("status='aktif'")?></b>Siswa Aktif</div><div class="card stat"><b><?=$c("status='pending'")?></b>Pendaftar Baru</div>
<div class="card stat"><b><?=$c("status='blokir'")?></b>Diblokir</div><div class="card stat"><b><?=q("SELECT COUNT(*) c FROM tanggungan WHERE status='belum'")->fetch()['c']?></b>Tanggungan Belum Lunas</div></div>
<div class="card">Selamat datang, <b><?=e(q("SELECT username FROM admin WHERE id=?",[$_SESSION['id']])->fetch()['username'])?></b>. Gunakan menu di kiri untuk mengelola data SIAKAD.</div>
<?php bottom();
