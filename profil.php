<?php require 'config.php'; wajibIzin('donor.mandiri');
$u=new Pendonor(user());$p=$u->profil();$err='';$errPw='';
if(post()){
 if(($_POST['aksi']??'')==='password'){
  try{Pengguna::gantiPassword((int)user()['id'],$_POST['lama']??'',$_POST['baru']??'',$_POST['baru2']??'');flash('Password berhasil diganti.');kembali('profil.php');}
  catch(InvalidArgumentException $e){$errPw=$e->getMessage();}
 }else{
  try{
   $baru=DataPendonor::simpanProfil((int)user()['id'],$_POST);
   if($baru){flash('Profil lengkap. Sekarang Anda bisa memilih jadwal donor.');kembali('ingin_donor.php');}
   flash('Profil diperbarui.');kembali('profil.php');
  }catch(InvalidArgumentException $e){$err=$e->getMessage();}
 }
}
$e=$err?$_POST:($p?:['nama'=>user()['nama'],'rhesus'=>'']);
include 'header.php';
$gl=['L'=>'Laki-laki','P'=>'Perempuan'];
?>
<div class="card"><b><?=$p?'Profil Saya':'Lengkapi Profil'?></b>
<?php if(!$p):?><p class="muted">Langkah 2 dari 2. Selama profil belum lengkap, pendaftaran jadwal donor dikunci.</p><?php endif;?>
<?php if($err)echo '<p class="err">'.h($err).'</p>'; ?>
<form method="post"><?=csrf()?><input type="hidden" name="aksi" value="profil">
<div class="isian"><label class="lbl">Nama lengkap (sesuai KTP)</label><input name="nama" required value="<?=h($e['nama']??'')?>"></div>
<div class="isian"><label class="lbl">NIK (16 digit)</label><input name="nik" required inputmode="numeric" pattern="[0-9]{16}" maxlength="16" value="<?=h($e['nik']??'')?>"></div>
<div class="isian"><label class="lbl">Jenis kelamin</label><select name="jk" required><option value="">— Pilih —</option><?=opt($gl,$e['jk']??'')?></select></div>
<div class="isian"><label class="lbl">Tanggal lahir</label><input type="date" name="tgl_lahir" required max="<?=hariIni()?>" value="<?=h($e['tgl_lahir']??'')?>"></div>
<div class="isian"><label class="lbl">Golongan darah / Rhesus</label><select name="golongan_darah"><option value="">Belum tahu</option><?=opt(['A'=>'A','B'=>'B','AB'=>'AB','O'=>'O'],$e['golongan_darah']??'')?></select> <select name="rhesus"><option value="">Belum tahu</option><?=opt(['+'=>'+','-'=>'-'],$e['rhesus']??'')?></select>
<div class="muted">Belum tahu golongan darah? Pilih "Belum tahu", nanti diisi petugas saat pemeriksaan.</div></div>
<div class="isian"><label class="lbl">Provinsi / Kabupaten-Kota</label><?=fieldWilayah(isset($e['provinsi_id'])&&$e['provinsi_id']!==''?(int)$e['provinsi_id']:null,isset($e['kabupaten_id'])&&$e['kabupaten_id']!==''?(int)$e['kabupaten_id']:null)?></div>
<div class="isian"><label class="lbl">Telepon</label><input name="telepon" maxlength="20" value="<?=h($e['telepon']??'')?>"></div>
<div class="isian lebar"><label class="lbl">Alamat</label><textarea name="alamat"><?=h($e['alamat']??'')?></textarea></div>
<button><?=$p?'Simpan perubahan':'Simpan profil'?></button></form></div>
<div class="card"><b>Ganti Password</b><?php if($errPw)echo '<p class="err">'.h($errPw).'</p>'; ?>
<form method="post"><?=csrf()?><input type="hidden" name="aksi" value="password">
<div class="isian"><label class="lbl">Password lama</label><input type="password" name="lama" required autocomplete="current-password"></div>
<div class="isian"><label class="lbl">Password baru (min. 6 karakter)</label><input type="password" name="baru" minlength="6" required autocomplete="new-password"></div>
<div class="isian"><label class="lbl">Ulangi password baru</label><input type="password" name="baru2" minlength="6" required autocomplete="new-password"></div>
<button>Ganti password</button></form></div>
<?php include 'footer.php'; ?>
