<?php require '../includes/config.php';need('admin');
if(isset($_GET['buka'])){q("UPDATE siswa SET status='aktif',alasan=NULL WHERE id=?",[$_GET['buka']]);header('Location: blokir.php');exit;}
top('Siswa Diblokir',$MENU_A);?><div class="card"><table><tr><th>NISN</th><th>Nama</th><th>Kelas</th><th>Pelanggaran</th><th></th></tr>
<?php foreach(q("SELECT * FROM siswa WHERE status='blokir'") as $r)echo "<tr><td>".e($r['nisn'])."</td><td>".e($r['nama'])."</td><td>".e($r['kelas'])."</td><td>".e($r['alasan'])."</td><td><a class='btn sm' href='?buka={$r['id']}'>Buka Blokir</a></td></tr>";?></table></div><?php bottom();
