<?php require 'config.php'; $err='';
if(user())kembali('index.php');
if(post()){
 try{
  $u=Pengguna::login($_POST['email']??'',$_POST['password']??'');
  session_regenerate_id(true);$_SESSION['user']=$u;$_SESSION['aktif_terakhir']=time();
  header('Location: index.php');exit;
 }catch(InvalidArgumentException $e){$err=$e->getMessage();}
}?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#B3121B"><title>Masuk · SI Donor Darah</title>
<?=muatCss()?></head><body class="auth">
<section class="auth-panel"><a class="merek" href="index.php"><span class="logo" aria-hidden="true"></span>SI Donor Darah</a><div class="auth-pesan"><h1>Satu kantong darah bisa menyelamatkan nyawa.</h1><p>Pilih jadwal donor terdekat, datang, dan pantau riwayat donor Anda di satu tempat.</p></div></section>
<section class="auth-isi"><form method="post"><?=csrf()?><h2>Masuk</h2><p class="muted">Gunakan email dan password akun Anda.</p><?=tampilFlash()?><?php if($err)echo '<p class="err">'.h($err).'</p>'; ?>
<label>Email<input name="email" type="email" placeholder="nama@email.com" autocomplete="username" required value="<?=h($_POST['email']??'')?>"></label>
<label>Password<input name="password" type="password" placeholder="Password" autocomplete="current-password" required></label>
<button>Masuk</button><p class="bawah-form">Belum punya akun? <a href="register.php">Daftar sebagai pendonor</a></p><p class="bawah-form"><a class="pelan" href="index.php">Kembali ke beranda</a></p></form></section></body></html>
