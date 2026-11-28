<?php require '../includes/config.php';need('siswa');top('Profil Madrasah',$MENU_S);
$m=q("SELECT * FROM madrasah LIMIT 1")->fetch();?>
<div class="card" style="text-align:center"><img src="<?=$BASE?>assets/img/logo.png" width="110"><h2><?=e($m['nama'])?></h2><p><?=e($m['alamat'])?></p>
<img class="hero" src="<?=$BASE?>assets/img/gedung.svg"><p style="margin-top:10px"><i><?=e($m['visi'])?></i></p></div>
<div class="card tree"><h2>🌳 Pohon Keanggotaan Madrasah</h2>
<?php foreach([1=>'Kepala Madrasah',2=>'Wakil Kepala',3=>'Staff'] as $l=>$t){echo "<ul>";
foreach(q("SELECT * FROM struktur WHERE level=? ORDER BY id",[$l]) as $r)echo "<li><span class='node'>".e($r['nama'])."<small>".e($r['jabatan'])."</small></span></li>";echo "</ul>";}?></div>
<div class="grid"><div class="card"><h2>👥 Keanggotaan OSIS</h2><table><?php foreach(q("SELECT * FROM osis") as $o)echo "<tr><td>".e($o['jabatan'])."</td><td>".e($o['nama'])."</td></tr>";?></table></div>
<div class="card"><h2>📜 Peraturan Madrasah</h2><ol style="padding-left:18px"><?php foreach(q("SELECT * FROM peraturan") as $p)echo "<li style='margin:6px 0'>".e($p['isi'])."</li>";?></ol></div></div>
<?php bottom();
