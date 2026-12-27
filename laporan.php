<?php require 'config.php'; wajibIzin('laporan.lihat');
$sehat=boleh('kesehatan.lihat'); // Hb & tekanan darah hanya untuk peran berizin
$dari=$_GET['dari']??date('Y-m-01');$sampai=$_GET['sampai']??hariIni();$st=$_GET['status']??'';$fk=(int)($_GET['kegiatan']??0);
// Tahap 2: petugas hanya melihat kunjungan pada kegiatan/sesi tugasnya; nilai kesehatan per baris hanya bila juga
// punya cakupan kesehatan di kegiatan itu. Admin melihat semua (termasuk entri manual tanpa jadwal).
[$cl,$pl]=Penugasan::cakupan('laporan.lihat','j');
[$cs,$ps]=$sehat?Penugasan::cakupan('kesehatan.lihat','j'):['0=1',[]];
$w=["r.tidak_valid_pada IS NULL","r.tanggal_donor BETWEEN ? AND ?",$cl];$par=array_merge($ps,$ps,[$dari,$sampai],$pl);
if($st){$w[]="r.status=?";$par[]=$st;}
if($fk){$w[]="j.kegiatan_id=?";$par[]=$fk;}
$sql="SELECT r.*,p.nama,p.golongan_darah,p.rhesus,l.nama_lokasi,k.nama kabupaten,kg.nama nama_kegiatan,IF($cs,x.hemoglobin,NULL) hemoglobin,IF($cs,x.tekanan_darah,NULL) tekanan_darah
 FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id JOIN lokasi_donor l ON l.id=r.lokasi_id JOIN kabupaten k ON k.id=l.kabupaten_id
 LEFT JOIN jadwal_donor j ON j.id=r.jadwal_id LEFT JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id LEFT JOIN pemeriksaan x ON x.riwayat_id=r.id
 WHERE ".implode(' AND ',$w)." ORDER BY r.tanggal_donor,r.id";
$rows=q($sql,$par)->fetchAll();
[$ck,$pk]=Penugasan::cakupanKegiatan('laporan.lihat','k');
$pilK=array_column(q("SELECT k.id,k.nama FROM kegiatan_donor k WHERE $ck ORDER BY k.nama",$pk)->fetchAll(),'nama','id');
include 'header.php'; ?>
<div class="card noprint"><form method="get">Dari <input type="date" name="dari" value="<?=h($dari)?>" style="width:150px"> Sampai <input type="date" name="sampai" value="<?=h($sampai)?>" style="width:150px"> <select name="status" style="width:200px"><option value="">Semua status</option><?=opt(RiwayatDonor::STATUS,$st)?></select> <select name="kegiatan" style="width:240px"><option value="">Semua kegiatan<?=user()['role']==='admin'?'':' yang ditugaskan'?></option><?=opt($pilK,$fk?:'')?></select> <button>Tampilkan</button> <button type="button" onclick="print()">Cetak</button></form></div>
<div class="card wrap"><b>Laporan Riwayat Donor <?=tglid($dari)?> s/d <?=tglid($sampai)?></b> — total <?=count($rows)?> data<table><tr><th>Tanggal</th><th>Pendonor</th><th>Gol.</th><th>Kegiatan</th><th>Lokasi</th><th>Daerah</th><?=$sehat?'<th>TD</th><th>Hb</th>':''?><th>Status</th></tr>
<?php foreach($rows as $r)echo '<tr><td>'.tglid($r['tanggal_donor']).'</td><td>'.h($r['nama']).'</td><td>'.h(gol($r)).'</td><td>'.h($r['nama_kegiatan']??'— (entri manual)').'</td><td>'.h($r['nama_lokasi']).'</td><td>'.h($r['kabupaten']).'</td>'.($sehat?'<td>'.h($r['tekanan_darah']??'-').'</td><td>'.h($r['hemoglobin']??'-').'</td>':'').'<td>'.h(RiwayatDonor::STATUS[$r['status']]).'</td></tr>'; ?></table></div>
<?php include 'footer.php'; ?>
