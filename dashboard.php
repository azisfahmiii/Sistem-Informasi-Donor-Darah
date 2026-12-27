<?php require 'config.php'; wajibIzin('statistik.lihat'); $role=user()['role'];
$n=fn($s,$p=[])=>q($s,$p)->fetchColumn();
$hari=hariIni();$awal=date('Y-m-01');$akhir=date('Y-m-t');
// Tahap 2: angka operasional & daftar bernama dibatasi penugasan (admin: semua). Agregat tanpa nama tetap global.
[$cs,$ps]=Penugasan::cakupan('statistik.lihat','j');
$st=q("SELECT r.status,COUNT(*) j FROM riwayat_donor r LEFT JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE r.tidak_valid_pada IS NULL AND $cs GROUP BY r.status",$ps)->fetchAll();
$gd=q("SELECT COALESCE(CONCAT(golongan_darah,rhesus),'Belum tahu') g,COUNT(*) j FROM pendonor GROUP BY golongan_darah,rhesus ORDER BY g")->fetchAll();
$last=q("SELECT r.*,p.nama,l.nama_lokasi FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id JOIN lokasi_donor l ON l.id=r.lokasi_id LEFT JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE r.tidak_valid_pada IS NULL AND $cs ORDER BY r.tanggal_donor DESC,r.id DESC LIMIT 5",$ps)->fetchAll();
if($role==='admin'){ // statistik per daerah (lokasi donor) x golongan darah, hanya donor berhasil
 $daerah=q("SELECT pr.nama prov,k.nama kab,
  (SELECT COUNT(*) FROM pendonor p WHERE p.kabupaten_id=k.id) pendonor,
  COALESCE(SUM(r.status='berhasil'),0) donor,
  COALESCE(SUM(r.status='berhasil' AND p.golongan_darah='A'),0) a,COALESCE(SUM(r.status='berhasil' AND p.golongan_darah='B'),0) b,
  COALESCE(SUM(r.status='berhasil' AND p.golongan_darah='AB'),0) ab,COALESCE(SUM(r.status='berhasil' AND p.golongan_darah='O'),0) o,
  COALESCE(SUM(r.status='berhasil' AND p.golongan_darah IS NULL),0) x
  FROM kabupaten k JOIN provinsi pr ON pr.id=k.provinsi_id LEFT JOIN lokasi_donor l ON l.kabupaten_id=k.id LEFT JOIN riwayat_donor r ON r.lokasi_id=l.id AND r.tidak_valid_pada IS NULL LEFT JOIN pendonor p ON p.id=r.pendonor_id
  GROUP BY k.id,pr.nama,k.nama ORDER BY pr.nama,k.nama")->fetchAll();
}
include 'header.php';
$__hr=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][(int)date('w')];$__bl=['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][(int)date('n')]; ?>
<div class="judul-halaman"><div><div class="tgl"><?=$__hr.', '.date('j').' '.$__bl.' '.date('Y')?></div><h1><?=$role==='admin'?'Statistik':'Beranda'?></h1></div></div>
<div class="grid"><div class="card">Total pendonor<div class="stat"><?=$n("SELECT COUNT(*) FROM pendonor")?></div></div>
<div class="card">Donor berhasil<div class="stat"><?=$n("SELECT COUNT(*) FROM riwayat_donor WHERE status='berhasil' AND tidak_valid_pada IS NULL")?></div></div>
<div class="card">Berhasil bulan ini<div class="stat"><?=$n("SELECT COUNT(*) FROM riwayat_donor WHERE status='berhasil' AND tidak_valid_pada IS NULL AND tanggal_donor BETWEEN ? AND ?",[$awal,$akhir])?></div></div>
<div class="card">Pendaftar hari ini<div class="stat"><?=$n("SELECT COUNT(*) FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE r.tanggal_donor=? AND r.status<>'batal' AND r.tidak_valid_pada IS NULL AND $cs",array_merge([$hari],$ps))?></div><?php if($role==='registrasi')echo '<a href="hari_ini.php">Buka</a>';?></div>
<div class="card">Antrean pemeriksaan<div class="stat"><?=$n("SELECT COUNT(*) FROM riwayat_donor r LEFT JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE r.status IN ('hadir','layak') AND r.tidak_valid_pada IS NULL AND $cs",$ps)?></div><?php if($role==='pemeriksaan')echo '<a href="pemeriksaan.php">Buka</a>';?></div>
<div class="card">Jadwal mendatang<div class="stat"><?=$n("SELECT COUNT(*) FROM jadwal_donor j WHERE j.tanggal>=? AND $cs",array_merge([$hari],$ps))?></div></div></div>
<?php if($role!=='admin')echo '<p class="muted">Angka pendaftar, antrean, jadwal, status kunjungan, dan aktivitas terakhir hanya mencakup kegiatan yang ditugaskan kepada Anda. <a href="kegiatan.php">Lihat Kegiatan Saya</a>.</p>';?>
<div class="grid"><div class="card"><b>Kunjungan per status</b><table><?php foreach($st as $r)echo '<tr><td>'.h(RiwayatDonor::STATUS[$r['status']]).'</td><td>'.$r['j'].'</td></tr>'; ?></table></div>
<div class="card"><b>Pendonor per golongan darah</b><table><?php foreach($gd as $r)echo '<tr><td>'.h($r['g']).'</td><td>'.$r['j'].'</td></tr>'; ?></table></div></div>
<?php if($role==='admin'):?><div class="card wrap"><b>Donor berhasil per daerah &amp; golongan darah</b> <span class="muted">(daerah = lokasi donor; kolom "Pendonor" = domisili pendonor)</span>
<table class="tetap"><tr><th>Provinsi</th><th>Kabupaten / Kota</th><th>Pendonor</th><th>Donor berhasil</th><th>A</th><th>B</th><th>AB</th><th>O</th><th>Belum tahu</th></tr>
<?php $tot=array_fill_keys(['pendonor','donor','a','b','ab','o','x'],0);foreach($daerah as $r){foreach($tot as $k=>$_)$tot[$k]+=$r[$k];echo '<tr><td>'.h($r['prov']).'</td><td>'.h($r['kab']).'</td><td>'.$r['pendonor'].'</td><td>'.$r['donor'].'</td><td>'.$r['a'].'</td><td>'.$r['b'].'</td><td>'.$r['ab'].'</td><td>'.$r['o'].'</td><td>'.$r['x'].'</td></tr>';}
echo '<tr><th colspan="2">Total</th>';foreach($tot as $v)echo '<th>'.$v.'</th>';echo '</tr>'; ?></table></div><?php endif;?>
<div class="card"><b>Aktivitas terakhir</b><div class="wrap"><table><tr><th>Tanggal</th><th>Pendonor</th><th>Lokasi</th><th>Status</th></tr>
<?php foreach($last as $r)echo '<tr><td>'.tglid($r['tanggal_donor']).'</td><td>'.h($r['nama']).'</td><td>'.h($r['nama_lokasi']).'</td><td>'.badgeKunjungan($r['status'],$r['tanggal_donor']).'</td></tr>'; ?></table></div></div>
<?php include 'footer.php'; ?>
