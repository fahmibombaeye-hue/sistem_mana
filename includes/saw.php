<?php
// Metode SAW (Simple Additive Weighting)
// C1 Nilai rata-rata (benefit) | C2 Kehadiran % (benefit) | C3 Pelanggaran (cost) | C4 Tunggakan Rp (cost)
function saw($filter='',$p=[]){
 $K=q("SELECT * FROM spk_kriteria ORDER BY kode")->fetchAll();
 $rows=q("SELECT s.id,s.nisn,s.nama,s.kelas,s.jurusan,
  COALESCE((SELECT AVG(nilai) FROM nilai WHERE siswa_id=s.id),0) C1, s.kehadiran C2, s.pelanggaran C3,
  COALESCE((SELECT SUM(jumlah) FROM tanggungan WHERE siswa_id=s.id AND status='belum'),0) C4
  FROM siswa s WHERE s.status='aktif' $filter",$p)->fetchAll();
 if(!$rows)return [$K,[]];
 foreach($K as $k){$c=$k['kode'];$col=array_column($rows,$c);$mx=max($col);$mn=min($col);
  foreach($rows as &$r){$x=(float)$r[$c];
   $r['R'][$c]=$k['tipe']=='benefit'?($mx>0?$x/$mx:0):($x>0?$mn/$x:1);} unset($r);}
 foreach($rows as &$r){$v=0;foreach($K as $k)$v+=$k['bobot']*$r['R'][$k['kode']];$r['V']=$v;} unset($r);
 usort($rows,fn($a,$b)=>$b['V']<=>$a['V']);
 foreach($rows as $i=>&$r)$r['rank']=$i+1; unset($r);
 return [$K,$rows];}
