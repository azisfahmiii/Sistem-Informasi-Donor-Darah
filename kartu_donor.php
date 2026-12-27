<?php require 'config.php'; wajibIzin('donor.mandiri');
$u=new Pendonor(user());$p=$u->profil();$total=$u->totalDonor();$terakhir=$u->donorTerakhir();
$sertif=$p?q("SELECT r.id,r.tanggal_donor,l.nama_lokasi FROM riwayat_donor r JOIN lokasi_donor l ON l.id=r.lokasi_id WHERE r.pendonor_id=? AND r.status='berhasil' AND r.tidak_valid_pada IS NULL ORDER BY r.tanggal_donor DESC,r.id DESC",[$p['id']])->fetchAll():[];
include 'header.php'; ?>
<?php if(!$p):?><div class="warn"><b>Profil belum lengkap.</b> Kartu tanda donor dibuat dari data profil Anda. <a href="profil.php">Lengkapi profil</a>.</div><?php endif;?>
<?php if($p):?><div class="card cetak"><b>Kartu Tanda Donor</b>
<div class="kartu"><div class="kt">KARTU TANDA DONOR DARAH</div><div class="nm"><?=h($p['nama'])?></div>
<div class="baris-kartu"><div><small>No. kartu</small><br><b>DD-<?=str_pad($p['id'],6,'0',STR_PAD_LEFT)?></b></div><div class="kanan"><small>Golongan darah</small><div class="gd"><?=h(gol($p))?></div></div></div>
<table><tr><td><small>NIK</small></td><td><?=h(samarNik($p['nik']))?></td></tr><tr><td><small>Domisili</small></td><td><?=h($p['kabupaten'].', '.$p['provinsi'])?></td></tr><tr><td><small>Total donor</small></td><td><?=$total?>×</td></tr><tr><td><small>Donor terakhir</small></td><td><?=$terakhir?tglid($terakhir):'-'?></td></tr></table></div>
<?php if(!$p['golongan_darah']):?><p class="muted">Golongan darah akan terisi setelah diverifikasi petugas pemeriksaan.</p><?php endif;?>
<p class="noprint"><button type="button" onclick="print()">Cetak kartu</button></p></div><?php endif;?>
<div class="card"><b>Sertifikat Donor</b>
<?php if(!$sertif):?><p class="muted">Sertifikat tersedia setelah donor pertama Anda berhasil.</p><?php else:?><table><tr><th>Tanggal</th><th>Lokasi</th><th></th></tr><?php foreach($sertif as $s):?><tr><td><?=tglid($s['tanggal_donor'])?></td><td><?=h($s['nama_lokasi'])?></td><td><a class="btn" href="sertifikat.php?id=<?=$s['id']?>" target="_blank">Lihat / cetak</a></td></tr><?php endforeach;?></table><?php endif;?></div>
<div class="card"><b>Info Syarat Donor</b><p class="muted">Panduan umum (mengacu syarat PMI). Keputusan akhir kelayakan ada pada petugas pemeriksaan, dan angka bisa sedikit berbeda antar unit donor.</p>
<ul><li>Sehat jasmani dan rohani; tidak sedang demam, flu, atau batuk.</li><li>Usia 17–60 tahun (17 tahun biasanya perlu izin orang tua/wali).</li><li>Berat badan minimal 45 kg.</li><li>Hemoglobin sekitar 12,5–17 g/dL.</li><li>Tekanan darah normal (sekitar sistolik 100–170 dan diastolik 70–100 mmHg); nadi teratur, sekitar 50–100 kali/menit.</li><li>Jeda antar donor minimal <?=jedaHari()?> hari (aturan fasilitas ini).</li><li>Sedang hamil atau menyusui, atau memakai obat tertentu: konsultasikan ke petugas.</li></ul>
<b>Sebelum donor</b><ul><li>Tidur cukup dan sarapan, minum air putih yang banyak.</li><li>Bawa KTP untuk check-in.</li><li>Jujur saat wawancara riwayat kesehatan.</li></ul></div>
<?php include 'footer.php'; ?>
