<?php require 'config.php'; wajibIzin('pendonor.lihat');
$bisa=boleh('pendonor.kelola');
$err='';
if(post()){
 try{
  if(isset($_POST['hapus'])){ // hanya pendonor tanpa riwayat kunjungan
   wajibIzin('pendonor.hapus');
   DataPendonor::hapus((int)$_POST['hapus']);flash('Pendonor dihapus.');
  }else{wajibIzin('pendonor.kelola');DataPendonor::simpan($_POST,((int)($_POST['id']??0))?:null,trim($_POST['email']??''),$_POST['password']??'');flash('Data pendonor disimpan.');}
  kembali('pendonor.php');
 }catch(InvalidArgumentException $ex){$err=$ex->getMessage();}
}
$cari=trim($_GET['q']??'');$gol=$_GET['gol']??'';
$w=["p.nama LIKE ?"];$par=["%$cari%"];
if($gol==='none')$w[]="p.golongan_darah IS NULL";elseif($gol!==''){$w[]="p.golongan_darah=?";$par[]=$gol;}
$rows=q("SELECT p.*,k.nama kabupaten FROM pendonor p JOIN kabupaten k ON k.id=p.kabupaten_id WHERE ".implode(' AND ',$w)." ORDER BY p.nama",$par)->fetchAll();
$e=isset($_GET['edit'])?q("SELECT p.*,k.provinsi_id FROM pendonor p JOIN kabupaten k ON k.id=p.kabupaten_id WHERE p.id=?",[$_GET['edit']])->fetch():[];
if($err)$e=$_POST; // isian tidak hilang saat gagal
$e=$e?:[];
// hanya akun yang belum dipakai pendonor lain
$akun=array_column(q("SELECT u.id,CONCAT(u.nama,' - ',u.email) n FROM users u LEFT JOIN pendonor p ON p.user_id=u.id WHERE u.role='pendonor' AND (p.id IS NULL OR p.id=?)",[(int)($e['id']??0)])->fetchAll(),'n','id');
include 'header.php'; ?>
<div class="card"><form method="get"><input name="q" placeholder="Cari nama" value="<?=h($cari)?>" style="width:200px"> <select name="gol" style="width:150px"><option value="">Semua gol.</option><?=opt(['A'=>'A','B'=>'B','AB'=>'AB','O'=>'O','none'=>'Belum tahu'],$gol)?></select> <button>Cari</button></form></div>
<?php if($bisa):?><div class="card"><b><?=empty($e['id'])?'Tambah':'Edit'?> Pendonor</b><?php if($err)echo '<p class="err">'.h($err).'</p>'; ?><form method="post"><?=csrf()?><input type="hidden" name="id" value="<?=h($e['id']??'')?>">
<div class="isian"><label class="lbl">Nama</label><input name="nama" required value="<?=h($e['nama']??'')?>"></div><div class="isian"><label class="lbl">NIK</label><input name="nik" required value="<?=h($e['nik']??'')?>"></div>
<div class="isian"><label class="lbl">Jenis kelamin</label><select name="jk"><option value="">— Pilih —</option><?=opt(['L'=>'Laki-laki','P'=>'Perempuan'],$e['jk']??'')?></select></div>
<div class="isian"><label class="lbl">Tanggal lahir</label><input type="date" name="tgl_lahir" required value="<?=h($e['tgl_lahir']??'')?>"></div>
<div class="isian"><label class="lbl">Golongan darah / Rhesus</label><select name="golongan_darah"><option value="">Belum tahu</option><?=opt(['A'=>'A','B'=>'B','AB'=>'AB','O'=>'O'],$e['golongan_darah']??'')?></select><select name="rhesus"><option value="">Belum tahu</option><?=opt(['+'=>'+','-'=>'-'],$e['rhesus']??'')?></select></div>
<div class="isian"><label class="lbl">Provinsi / Kabupaten-Kota</label><?=fieldWilayah(($e['provinsi_id']??'')!==''?(int)$e['provinsi_id']:null,($e['kabupaten_id']??'')!==''?(int)$e['kabupaten_id']:null)?></div>
<div class="isian"><label class="lbl">Telepon</label><input name="telepon" value="<?=h($e['telepon']??'')?>"></div><div class="isian lebar"><label class="lbl">Alamat</label><textarea name="alamat"><?=h($e['alamat']??'')?></textarea></div>
<div class="isian"><label class="lbl">Akun login pendonor (opsional)</label><select name="user_id"><option value="">-</option><?=opt($akun,$e['user_id']??'')?></select></div>
<p><small>Belum punya akun? Isi dua kolom ini untuk membuatkannya (kosongkan jika tidak perlu).</small></p>
<div class="isian"><label class="lbl">Email login baru</label><input type="email" name="email" autocomplete="off" value="<?=h($e['email']??'')?>"></div>
<div class="isian"><label class="lbl">Password (min. 6 karakter)</label><input type="password" name="password" autocomplete="new-password"></div>
<button>Simpan</button></form></div><?php endif;?>
<div class="card wrap"><table><tr><th>Nama</th><th>NIK</th><th>Gol.</th><th>Daerah</th><th>Telepon</th><th>Akun login</th><th></th></tr>
<?php foreach($rows as $r):?><tr><td><?=h($r['nama'])?></td><td><?=h(samarNik($r['nik']))?></td><td><?=h(gol($r))?></td><td><?=h($r['kabupaten'])?></td><td><?=h($r['telepon'])?></td><td><?=$r['user_id']?'Ada':'Belum'?></td><td>
<?php if($bisa):?><a class="btn" href="?edit=<?=$r['id']?>">Edit</a> <?php endif;?><?php if(boleh('pendonor.hapus')):?><form method="post" class="inline" onsubmit="return confirm('Hapus data pendonor ini? Hanya bisa untuk pendonor yang belum punya riwayat kunjungan.')"><?=csrf()?><button name="hapus" value="<?=$r['id']?>">Hapus</button></form><?php endif;?></td></tr><?php endforeach;?></table></div>
<?php include 'footer.php'; ?>
