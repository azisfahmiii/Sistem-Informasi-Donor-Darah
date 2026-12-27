<?php
date_default_timezone_set('Asia/Jakarta'); // semua "hari ini" dihitung di PHP, bukan CURDATE() MySQL
// --- Session: cookie HttpOnly + SameSite, Secure bila HTTPS, tolak ID session yang tidak dikenal
if(session_status()===PHP_SESSION_NONE){
 ini_set('session.use_strict_mode','1');
 ini_set('session.use_only_cookies','1');
 session_set_cookie_params(['lifetime'=>0,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off']);
 session_start();
}
$pdo=new PDO('mysql:host=localhost;dbname=donor_darah;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
// Batas bawah jeda antar donor menurut kebijakan fasilitas. Admin hanya bisa MEMPERPANJANG lewat halaman Sistem.
// Menurunkan angka ini hanya boleh dengan perubahan kode atas keputusan tertulis pihak berwenang.
const JEDA_MIN_HARI=60;
function q($sql,$p=[]){global $pdo;$s=$pdo->prepare($sql);$s->execute($p);return $s;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function user(){return $_SESSION['user']??null;}
require_once __DIR__.'/tampilan.php'; // bantuan tampilan: CSS per halaman, halaman galat
// --- Hak akses: matriks izin didefinisikan di kelas Akses (classes.php), ditegakkan di backend
function boleh(string $izin):bool{$u=user();return $u?Akses::boleh($u['role'],$izin):false;}
function wajibIzin(string ...$izin){
 if(!user()){header('Location: login.php');exit;}
 foreach($izin as $i)if(!boleh($i)){http_response_code(403);exit(halamanGalat('Akses ditolak','Halaman ini tidak tersedia untuk akun Anda.'));}
}
// Tahap 2: penolakan karena di luar penugasan kegiatan. Dilempar dari lapisan mana pun (halaman atau kelas logika)
// dan selalu berakhir sebagai 403, tidak bisa "tertelan" oleh coba()/catch InvalidArgumentException.
class AksesDitolak extends RuntimeException{}
function wajibDi(bool $ok,string $pesan='Anda tidak ditugaskan pada kegiatan ini.'){if(!$ok)throw new AksesDitolak($pesan);}
set_exception_handler(function(Throwable $e){
 if($e instanceof AksesDitolak){if(!headers_sent())http_response_code(403);exit(halamanGalat('Akses ditolak',htmlspecialchars($e->getMessage(),ENT_QUOTES,'UTF-8')));}
 error_log('PHP Fatal error: Uncaught '.$e); // tetap terlihat di log server
 if(!headers_sent())http_response_code(500);
 exit(halamanGalat('Terjadi kesalahan','Silakan coba lagi. Bila terus terjadi, hubungi admin.'));
});
function opt(array $arr,$sel=''){$o='';foreach($arr as $k=>$v){$o.='<option value="'.h($k).'"'.((string)$k===(string)$sel?' selected':'').'>'.h($v).'</option>';}return $o;}
function kolom($rows,$k){return array_column($rows,$k);}
function post():bool{return ($_SERVER['REQUEST_METHOD']??'')==='POST';}
function kembali(string $url){header('Location: '.$url);exit;}
function hariIni():string{return date('Y-m-d');}
function tglid($d):string{return $d?date('d-m-Y',strtotime($d)):'-';}
function jam($t):string{return substr((string)$t,0,5);}
function gol($r):string{return !empty($r['golongan_darah'])?$r['golongan_darah'].($r['rhesus']??''):'Belum tahu';}
function umur(string $lahir):int{return (int)(new DateTime($lahir))->diff(new DateTime())->y;}
function samarNik(string $nik):string{return substr($nik,0,4).str_repeat('*',max(0,strlen($nik)-8)).substr($nik,-4);}
function potong(?string $s,int $n):?string{return $s===null?null:preg_replace('/^(.{0,'.$n.'}).*$/su','$1',$s);} // aman untuk UTF-8 tanpa mbstring
function jedaHari():int{return Pengaturan::jedaHari();}
function noAntrean($n):string{return Pengaturan::get('awalan_antrean').str_pad((string)$n,(int)Pengaturan::get('digit_antrean'),'0',STR_PAD_LEFT);}
// --- CSRF: satu token per session, dicek terpusat untuk SEMUA request POST (lihat bagian bawah)
function csrfToken():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function csrf():string{return '<input type="hidden" name="_csrf" value="'.csrfToken().'">';}
function flash(string $m,string $t='ok'){$_SESSION['flash'][]=[$t,$m];}
function tampilFlash():string{
 $o='';foreach($_SESSION['flash']??[] as [$t,$m])$o.='<div class="'.($t==='err'?'err':'ok').'">'.h($m).'</div>';
 unset($_SESSION['flash']);return $o;
}
// jalankan aksi; pesan galat validasi/DB jadi flash, bukan halaman 500
function coba(callable $f,string $ok=''):bool{
 try{$f();if($ok)flash($ok);return true;}
 catch(InvalidArgumentException $e){flash($e->getMessage(),'err');}
 catch(PDOException $e){flash($e->getCode()==='23000'?'Gagal: data duplikat atau masih dipakai data lain.':'Terjadi kesalahan database.','err');}
 return false;
}
// transaksi yang aman dipanggil bersarang
function trx(callable $f){
 global $pdo;
 if($pdo->inTransaction())return $f();
 $pdo->beginTransaction();
 try{$r=$f();$pdo->commit();return $r;}
 catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
}
// Dropdown provinsi -> kabupaten bertingkat (nama field: provinsi_id & kabupaten_id)
function fieldWilayah(?int $provId=null,?int $kabId=null,bool $semua=false,?bool $wajib=null):string{
 static $n=0;$n++;$id="w$n";
 $prov=array_column(q("SELECT id,nama FROM provinsi ORDER BY nama")->fetchAll(),'nama','id');
 $per=[];
 foreach(q("SELECT id,provinsi_id,nama FROM kabupaten ORDER BY nama")->fetchAll() as $k){
  $per[$k['provinsi_id']][]=[$k['id'],$k['nama']];
  if($kabId&&(int)$k['id']===$kabId&&!$provId)$provId=(int)$k['provinsi_id'];
 }
 $kosongP=$semua?'Semua provinsi':'— Pilih provinsi —';$kosongK=$semua?'Semua kabupaten/kota':'— Pilih kabupaten/kota —';
 $req=($wajib??!$semua)?' required':'';
 $o='<select name="provinsi_id" id="'.$id.'p"'.$req.'><option value="">'.$kosongP.'</option>'.opt($prov,$provId).'</select>';
 $o.='<select name="kabupaten_id" id="'.$id.'k"'.$req.'></select>';
 $o.='<script>(function(){var K='.json_encode($per,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).',p=document.getElementById("'.$id.'p"),k=document.getElementById("'.$id.'k"),s="'.(int)$kabId.'";'
  .'function isi(){k.innerHTML="";var o=document.createElement("option");o.value="";o.textContent='.json_encode($kosongK).';k.appendChild(o);(K[p.value]||[]).forEach(function(x){var e=document.createElement("option");e.value=x[0];e.textContent=x[1];if(String(x[0])===s)e.selected=true;k.appendChild(e)})}'
  .'p.onchange=function(){s="";isi()};isi()})()</script>';
 return $o;
}
require_once __DIR__.'/classes.php';

// ===== Bootstrap setiap request =====
// 1) CSRF untuk semua POST, termasuk login & register
if(post()&&!hash_equals(csrfToken(),(string)($_POST['_csrf']??''))){
 http_response_code(403);
 exit(halamanGalat('Formulir kedaluwarsa','Formulir kedaluwarsa atau tidak sah. <a href="javascript:history.back()">Kembali</a>, muat ulang halaman, lalu coba lagi.',false));
}
// 2) Data akun dimuat ulang dari database: perubahan role, penonaktifan, atau penghapusan akun langsung berlaku
if(isset($_SESSION['user']['id'])){
 $__u=q("SELECT id,nama,email,role,aktif FROM users WHERE id=?",[$_SESSION['user']['id']])->fetch();
 $__idle=(int)Pengaturan::get('sesi_idle_menit')*60;
 $__alasan=!$__u?'Akun tidak ditemukan. Silakan login lagi.'
  :(!$__u['aktif']?'Akun Anda dinonaktifkan. Hubungi admin.'
  :((time()-(int)($_SESSION['aktif_terakhir']??time()))>$__idle?'Sesi berakhir karena tidak aktif. Silakan login lagi.':null));
 if($__alasan){$_SESSION=[];session_regenerate_id(true);flash($__alasan,'err');}
 else{unset($__u['aktif']);$_SESSION['user']=$__u;$_SESSION['aktif_terakhir']=time();}
 unset($__u,$__idle,$__alasan);
}
