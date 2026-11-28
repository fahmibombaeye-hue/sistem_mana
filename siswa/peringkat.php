<?php require '../includes/config.php';require '../includes/saw.php';need('siswa');top('Peringkat Prestasi (SAW)',$MENU_S);
$me=q("SELECT jurusan FROM siswa WHERE id=?",[$_SESSION['id']])->fetch();
[$K,$R]=saw(" AND s.jurusan=?",[$me['jurusan']]);$mine=null;foreach($R as $r)if($r['id']==$_SESSION['id'])$mine=$r;?>
<?php if($mine){?><div class="grid"><div class="card stat"><b>#<?=$mine['rank']?></b>Peringkat Anda dari <?=count($R)?> siswa <?=e($me['jurusan'])?></div><div class="card stat"><b><?=number_format($mine['V'],4)?></b>Nilai Preferensi (V)</div></div>
<div class="card"><h2>Data Penilaian Anda</h2><table><tr><th>Nilai Rata-rata</th><td><?=round($mine['C1'],2)?></td></tr><tr><th>Kehadiran</th><td><?=$mine['C2']?>%</td></tr><tr><th>Pelanggaran</th><td><?=$mine['C3']?></td></tr><tr><th>Tunggakan</th><td>Rp <?=number_format($mine['C4'],0,',','.')?></td></tr></table></div><?php }?>
<div class="card"><h2>🏆 10 Besar Jurusan <?=e($me['jurusan'])?></h2><table><tr><th>Rank</th><th>Nama</th><th>Kelas</th><th>Nilai V</th></tr>
<?php foreach(array_slice($R,0,10) as $r)echo "<tr><td>{$r['rank']}</td><td>".e($r['nama'])."</td><td>{$r['kelas']}</td><td>".number_format($r['V'],4)."</td></tr>";?></table></div>
<?php bottom();
