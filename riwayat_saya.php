<?php require 'config.php'; wajibIzin('donor.mandiri','kesehatan.lihat_sendiri');
$u=new Pendonor(user());$p=$u->profil();$rows=$u->lihatRiwayat();
include 'header.php'; ?>
<?php if(!$p):?><div class="warn"><b>Profil belum lengkap.</b> <a href="profil.php">Lengkapi profil</a> untuk mulai donor.</div><?php endif;?>
<div class="card wrap"><b>Riwayat Donor Saya</b>
<?php if(!$rows):?><p class="muted">Belum ada riwayat donor yang selesai.</p><?php else:?>
<table><tr><th>Kapan</th><th>Di mana</th><th>Hasil</th><th>Hasil pemeriksaan</th><th>Catatan</th><th>Donor berikutnya</th></tr>
<?php foreach($rows as $r):?><tr><td><?=tglid($r['tanggal_donor'])?></td><td><?=h($r['nama_lokasi'])?><?php if($r['nama_kegiatan'])echo '<br><span class="muted">'.h($r['nama_kegiatan']).'</span>';?></td>
<td><span class="badge b-<?=h($r['status'])?>"><?=h(RiwayatDonor::STATUS[$r['status']])?></span><?php if($r['status']==='berhasil'):?><br><a href="sertifikat.php?id=<?=$r['id']?>" target="_blank">Sertifikat</a><?php endif;?></td>
<td><?php if($r['tekanan_darah']!==null||$r['hemoglobin']!==null):?>TD <?=h($r['tekanan_darah']??'-')?> · Hb <?=h($r['hemoglobin']??'-')?> g/dL<br>BB <?=h($r['berat_badan']??'-')?> kg · Suhu <?=h($r['suhu']??'-')?> °C · Nadi <?=h($r['nadi']??'-')?><?php else:?><span class="muted">-</span><?php endif;?></td>
<td><?=h($r['catatan']??'')?><?=($r['catatan']&&$r['catatan_periksa'])?'<br>':''?><span class="muted"><?=h($r['catatan_periksa']??'')?></span></td>
<td><?=RiwayatDonor::estimasi($r['tanggal_donor'],$r['status'])?></td></tr><?php endforeach;?></table>
<small>Estimasi donor berikutnya mengikuti aturan fasilitas (<?=jedaHari()?> hari), bukan keputusan medis.</small><?php endif;?></div>
<?php include 'footer.php'; ?>
