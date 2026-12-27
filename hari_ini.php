<?php require 'config.php'; wajibIzin('kunjungan.checkin');
$u=new PetugasRegistrasi(user());$err='';
if(post()){
 if(isset($_POST['checkin'])){
  coba(fn()=>$u->checkIn((int)$_POST['checkin'],$_POST['nik']??''),'Check-in berhasil. Pendonor masuk antrean pemeriksaan.');
  kembali('hari_ini.php');
 }
 wajibIzin('kunjungan.walkin');
 try{ // pendonor datang langsung
  $r=$u->datangLangsung($_POST,(int)($_POST['jadwal_id']??0));
  $no=q("SELECT COUNT(*) FROM riwayat_donor WHERE jadwal_id=(SELECT jadwal_id FROM riwayat_donor WHERE id=?) AND id<=?",[$r['riwayat_id'],$r['riwayat_id']])->fetchColumn();
  flash($r['nama'].($r['baru']?' (pendonor baru)':'').' didaftarkan dan langsung check-in. No. antrean '.noAntrean($no).'.');
  kembali('hari_ini.php');
 }catch(InvalidArgumentException $ex){$err=$ex->getMessage();}
}
$hari=hariIni();
// Tahap 2: hanya jadwal/kunjungan pada kegiatan & sesi yang ditugaskan (admin tidak punya izin check-in)
[$cw,$pw]=Penugasan::cakupan('kunjungan.walkin','j');
$jd=q("SELECT j.id,j.jam_mulai,j.jam_selesai,j.kuota,l.nama_lokasi,kg.nama nama_kegiatan,(SELECT COUNT(*) FROM riwayat_donor r WHERE r.jadwal_id=j.id AND r.status<>'batal' AND r.tidak_valid_pada IS NULL) terisi FROM jadwal_donor j JOIN lokasi_donor l ON l.id=j.lokasi_id JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id WHERE j.tanggal=? AND kg.status='dipublikasikan' AND $cw ORDER BY j.jam_mulai",array_merge([$hari],$pw))->fetchAll();
$pj=[];foreach($jd as $j)$pj[$j['id']]=$j['nama_kegiatan'].' · '.$j['nama_lokasi'].' '.jam($j['jam_mulai']).'–'.jam($j['jam_selesai']).' (sisa '.max(0,$j['kuota']-$j['terisi']).')';
[$cc,$pc]=Penugasan::cakupan('kunjungan.checkin','j');
$rows=q("SELECT r.id,r.status,p.nama,p.nik,p.golongan_darah,p.rhesus,j.jam_mulai,j.jam_selesai,l.nama_lokasi,kg.nama nama_kegiatan,".Pendaftaran::ANTREAN." antrean FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id JOIN jadwal_donor j ON j.id=r.jadwal_id JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id JOIN lokasi_donor l ON l.id=r.lokasi_id WHERE r.tanggal_donor=? AND r.tidak_valid_pada IS NULL AND $cc ORDER BY j.jam_mulai,j.id,r.id",array_merge([$hari],$pc))->fetchAll();
$adaTugas=(bool)q("SELECT 1 FROM penugasan_petugas WHERE user_id=? AND dicabut_pada IS NULL LIMIT 1",[(int)user()['id']])->fetch();
$hit=array_count_values(array_column($rows,'status'));
$e=$err?$_POST:[];
include 'header.php'; ?>
<div class="card"><b>Pendaftar hari ini — <?=tglid($hari)?></b>
<p class="muted">Terdaftar: <?=$hit['terdaftar']??0?> · Hadir: <?=$hit['hadir']??0?> · Layak: <?=$hit['layak']??0?> · Selesai: <?=$hit['berhasil']??0?> · Ditunda/tidak memenuhi: <?=($hit['ditunda']??0)+($hit['tidak_memenuhi_syarat']??0)?> · Batal: <?=$hit['batal']??0?></p>
<?php if(!$adaTugas):?><p class="warn">Anda belum ditugaskan pada kegiatan mana pun. Hubungi admin untuk penugasan.</p><?php elseif(!$jd):?><p class="warn">Tidak ada jadwal hari ini pada kegiatan yang ditugaskan kepada Anda.</p><?php endif;?>
<div class="wrap"><table><tr><th>No.</th><th>Pendonor</th><th>NIK</th><th>Gol.</th><th>Jadwal</th><th>Status</th><th>Check-in (cek NIK)</th></tr>
<?php foreach($rows as $r):?><tr style="<?=$r['status']==='batal'?'opacity:.5':''?>"><td><b><?=noAntrean($r['antrean'])?></b></td><td><?=h($r['nama'])?></td><td><?=h(samarNik($r['nik']))?></td><td><?=h(gol($r))?></td><td><?=jam($r['jam_mulai'])?> · <?=h($r['nama_lokasi'])?><br><span class="muted"><?=h($r['nama_kegiatan'])?></span></td><td><span class="badge b-<?=h($r['status'])?>"><?=h(RiwayatDonor::STATUS[$r['status']])?></span></td>
<td><?php if($r['status']==='terdaftar'):?><form method="post" class="inline"><?=csrf()?><input name="nik" placeholder="NIK dari KTP" inputmode="numeric" maxlength="16" pattern="[0-9]{16}" required style="width:170px"> <button name="checkin" value="<?=$r['id']?>">Check-in</button></form><?php endif;?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="7" class="muted">Belum ada pendaftar hari ini pada kegiatan yang ditugaskan kepada Anda.</td></tr><?php endif;?></table></div>
<p class="muted">NIK pada daftar disamarkan. Minta pendonor menunjukkan KTP, ketik NIK-nya; sistem mencocokkan dengan data pendaftaran.</p></div>
<div class="card"><b>Pendonor datang langsung</b>
<?php if($err)echo '<p class="err">'.h($err).'</p>'; ?>
<p class="muted">Isi NIK dan pilih jadwal. Jika NIK sudah terdaftar, data lama dipakai. Jika belum, lengkapi data pendonor baru di bawah. Langsung berstatus hadir.</p>
<form method="post"><?=csrf()?><label class="lbl">NIK</label><input name="nik" required inputmode="numeric" maxlength="16" pattern="[0-9]{16}" value="<?=h($e['nik']??'')?>">
<label class="lbl">Jadwal hari ini</label><select name="jadwal_id" required><option value="">— Pilih jadwal —</option><?=opt($pj,$e['jadwal_id']??'')?></select>
<details <?=$err&&str_contains($err,'NIK belum terdaftar')?'open':''?>><summary class="lbl" style="cursor:pointer">Data pendonor baru (hanya jika NIK belum terdaftar)</summary>
<label class="lbl">Nama</label><input name="nama" value="<?=h($e['nama']??'')?>">
<label class="lbl">Jenis kelamin</label><select name="jk"><option value="">— Pilih —</option><?=opt(['L'=>'Laki-laki','P'=>'Perempuan'],$e['jk']??'')?></select>
<label class="lbl">Tanggal lahir</label><input type="date" name="tgl_lahir" max="<?=$hari?>" value="<?=h($e['tgl_lahir']??'')?>">
<label class="lbl">Golongan darah / Rhesus</label><select name="golongan_darah"><option value="">Belum tahu</option><?=opt(['A'=>'A','B'=>'B','AB'=>'AB','O'=>'O'],$e['golongan_darah']??'')?></select> <select name="rhesus"><option value="">Belum tahu</option><?=opt(['+'=>'+','-'=>'-'],$e['rhesus']??'')?></select>
<label class="lbl">Provinsi / Kabupaten-Kota</label><?=fieldWilayah(isset($e['provinsi_id'])&&$e['provinsi_id']!==''?(int)$e['provinsi_id']:null,isset($e['kabupaten_id'])&&$e['kabupaten_id']!==''?(int)$e['kabupaten_id']:null,false,false)?>
<label class="lbl">Telepon</label><input name="telepon" maxlength="20" value="<?=h($e['telepon']??'')?>">
<label class="lbl">Alamat</label><textarea name="alamat"><?=h($e['alamat']??'')?></textarea></details><br>
<button>Daftarkan &amp; check-in</button></form></div>
<?php include 'footer.php'; ?>
