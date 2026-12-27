<?php require 'config.php'; wajibIzin('kunjungan.koreksi'); // koreksi data oleh admin; alur normal lewat check-in & pemeriksaan
if(post()){
 $id=(int)($_POST['id']??0);
 if(isset($_POST['tidak_valid']))$ok=coba(fn()=>RiwayatDonor::tandaiTidakValid((int)$_POST['tidak_valid'],$_POST['alasan']??''),'Riwayat ditandai tidak valid. Status asli dan jejaknya tetap tersimpan.');
 elseif(isset($_POST['pulihkan']))$ok=coba(fn()=>RiwayatDonor::pulihkan((int)$_POST['pulihkan'],$_POST['alasan']??''),'Riwayat dipulihkan.');
 elseif($id)$ok=coba(fn()=>RiwayatDonor::ubah($id,$_POST),'Koreksi riwayat disimpan.');
 else $ok=coba(fn()=>RiwayatDonor::tambah($_POST),'Riwayat ditambahkan.');
 $balik=(int)($_POST['tidak_valid']??$_POST['pulihkan']??$id);
 kembali('riwayat.php'.($balik?'?edit='.$balik:''));
}
$e=isset($_GET['edit'])?q("SELECT * FROM riwayat_donor WHERE id=?",[$_GET['edit']])->fetch():[];
$jejak=[];
if($e){ // jejak lengkap satu kunjungan: perubahan status + aktivitas koreksi
 foreach(q("SELECT dibuat,nama_pengguna,CONCAT(IFNULL(dari,'—'),' → ',ke) apa,keterangan FROM riwayat_status_log WHERE riwayat_id=?",[$e['id']])->fetchAll() as $x)$jejak[]=$x+['jenis'=>'Status'];
 foreach(q("SELECT dibuat,nama_pengguna,aksi apa,ringkasan keterangan FROM log_aktivitas WHERE objek_tipe='riwayat' AND objek_id=?",[$e['id']])->fetchAll() as $x)$jejak[]=$x+['jenis'=>'Aktivitas'];
 usort($jejak,fn($a,$b)=>strcmp($a['dibuat'],$b['dibuat']));
}
$pd=array_column(q("SELECT id,CONCAT(nama,' (',COALESCE(CONCAT(golongan_darah,rhesus),'Belum tahu'),')') n FROM pendonor ORDER BY nama")->fetchAll(),'n','id');
$lk=array_column(q("SELECT id,nama_lokasi FROM lokasi_donor")->fetchAll(),'nama_lokasi','id');
$rows=q("SELECT r.*,p.nama,l.nama_lokasi FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id JOIN lokasi_donor l ON l.id=r.lokasi_id ORDER BY r.tanggal_donor DESC,r.id DESC")->fetchAll();
include 'header.php'; ?>
<div class="warn">Halaman koreksi untuk admin. Status kunjungan normal berubah lewat check-in (registrasi) dan pemeriksaan (petugas pemeriksaan). Riwayat <b>tidak pernah dihapus</b>: data salah input ditandai <b>tidak valid</b> sehingga tidak dihitung, tetapi status asli dan jejaknya tetap tersimpan.</div>
<?php if($e&&$e['tidak_valid_pada']):?><div class="card"><b>Riwayat #<?=$e['id']?> ditandai tidak valid</b><p class="muted"><?=tglid($e['tidak_valid_pada'])?> · Alasan: <?=h($e['tidak_valid_alasan'])?> · Status asli: <?=h(RiwayatDonor::STATUS[$e['status']])?></p>
<form method="post"><?=csrf()?><label class="lbl">Alasan pemulihan</label><input name="alasan" required minlength="5"> <button name="pulihkan" value="<?=$e['id']?>">Pulihkan</button> <a class="btn sec" href="riwayat.php">Tutup</a></form></div>
<?php else:?>
<div class="card"><b><?=$e?'Koreksi Riwayat #'.$e['id']:'Tambah Riwayat'?></b><form method="post"><?=csrf()?><input type="hidden" name="id" value="<?=h($e['id']??'')?>">
<label class="lbl">Pendonor</label><select name="pendonor_id"><?=opt($pd,$e['pendonor_id']??'')?></select>
<label class="lbl">Lokasi</label><select name="lokasi_id"><?=opt($lk,$e['lokasi_id']??'')?></select>
<label class="lbl">Tanggal donor</label><input type="date" name="tanggal_donor" required value="<?=h($e['tanggal_donor']??hariIni())?>">
<label class="lbl">Status</label><select name="status"><?=opt(RiwayatDonor::STATUS,$e['status']??'berhasil')?></select>
<div class="muted">"Batal" hanya untuk pendaftaran yang belum check-in. Untuk data salah input gunakan "Tandai tidak valid".</div>
<label class="lbl">Catatan</label><textarea name="catatan"><?=h($e['catatan']??'')?></textarea>
<label class="lbl">Alasan <?=$e?'koreksi':'penambahan'?> (wajib, tercatat di log)</label><input name="alasan" required minlength="5"><br><br><button>Simpan</button><?php if($e)echo ' <a class="btn sec" href="riwayat.php">Batal</a>';?></form>
<?php if($e):?><hr><form method="post" onsubmit="return confirm('Tandai riwayat ini tidak valid? Riwayat tidak dihapus, hanya tidak dihitung lagi.')"><?=csrf()?><label class="lbl">Data ini salah input? Alasan menandai tidak valid</label><input name="alasan" required minlength="5"> <button name="tidak_valid" value="<?=$e['id']?>" class="sec">Tandai tidak valid</button></form><?php endif;?></div>
<?php endif;?>
<?php if($e):?><div class="card wrap"><b>Jejak riwayat #<?=$e['id']?></b><table><tr><th>Waktu</th><th>Jenis</th><th>Perubahan</th><th>Oleh</th><th>Keterangan</th></tr>
<?php foreach($jejak as $x):?><tr><td><?=h($x['dibuat'])?></td><td><?=$x['jenis']?></td><td><?=h($x['apa'])?></td><td><?=h($x['nama_pengguna'])?></td><td><?=h($x['keterangan'])?></td></tr><?php endforeach;?>
<?php if(!$jejak):?><tr><td colspan="5" class="muted">Belum ada catatan.</td></tr><?php endif;?></table></div><?php endif;?>
<div class="card wrap"><table><tr><th>Tanggal</th><th>Pendonor</th><th>Lokasi</th><th>Status</th><th>Estimasi berikutnya</th><th></th></tr>
<?php foreach($rows as $r):$tv=(bool)$r['tidak_valid_pada'];?><tr style="<?=$tv?'opacity:.55':''?>"><td><?=tglid($r['tanggal_donor'])?></td><td><?=h($r['nama'])?></td><td><?=h($r['nama_lokasi'])?></td><td><span class="badge b-<?=h($r['status'])?>"><?=h(RiwayatDonor::STATUS[$r['status']])?></span><?=$tv?' <span class="badge b-tidak_memenuhi_syarat">Tidak valid</span>':''?></td><td><?=$tv?'-':RiwayatDonor::estimasi($r['tanggal_donor'],$r['status'])?></td>
<td><a class="btn" href="?edit=<?=$r['id']?>"><?=$tv?'Lihat':'Koreksi'?></a></td></tr><?php endforeach;?></table></div>
<?php include 'footer.php'; ?>
