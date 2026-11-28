<?php require '../includes/config.php';require '../includes/saw.php';need('admin');
if(isset($_POST['bobot'])){$s=array_sum($_POST['b'])?:1;foreach($_POST['b'] as $k=>$b)q("UPDATE spk_kriteria SET bobot=? WHERE kode=?",[$b/$s,$k]);header('Location: spk.php');exit;}
$kl=$_GET['kelas']??'';$ju=$_GET['jurusan']??'';$top=max(1,(int)($_GET['top']??5));
$f='';$p=[];if($kl){$f.=" AND s.kelas=?";$p[]=$kl;}if($ju){$f.=" AND s.jurusan=?";$p[]=$ju;}
[$K,$R]=saw($f,$p);$byNisn=$R;usort($byNisn,fn($a,$b)=>strcmp($a['nisn'],$b['nisn']));
top('SPK Siswa Berprestasi (Metode SAW)',$MENU_A);?>
<div class="card"><p>Sistem Pendukung Keputusan untuk <b>merekomendasikan siswa berprestasi/penerima beasiswa</b> memakai <b>Simple Additive Weighting (SAW)</b>.
Rumus: benefit <code>r = x / max</code>, cost <code>r = min / x</code>, preferensi <code>V = Σ (bobot × r)</code>. Nilai V tertinggi = peringkat 1.</p></div>
<div class="grid"><form method="post" class="card"><h2>1. Kriteria & Bobot</h2><table><tr><th>Kode</th><th>Kriteria</th><th>Tipe</th><th>Bobot</th></tr>
<?php foreach($K as $k)echo "<tr><td>{$k['kode']}</td><td>".e($k['nama'])."</td><td><span class='badge ".($k['tipe']=='cost'?'r':'')."'>{$k['tipe']}</span></td><td><input type='number' step='0.01' min='0' name='b[{$k['kode']}]' value='".round($k['bobot'],2)."' style='margin:0;width:80px'></td></tr>";?></table>
<p style="margin:8px 0;color:#86efac;font-size:12px">Total bobot otomatis dinormalisasi menjadi 1.</p><button name="bobot" class="btn">Simpan Bobot</button></form>
<form class="card"><h2>Filter</h2><select name="kelas"><option value="">Semua Kelas</option><?php foreach(['10 A','10 B','11 A','11 B','12 A','12 B'] as $x)echo "<option ".($kl==$x?'selected':'').">$x</option>";?></select>
<select name="jurusan"><option value="">Semua Jurusan</option><option <?=$ju=='IPA'?'selected':''?>>IPA</option><option <?=$ju=='IPS'?'selected':''?>>IPS</option></select>
Jumlah rekomendasi<input type="number" name="top" value="<?=$top?>" min="1"><button class="btn">Hitung</button></form></div>
<?php if(!$R){echo "<div class='card'>Tidak ada data.</div>";bottom();exit;}?>
<div class="card" style="overflow:auto"><h2>2. Matriks Keputusan (X)</h2><table><tr><th>NISN</th><th>Nama</th><th>C1 Nilai</th><th>C2 Hadir %</th><th>C3 Pelanggaran</th><th>C4 Tunggakan</th></tr>
<?php foreach($byNisn as $r)echo "<tr><td>{$r['nisn']}</td><td>".e($r['nama'])."</td><td>".round($r['C1'],2)."</td><td>{$r['C2']}</td><td>{$r['C3']}</td><td>Rp ".number_format($r['C4'],0,',','.')."</td></tr>";?></table></div>
<div class="card" style="overflow:auto"><h2>3. Normalisasi (R)</h2><table><tr><th>NISN</th><th>Nama</th><?php foreach($K as $k)echo "<th>{$k['kode']}</th>";?></tr>
<?php foreach($byNisn as $r){echo "<tr><td>{$r['nisn']}</td><td>".e($r['nama'])."</td>";foreach($K as $k)echo "<td>".number_format($r['R'][$k['kode']],4)."</td>";echo "</tr>";}?></table></div>
<div class="card" style="overflow:auto"><h2>4. Hasil Perankingan (V)</h2><table><tr><th>Rank</th><th>NISN</th><th>Nama</th><th>Kelas</th><th>Nilai V</th><th>Keputusan</th></tr>
<?php foreach($R as $r)echo "<tr><td><b>{$r['rank']}</b></td><td>{$r['nisn']}</td><td>".e($r['nama'])."</td><td>{$r['kelas']}</td><td>".number_format($r['V'],4)."</td><td>".($r['rank']<=$top?"<span class='badge'>🏆 Direkomendasikan</span>":"-")."</td></tr>";?></table></div>
<?php bottom();
