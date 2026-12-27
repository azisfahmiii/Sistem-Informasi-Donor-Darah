<?php require 'config.php'; wajibIzin('donor.mandiri');
$u=new Pendonor(user());$p=$u->profil();
$aktif=$u->pendaftaranAktif();$total=$u->totalDonor();$boleh=$u->bolehLagi();
$info=q("SELECT * FROM pengumuman ORDER BY dibuat DESC,id DESC LIMIT 3")->fetchAll();
// Tampilan: isi "tetes darah" = seberapa jauh jeda sejak donor terakhir (100% = sudah boleh donor lagi)
$sisaHari=($boleh&&$boleh>hariIni())?(int)((strtotime($boleh)-strtotime(hariIni()))/86400):0;
$persen=$sisaHari?max(0,min(99,(int)round((1-$sisaHari/jedaHari())*100))):100;
$bulan=['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
include 'header.php'; ?>
<section class="sapaan"><p>Halo,</p><h1><?=h(user()['nama'])?></h1>
<?php if($p):?><div class="chip-baris"><span class="chip">Golongan <?=h(gol($p))?></span><span class="chip"><?=h($p['kabupaten'])?></span></div><?php endif;?></section>
<?php if(!$p):?><div class="warn"><b>Profil belum lengkap.</b> Lengkapi data pendonor dulu supaya bisa mendaftar jadwal donor. <a class="btn" href="profil.php">Lengkapi profil</a></div><?php endif;?>
<nav class="menu-cepat" aria-label="Menu cepat">
<a href="ingin_donor.php" class="mc-cari">Cari jadwal</a><a href="pendaftaran.php" class="mc-daftar">Pendaftaran</a><a href="riwayat_saya.php" class="mc-riwayat">Riwayat</a><a href="kartu_donor.php" class="mc-kartu">Kartu tanda donor</a>
</nav>
<div class="beranda-grid">
<?php if($p): // kartu jeda donor hanya untuk yang profilnya sudah lengkap?>
<section class="status-donor card">
<svg class="tetes" viewBox="0 0 64 80" role="img" aria-label="Jeda donor <?=$persen?> persen">
<defs><clipPath id="tetes-isi"><path d="M32 4C44 20 58 36 58 51a26 26 0 0 1-52 0C6 36 20 20 32 4z"/></clipPath></defs>
<path class="tetes-latar" d="M32 4C44 20 58 36 58 51a26 26 0 0 1-52 0C6 36 20 20 32 4z"/>
<rect class="tetes-isi" x="0" y="<?=round(4+(1-$persen/100)*73,1)?>" width="64" height="80" clip-path="url(#tetes-isi)"/>
<text x="32" y="58" text-anchor="middle"><?=$persen?>%</text></svg>
<div class="status-teks"><?=$boleh?'Boleh donor lagi':'Boleh donor'?>
<?php if(!$boleh):?><div class="stat">Sekarang</div><div class="muted">Belum pernah donor</div>
<?php elseif($boleh<=hariIni()):?><div class="stat">Sekarang</div><div class="muted">Jeda <?=jedaHari()?> hari sudah terpenuhi</div>
<?php else:?><div class="stat"><?=tglid($boleh)?></div><div class="muted"><?=$sisaHari?> hari lagi (aturan fasilitas <?=jedaHari()?> hari, bukan keputusan medis)</div><?php endif;?></div>
</section>
<?php endif;?>
<section class="card jadwal-berikut">Jadwal berikutnya
<?php if($aktif):?><div class="jb"><div class="tgl-kotak"><b><?=date('d',strtotime($aktif['tanggal_donor']))?></b><span><?=$bulan[(int)date('n',strtotime($aktif['tanggal_donor']))]?></span></div><div><div class="stat"><?=tglid($aktif['tanggal_donor'])?></div><div><?=jam($aktif['jam_mulai'])?>–<?=jam($aktif['jam_selesai'])?> · <?=h($aktif['nama_lokasi'])?></div><div class="muted">No. antrean <?=noAntrean($aktif['antrean'])?> · <span class="badge b-<?=h($aktif['status'])?>"><?=h(RiwayatDonor::STATUS[$aktif['status']])?></span></div></div></div><p><a class="btn sec" href="pendaftaran.php">Lihat detail</a></p>
<?php else:?><div class="stat">Belum ada</div><p class="muted">Pilih jadwal donor terdekat di daerah Anda.</p><p><a class="btn<?=$p?'':' off'?>" href="ingin_donor.php">Cari jadwal</a></p><?php endif;?></section>
<section class="card total-donor">Total donor<div class="stat"><?=$total?></div><div class="muted">donor yang berhasil</div><?php if($total):?><p><a class="btn sec" href="kartu_donor.php">Lihat kartu &amp; sertifikat</a></p><?php endif;?></section>
</div>
<?php if($info):?><section class="card pengumuman"><b>Pengumuman</b><?php foreach($info as $i):?><div class="info"><b><?=h($i['judul'])?></b> <span class="muted"><?=tglid($i['dibuat'])?></span><p><?=nl2br(h($i['isi']))?></p></div><?php endforeach;?></section><?php endif;?>
<?php include 'footer.php'; ?>
