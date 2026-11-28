<?php require '../includes/config.php';need('admin');
if(isset($_GET['hapus'])){q("DELETE FROM nilai WHERE siswa_id=?",[$_GET['hapus']]);q("DELETE FROM tanggungan WHERE siswa_id=?",[$_GET['hapus']]);q("DELETE FROM siswa WHERE id=?",[$_GET['hapus']]);header('Location: siswa.php');exit;}
if(isset($_POST['blokir'])){q("UPDATE siswa SET status='blokir',pelanggaran=pelanggaran+1,alasan=? WHERE id=?",[$_POST['alasan'],$_POST['id']]);header('Location: blokir.php');exit;}
top('Data Siswa',$MENU_A);$k=$_GET['kelas']??'';
$rows=q("SELECT * FROM siswa WHERE status='aktif' ".($k?"AND kelas=?":"")." ORDER BY kelas,nisn",$k?[$k]:[])->fetchAll();$per=q("SELECT * FROM peraturan")->fetchAll();?>
<div class="card"><form method="get" style="display:flex;gap:10px"><select name="kelas" style="margin:0"><option value="">Semua Kelas</option>
<?php foreach(['10 A','10 B','11 A','11 B','12 A','12 B'] as $x)echo "<option ".($k==$x?'selected':'').">$x</option>";?></select><button class="btn">Filter</button></form></div>
<div class="card" style="overflow:auto"><table><tr><th>NISN</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Password</th><th>Aksi</th></tr>
<?php foreach($rows as $r){?><tr><td><?=e($r['nisn'])?></td><td><?=e($r['nama'])?></td><td><?=e($r['kelas'])?></td><td><?=e($r['jurusan'])?></td><td><?=e($r['password'])?></td>
<td style="white-space:nowrap"><a class="btn sm" href="siswa_edit.php?id=<?=$r['id']?>">Edit</a>
<a class="btn sm red" href="?hapus=<?=$r['id']?>" onclick="return confirm('Hapus siswa ini?')">Hapus</a>
<form method="post" style="display:inline-flex;gap:4px"><input type="hidden" name="id" value="<?=$r['id']?>"><select name="alasan" style="width:150px;margin:0;padding:4px">
<?php foreach($per as $p)echo "<option value=\"".e($p['isi'])."\">".e(mb_strimwidth($p['isi'],0,40,'…'))."</option>";?></select><button name="blokir" class="btn sm red" onclick="return confirm('Blokir NISN ini?')">Blokir</button></form></td></tr><?php }?></table></div>
<?php bottom();
