<?php
// ===== Bantuan TAMPILAN (tidak mengubah logika/data) =====
// CSS dipisah per halaman di assets/css/. Peta di bawah menentukan file CSS halaman mana yang dimuat.
const CSS_DASAR=['dasar/variabel','dasar/reset','dasar/ikon','dasar/komponen'];
const CSS_HALAMAN=[
 'index.php'=>'publik/halaman_utama','login.php'=>'publik/login','register.php'=>'publik/register',
 'dashboard.php'=>'admin/dashboard_admin',
 'kegiatan.php'=>'admin/kegiatan_admin','kegiatan_form.php'=>'admin/kegiatan_admin','jadwal.php'=>'admin/kegiatan_admin','lokasi.php'=>'admin/kegiatan_admin',
 'pendonor.php'=>'admin/data_admin','wilayah.php'=>'admin/data_admin','users.php'=>'admin/data_admin',
 'riwayat.php'=>'admin/kunjungan_admin','laporan.php'=>'admin/kunjungan_admin',
 'pengumuman.php'=>'admin/pengumuman_admin','sistem.php'=>'admin/sistem_admin',
 'hari_ini.php'=>'petugas/hari_ini','pemeriksaan.php'=>'petugas/pemeriksaan',
 'beranda.php'=>'pendonor/beranda_pendonor','ingin_donor.php'=>'pendonor/ingin_donor','pendaftaran.php'=>'pendonor/pendaftaran_saya',
 'riwayat_saya.php'=>'pendonor/riwayat_saya','profil.php'=>'pendonor/profil','kartu_donor.php'=>'pendonor/bonus','sertifikat.php'=>'pendonor/sertifikat',
];
// $tambahan: file CSS lain (mis. 'dasar/tata_letak' untuk halaman setelah login, 'galat')
function muatCss(string ...$tambahan):string{
 $hal=CSS_HALAMAN[basename($_SERVER['SCRIPT_NAME']??'')]??null;
 $o='';
 foreach(array_merge(CSS_DASAR,$tambahan,$hal?[$hal]:[]) as $f){
  $p='assets/css/'.$f.'.css';$v=@filemtime(__DIR__.'/'.$p)?:0; // ?v= berubah tiap file diedit: browser tidak pakai versi lama
  $o.='<link rel="stylesheet" href="'.$p.'?v='.$v.'">';
 }
 return $o;
}
// Halaman galat yang rapi (403/404/500/form kedaluwarsa). Teks pesan tetap sama seperti sebelumnya.
function halamanGalat(string $judul,string $pesan='',bool $tombolKembali=true):string{
 return '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($judul).'</title>'
  .muatCss('galat').'</head><body class="galat"><main class="kotak-galat"><span class="logo-galat" aria-hidden="true"></span>'
  .'<h1>'.h($judul).'</h1>'.($pesan!==''?'<p>'.$pesan.'</p>':'')
  .($tombolKembali?'<p class="aksi"><a class="btn" href="index.php">Ke beranda</a> <a class="btn sec" href="javascript:history.back()">Kembali</a></p>':'')
  .'</main></body></html>';
}
// Label kunjungan untuk tampilan: "Terdaftar" yang jadwalnya sudah lewat ditampilkan "Tidak hadir"
// (sama dengan definisi di laporan). Status di database tidak diubah.
function badgeKunjungan(string $status,?string $tanggal):string{
 if($status==='terdaftar'&&$tanggal&&$tanggal<hariIni())return '<span class="badge b-tidak_hadir" title="Status tercatat: Terdaftar">Tidak hadir</span>';
 return '<span class="badge b-'.h($status).'">'.h(RiwayatDonor::STATUS[$status]??$status).'</span>';
}
