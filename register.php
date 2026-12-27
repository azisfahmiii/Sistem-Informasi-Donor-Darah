<?php require 'config.php';
// Langkah 1 dari 2: akun saja (nama, email, password). Data pendonor dilengkapi di profil.php
if(user())kembali('index.php');
$err='';
if(post()){
 try{
  $u=Pengguna::daftarPendonor($_POST['nama']??'',$_POST['email']??'',$_POST['password']??'',$_POST['password2']??'');
  session_regenerate_id(true);$_SESSION['user']=$u;$_SESSION['aktif_terakhir']=time(); // langsung masuk supaya bisa lanjut ke langkah 2
  flash('Akun berhasil dibuat. Langkah 2: lengkapi profil agar bisa mendaftar jadwal donor.');
  kembali('profil.php');
 }catch(InvalidArgumentException $e){$err=$e->getMessage();}
}
$v=fn($k)=>h($_POST[$k]??'');
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#B3121B"><title>Daftar Akun · SI Donor Darah</title>
<?=muatCss('publik/login')?></head><body class="auth">
<section class="auth-panel"><a class="merek" href="index.php"><span class="logo" aria-hidden="true"></span>SI Donor Darah</a><div class="auth-pesan"><h1>Jadi pendonor dalam dua langkah.</h1><ol class="langkah-daftar"><li class="aktif"><b>Buat akun</b><span>Nama, email, dan password.</span></li><li><b>Lengkapi profil</b><span>Data diri, NIK, dan domisili untuk mendaftar jadwal.</span></li></ol></div></section>
<section class="auth-isi"><form method="post"><?=csrf()?><h2>Daftar Akun</h2><p class="langkah">Langkah 1 dari 2 · berikutnya: lengkapi profil</p><?php if($err)echo '<p class="err">'.h($err).'</p>'; ?>
<label>Nama lengkap<input name="nama" autocomplete="name" required value="<?=$v('nama')?>"></label>
<label>Email<input type="email" name="email" autocomplete="email" required value="<?=$v('email')?>"></label>
<label>Password (min. 6 karakter)<input type="password" name="password" minlength="6" autocomplete="new-password" required></label>
<label>Ulangi password<input type="password" name="password2" minlength="6" autocomplete="new-password" required></label>
<button>Buat akun</button>
<p class="bawah-form">Sudah punya akun? <a href="login.php">Masuk</a> · <a class="pelan" href="index.php">Beranda</a></p>
<p class="catatan">Pernah donor di sini tapi belum punya akun? Minta petugas registrasi membuatkannya.</p>
</form></section></body></html>
