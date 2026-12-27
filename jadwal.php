<?php require 'config.php'; wajibIzin('jadwal.kelola');
// Tahap 2: jadwal = sesi dari sebuah kegiatan. Petugas registrasi hanya melihat & mengelola jadwal pada kegiatan/sesi tugasnya.
$fk=(int)($_GET['kegiatan']??$_POST['kembali_kegiatan']??0);
$ke='jadwal.php'.($fk?'?kegiatan='.$fk:'');
if(post()){
 coba(function(){
  if(isset($_POST['hapus']))Jadwal::hapus((int)$_POST['hapus']);
  elseif(isset($_POST['pendaftaran']))Jadwal::aturPendaftaran((int)$_POST['pendaftaran'],($_POST['buka']??'')==='1');
  else Jadwal::simpan((int)($_POST['id']??0)?:null,$_POST);
 },isset($_POST['hapus'])?'Jadwal dihapus.':(isset($_POST['pendaftaran'])?'Status pendaftaran jadwal diperbarui.':'Jadwal disimpan.'));
 kembali($ke);
}
$e=[];
if(isset($_GET['edit'])){
 $e=q("SELECT j.*,k.status status_kegiatan FROM jadwal_donor j JOIN kegiatan_donor k ON k.id=j.kegiatan_id WHERE j.id=?",[(int)$_GET['edit']])->fetch()?:[];
 if($e)wajibDi(Penugasan::boleh('jadwal.kelola',(int)$e['kegiatan_id'],(int)$e['id']));
}
$pilihan=Jadwal::pilihanKegiatan();
if($e&&!isset($pilihan[$e['kegiatan_id']]))$pilihan[$e['kegiatan_id']]=q("SELECT nama FROM kegiatan_donor WHERE id=?",[$e['kegiatan_id']])->fetchColumn(); // penugasan per sesi: kegiatan tetap
if(!$e&&$fk&&isset($pilihan[$fk]))$e=['kegiatan_id'=>$fk];
$semua=isset($_GET['semua']);
[$c,$p]=Penugasan::cakupan('jadwal.kelola','j');
$w=[$c];$par=$p;
if(!$semua){$w[]='j.tanggal>=?';$par[]=hariIni();}
if($fk){$w[]='j.kegiatan_id=?';$par[]=$fk;}
$lk=array_column(q("SELECT l.id,CONCAT(l.nama_lokasi,' — ',k.nama) n FROM lokasi_donor l JOIN kabupaten k ON k.id=l.kabupaten_id ORDER BY k.nama,l.nama_lokasi")->fetchAll(),'n','id');
$rows=q("SELECT j.*,l.nama_lokasi,k.nama kabupaten,kg.nama nama_kegiatan,kg.status status_kegiatan,(SELECT COUNT(*) FROM riwayat_donor r WHERE r.jadwal_id=j.id AND r.status<>'batal' AND r.tidak_valid_pada IS NULL) terisi
 FROM jadwal_donor j JOIN lokasi_donor l ON l.id=j.lokasi_id JOIN kabupaten k ON k.id=l.kabupaten_id JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id
 WHERE ".implode(' AND ',$w)." ORDER BY j.tanggal".($semua?' DESC':'').",j.jam_mulai",$par)->fetchAll();
[$ck,$pk]=Penugasan::cakupanKegiatan('kegiatan.lihat','k');
$filterK=array_column(q("SELECT k.id,k.nama FROM kegiatan_donor k WHERE $ck ORDER BY k.nama",$pk)->fetchAll(),'nama','id');
include 'header.php'; ?>
<?php if(!$pilihan&&!$e):?><div class="warn">Anda belum ditugaskan pada kegiatan aktif mana pun sebagai registrasi/koordinator untuk seluruh kegiatan, jadi belum bisa membuat jadwal baru. Hubungi admin.</div><?php else:?>
<div class="card"><b><?=!empty($e['id'])?'Edit':'Tambah'?> Jadwal Donor</b><form method="post"><?=csrf()?><input type="hidden" name="id" value="<?=h($e['id']??'')?>"><input type="hidden" name="kembali_kegiatan" value="<?=$fk?:''?>">
<label class="lbl">Kegiatan</label><select name="kegiatan_id" required><option value="">— Pilih kegiatan —</option><?=opt($pilihan,$e['kegiatan_id']??'')?></select>
<label class="lbl">Lokasi</label><select name="lokasi_id" required><option value="">— Pilih lokasi —</option><?=opt($lk,$e['lokasi_id']??'')?></select>
<label class="lbl">Tanggal</label><input type="date" name="tanggal" required <?=!empty($e['id'])?'':'min="'.hariIni().'"'?> value="<?=h($e['tanggal']??'')?>">
<label class="lbl">Jam mulai / selesai</label><input type="time" name="jam_mulai" required style="width:140px" value="<?=h(jam($e['jam_mulai']??'08:00'))?>"> <input type="time" name="jam_selesai" required style="width:140px" value="<?=h(jam($e['jam_selesai']??'14:00'))?>">
<label class="lbl">Kuota (jumlah pendonor)</label><input type="number" name="kuota" min="1" required style="width:140px" value="<?=h($e['kuota']??30)?>"><br><br>
<button>Simpan</button><?php if(!empty($e['id']))echo ' <a class="btn sec" href="'.h($ke).'">Batal</a>';?></form></div>
<?php endif;?>
<div class="card wrap"><form method="get" class="noprint" style="margin-bottom:8px"><select name="kegiatan" style="max-width:320px"><option value="">Semua kegiatan<?=user()['role']==='admin'?'':' yang ditugaskan'?></option><?=opt($filterK,$fk?:'')?></select><?php if($semua)echo '<input type="hidden" name="semua" value="1">';?> <button>Tampilkan</button></form>
<b>Jadwal <?=$semua?'(semua)':'mendatang'?></b> · <a href="?<?=h(http_build_query(array_filter(['kegiatan'=>$fk?:null,'semua'=>$semua?null:1])))?>"><?=$semua?'Hanya mendatang':'Tampilkan semua termasuk lampau'?></a>
<table><tr><th>Tanggal</th><th>Jam</th><th>Kegiatan</th><th>Lokasi</th><th>Daerah</th><th>Terisi / Kuota</th><th>Pendaftaran online</th><th></th></tr>
<?php foreach($rows as $r):$ak=Kegiatan::aktif($r['status_kegiatan']);?><tr><td><?=tglid($r['tanggal'])?></td><td><?=jam($r['jam_mulai'])?>–<?=jam($r['jam_selesai'])?></td>
<td><a href="kegiatan.php?id=<?=$r['kegiatan_id']?>"><?=h($r['nama_kegiatan'])?></a><?php if($r['status_kegiatan']!=='dipublikasikan')echo '<br><span class="badge kg-'.h($r['status_kegiatan']).'">'.h(Kegiatan::STATUS[$r['status_kegiatan']]).'</span>';?></td>
<td><?=h($r['nama_lokasi'])?></td><td><?=h($r['kabupaten'])?></td><td><?=$r['terisi']?> / <?=$r['kuota']?></td>
<td><?php if($ak):?><form method="post" class="inline"><?=csrf()?><input type="hidden" name="kembali_kegiatan" value="<?=$fk?:''?>"><input type="hidden" name="buka" value="<?=$r['pendaftaran_dibuka']?'0':'1'?>"><span class="badge"><?=$r['pendaftaran_dibuka']?'Dibuka':'Ditutup'?></span> <button name="pendaftaran" value="<?=$r['id']?>" class="sec"><?=$r['pendaftaran_dibuka']?'Tutup':'Buka'?></button></form><?php else:?><span class="badge"><?=$r['pendaftaran_dibuka']?'Dibuka':'Ditutup'?></span><?php endif;?></td>
<td><?php if($ak):?><a class="btn" href="?edit=<?=$r['id']?><?=$fk?'&kegiatan='.$fk:''?>">Edit</a> <form method="post" class="inline" onsubmit="return confirm('Hapus jadwal?')"><?=csrf()?><input type="hidden" name="kembali_kegiatan" value="<?=$fk?:''?>"><button name="hapus" value="<?=$r['id']?>">Hapus</button></form><?php else:?><span class="muted">Terkunci</span><?php endif;?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="8" class="muted"><?=user()['role']==='admin'?'Belum ada jadwal.':'Tidak ada jadwal pada kegiatan yang ditugaskan kepada Anda.'?></td></tr><?php endif;?></table>
<p class="muted">Menutup pendaftaran online hanya menghentikan pendaftaran lewat aplikasi; pendonor datang langsung tetap bisa dilayani selama kuota tersedia.</p></div>
<?php include 'footer.php'; ?>
