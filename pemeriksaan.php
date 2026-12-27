<?php require 'config.php'; wajibIzin('kunjungan.periksa');
$u=new PetugasPemeriksaan(user());$err='';
if(post()){
 if(isset($_POST['selesai'])){
  wajibIzin('kunjungan.selesaikan');
  coba(fn()=>$u->tandaiSelesai((int)$_POST['selesai']),'Donor ditandai selesai (berhasil) dan masuk riwayat pendonor.');
  kembali('pemeriksaan.php');
 }
 try{$u->periksa((int)($_POST['riwayat_id']??0),$_POST);flash('Keputusan pemeriksaan tersimpan.');kembali('pemeriksaan.php');}
 catch(InvalidArgumentException $ex){$err=$ex->getMessage();}
}
$rid=(int)($_GET['id']??$_POST['riwayat_id']??0);$e=null;
if($rid){
 wajibDi(Penugasan::bolehKunjungan('kunjungan.periksa',$rid)); // Tahap 2: hanya kunjungan pada kegiatan/sesi tugasnya
 // kolom pemeriksaan disebut satu-satu (x.* menimpa riwayat_id dengan NULL bila belum pernah diperiksa)
 $e=q("SELECT r.id riwayat_id,r.status,r.catatan alasan,r.tanggal_donor,p.nama,p.nik,p.jk,p.tgl_lahir,p.golongan_darah,p.rhesus,x.tekanan_darah,x.hemoglobin,x.berat_badan,x.suhu,x.nadi,x.catatan FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id LEFT JOIN pemeriksaan x ON x.riwayat_id=r.id WHERE r.id=? AND r.tidak_valid_pada IS NULL AND r.status IN ('hadir','layak')",[$rid])->fetch()?:null;
 if(!$e&&!$err){flash('Pendonor itu tidak ada di antrean pemeriksaan (belum check-in atau sudah selesai).','err');kembali('pemeriksaan.php');}
 if($e&&$err)foreach(['tekanan_darah','hemoglobin','berat_badan','suhu','nadi','catatan','golongan_darah','rhesus','alasan'] as $k)$e[$k]=$_POST[$k]??'';
 if($e)$e['keputusan']=$err?($_POST['keputusan']??''):($e['status']==='layak'?'layak':'');
}
// Keputusan ditolak dan formulirnya tidak tampil lagi (mis. kunjungan sudah diputuskan): pesannya tetap harus terlihat
if(!$e&&$err){flash($err,'err');kembali('pemeriksaan.php');}
[$cp,$pp]=Penugasan::cakupan('kunjungan.periksa','j');
$antre=q("SELECT r.id,r.status,r.tanggal_donor,p.nama,p.jk,p.tgl_lahir,p.golongan_darah,p.rhesus,kg.nama nama_kegiatan,".Pendaftaran::ANTREAN." antrean FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id JOIN jadwal_donor j ON j.id=r.jadwal_id JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id WHERE r.status IN ('hadir','layak') AND r.tidak_valid_pada IS NULL AND $cp ORDER BY r.tanggal_donor,r.id",$pp)->fetchAll();
$selesai=q("SELECT r.status,r.catatan,p.nama,x.tekanan_darah,x.hemoglobin FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id JOIN jadwal_donor j ON j.id=r.jadwal_id LEFT JOIN pemeriksaan x ON x.riwayat_id=r.id WHERE r.status IN ('berhasil','ditunda','tidak_memenuhi_syarat') AND r.tidak_valid_pada IS NULL AND r.tanggal_donor=? AND $cp ORDER BY r.id DESC",array_merge([hariIni()],$pp))->fetchAll();
$adaTugas=(bool)q("SELECT 1 FROM penugasan_petugas WHERE user_id=? AND dicabut_pada IS NULL LIMIT 1",[(int)user()['id']])->fetch();
include 'header.php'; ?>
<?php if($e):?><div class="card"><b>Pemeriksaan: <?=h($e['nama'])?></b><p class="muted">NIK <?=h(samarNik($e['nik']))?> · <?=$e['jk']==='L'?'Laki-laki':'Perempuan'?>, <?=umur($e['tgl_lahir'])?> tahun · kunjungan <?=tglid($e['tanggal_donor'])?></p>
<?php if($err)echo '<p class="err">'.h($err).'</p>'; ?>
<form method="post"><?=csrf()?><input type="hidden" name="riwayat_id" value="<?=$e['riwayat_id']?>">
<label class="lbl">Tekanan darah (mis. 120/80)</label><input name="tekanan_darah" value="<?=h($e['tekanan_darah']??'')?>">
<label class="lbl">Hemoglobin (g/dL)</label><input type="number" step="0.1" name="hemoglobin" value="<?=h($e['hemoglobin']??'')?>">
<label class="lbl">Berat badan (kg)</label><input type="number" step="0.1" name="berat_badan" value="<?=h($e['berat_badan']??'')?>">
<label class="lbl">Suhu (°C)</label><input type="number" step="0.1" name="suhu" value="<?=h($e['suhu']??'')?>">
<label class="lbl">Nadi (x/menit)</label><input type="number" name="nadi" value="<?=h($e['nadi']??'')?>">
<label class="lbl">Verifikasi golongan darah / rhesus</label><select name="golongan_darah"><option value="">Belum tahu</option><?=opt(['A'=>'A','B'=>'B','AB'=>'AB','O'=>'O'],$e['golongan_darah']??'')?></select> <select name="rhesus"><option value="">Belum tahu</option><?=opt(['+'=>'+','-'=>'-'],$e['rhesus']??'')?></select>
<div class="muted">Isian pendonor bisa dikoreksi di sini. Wajib terisi untuk keputusan layak.</div>
<label class="lbl">Catatan pemeriksaan</label><textarea name="catatan"><?=h($e['catatan']??'')?></textarea>
<label class="lbl">Keputusan (ditentukan petugas)</label><select name="keputusan" required><option value="">— Pilih keputusan —</option><?=opt(['layak'=>'Layak donor','ditunda'=>'Ditunda','tidak_memenuhi_syarat'=>'Tidak memenuhi syarat'],$e['keputusan']??'')?></select>
<label class="lbl">Alasan (wajib bila ditunda / tidak memenuhi syarat)</label><textarea name="alasan"><?=h($e['alasan']??'')?></textarea><br><br>
<button>Simpan keputusan</button> <a class="btn sec" href="pemeriksaan.php">Batal</a></form></div><?php endif;?>
<div class="card wrap"><b>Antrean pemeriksaan</b> (sudah check-in)
<table><tr><th>Tgl</th><th>No.</th><th>Pendonor</th><th>Umur / JK</th><th>Gol.</th><th>Status</th><th></th></tr>
<?php foreach($antre as $r):?><tr><td><?=tglid($r['tanggal_donor'])?></td><td><b><?=$r['antrean']?noAntrean($r['antrean']):'-'?></b></td><td><?=h($r['nama'])?><br><span class="muted"><?=h($r['nama_kegiatan'])?></span></td><td><?=umur($r['tgl_lahir'])?> th / <?=h($r['jk'])?></td><td><?=h(gol($r))?></td><td><span class="badge b-<?=h($r['status'])?>"><?=h(RiwayatDonor::STATUS[$r['status']])?></span></td>
<td><a class="btn" href="?id=<?=$r['id']?>"><?=$r['status']==='hadir'?'Periksa':'Ubah'?></a> <?php if($r['status']==='layak'):?><form method="post" class="inline" onsubmit="return confirm('Tandai donor selesai?')"><?=csrf()?><button name="selesai" value="<?=$r['id']?>">Tandai donor selesai</button></form><?php endif;?></td></tr><?php endforeach;?>
<?php if(!$antre):?><tr><td colspan="7" class="muted"><?=$adaTugas?'Belum ada pendonor yang menunggu pada kegiatan yang ditugaskan kepada Anda. Mereka muncul di sini setelah check-in oleh petugas registrasi.':'Anda belum ditugaskan pada kegiatan mana pun. Hubungi admin untuk penugasan.'?></td></tr><?php endif;?></table></div>
<?php if($selesai):?><div class="card wrap"><b>Selesai hari ini</b><table><tr><th>Pendonor</th><th>TD</th><th>Hb</th><th>Hasil</th><th>Alasan</th></tr>
<?php foreach($selesai as $r):?><tr><td><?=h($r['nama'])?></td><td><?=h($r['tekanan_darah']??'-')?></td><td><?=h($r['hemoglobin']??'-')?></td><td><span class="badge b-<?=h($r['status'])?>"><?=h(RiwayatDonor::STATUS[$r['status']])?></span></td><td><?=h($r['catatan']??'')?></td></tr><?php endforeach;?></table></div><?php endif;?>
<?php include 'footer.php'; ?>
