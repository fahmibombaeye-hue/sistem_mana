<?php require '../includes/config.php';need('admin');
if(isset($_GET['tolak'])){q("DELETE FROM siswa WHERE id=? AND status='pending'",[$_GET['tolak']]);header('Location: pendaftar.php');exit;}
if(isset($_POST['terima'])){$s=q("SELECT jurusan FROM siswa WHERE id=?",[$_POST['id']])->fetch();$pre=$s['jurusan']=='IPA'?'2407':'2307';
 $mx=q("SELECT MAX(CAST(SUBSTRING(nisn,5) AS UNSIGNED)) m FROM siswa WHERE nisn LIKE ?",[$pre.'%'])->fetch()['m'];
 $nisn=$pre.str_pad(($mx+1),2,'0',STR_PAD_LEFT);
 q("UPDATE siswa SET nisn=?,password=?,kelas=?,status='aktif' WHERE id=?",[$nisn,$_POST['password'],$_POST['kelas'],$_POST['id']]);
 foreach([['SPP Bulan Ini',250000],['Seragam',350000]] as $t)q("INSERT INTO tanggungan(siswa_id,nama,jumlah,status) VALUES(?,?,?, 'belum')",[$_POST['id'],$t[0],$t[1]]);
 $msg="Siswa diterima dengan NISN $nisn";}
top('Pendaftar Baru',$MENU_A);if(isset($msg))echo "<div class='msg'>$msg</div>";?>
<div class="card" style="overflow:auto"><table><tr><th>Nama</th><th>TTL</th><th>Alamat</th><th>Jurusan</th><th>Proses (kelas & password)</th></tr>
<?php foreach(q("SELECT * FROM siswa WHERE status='pending' ORDER BY id") as $r){?><tr><td><?=e($r['nama'])?></td><td><?=e($r['tempat_lahir'].', '.$r['tanggal_lahir'])?></td><td><?=e($r['alamat'])?></td><td><?=e($r['jurusan'])?></td>
<td><form method="post" style="display:flex;gap:4px"><input type="hidden" name="id" value="<?=$r['id']?>"><select name="kelas" style="margin:0"><option>10 A</option><option>10 B</option></select>
<input name="password" value="123" style="margin:0;width:80px"><button name="terima" class="btn sm">Terima</button><a class="btn sm red" href="?tolak=<?=$r['id']?>" onclick="return confirm('Tolak?')">Tolak</a></form></td></tr><?php }?></table></div><?php bottom();
