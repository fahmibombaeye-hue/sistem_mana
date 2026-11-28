<?php require '../includes/config.php';need('admin');
if(isset($_POST['mapel'])){foreach($_POST['nama'] as $i=>$n)q("UPDATE mapel SET nama=?,guru=? WHERE id=?",[$n,$_POST['guru'][$i],$i]);}
if(isset($_POST['wali'])){foreach($_POST['w'] as $k=>$n)q("UPDATE wali SET nama=? WHERE kelas=?",[$n,$k]);}
if(isset($_POST['tambah'])){q("INSERT INTO mapel(nama,guru,tingkat,jurusan) VALUES(?,?,?,?)",[$_POST['nama'],$_POST['guru'],$_POST['tingkat'],$_POST['jurusan']]);}
if(isset($_GET['hapus'])){q("DELETE FROM nilai WHERE mapel_id=?",[$_GET['hapus']]);q("DELETE FROM mapel WHERE id=?",[$_GET['hapus']]);header('Location: akademik.php');exit;}
top('Mata Pelajaran, Guru & Wali Kelas',$MENU_A);?>
<form method="post" class="card"><h2>Wali Kelas</h2><?php foreach(q("SELECT * FROM wali") as $w)echo "Kelas {$w['kelas']}<input name='w[{$w['kelas']}]' value='".e($w['nama'])."'>";?><button name="wali" class="btn">Simpan Wali</button></form>
<form method="post" class="card" style="overflow:auto"><h2>Mata Pelajaran & Guru</h2><table><tr><th>Kelas</th><th>Jur.</th><th>Mapel</th><th>Guru</th><th></th></tr>
<?php foreach(q("SELECT * FROM mapel ORDER BY tingkat,jurusan,id") as $m)echo "<tr><td>{$m['tingkat']}</td><td>{$m['jurusan']}</td><td><input name='nama[{$m['id']}]' value='".e($m['nama'])."' style='margin:0'></td><td><input name='guru[{$m['id']}]' value='".e($m['guru'])."' style='margin:0'></td><td><a class='btn sm red' href='?hapus={$m['id']}' onclick=\"return confirm('Hapus?')\">✕</a></td></tr>";?></table><br><button name="mapel" class="btn">Simpan Mapel</button></form>
<form method="post" class="card"><h2>Tambah Mapel</h2><input name="nama" placeholder="Nama mapel" required><input name="guru" placeholder="Nama guru" required>
<select name="tingkat"><option>10</option><option>11</option><option>12</option></select><select name="jurusan"><option>UMUM</option><option>IPA</option><option>IPS</option></select><button name="tambah" class="btn">Tambah</button></form>
<?php bottom();
