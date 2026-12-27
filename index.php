<?php require 'config.php';
if(user())kembali(user()['role']==='pendonor'?'beranda.php':'dashboard.php');
// Halaman home publik: jadwal terdekat + pengumuman. Tanpa data pribadi.
$jd=q("SELECT j.*,l.nama_lokasi,k.nama kabupaten,pr.nama provinsi,kg.nama nama_kegiatan,(SELECT COUNT(*) FROM riwayat_donor r WHERE r.jadwal_id=j.id AND r.status<>'batal' AND r.tidak_valid_pada IS NULL) terisi FROM jadwal_donor j JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id JOIN lokasi_donor l ON l.id=j.lokasi_id JOIN kabupaten k ON k.id=l.kabupaten_id JOIN provinsi pr ON pr.id=k.provinsi_id WHERE kg.status='dipublikasikan' AND (j.tanggal>? OR (j.tanggal=? AND j.jam_selesai>?)) ORDER BY j.tanggal,j.jam_mulai LIMIT 5",[hariIni(),hariIni(),date('H:i:s')])->fetchAll();
$info=q("SELECT * FROM pengumuman ORDER BY dibuat DESC,id DESC LIMIT 3")->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#B3121B"><title>SI Donor Darah</title>
<?=muatCss()?></head><body class="publik">
<nav class="atas"><a class="merek" href="index.php"><span class="logo" aria-hidden="true"></span>SI Donor Darah</a><button class="burger" type="button" aria-label="Menu" aria-expanded="false" onclick="var n=this.parentNode;n.classList.toggle('buka');this.setAttribute('aria-expanded',n.classList.contains('buka'))">☰</button>
<div class="menu"><a href="#jadwal">Jadwal</a><a href="#info">Pengumuman</a><a href="#syarat">Syarat</a><a href="login.php">Masuk</a><a class="btn" href="register.php">Daftar</a></div></nav>
<header class="hero"><div class="hero-isi"><div class="hero-teks"><h1>Satu kantong darah, bisa menyelamatkan nyawa</h1><p>Daftar sebagai pendonor, pilih jadwal terdekat di daerah Anda, dan pantau riwayat donor Anda.</p><div class="hero-aksi"><a class="btn putih" href="register.php">Daftar jadi pendonor</a><a class="btn garis" href="login.php">Masuk</a></div></div>
<?php if($jd):$j0=$jd[0];?><a class="hero-jadwal" href="#jadwal"><span class="kecil">Jadwal terdekat</span><span class="tgl-besar"><?=date('d',strtotime($j0['tanggal']))?><small><?=['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][(int)date('n',strtotime($j0['tanggal']))]?></small></span><b><?=h($j0['nama_lokasi'])?></b><span class="kecil"><?=jam($j0['jam_mulai'])?>–<?=jam($j0['jam_selesai'])?> · <?=h($j0['kabupaten'])?></span></a><?php endif;?></div></header>
<main>
<section class="card"><b>Alur donor</b><ol class="langkah"><li>Daftar akun</li><li>Lengkapi profil</li><li>Pilih jadwal</li><li>Check-in di lokasi</li><li>Cek kesehatan</li><li>Donor</li><li>Masuk riwayat</li></ol></section>
<section class="card" id="jadwal"><b>Jadwal donor terdekat</b>
<?php if(!$jd):?><p class="muted">Belum ada jadwal mendatang.</p><?php else:?><div class="daftar-jadwal">
<?php foreach($jd as $r):$sisa=max(0,$r['kuota']-$r['terisi']);?><article class="jadwal"><div class="tgl-kotak"><b><?=date('d',strtotime($r['tanggal']))?></b><span><?=['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][(int)date('n',strtotime($r['tanggal']))]?></span></div><div class="jadwal-isi"><b><?=h($r['nama_lokasi'])?></b><span class="muted"><?=tglid($r['tanggal'])?> · <?=jam($r['jam_mulai'])?>–<?=jam($r['jam_selesai'])?></span><span class="muted"><?=h($r['nama_kegiatan'])?> · <?=h($r['kabupaten'].', '.$r['provinsi'])?></span></div><span class="kuota<?=$sisa<=0?' habis':($sisa<=5?' tipis':'')?>">Sisa kuota <?=$sisa?></span></article><?php endforeach;?></div><?php endif;?>
<p class="muted">Untuk mendaftar jadwal, <a href="register.php">buat akun</a> dan lengkapi profil terlebih dulu.</p></section>
<div class="dua-kolom">
<?php if($info):?><section class="card" id="info"><b>Pengumuman</b><?php foreach($info as $i):?><div class="info"><b><?=h($i['judul'])?></b> <span class="muted"><?=tglid($i['dibuat'])?></span><p><?=nl2br(h($i['isi']))?></p></div><?php endforeach;?></section><?php endif;?>
<section class="card" id="syarat"><b>Syarat singkat</b><p>Sehat, usia sekitar 17–60 tahun, berat badan minimal 45 kg, dan jeda <?=jedaHari()?> hari antar donor. Detail lengkap ada di menu Kartu Tanda Donor setelah Anda masuk. Keputusan akhir kelayakan ada pada petugas pemeriksaan.</p></section>
</div>
</main><footer>SI Donor Darah</footer></body></html>
