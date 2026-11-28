<?php require '../includes/config.php';need('admin');
if(isset($_POST['profil']))q("UPDATE madrasah SET nama=?,alamat=?,visi=?",[$_POST['nama'],$_POST['alamat'],$_POST['visi']]);
if(isset($_POST['struktur']))foreach($_POST['sn'] as $i=>$n)q("UPDATE struktur SET nama=?,jabatan=? WHERE id=?",[$n,$_POST['sj'][$i],$i]);
if(isset($_POST['osis']))foreach($_POST['on'] as $i=>$n)q("UPDATE osis SET nama=? WHERE id=?",[$n,$i]);
if(isset($_POST['tp']))q("INSERT INTO peraturan(isi) VALUES(?)",[$_POST['isi']]);
if(isset($_GET['hp'])){q("DELETE FROM peraturan WHERE id=?",[$_GET['hp']]);header('Location: madrasah.php');exit;}
top('Edit Profil Madrasah',$MENU_A);$m=q("SELECT * FROM madrasah")->fetch();?>
<form method="post" class="card"><h2>Identitas</h2>Nama<input name="nama" value="<?=e($m['nama'])?>">Alamat<input name="alamat" value="<?=e($m['alamat'])?>">Visi<textarea name="visi"><?=e($m['visi'])?></textarea><button name="profil" class="btn">Simpan</button>
<p style="margin-top:8px;color:#86efac">Ganti logo/foto: timpa <code>assets/img/logo.png</code> & <code>gedung.svg</code>.</p></form>
<form method="post" class="card"><h2>Pohon Keanggotaan</h2><?php foreach(q("SELECT * FROM struktur ORDER BY level,id") as $r)echo "<div style='display:flex;gap:8px'><input name='sj[{$r['id']}]' value='".e($r['jabatan'])."'><input name='sn[{$r['id']}]' value='".e($r['nama'])."'></div>";?><button name="struktur" class="btn">Simpan</button></form>
<form method="post" class="card"><h2>OSIS</h2><?php foreach(q("SELECT * FROM osis") as $r)echo e($r['jabatan'])."<input name='on[{$r['id']}]' value='".e($r['nama'])."'>";?><button name="osis" class="btn">Simpan</button></form>
<div class="card"><h2>Peraturan Madrasah</h2><table><?php foreach(q("SELECT * FROM peraturan") as $p)echo "<tr><td>".e($p['isi'])."</td><td><a class='btn sm red' href='?hp={$p['id']}'>Hapus</a></td></tr>";?></table>
<form method="post" style="margin-top:10px"><input name="isi" placeholder="Peraturan baru" required><button name="tp" class="btn">Tambah</button></form></div><?php bottom();
