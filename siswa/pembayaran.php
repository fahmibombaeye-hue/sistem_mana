<?php require '../includes/config.php';need('siswa');top('Pembayaran Siswa',$MENU_S);
foreach(['belum'=>'Tanggungan yang Harus Dibayar','lunas'=>'Tanggungan yang Sudah Dibayar'] as $st=>$j){
 echo "<div class='card'><h2>$j</h2><table><tr><th>Tanggungan</th><th>Jumlah</th><th>Status</th></tr>";$tot=0;
 foreach(q("SELECT * FROM tanggungan WHERE siswa_id=? AND status=?",[$_SESSION['id'],$st]) as $r){$tot+=$r['jumlah'];
  echo "<tr><td>".e($r['nama'])."</td><td>Rp ".number_format($r['jumlah'],0,',','.')."</td><td><span class='badge ".($st=='belum'?'r':'')."'>$st</span></td></tr>";}
 echo "<tr><th>Total</th><th colspan=2>Rp ".number_format($tot,0,',','.')."</th></tr></table></div>";}
echo "<div class='card'><h2>☎️ Kontak Bagian Keuangan</h2><table>";
foreach(q("SELECT * FROM keuangan") as $k)echo "<tr><td>".e($k['nama'])."</td><td>".e($k['telp'])."</td></tr>";echo "</table></div>";bottom();
