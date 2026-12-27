<?php require 'config.php'; wajibIzin('sistem.kelola');
$tab=$_GET['tab']??'pengaturan';if(!in_array($tab,['pengaturan','akses','log'],true))$tab='pengaturan';
$err='';
if(post()){
 try{$n=Pengaturan::simpan($_POST['p']??[],$_POST['alasan']??'');flash("$n pengaturan diperbarui dan tercatat di log.");kembali('sistem.php');}
 catch(InvalidArgumentException $e){$err=$e->getMessage();}
}
$nilai=$err?array_merge(Pengaturan::semua(),array_map('strval',$_POST['p']??[])):Pengaturan::semua();
$meta=array_column(q("SELECT kunci,diubah_pada FROM pengaturan")->fetchAll(),'diubah_pada','kunci');
// --- filter log
$fa=$_GET['aksi']??'';$fu=trim($_GET['pengguna']??'');$fd=$_GET['dari']??'';$fs=$_GET['sampai']??'';$hal=max(1,(int)($_GET['hal']??1));$per=50;
$w=['1=1'];$p=[];
if($fa!==''){$w[]='aksi LIKE ?';$p[]=$fa.'%';}
if($fu!==''){$w[]='nama_pengguna LIKE ?';$p[]="%$fu%";}
if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$fd)){$w[]='dibuat>=?';$p[]="$fd 00:00:00";}
if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$fs)){$w[]='dibuat<=?';$p[]="$fs 23:59:59";}
$where=implode(' AND ',$w);
$total=$tab==='log'?(int)q("SELECT COUNT(*) FROM log_aktivitas WHERE $where",$p)->fetchColumn():0;
$log=$tab==='log'?q("SELECT * FROM log_aktivitas WHERE $where ORDER BY id DESC LIMIT $per OFFSET ".(($hal-1)*$per),$p)->fetchAll():[];
$grup=array_unique(array_map(fn($a)=>explode('.',$a)[0],q("SELECT DISTINCT aksi FROM log_aktivitas")->fetchAll(PDO::FETCH_COLUMN)));sort($grup);
function tampilPerubahan(?string $j):string{
 if(!$j)return '';$o=[];
 foreach(json_decode($j,true)?:[] as $k=>$v)$o[]=h($k).': '.(is_array($v)?h(($v['dari']??'—')===''?'(kosong)':($v['dari']??'—')).' → '.h(($v['ke']??'—')===''?'(kosong)':($v['ke']??'—')):h($v));
 return implode('<br>',$o);
}
include 'header.php'; ?>
<div class="card noprint"><b>Sistem</b> · <a href="?tab=pengaturan"<?=$tab==='pengaturan'?' style="font-weight:700"':''?>>Pengaturan</a> · <a href="?tab=akses"<?=$tab==='akses'?' style="font-weight:700"':''?>>Hak Akses</a> · <a href="?tab=log"<?=$tab==='log'?' style="font-weight:700"':''?>>Log Aktivitas</a></div>
<?php if($tab==='pengaturan'):?>
<div class="card"><b>Pengaturan sistem</b><p class="muted">Setiap perubahan wajib disertai alasan dan tercatat di Log Aktivitas (nilai lama → baru).</p>
<?php if($err)echo '<p class="err">'.h($err).'</p>'; ?>
<form method="post"><?=csrf()?>
<?php foreach(Pengaturan::DEF as $k=>$d):?><label class="lbl"><b><?=h($d['label'])?></b><?php if(!empty($meta[$k]))echo ' <span class="muted">(terakhir diubah '.h($meta[$k]).')</span>';?></label>
<?php if($d['tipe']==='int'):?><input type="number" name="p[<?=$k?>]" min="<?=$d['min']?>" max="<?=$d['max']?>" required value="<?=h($nilai[$k])?>" style="max-width:160px"> <span class="muted"><?=$d['min']?>–<?=$d['max']?></span>
<?php else:?><input name="p[<?=$k?>]" maxlength="5" pattern="[A-Za-z0-9-]{0,5}" value="<?=h($nilai[$k])?>" style="max-width:160px"><?php endif;?>
<?php if($d['ket'])echo '<div class="muted">'.h($d['ket']).'</div>';?>
<?php endforeach;?>
<label class="lbl"><b>Alasan perubahan</b> (wajib, mis. nomor/tanggal keputusan fasilitas)</label><input name="alasan" required minlength="5" style="max-width:100%" value="<?=h($err?($_POST['alasan']??''):'')?>"><br><br>
<button>Simpan pengaturan</button></form>
<p class="muted">Contoh nomor antrean saat ini: <b><?=h(noAntrean(7))?></b> · Jeda donor yang berlaku: <b><?=jedaHari()?> hari</b></p></div>
<?php elseif($tab==='akses'):?>
<div class="card wrap"><b>Matriks hak akses</b><p class="muted">Ditetapkan di kode aplikasi (kelas <code>Akses</code>) dan ditegakkan di backend pada setiap halaman dan aksi. Halaman ini hanya untuk melihat.</p>
<table><tr><th>Izin</th><th>Keterangan</th><?php foreach(Akses::ROLE as $r=>$l)echo '<th style="text-align:center">'.h($l).'</th>';?></tr>
<?php foreach(Akses::IZIN as $i=>$ket):?><tr><td><code><?=h($i)?></code></td><td><?=h($ket)?></td><?php foreach(Akses::ROLE as $r=>$l)echo '<td style="text-align:center">'.(Akses::boleh($r,$i)?'✓':'').'</td>';?></tr><?php endforeach;?></table></div>
<div class="card wrap"><b>Pembatasan per kegiatan (Tahap 2)</b><p class="muted">Untuk petugas, izin berikut hanya berlaku pada kegiatan/sesi yang ditugaskan, dengan tanggung jawab yang tercantum. Admin tidak dibatasi. Penugasan tidak pernah memberi izin yang tidak dimiliki role (dicentang di matriks di atas).</p>
<table><tr><th>Izin</th><th>Dibuka oleh tanggung jawab</th></tr>
<?php foreach(Akses::PER_KEGIATAN as $i=>$tj)echo '<tr><td><code>'.h($i).'</code></td><td>'.h(implode(', ',array_map(fn($t)=>Akses::TJ[$t],$tj))).'</td></tr>';?></table>
<p class="muted">Tanggung jawab yang sah per role — Petugas registrasi: <?=h(implode(', ',array_map(fn($t)=>Akses::TJ[$t],Akses::TJ_ROLE['registrasi'])))?>. Petugas pemeriksaan: <?=h(implode(', ',array_map(fn($t)=>Akses::TJ[$t],Akses::TJ_ROLE['pemeriksaan'])))?>.</p></div>
<?php else:?>
<div class="card noprint"><form method="get"><input type="hidden" name="tab" value="log">
<select name="aksi" style="max-width:180px"><option value="">Semua aksi</option><?=opt(array_combine($grup,$grup)?:[],$fa)?></select>
<input name="pengguna" placeholder="Nama pengguna" value="<?=h($fu)?>" style="max-width:170px">
<input type="date" name="dari" value="<?=h($fd)?>" style="max-width:150px"> <input type="date" name="sampai" value="<?=h($fs)?>" style="max-width:150px"> <button>Saring</button></form></div>
<div class="card wrap"><b>Log aktivitas</b> (<?=$total?> catatan) <span class="muted">· hanya bisa dibaca; password, NIK lengkap, dan angka hasil pemeriksaan tidak pernah dicatat</span>
<table><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Objek</th><th>Ringkasan</th><th>Perubahan</th><th>IP</th></tr>
<?php foreach($log as $l):?><tr><td><?=h($l['dibuat'])?></td><td><?=h($l['nama_pengguna'])?><?=$l['role']?'<br><span class="muted">'.h($l['role']).'</span>':''?></td><td><code><?=h($l['aksi'])?></code></td><td><?=h($l['objek_tipe'])?><?=$l['objek_id']?' #'.(int)$l['objek_id']:''?></td><td><?=h($l['ringkasan'])?></td><td style="font-size:12px"><?=tampilPerubahan($l['perubahan'])?></td><td class="muted"><?=h($l['ip'])?></td></tr><?php endforeach;?>
<?php if(!$log):?><tr><td colspan="7" class="muted">Tidak ada catatan untuk filter ini.</td></tr><?php endif;?></table>
<?php $hl=(int)ceil($total/$per);if($hl>1):$qs=$_GET;?><p><?php for($i=1;$i<=$hl;$i++){$qs['hal']=$i;echo $i===$hal?" <b>$i</b>":' <a href="?'.h(http_build_query($qs)).'">'.$i.'</a>';}?></p><?php endif;?></div>
<?php endif;?>
<?php include 'footer.php'; ?>
