<?php require '../includes/config.php';need('admin');$id=(int)$_GET['id'];
if($_SERVER['REQUEST_METHOD']=='POST'){$f=upload('foto');
 q("UPDATE siswa SET nisn=?,password=?,nama=?,alamat=?,tempat_lahir=?,tanggal_lahir=?,kelas=?,jurusan=?,kehadiran=?,pelanggaran=?".($f?",foto='$f'":"")." WHERE id=?",
 [$_POST['nisn'],$_POST['password'],$_POST['nama'],$_POST['alamat'],$_POST['tempat_lahir'],$_POST['tanggal_lahir'],$_POST['kelas'],$_POST['jurusan'],(int)$_POST['kehadiran'],(int)$_POST['pelanggaran'],$id]);header('Location: siswa.php');exit;}
top('Edit Siswa',$MENU_A);$s=q("SELECT * FROM siswa WHERE id=?",[$id])->fetch();?>
<div class="card"><form method="post" enctype="multipart/form-data"><img class="avatar" src="<?=foto($s['foto'])?>" style="width:90px;height:90px"><br>Ganti foto<input type="file" name="foto">
NISN<input name="nisn" value="<?=e($s['nisn'])?>">Password<input name="password" value="<?=e($s['password'])?>">Nama<input name="nama" value="<?=e($s['nama'])?>">
Alamat<textarea name="alamat"><?=e($s['alamat'])?></textarea>Tempat Lahir<input name="tempat_lahir" value="<?=e($s['tempat_lahir'])?>">
Tanggal Lahir<input type="date" name="tanggal_lahir" value="<?=e($s['tanggal_lahir'])?>">
Kelas<select name="kelas"><?php foreach(['10 A','10 B','11 A','11 B','12 A','12 B'] as $x)echo "<option ".($s['kelas']==$x?'selected':'').">$x</option>";?></select>
Jurusan<select name="jurusan"><?php foreach(['IPA','IPS'] as $x)echo "<option ".($s['jurusan']==$x?'selected':'').">$x</option>";?></select>
Kehadiran (%) - kriteria SPK<input type="number" name="kehadiran" min="0" max="100" value="<?=(int)$s['kehadiran']?>">Jumlah pelanggaran - kriteria SPK<input type="number" name="pelanggaran" min="0" value="<?=(int)$s['pelanggaran']?>"><button class="btn">Simpan</button> <a class="btn red" href="siswa.php">Batal</a></form></div><?php bottom();
