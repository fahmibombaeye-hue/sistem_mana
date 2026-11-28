<?php require '../includes/config.php';need('siswa');top('Profil Siswa',$MENU_S);
$s=q("SELECT * FROM siswa WHERE id=?",[$_SESSION['id']])->fetch();?>
<div class="card" style="display:flex;gap:30px;flex-wrap:wrap;align-items:center"><img class="avatar" src="<?=foto($s['foto'])?>">
<table style="flex:1;min-width:260px"><?php foreach(['Nama'=>$s['nama'],'NISN'=>$s['nisn'],'Password'=>$s['password'],'Alamat'=>$s['alamat'],
'Tempat, Tgl Lahir'=>$s['tempat_lahir'].', '.date('d-m-Y',strtotime($s['tanggal_lahir'])),'Kelas'=>$s['kelas'],'Jurusan'=>$s['jurusan']] as $k=>$v)echo "<tr><th width='38%'>$k</th><td>".e($v)."</td></tr>";?></table></div>
<?php bottom();
