<?php require 'config.php'; wajibIzin('donor.mandiri');
$u=new Pendonor(user());$p=$u->profil();
if(post()){
 coba(function() use($p){
  if(!$p)throw new InvalidArgumentException('Lengkapi profil dulu sebelum mendaftar jadwal donor.');
  if(isset($_POST['batal'])){Pendaftaran::batal((int)$_POST['batal'],(int)$p['id']);flash('Pendaftaran dibatalkan.');}
  else{Pendaftaran::daftar((int)$p['id'],(int)($_POST['jadwal_id']??0));flash('Berhasil mendaftar. Datang pada hari pelaksanaan dan check-in ke petugas registrasi. Nomor antrean ada di menu Pendaftaran Saya.');}
 });
 kembali('ingin_donor.php'.(($_SERVER['QUERY_STRING']??'')!==''?'?'.$_SERVER['QUERY_STRING']:''));
}
// kata kunci + filter provinsi -> kabupaten -> tanggal; kunjungan pertama diisi dari wilayah profil
$pertama=!array_intersect_key($_GET,array_flip(['cari','provinsi_id','kabupaten_id','tanggal','urut']));
$prov=$pertama&&$p?(int)$p['provinsi_id']:(int)($_GET['provinsi_id']??0);
$kab=$pertama&&$p?(int)$p['kabupaten_id']:(int)($_GET['kabupaten_id']??0);
$tgl=is_string($_GET['tanggal']??'')?($_GET['tanggal']??''):'';$dt=DateTime::createFromFormat('Y-m-d',$tgl);if(!$dt||$dt->format('Y-m-d')!==$tgl)$tgl='';
$cari=is_string($_GET['cari']??'')?potong(trim(preg_replace('/\s+/',' ',$_GET['cari']??'')),100)??'':'';
const URUTAN=['tanggal'=>'Tanggal terdekat','kuota'=>'Sisa kuota terbanyak','lokasi'=>'Nama lokasi A-Z'];
$urut=is_string($_GET['urut']??'')&&isset(URUTAN[$_GET['urut']??''])?$_GET['urut']:'tanggal';
// Database hanya mengambil jadwal yang masih bisa dilihat pendonor (belum lewat, kegiatan dipublikasikan).
// Pencarian dan pengurutannya dikerjakan LinearSearch dan MergeSort di classes.php.
$semua=q("SELECT j.*,l.nama_lokasi,l.alamat,k.nama kabupaten,k.provinsi_id,l.kabupaten_id,pr.nama provinsi,kg.nama nama_kegiatan,
 (SELECT COUNT(*) FROM riwayat_donor r WHERE r.jadwal_id=j.id AND r.status<>'batal' AND r.tidak_valid_pada IS NULL) terisi,
 (SELECT CONCAT(r.id,':',r.status) FROM riwayat_donor r WHERE r.jadwal_id=j.id AND r.pendonor_id=? AND r.tidak_valid_pada IS NULL AND r.status IN ('terdaftar','hadir','layak') LIMIT 1) saya
 FROM jadwal_donor j JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id JOIN lokasi_donor l ON l.id=j.lokasi_id JOIN kabupaten k ON k.id=l.kabupaten_id JOIN provinsi pr ON pr.id=k.provinsi_id
 WHERE (j.tanggal>? OR (j.tanggal=? AND j.jam_selesai>?)) AND kg.status='dipublikasikan' ORDER BY j.id",[$p?$p['id']:0,hariIni(),hariIni(),date('H:i:s')])->fetchAll();
foreach($semua as &$r)$r['sisa']=max(0,$r['kuota']-$r['terisi']);unset($r);
$ls=new LinearSearch();
$rows=$ls->cari($semua,$cari,['nama_lokasi','alamat','nama_kegiatan'],['provinsi_id'=>$prov,'kabupaten_id'=>$kab,'tanggal'=>$tgl]);
$waktu=fn($a,$b)=>[$a['tanggal'],$a['jam_mulai']]<=>[$b['tanggal'],$b['jam_mulai']];
$ms=new MergeSort();
$rows=$ms->urutkan($rows,['tanggal'=>$waktu,
 'kuota'=>fn($a,$b)=>$b['sisa']<=>$a['sisa']?:$waktu($a,$b),
 'lokasi'=>fn($a,$b)=>strcasecmp($a['nama_lokasi'],$b['nama_lokasi'])?:$waktu($a,$b)][$urut]);
$jumlah=count($rows);$rows=array_slice($rows,0,100); // tabel menampilkan paling banyak 100 jadwal
$aktif=$u->pendaftaranAktif();$boleh=$u->bolehLagi();
include 'header.php'; ?>
<?php if(!$p):?><div class="warn"><b>Profil belum lengkap.</b> Tombol daftar dikunci sampai data pendonor Anda ada. <a href="profil.php">Lengkapi profil sekarang</a>.</div><?php endif;?>
<?php if($aktif):?><div class="warn">Anda masih punya pendaftaran aktif: <?=tglid($aktif['tanggal_donor'])?> di <?=h($aktif['nama_lokasi'])?> (<?=h(RiwayatDonor::STATUS[$aktif['status']])?>). Lihat di <a href="pendaftaran.php">Pendaftaran Saya</a>. Batalkan dulu bila ingin pindah jadwal.</div><?php endif;?>
<?php if($boleh&&$boleh>hariIni()):?><div class="muted" style="margin-bottom:10px">Donor terakhir Anda berhasil; jadwal sebelum <?=tglid($boleh)?> belum bisa dipilih (jeda <?=jedaHari()?> hari).</div><?php endif;?>
<div class="card noprint"><b>Cari jadwal donor</b><form method="get"><input type="search" name="cari" value="<?=h($cari)?>" maxlength="100" placeholder="Nama lokasi, alamat, atau kegiatan" aria-label="Kata kunci"><?=fieldWilayah($prov?:null,$kab?:null,true)?>
<input type="date" name="tanggal" min="<?=hariIni()?>" value="<?=h($tgl)?>" aria-label="Tanggal" style="max-width:170px"> <select name="urut" aria-label="Urutkan"><?=opt(URUTAN,$urut)?></select> <button>Cari</button> <a class="btn sec" href="?cari=&provinsi_id=&kabupaten_id=&tanggal=">Semua</a></form></div>
<div class="card wrap"><b>Jadwal tersedia</b> (<?=$jumlah?>)<?php if($jumlah>100):?> <span class="muted">100 teratas ditampilkan</span><?php endif;?>
<?php if(!$rows):?><p class="muted"><?=$cari!==''?'Tidak ada jadwal yang cocok dengan "'.h($cari).'". Coba kata lain, atau ganti daerah dan tanggal.':'Belum ada jadwal untuk filter ini. Coba ganti daerah atau tanggal.'?></p><?php else:?>
<table><tr><th>Tanggal</th><th>Jam</th><th>Lokasi</th><th>Daerah</th><th>Sisa kuota</th><th></th></tr>
<?php foreach($rows as $r):$sisa=$r['sisa'];[$sid,$sst]=$r['saya']?explode(':',$r['saya']):[0,''];?>
<tr><td><?=tglid($r['tanggal'])?></td><td><?=jam($r['jam_mulai'])?>–<?=jam($r['jam_selesai'])?></td><td><b><?=h($r['nama_lokasi'])?></b><br><span class="muted"><?=h($r['alamat'])?></span><br><span class="badge"><?=h($r['nama_kegiatan'])?></span></td><td><?=h($r['kabupaten'])?><br><span class="muted"><?=h($r['provinsi'])?></span></td><td><?=$sisa?> dari <?=$r['kuota']?></td><td>
<?php if($sst==='terdaftar'):?><span class="badge b-terdaftar">Anda terdaftar</span> <form method="post" class="inline" onsubmit="return confirm('Batalkan pendaftaran?')"><?=csrf()?><button name="batal" value="<?=$sid?>" class="sec">Batal</button></form>
<?php elseif($sst):?><span class="badge b-<?=$sst?>"><?=h(RiwayatDonor::STATUS[$sst])?></span>
<?php elseif(!(int)$r['pendaftaran_dibuka']):?><span class="badge">Pendaftaran online ditutup</span>
<?php elseif(!$p):?><button disabled title="Lengkapi profil dulu">Daftar</button>
<?php elseif($sisa<=0):?><span class="badge">Penuh</span>
<?php elseif($aktif):?><button disabled title="Anda masih punya pendaftaran aktif">Daftar</button>
<?php elseif($boleh&&$r['tanggal']<$boleh):?><span class="badge">Belum boleh (mulai <?=tglid($boleh)?>)</span>
<?php else:?><form method="post" class="inline"><?=csrf()?><input type="hidden" name="jadwal_id" value="<?=$r['id']?>"><button>Daftar</button></form>
<?php endif;?></td></tr><?php endforeach;?></table><?php endif;?></div>
<?php include 'footer.php'; ?>
