<?php $m=Pengguna::buat(user())->menu();$cur=basename($_SERVER['SCRIPT_NAME']); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#B3121B"><title>SI Donor Darah</title>
<?=muatCss('dasar/tata_letak')?>
</head><body class="app">
<nav class="samping" aria-label="Menu utama"><a class="merek" href="index.php"><span class="logo" aria-hidden="true"></span>SI Donor Darah</a><button class="burger" type="button" aria-label="Menu" aria-expanded="false" onclick="var n=this.parentNode;n.classList.toggle('buka');this.setAttribute('aria-expanded',n.classList.contains('buka'))">☰</button><div class="menu"><?php
 // Desktop: menu jadi sidebar kiri. HP/tablet: menu laci yang dibuka tombol ☰ atau tombol "Menu" di navigasi bawah.
 // Grup menu tetap <details> (tanpa library). Ikon diberi lewat CSS (assets/css/dasar/ikon.css) berdasarkan href.
 // Dirender di dalam fungsi supaya variabel bantu tidak menimpa variabel halaman yang meng-include header.
 (function(array $m,string $cur){
  $aktif=function($f)use($cur){[$b,$qs]=array_pad(explode('?',$f,2),2,'');if($b!==$cur)return false;parse_str($qs,$a);foreach($a as $k=>$v)if(($_GET[$k]??'')!==$v)return false;return $qs!==''||$b!=='sistem.php'||!isset($_GET['tab'])||$_GET['tab']==='pengaturan';};
  foreach($m as $f=>$l){
   if(is_array($l)){
    $on=false;foreach($l as $sf=>$_)if($aktif($sf))$on=true;
    echo '<details class="grup'.($on?' on':'').'"><summary>'.h($f).'</summary><div class="sub">';
    foreach($l as $sf=>$sl)echo '<a href="'.h($sf).'"'.($aktif($sf)?' class="on"':'').'>'.h($sl).'</a>';
    echo '</div></details>';
   }else echo '<a href="'.h($f).'"'.($aktif($f)?' class="on"':'').'>'.h($l).'</a>';
  }
 })($m,$cur); ?></div><?php
 $__peran=['admin'=>'Admin','registrasi'=>'Petugas registrasi','pemeriksaan'=>'Petugas pemeriksaan','pendonor'=>'Pendonor'];
 $__nama=user()['nama'];$__inisial=strtoupper(implode('',array_map(fn($k)=>substr($k,0,1),array_slice(preg_split('/\s+/',trim($__nama)),0,2))));
?><span class="r"><span class="pengguna"><span class="avatar" aria-hidden="true"><?=h($__inisial)?></span><span><b><?=h($__nama)?></b><small><?=h($__peran[user()['role']]??user()['role'])?></small></span></span><form method="post" action="logout.php" class="inline"><?=csrf()?><button class="linkbtn">Keluar</button></form></span></nav>
<div class="tirai" onclick="var n=document.querySelector('nav.samping');n.classList.remove('buka');n.querySelector('.burger').setAttribute('aria-expanded','false')"></div>
<nav class="bawah noprint" aria-label="Navigasi cepat"><?php
 // Navigasi bawah (HP): beberapa menu utama per peran + tombol Menu. Hanya link yang memang ada di menu peran itu.
 (function(array $m,string $cur,string $role){
  $utama=['pendonor'=>['beranda.php'=>'Beranda','ingin_donor.php'=>'Jadwal','pendaftaran.php'=>'Pendaftaran','riwayat_saya.php'=>'Riwayat'],
   'admin'=>['dashboard.php'=>'Statistik','kegiatan.php'=>'Kegiatan','riwayat.php'=>'Kunjungan'],
   'registrasi'=>['dashboard.php'=>'Beranda','hari_ini.php'=>'Hari ini','pendonor.php'=>'Pendonor'],
   'pemeriksaan'=>['dashboard.php'=>'Beranda','pemeriksaan.php'=>'Antrean','pendonor.php'=>'Pendonor']][$role]??[];
  $ada=[];foreach($m as $f=>$l){if(is_array($l))$ada+=$l;else $ada[$f]=$l;}
  foreach($utama as $f=>$l)if(isset($ada[$f]))echo '<a class="bn'.($f===$cur?' on':'').'" href="'.h($f).'">'.h($l).'</a>';
 })($m,$cur,user()['role']); ?><button type="button" aria-label="Buka semua menu" onclick="document.querySelector('nav.samping .burger').click()">Menu</button></nav>
<main>
<?=tampilFlash()?>
