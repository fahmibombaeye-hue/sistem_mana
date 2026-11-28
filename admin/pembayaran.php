<?php require '../includes/config.php';need('admin');
if(isset($_GET['t'])){q("UPDATE tanggungan SET status=IF(status='lunas','belum','lunas') WHERE id=?",[$_GET['t']]);header('Location: pembayaran.php');exit;}
if(isset($_POST['add'])){q("INSERT INTO tanggungan(siswa_id,nama,jumlah,status) VALUES(?,?,?,'belum')",[$_POST['sid'],$_POST['nama'],$_POST['jumlah']]);}
if(isset($_POST['kontak']))foreach($_POST['kn'] as $i=>$n)q("UPDATE keuangan SET nama=?,telp=? WHERE id=?",[$n,$_POST['kt'][$i],$i]);
top('Pembayaran Siswa',$MENU_A);?>
<form method="post" class="card"><h2>Kontak Keuangan</h2><?php foreach(q("SELECT * FROM keuangan") as $k)echo "<div style='display:flex;gap:8px'><input name='kn[{$k['id']}]' value='".e($k['nama'])."'><input name='kt[{$k['id']}]' value='".e($k['telp'])."'></div>";?><button name="kontak" class="btn">Simpan</button></form>
<form method="post" class="card"><h2>Tambah Tanggungan</h2><select name="sid"><?php foreach(q("SELECT id,nisn,nama FROM siswa WHERE status='aktif' ORDER BY nama") as $s)echo "<option value='{$s['id']}'>".e($s['nisn'].' - '.$s['nama'])."</option>";?></select>
<input name="nama" placeholder="Nama tanggungan" required><input type="number" name="jumlah" placeholder="Jumlah" required><button name="add" class="btn">Tambah</button></form>
<div class="card" style="overflow:auto"><table><tr><th>Siswa</th><th>Tanggungan</th><th>Jumlah</th><th>Status (klik untuk ubah)</th></tr>
<?php foreach(q("SELECT t.*,s.nama sn FROM tanggungan t JOIN siswa s ON s.id=t.siswa_id ORDER BY t.status DESC,s.nama LIMIT 300") as $t)echo "<tr><td>".e($t['sn'])."</td><td>".e($t['nama'])."</td><td>Rp ".number_format($t['jumlah'],0,',','.')."</td><td><a class='btn sm ".($t['status']=='lunas'?'':'red')."' href='?t={$t['id']}'>{$t['status']}</a></td></tr>";?></table></div><?php bottom();
