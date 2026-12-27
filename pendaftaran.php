<?php require 'config.php'; wajibIzin('donor.mandiri');
$u=new Pendonor(user());$p=$u->profil();
if(post()){
 coba(function() use($p){
  if(!$p)throw new InvalidArgumentException('Lengkapi profil dulu.');
  Pendaftaran::batal((int)($_POST['batal']??0),(int)$p['id']);flash('Pendaftaran dibatalkan.');
 });
 kembali('pendaftaran.php');
}
$rows=$u->pendaftaranSaya();
include 'header.php'; ?>
<?php if(!$p):?><div class="warn"><b>Profil belum lengkap.</b> <a href="profil.php">Lengkapi profil</a> untuk mulai mendaftar jadwal donor.</div><?php endif;?>
<div class="card wrap"><b>Pendaftaran Saya</b>
<?php if(!$rows):?><p class="muted">Belum ada pendaftaran. <a href="ingin_donor.php">Cari jadwal donor</a>.</p><?php else:?>
<table><tr><th>Tanggal</th><th>Jam</th><th>Kegiatan / Lokasi</th><th>No. antrean</th><th>Status</th><th></th></tr>
<?php foreach($rows as $r):?><tr><td><?=tglid($r['tanggal_donor'])?></td><td><?=jam($r['jam_mulai'])?>–<?=jam($r['jam_selesai'])?></td><td><b><?=h($r['nama_kegiatan'])?></b><br><?=h($r['nama_lokasi'])?></td>
<td><b><?=noAntrean($r['antrean'])?></b></td>
<td><?=badgeKunjungan($r['status'],$r['tanggal_donor'])?><br><span class="muted"><?=h($r['status']==='batal'&&str_starts_with((string)$r['catatan'],'Kegiatan dibatalkan')?$r['catatan']:RiwayatDonor::INFO[$r['status']])?></span></td>
<td><?php if($r['status']==='terdaftar'):?><form method="post" class="inline" onsubmit="return confirm('Batalkan pendaftaran?')"><?=csrf()?><button name="batal" value="<?=$r['id']?>" class="sec">Batal</button></form><?php endif;?></td></tr><?php endforeach;?></table><?php endif;?></div>
<?php include 'footer.php'; ?>
