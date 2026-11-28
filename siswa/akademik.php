<?php require '../includes/config.php';need('siswa');top('Akademik Siswa',$MENU_S);
$s=q("SELECT * FROM siswa WHERE id=?",[$_SESSION['id']])->fetch();$t=(int)$s['kelas'];
$w=q("SELECT nama FROM wali WHERE kelas=?",[$s['kelas']])->fetch();
echo "<div class='card'>Kelas <b>".e($s['kelas'])."</b> • Jurusan <b>".e($s['jurusan'])."</b> • Wali Kelas: <b>".e($w['nama']??'-')."</b></div>";
$rows=q("SELECT m.*,n.nilai FROM mapel m LEFT JOIN nilai n ON n.mapel_id=m.id AND n.siswa_id=? WHERE m.jurusan IN('UMUM',?) ORDER BY m.tingkat,m.id",[$s['id'],$s['jurusan']])->fetchAll();
foreach(['Mata Pelajaran Kelas Saat Ini'=>fn($x)=>$x==$t,'Pelajaran yang Sudah Diampu'=>fn($x)=>$x<$t,'Pelajaran Kelas Selanjutnya'=>fn($x)=>$x>$t] as $j=>$f){
 echo "<div class='card'><h2>$j</h2><table><tr><th>Kelas</th><th>Mata Pelajaran</th><th>Guru Pengampu</th><th>Nilai</th></tr>";$n=0;
 foreach($rows as $r)if($f($r['tingkat'])){$n++;echo "<tr><td>{$r['tingkat']}</td><td>".e($r['nama'])."</td><td>".e($r['guru'])."</td><td>".($r['nilai']!==null?"<span class='badge'>{$r['nilai']}</span>":'-')."</td></tr>";}
 if(!$n)echo "<tr><td colspan=4>Tidak ada data</td></tr>";echo "</table></div>";}
bottom();
