<?php require 'config.php'; wajibIzin('kegiatan.lihat');
// Tahap 2: Manajemen Kegiatan Internal. Admin mengelola semua kegiatan; petugas hanya melihat kegiatan tugasnya ("Kegiatan Saya").
$admin=boleh('kegiatan.kelola');
$id=(int)($_GET['id']??$_POST['kegiatan_id']??0);
$err='';
if(post()){
 $a=$_POST['aksi']??'';
 $ke=fn($tab='')=>kembali('kegiatan.php?id='.$id.($tab?'&tab='.$tab:''));
 switch($a){
  case 'simpan': // kelas Kegiatan menolak (403) bila bukan admin
   try{
    $baru=!$id;$id=Kegiatan::simpan($id?:null,$_POST);
    flash($baru?'Kegiatan dibuat sebagai draft. Tambahkan jadwal, lalu publikasikan.':'Kegiatan disimpan.');
    if(($_FILES['poster']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE)coba(fn()=>Kegiatan::simpanPoster($id,$_FILES['poster']),'Poster disimpan.');
    kembali('kegiatan.php?id='.$id); // bukan $ke(): arrow function menyalin $id lama (0) saat dibuat
   }catch(InvalidArgumentException $e){$err=$e->getMessage();}
   break;
  case 'hapus_poster': coba(fn()=>Kegiatan::hapusPoster($id),'Poster dihapus.');$ke();
  case 'status':
   coba(function() use($id){flash(Kegiatan::ubahStatus($id,(string)($_POST['ke']??''),(string)($_POST['alasan']??'')));});$ke();
  case 'hapus':
   if(coba(fn()=>Kegiatan::hapusDraft($id),'Kegiatan draft dihapus.'))kembali('kegiatan.php');
   $ke();
  case 'tugaskan':
   coba(fn()=>Penugasan::tugaskan($id,(int)($_POST['user_id']??0),(string)($_POST['tanggung_jawab']??''),(int)($_POST['jadwal_id']??0)?:null,(string)($_POST['catatan']??'')),'Petugas ditugaskan.');$ke('penugasan');
  case 'cabut':
   $pid=(int)($_POST['penugasan_id']??0);
   wajibDi((bool)q("SELECT 1 FROM penugasan_petugas WHERE id=? AND kegiatan_id=?",[$pid,$id])->fetch(),'Penugasan bukan milik kegiatan ini.');
   coba(fn()=>Penugasan::cabut($pid,(string)($_POST['alasan']??'')),'Penugasan dicabut.');$ke('penugasan');
  default: kembali('kegiatan.php');
 }
}
$badge=fn($st)=>'<span class="badge kg-'.h($st).'">'.h(Kegiatan::STATUS[$st]??$st).'</span>';
$periode=fn($a,$b)=>$a?($a===$b?tglid($a):tglid($a).' s/d '.tglid($b)):'<span class="muted">belum ada jadwal</span>';

// ---------------- Form kegiatan baru / gagal simpan ----------------
if(($admin&&isset($_GET['baru']))||($err&&!$id)){
 $e=$err?$_POST:[];
 include 'header.php'; ?>
<div class="card"><b>Kegiatan Baru</b><p class="muted">Kegiatan dibuat sebagai <b>draft</b> (belum terlihat publik). Setelah itu tambahkan jadwal/sesi dan publikasikan.</p>
<?php if($err)echo '<p class="err">'.h($err).'</p>';?>
<?php include __DIR__.'/kegiatan_form.php'; ?></div>
<?php include 'footer.php'; exit;
}

// ---------------- Daftar kegiatan ----------------
if(!$id){
 $f=$_GET['status']??'';if(!in_array($f,['','draft','mendatang','berlangsung','selesai','dibatalkan'],true))$f='';
 $semua=Kegiatan::daftar();
 $hit=['draft'=>0,'mendatang'=>0,'berlangsung'=>0,'selesai'=>0,'dibatalkan'=>0];
 foreach($semua as $r){$t=$r['status_tampil']==='dipublikasikan'?'mendatang':$r['status_tampil'];$hit[$t]++;}
 $rows=$f===''?$semua:Kegiatan::daftar($f);
 $label=['draft'=>'Draft','mendatang'=>'Dipublikasikan (mendatang)','berlangsung'=>'Berlangsung hari ini','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'];
 include 'header.php'; ?>
<div class="card"><div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:space-between"><b style="font-size:18px"><?=$admin?'Kegiatan Donor':'Kegiatan Saya'?></b><?php if($admin):?><a class="btn" href="?baru=1">+ Kegiatan baru</a><?php endif;?></div>
<?php if(!$admin):?><p class="muted">Kegiatan yang ditugaskan kepada Anda. Akses Anda pada jadwal, pendaftar, dan pemeriksaan mengikuti penugasan ini.</p><?php endif;?>
<div class="grid" style="margin-top:10px"><?php foreach($label as $k=>$l):?><a class="card" style="margin:0;text-decoration:none;color:inherit;<?=$f===$k?'outline:2px solid #b71c1c':''?>" href="?status=<?=$k?>"><?=h($l)?><div class="stat"><?=$hit[$k]?></div></a><?php endforeach;?></div>
<?php if($f!==''):?><p><a href="kegiatan.php">← Tampilkan semua</a></p><?php endif;?></div>
<div class="card wrap"><table><tr><th>Kegiatan</th><th>Status</th><th>Periode</th><th>Jadwal</th><th>Lokasi</th><th>Pendaftar / Kuota</th><th>Berhasil</th></tr>
<?php foreach($rows as $r):?><tr><td><a href="?id=<?=$r['id']?>"><b><?=h($r['nama'])?></b></a><?php if($r['penyelenggara'])echo '<br><span class="muted">'.h($r['penyelenggara']).'</span>';?></td>
<td><?=$badge($r['status_tampil'])?></td><td><?=$periode($r['mulai'],$r['sampai'])?></td><td><?=$r['jml_jadwal']?></td><td><?=h($r['lokasi']??'-')?></td>
<td><?=$r['pendaftar']?> / <?=$r['kuota']?><?php if($r['kuota'])echo ' <span class="muted">('.round($r['pendaftar']*100/$r['kuota']).'%)</span>';?></td><td><?=$r['berhasil']?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="7" class="muted"><?=$admin?($f?'Tidak ada kegiatan dengan status ini.':'Belum ada kegiatan. Buat kegiatan baru untuk mulai.'):'Anda belum ditugaskan pada kegiatan mana pun. Hubungi admin.'?></td></tr><?php endif;?></table>
<p class="muted">"Berlangsung" = kegiatan dipublikasikan yang punya jadwal pada tanggal hari ini (dihitung otomatis, bukan disimpan).</p></div>
<?php include 'footer.php'; exit;
}

// ---------------- Detail kegiatan ----------------
$k=Kegiatan::ambil($id);
if(!$k){http_response_code(404);exit(halamanGalat('Kegiatan tidak ditemukan'));}
wajibDi(Penugasan::boleh('kegiatan.lihat',$id,null,true));
$tabs=['info'=>'Info','jadwal'=>'Jadwal','ringkasan'=>'Ringkasan'];
if(boleh('penugasan.kelola'))$tabs['penugasan']='Penugasan';
$tab=$_GET['tab']??'info';if(!isset($tabs[$tab]))$tab='info';
$aktif=Kegiatan::aktif($k['status']);
$tim=q("SELECT u.nama,p.tanggung_jawab,p.jadwal_id FROM penugasan_petugas p JOIN users u ON u.id=p.user_id WHERE p.kegiatan_id=? AND p.dicabut_pada IS NULL AND u.aktif=1 ORDER BY FIELD(p.tanggung_jawab,'koordinator','registrasi','pemeriksaan','operasional'),u.nama",[$id])->fetchAll();
include 'header.php'; ?>
<p><a href="kegiatan.php">← <?=$admin?'Semua kegiatan':'Kegiatan Saya'?></a></p>
<div class="card"><div style="display:flex;flex-wrap:wrap;gap:16px">
<?php if($k['poster']):?><img src="unggahan/poster/<?=h($k['poster'])?>" alt="Poster kegiatan" style="max-width:180px;max-height:240px;border-radius:6px;object-fit:cover"><?php endif;?>
<div style="flex:1;min-width:220px"><div style="font-size:20px;font-weight:700"><?=h($k['nama'])?></div>
<p><?=$badge($k['status_tampil'])?> · <?=$periode($k['mulai'],$k['sampai'])?><?=$k['penyelenggara']?' · '.h($k['penyelenggara']):''?></p>
<?php if($k['status']==='dibatalkan'):?><p class="warn">Dibatalkan <?=tglid($k['dibatalkan_pada'])?>. Alasan: <?=h($k['alasan_batal'])?></p><?php endif;?>
<?php if($k['status']==='selesai'):?><p class="muted">Ditutup <?=tglid($k['ditutup_pada'])?>. Data kegiatan hanya bisa dibaca.</p><?php endif;?>
</div></div>
<div class="tabs"><?php foreach($tabs as $t=>$l)echo '<a href="?id='.$id.'&tab='.$t.'"'.($t===$tab?' class="on"':'').'>'.h($l).'</a>';?></div></div>

<?php if($tab==='info'):
 $syarat=$admin?Kegiatan::syarat($k):[]; $e=$err?$_POST:$k; ?>
<div class="card"><b>Informasi kegiatan</b>
<?php if($err)echo '<p class="err">'.h($err).'</p>';?>
<?php if($admin&&$aktif):?>
<?php include __DIR__.'/kegiatan_form.php'; ?>
<?php if($k['poster']):?><form method="post" class="inline" onsubmit="return confirm('Hapus poster?')"><?=csrf()?><input type="hidden" name="kegiatan_id" value="<?=$id?>"><button name="aksi" value="hapus_poster" class="sec">Hapus poster</button></form><?php endif;?>
<?php else:?>
<p style="white-space:pre-line"><?=h($k['deskripsi']?:'—')?></p>
<table><tr><th style="width:180px">Penyelenggara</th><td><?=h($k['penyelenggara']?:'—')?></td></tr>
<tr><th>Kontak</th><td><?=h(implode(' · ',array_filter([$k['kontak_nama'],$k['kontak_telepon'],$k['kontak_email']]))?:'—')?></td></tr>
<tr><th>Target peserta</th><td><?=h($k['target_peserta']??'—')?></td></tr></table>
<?php endif;?></div>
<div class="card"><b>Tim bertugas</b>
<?php if(!$tim):?><p class="muted">Belum ada petugas yang ditugaskan.</p><?php else:?><ul><?php foreach($tim as $t)echo '<li>'.h($t['nama']).' — '.h(Akses::TJ[$t['tanggung_jawab']]).($t['jadwal_id']?' <span class="muted">(sesi #'.$t['jadwal_id'].')</span>':'').'</li>';?></ul><?php endif;?></div>
<?php if($admin):?><div class="card"><b>Status kegiatan</b>
<p class="muted">Draft → Dipublikasikan → Selesai. Pembatalan tersedia selama kegiatan belum selesai. "Berlangsung" ditampilkan otomatis bila ada jadwal hari ini.</p>
<?php
 $tombol=['publikasi'=>'Publikasikan','tarik'=>'Tarik ke draft','tutup'=>'Tutup (selesai)'];
 foreach($tombol as $a=>$l){
  if(!$aktif)break;
  if(($a==='publikasi'&&$k['status']!=='draft')||($a!=='publikasi'&&$k['status']!=='dipublikasikan'))continue;
  echo '<form method="post" class="inline" onsubmit="return confirm(\''.h($l).'?\')">'.csrf().'<input type="hidden" name="kegiatan_id" value="'.$id.'"><input type="hidden" name="aksi" value="status"><input type="hidden" name="ke" value="'.$a.'"><button'.($syarat[$a]?' disabled title="'.h($syarat[$a]).'"':'').'>'.h($l).'</button></form> ';
  if($syarat[$a])echo '<div class="muted" style="margin:4px 0 8px">'.h($l).': '.h($syarat[$a]).'</div>';
 }
 if($k['status']==='draft'){
  echo '<form method="post" class="inline" onsubmit="return confirm(\'Hapus kegiatan draft ini beserta jadwalnya?\')">'.csrf().'<input type="hidden" name="kegiatan_id" value="'.$id.'"><button name="aksi" value="hapus" class="sec"'.($syarat['hapus']?' disabled title="'.h($syarat['hapus']).'"':'').'>Hapus draft</button></form>';
  if($syarat['hapus'])echo '<div class="muted" style="margin:4px 0 8px">Hapus: '.h($syarat['hapus']).'</div>';
 }
 if($aktif):?>
<form method="post" style="margin-top:12px;border-top:1px solid #eee;padding-top:10px" onsubmit="return confirm('Batalkan kegiatan? Pendaftar pada jadwal yang belum berakhir akan ikut dibatalkan.')"><?=csrf()?><input type="hidden" name="kegiatan_id" value="<?=$id?>"><input type="hidden" name="aksi" value="status"><input type="hidden" name="ke" value="batal">
<label class="lbl">Batalkan kegiatan — alasan (wajib, tampil ke pendonor yang terdampak)</label><input name="alasan" maxlength="255" required minlength="5"> <button <?=$syarat['batal']?'disabled title="'.h($syarat['batal']).'"':''?>>Batalkan kegiatan</button>
<?php if($syarat['batal'])echo '<div class="muted">'.h($syarat['batal']).'</div>';?>
<div class="muted">Riwayat yang sudah berhasil, ditunda, atau tidak memenuhi syarat tidak berubah.</div></form>
<?php endif;?></div><?php endif;?>

<?php elseif($tab==='jadwal'):
 $rj=Kegiatan::ringkasan($id); $kelola=$aktif&&Penugasan::boleh('jadwal.kelola',$id,null,true); ?>
<div class="card wrap"><b>Jadwal / sesi kegiatan</b> <?php if($kelola):?>· <a href="jadwal.php?kegiatan=<?=$id?>">Kelola jadwal, kuota &amp; buka/tutup pendaftaran →</a><?php endif;?>
<table><tr><th>Tanggal</th><th>Jam</th><th>Lokasi</th><th>Kuota</th><th>Terisi</th><th>Pendaftaran online</th></tr>
<?php foreach($rj as $r):?><tr><td><?=tglid($r['tanggal'])?><?=$r['tanggal']===hariIni()?' <span class="badge kg-berlangsung">hari ini</span>':''?></td><td><?=jam($r['jam_mulai'])?>–<?=jam($r['jam_selesai'])?></td><td><?=h($r['nama_lokasi'])?></td><td><?=$r['kuota']?></td><td><?=$r['terisi']?></td><td><?=$r['lewat']?'<span class="muted">sudah lewat</span>':($r['pendaftaran_dibuka']?'Dibuka':'Ditutup')?></td></tr><?php endforeach;?>
<?php if(!$rj):?><tr><td colspan="6" class="muted">Belum ada jadwal.<?=$kelola?' <a href="jadwal.php?kegiatan='.$id.'">Tambah jadwal</a>.':''?></td></tr><?php endif;?></table></div>

<?php elseif($tab==='ringkasan'):
 $rj=Kegiatan::ringkasan($id); $t=array_fill_keys(['kuota','terisi','terdaftar','berjalan','berhasil','tidak_lolos','batal','tidak_hadir'],0);
 foreach($rj as $r)foreach($t as $c=>$_)$t[$c]+=(int)$r[$c]; ?>
<div class="grid"><div class="card">Kuota total<div class="stat"><?=$t['kuota']?></div></div><div class="card">Pendaftar<div class="stat"><?=$t['terisi']?></div><?php if($t['kuota'])echo '<span class="muted">'.round($t['terisi']*100/$t['kuota']).'% dari kuota</span>';?></div>
<div class="card">Berhasil donor<div class="stat"><?=$t['berhasil']?></div><?php if($k['target_peserta'])echo '<span class="muted">target '.(int)$k['target_peserta'].'</span>';?></div><div class="card">Tidak hadir<div class="stat"><?=$t['tidak_hadir']?></div></div></div>
<div class="card wrap"><b>Ringkasan per jadwal</b>
<table><tr><th>Jadwal</th><th>Lokasi</th><th>Kuota</th><th>Terisi</th><th>Terdaftar</th><th>Sedang diproses</th><th>Berhasil</th><th>Ditunda / TMS</th><th>Batal</th><th>Tidak hadir</th></tr>
<?php foreach($rj as $r):?><tr><td><?=tglid($r['tanggal'])?> <?=jam($r['jam_mulai'])?></td><td><?=h($r['nama_lokasi'])?></td><td><?=$r['kuota']?></td><td><?=$r['terisi']?></td><td><?=$r['terdaftar']?></td><td><?=$r['berjalan']?></td><td><?=$r['berhasil']?></td><td><?=$r['tidak_lolos']?></td><td><?=$r['batal']?></td><td><?=$r['tidak_hadir']?></td></tr><?php endforeach;?>
<tr><th colspan="2">Total</th><?php foreach(['kuota','terisi','terdaftar','berjalan','berhasil','tidak_lolos','batal','tidak_hadir'] as $c)echo '<th>'.$t[$c].'</th>';?></tr></table>
<p class="muted">Terisi = semua pendaftaran kecuali batal. Terdaftar = belum check-in pada jadwal yang belum berakhir. Sedang diproses = hadir/layak. Tidak hadir = masih terdaftar padahal jadwal sudah berakhir. Kunjungan yang ditandai tidak valid tidak dihitung.</p></div>

<?php elseif($tab==='penugasan'):
 $lihatRiwayat=isset($_GET['riwayat']);$asal=$_GET['asal']??'';
 $daftar=array_values(array_filter(Penugasan::daftar($id,$lihatRiwayat),fn($p)=>$asal===''||$p['asal']===$asal));
 $petugas=q("SELECT id,nama,role FROM users WHERE role IN ('registrasi','pemeriksaan') AND aktif=1 ORDER BY role,nama")->fetchAll();
 $optP=[];foreach($petugas as $p)$optP[$p['id']]=$p['nama'].' — '.Akses::ROLE[$p['role']];
 $optJ=[];foreach(Kegiatan::ringkasan($id) as $r)$optJ[$r['id']]='Sesi '.tglid($r['tanggal']).' '.jam($r['jam_mulai']).' · '.$r['nama_lokasi'];
 $nMig=(int)q("SELECT COUNT(*) FROM penugasan_petugas WHERE kegiatan_id=? AND asal='migrasi' AND dicabut_pada IS NULL",[$id])->fetchColumn(); ?>
<?php if($nMig):?><div class="warn"><?=$nMig?> penugasan aktif berasal dari <b>migrasi Tahap 2</b> (otomatis agar petugas tidak kehilangan akses). Tinjau dan cabut yang tidak diperlukan. <a href="?id=<?=$id?>&tab=penugasan&asal=migrasi">Tampilkan hanya penugasan migrasi</a></div><?php endif;?>
<?php if($aktif):?><div class="card"><b>Tugaskan petugas</b>
<form method="post"><?=csrf()?><input type="hidden" name="kegiatan_id" value="<?=$id?>"><input type="hidden" name="aksi" value="tugaskan">
<label class="lbl">Petugas (akun aktif)</label><select name="user_id" required><option value="">— Pilih petugas —</option><?=opt($optP)?></select>
<label class="lbl">Tanggung jawab</label><select name="tanggung_jawab" required><option value="">— Pilih —</option><?=opt(Akses::TJ)?></select>
<label class="lbl">Cakupan</label><select name="jadwal_id"><option value="">Seluruh kegiatan</option><?=opt($optJ)?></select>
<label class="lbl">Catatan (opsional)</label><input name="catatan" maxlength="255"><br><br><button>Tugaskan</button></form>
<p class="muted">Registrasi: kelola jadwal &amp; kuota, check-in, walk-in · Pemeriksaan: antrean &amp; form pemeriksaan · Koordinator: semua yang diizinkan role-nya di kegiatan ini · Operasional: hanya melihat. Penugasan tidak pernah menambah izin di luar role akun. Membuat jadwal baru membutuhkan penugasan pada seluruh kegiatan.</p></div><?php endif;?>
<div class="card wrap"><b>Penugasan <?=$lihatRiwayat?'(termasuk yang dicabut)':'aktif'?></b> · <a href="?id=<?=$id?>&tab=penugasan<?=$lihatRiwayat?'':'&riwayat=1'?>"><?=$lihatRiwayat?'Hanya yang aktif':'Tampilkan riwayat pencabutan'?></a><?php if($asal)echo ' · <a href="?id='.$id.'&tab=penugasan">Semua asal</a>';?>
<table><tr><th>Petugas</th><th>Tanggung jawab</th><th>Cakupan</th><th>Asal</th><th>Ditugaskan</th><th>Status</th><th></th></tr>
<?php foreach($daftar as $p):$ok=Penugasan::berlaku($p['role'],(int)$p['aktif'],$p['tanggung_jawab']);?><tr style="<?=$p['dicabut_pada']?'opacity:.55':''?>">
<td><?=h($p['nama'])?><br><span class="muted"><?=h(Akses::ROLE[$p['role']]??$p['role'])?></span></td><td><?=h(Akses::TJ[$p['tanggung_jawab']])?></td>
<td><?=$p['jadwal_id']?'Sesi '.tglid($p['jadwal_tanggal']).' '.jam($p['jadwal_jam']).'<br><span class="muted">'.h($p['jadwal_lokasi']).'</span>':'Seluruh kegiatan'?></td>
<td><?=$p['asal']==='migrasi'?'<span class="badge kg-draft">Migrasi</span>':'Manual'?><?php if($p['catatan'])echo '<br><span class="muted">'.h($p['catatan']).'</span>';?></td>
<td><?=tglid($p['ditugaskan_pada'])?><br><span class="muted"><?=h($p['oleh_nama']??'Sistem')?></span></td>
<td><?php if($p['dicabut_pada'])echo 'Dicabut '.tglid($p['dicabut_pada']).'<br><span class="muted">'.h($p['pencabut_nama']??'').'</span>';elseif($ok)echo '<span class="badge b-layak">Berlaku</span>';else echo '<span class="badge b-tidak_memenuhi_syarat">Tidak berlaku</span><br><span class="muted">'.(!(int)$p['aktif']?'akun nonaktif':'tidak sesuai role saat ini').'</span>';?></td>
<td><?php if(!$p['dicabut_pada']):?><form method="post" class="inline" onsubmit="return confirm('Cabut penugasan <?=h(addslashes($p['nama']))?>?')"><?=csrf()?><input type="hidden" name="kegiatan_id" value="<?=$id?>"><input type="hidden" name="aksi" value="cabut"><input type="hidden" name="penugasan_id" value="<?=$p['id']?>"><input name="alasan" placeholder="Alasan (opsional)" style="width:150px"> <button class="sec">Cabut</button></form><?php endif;?></td></tr><?php endforeach;?>
<?php if(!$daftar):?><tr><td colspan="7" class="muted">Belum ada penugasan.</td></tr><?php endif;?></table></div>
<?php endif;?>
<?php include 'footer.php'; ?>
