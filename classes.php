<?php
// ===================== Tata kelola (Tahap 1) =====================

// Matriks hak akses. Didefinisikan di kode (keputusan Tahap 1), admin hanya dapat melihatnya di halaman Sistem.
class Akses{
 const IZIN=[
  'pendonor.lihat'=>'Melihat daftar data pendonor (NIK tersamar)',
  'pendonor.kelola'=>'Menambah & mengubah data pendonor (NIK lengkap di form)',
  'pendonor.hapus'=>'Menghapus pendonor yang belum punya riwayat kunjungan',
  'jadwal.kelola'=>'Mengelola jadwal donor',
  'lokasi.kelola'=>'Mengelola lokasi donor',
  'wilayah.kelola'=>'Mengelola provinsi & kabupaten/kota',
  'akun.kelola'=>'Mengelola akun, role, dan status aktif',
  'pengumuman.kelola'=>'Mengelola pengumuman',
  'kunjungan.checkin'=>'Check-in pendonor (cek NIK)',
  'kunjungan.walkin'=>'Mendaftarkan pendonor datang langsung',
  'kunjungan.periksa'=>'Mencatat pemeriksaan & keputusan kelayakan',
  'kunjungan.selesaikan'=>'Menandai donor selesai',
  'kunjungan.koreksi'=>'Koreksi riwayat & penandaan data tidak valid',
  'kesehatan.lihat'=>'Melihat data kesehatan semua pendonor',
  'kesehatan.lihat_sendiri'=>'Melihat hasil pemeriksaan milik sendiri',
  'laporan.lihat'=>'Melihat laporan',
  'statistik.lihat'=>'Melihat dashboard statistik',
  'sistem.kelola'=>'Pengaturan sistem, matriks hak akses, log aktivitas',
  'donor.mandiri'=>'Daftar jadwal, profil, riwayat & kartu milik sendiri',
  'kegiatan.kelola'=>'Membuat, mengubah, memublikasikan, menutup & membatalkan kegiatan',
  'kegiatan.lihat'=>'Melihat detail & ringkasan kegiatan internal',
  'penugasan.kelola'=>'Menugaskan & mencabut penugasan petugas per kegiatan',
 ];
 const PERAN=[
  'admin'=>['pendonor.lihat','pendonor.kelola','pendonor.hapus','jadwal.kelola','lokasi.kelola','wilayah.kelola','akun.kelola','pengumuman.kelola','kunjungan.koreksi','kesehatan.lihat','laporan.lihat','statistik.lihat','sistem.kelola','kegiatan.kelola','kegiatan.lihat','penugasan.kelola'],
  'registrasi'=>['pendonor.lihat','pendonor.kelola','jadwal.kelola','lokasi.kelola','kunjungan.checkin','kunjungan.walkin','laporan.lihat','statistik.lihat','kegiatan.lihat'],
  'pemeriksaan'=>['pendonor.lihat','kunjungan.periksa','kunjungan.selesaikan','kesehatan.lihat','laporan.lihat','statistik.lihat','kegiatan.lihat'],
  'pendonor'=>['donor.mandiri','kesehatan.lihat_sendiri'],
 ];
 const ROLE=['admin'=>'Admin','registrasi'=>'Petugas registrasi','pemeriksaan'=>'Petugas pemeriksaan','pendonor'=>'Pendonor'];
 public static function boleh(string $role,string $izin):bool{
  if(!isset(self::IZIN[$izin]))throw new LogicException("Izin tidak dikenal: $izin"); // salah ketik izin langsung ketahuan
  return in_array($izin,self::PERAN[$role]??[],true);
 }
 // ---- Tahap 2: Global Role menentukan JENIS tindakan, penugasan menentukan DI KEGIATAN MANA ----
 // Izin yang (untuk petugas) berlaku per kegiatan -> tanggung jawab penugasan yang membukanya. Admin tidak dibatasi.
 const PER_KEGIATAN=[
  'jadwal.kelola'=>['registrasi','koordinator'],
  'lokasi.kelola'=>['registrasi','koordinator'],
  'kunjungan.checkin'=>['registrasi','koordinator'],
  'kunjungan.walkin'=>['registrasi','koordinator'],
  'kunjungan.periksa'=>['pemeriksaan','koordinator'],
  'kunjungan.selesaikan'=>['pemeriksaan','koordinator'],
  'kesehatan.lihat'=>['pemeriksaan','koordinator'],
  'kegiatan.lihat'=>['koordinator','registrasi','pemeriksaan','operasional'],
  'laporan.lihat'=>['koordinator','registrasi','pemeriksaan','operasional'],
  'statistik.lihat'=>['koordinator','registrasi','pemeriksaan','operasional'],
 ];
 // Tanggung jawab yang sah per role. Penugasan yang tidak cocok dengan role saat ini otomatis tidak berlaku.
 const TJ_ROLE=['registrasi'=>['koordinator','registrasi','operasional'],'pemeriksaan'=>['koordinator','pemeriksaan','operasional']];
 const TJ=['koordinator'=>'Koordinator','registrasi'=>'Registrasi','pemeriksaan'=>'Pemeriksaan','operasional'=>'Operasional (lihat saja)'];
 // Tanggung jawab yang membuka $izin bagi $role. Selalu kosong bila role tidak punya izinnya:
 // penugasan TIDAK PERNAH memberi izin yang tidak dimiliki role.
 public static function tjUntuk(string $role,string $izin):array{
  if(!self::boleh($role,$izin))return [];
  return array_values(array_intersect(self::PER_KEGIATAN[$izin]??[],self::TJ_ROLE[$role]??[]));
 }
}

// Pengaturan sistem dengan batas yang divalidasi. Nilai di database yang di luar batas diabaikan (pakai nilai awal).
class Pengaturan{
 const DEF=[
  'jeda_hari'=>['label'=>'Jeda minimal antar donor (hari)','tipe'=>'int','awal'=>'60','min'=>JEDA_MIN_HARI,'max'=>365,'ket'=>'Hanya bisa diperpanjang. Batas bawah '.JEDA_MIN_HARI.' hari mengikuti kebijakan fasilitas dan tidak bisa diturunkan dari layar ini.'],
  'batas_batal_jam'=>['label'=>'Batas pembatalan sebelum jadwal dimulai (jam)','tipe'=>'int','awal'=>'0','min'=>0,'max'=>72,'ket'=>'0 = pendonor boleh membatalkan sampai sebelum check-in.'],
  'awalan_antrean'=>['label'=>'Awalan nomor antrean','tipe'=>'teks','awal'=>'','pola'=>'/^[A-Z0-9-]{0,5}$/','ket'=>'Maks. 5 karakter: huruf besar, angka, atau tanda minus. Kosong = tanpa awalan.'],
  'digit_antrean'=>['label'=>'Jumlah digit nomor antrean','tipe'=>'int','awal'=>'3','min'=>3,'max'=>6,'ket'=>'Contoh 3 digit: 007.'],
  'sesi_idle_menit'=>['label'=>'Sesi berakhir bila tidak aktif (menit)','tipe'=>'int','awal'=>'30','min'=>5,'max'=>240,'ket'=>''],
  'login_maks_gagal'=>['label'=>'Maksimal login gagal sebelum dikunci','tipe'=>'int','awal'=>'5','min'=>3,'max'=>10,'ket'=>'Dihitung per email.'],
  'login_kunci_menit'=>['label'=>'Lama penguncian login (menit)','tipe'=>'int','awal'=>'15','min'=>5,'max'=>60,'ket'=>''],
 ];
 private static $cache=null;
 public static function reset(){self::$cache=null;}
 public static function valid(string $k,string $v):bool{
  $d=self::DEF[$k];
  if($d['tipe']==='int')return preg_match('/^[0-9]{1,4}$/',$v)&&(int)$v>=$d['min']&&(int)$v<=$d['max'];
  return (bool)preg_match($d['pola'],$v);
 }
 public static function semua():array{
  if(self::$cache===null){
   $db=[];try{$db=array_column(q("SELECT kunci,nilai FROM pengaturan")->fetchAll(),'nilai','kunci');}catch(PDOException $e){}
   self::$cache=[];
   foreach(self::DEF as $k=>$d){$v=(string)($db[$k]??$d['awal']);self::$cache[$k]=self::valid($k,$v)?$v:$d['awal'];}
  }
  return self::$cache;
 }
 public static function get(string $k):string{return self::semua()[$k];}
 public static function jedaHari():int{return max(JEDA_MIN_HARI,(int)self::get('jeda_hari'));}
 public static function simpan(array $in,string $alasan):int{
  $alasan=trim($alasan);
  if(preg_match('/^.{0,4}$/su',$alasan))throw new InvalidArgumentException('Alasan perubahan pengaturan wajib diisi (minimal 5 karakter).');
  $lama=self::semua();$baru=[];
  foreach(self::DEF as $k=>$d){
   if(!array_key_exists($k,$in))continue;
   $v=trim((string)$in[$k]);if($k==='awalan_antrean')$v=strtoupper($v);
   if($k==='jeda_hari'&&preg_match('/^[0-9]+$/',$v)&&(int)$v<JEDA_MIN_HARI)
    throw new InvalidArgumentException('Jeda tidak boleh kurang dari '.JEDA_MIN_HARI.' hari (batas kebijakan fasilitas). Pengaturan ini hanya bisa diperpanjang.');
   if(!self::valid($k,$v))throw new InvalidArgumentException($d['label'].': nilai tidak valid'.($d['tipe']==='int'?" (harus {$d['min']}–{$d['max']})":'').'.');
   if($v!==$lama[$k])$baru[$k]=$v;
  }
  if(!$baru)throw new InvalidArgumentException('Tidak ada pengaturan yang berubah.');
  trx(function() use($baru,$lama,$alasan){
   $u=user();
   foreach($baru as $k=>$v)q("INSERT INTO pengaturan(kunci,nilai,diubah_oleh,diubah_pada) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE nilai=VALUES(nilai),diubah_oleh=VALUES(diubah_oleh),diubah_pada=VALUES(diubah_pada)",[$k,$v,$u['id']??null,date('Y-m-d H:i:s')]);
   $p=[];foreach($baru as $k=>$v)$p[$k]=['dari'=>$lama[$k],'ke'=>$v];
   Log::aktivitas('pengaturan.ubah','pengaturan',null,potong('Alasan: '.$alasan,250),$p);
  });
  self::reset();
  return count($baru);
 }
}

// Pencatatan audit. Aturan data sensitif ditegakkan di sini, bukan di tiap halaman.
class Log{
 // nilai field ini TIDAK pernah dicatat, hanya nama field-nya ("diubah")
 // (golongan darah & rhesus termasuk: hasil verifikasi pemeriksaan)
 const SENSITIF=['telepon','alamat','tgl_lahir','tekanan_darah','hemoglobin','berat_badan','suhu','nadi','catatan_pemeriksaan','catatan','golongan_darah','rhesus'];
 private static function pelaku(?array $p):array{$u=$p??user();return [$u['id']??null,$u['nama']??'Sistem',$u['role']??null];}
 public static function aktivitas(string $aksi,?string $tipe=null,$objekId=null,string $ringkasan='',array $perubahan=[],?array $pelaku=null):void{
  [$uid,$nama,$role]=self::pelaku($pelaku);
  q("INSERT INTO log_aktivitas(dibuat,user_id,nama_pengguna,role,aksi,objek_tipe,objek_id,ringkasan,perubahan,ip) VALUES(?,?,?,?,?,?,?,?,?,?)",
   [date('Y-m-d H:i:s'),$uid,potong($nama,100),$role,$aksi,$tipe,$objekId!==null?(int)$objekId:null,potong($ringkasan,255),$perubahan?json_encode($perubahan,JSON_UNESCAPED_UNICODE):null,$_SERVER['REMOTE_ADDR']??null]);
 }
 // Perbandingan nilai lama/baru yang aman: password tidak pernah ikut, NIK disamarkan, field sensitif hanya namanya
 public static function beda(array $lama,array $baru,array $kolom):array{
  $o=[];
  foreach($kolom as $k){
   if($k==='password')continue;
   $a=$lama[$k]??null;$b=$baru[$k]??null;
   if((string)$a===(string)$b)continue;
   if($k==='nik')$o[$k]=['dari'=>$a!==null&&$a!==''?samarNik((string)$a):null,'ke'=>$b!==null&&$b!==''?samarNik((string)$b):null];
   elseif(in_array($k,self::SENSITIF,true))$o[$k]='diubah';
   else $o[$k]=['dari'=>$a,'ke'=>$b];
  }
  return $o;
 }
 // Riwayat status (jenis=status) dan tahapan operasional (jenis=tahapan, Tahap 4) satu kunjungan
 public static function status(int $riwayatId,string $jenis,?string $dari,string $ke,?string $ket=null):void{
  if(!in_array($jenis,['status','tahapan'],true))throw new LogicException('Jenis log tidak dikenal');
  if($jenis==='status'&&!isset(RiwayatDonor::STATUS[$ke]))throw new LogicException('Status tidak dikenal');
  [$uid,$nama]=self::pelaku(null);
  q("INSERT INTO riwayat_status_log(riwayat_id,jenis,dari,ke,user_id,nama_pengguna,keterangan,dibuat) VALUES(?,?,?,?,?,?,?,?)",[$riwayatId,$jenis,$dari,$ke,$uid,potong($nama,100),$ket,date('Y-m-d H:i:s')]);
 }
}

// Pengelolaan akun oleh admin. Akun berjejak tidak dihapus fisik, tetapi dinonaktifkan.
class Akun{
 private static function salah(string $m){throw new InvalidArgumentException($m);}
 public static function adminAktifLain(int $kecuali):int{return (int)q("SELECT COUNT(*) FROM users WHERE role='admin' AND aktif=1 AND id<>?",[$kecuali])->fetchColumn();}
 // alasan mengapa akun tidak boleh dihapus fisik, atau null bila boleh
 public static function jejak(int $id):?string{
  if(q("SELECT COUNT(*) FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id WHERE p.user_id=?",[$id])->fetchColumn())return 'akun pendonor ini punya riwayat kunjungan';
  if(q("SELECT COUNT(*) FROM pemeriksaan WHERE petugas_id=?",[$id])->fetchColumn()||q("SELECT COUNT(*) FROM riwayat_status_log WHERE user_id=?",[$id])->fetchColumn())return 'akun ini tercatat sebagai petugas pada riwayat kunjungan';
  if(q("SELECT COUNT(*) FROM penugasan_petugas WHERE user_id=?",[$id])->fetchColumn())return 'akun ini pernah ditugaskan pada kegiatan';
  // aktivitas atas data orang lain = jejak; aktivitas atas akun/profil sendiri (daftar, ganti password, ubah profil) tidak dihitung
  if(q("SELECT COUNT(*) FROM log_aktivitas WHERE user_id=? AND aksi NOT LIKE 'login.%' AND NOT (objek_tipe='users' AND objek_id=?) AND NOT (objek_tipe='pendonor' AND objek_id IN (SELECT id FROM pendonor WHERE user_id=?))",[$id,$id,$id])->fetchColumn())return 'akun ini tercatat sebagai pelaku dalam log aktivitas';
  return null;
 }
 public static function simpan(?int $id,array $in):void{
  $d=['nama'=>trim($in['nama']??''),'email'=>trim($in['email']??''),'role'=>$in['role']??''];$pass=(string)($in['password']??'');
  if($d['nama']==='')self::salah('Nama wajib diisi.');
  if(!filter_var($d['email'],FILTER_VALIDATE_EMAIL))self::salah('Email tidak valid.');
  if(!isset(Akses::ROLE[$d['role']]))self::salah('Role tidak valid.');
  if($pass!==''&&strlen($pass)<6)self::salah('Password minimal 6 karakter.');
  if(q("SELECT COUNT(*) FROM users WHERE email=? AND id<>?",[$d['email'],$id??0])->fetchColumn())self::salah('Email sudah dipakai.');
  trx(function() use($id,$d,$pass){
   global $pdo;
   if($id){
    $lama=q("SELECT * FROM users WHERE id=? FOR UPDATE",[$id])->fetch();
    if(!$lama)self::salah('Akun tidak ditemukan.');
    if($lama['role']!==$d['role']){
     if($id===(int)user()['id'])self::salah('Anda tidak bisa mengubah role akun sendiri.');
     if($lama['role']==='admin'&&self::adminAktifLain($id)===0)self::salah('Minimal harus ada satu admin aktif.');
     if($lama['role']==='pendonor'&&q("SELECT COUNT(*) FROM pendonor WHERE user_id=?",[$id])->fetchColumn())self::salah('Akun ini terhubung ke data pendonor, role-nya tidak bisa diubah.');
    }
    q("UPDATE users SET nama=?,email=?,role=? WHERE id=?",[$d['nama'],$d['email'],$d['role'],$id]);
    if($pass!=='')q("UPDATE users SET password=? WHERE id=?",[password_hash($pass,PASSWORD_DEFAULT),$id]);
    $b=Log::beda($lama,$d,['nama','email','role']);
    if(isset($b['role']))Log::aktivitas('akun.role','users',$id,"Role {$d['email']} diubah",['role'=>$b['role']]);
    if($b)Log::aktivitas('akun.ubah','users',$id,"Akun {$d['email']} diubah",$b);
    if($pass!=='')Log::aktivitas('akun.password','users',$id,"Password {$d['email']} diganti admin");
   }else{
    if($pass==='')self::salah('Password wajib diisi.');
    q("INSERT INTO users(nama,email,password,role) VALUES(?,?,?,?)",[$d['nama'],$d['email'],password_hash($pass,PASSWORD_DEFAULT),$d['role']]);
    Log::aktivitas('akun.tambah','users',$pdo->lastInsertId(),"Akun {$d['email']} dibuat sebagai {$d['role']}");
   }
  });
 }
 public static function nonaktifkan(int $id,string $alasan):void{
  $alasan=trim($alasan);
  if(preg_match('/^.{0,4}$/su',$alasan))self::salah('Alasan penonaktifan wajib diisi (minimal 5 karakter).');
  trx(function() use($id,$alasan){
   $u=q("SELECT * FROM users WHERE id=? FOR UPDATE",[$id])->fetch();
   if(!$u)self::salah('Akun tidak ditemukan.');
   if($id===(int)user()['id'])self::salah('Anda tidak bisa menonaktifkan akun sendiri.');
   if(!$u['aktif'])self::salah('Akun sudah nonaktif.');
   if($u['role']==='admin'&&self::adminAktifLain($id)===0)self::salah('Minimal harus ada satu admin aktif.');
   q("UPDATE users SET aktif=0,nonaktif_pada=?,nonaktif_alasan=? WHERE id=?",[date('Y-m-d H:i:s'),potong($alasan,255),$id]);
   Log::aktivitas('akun.nonaktif','users',$id,potong("Akun {$u['email']} dinonaktifkan. Alasan: $alasan",250));
  });
 }
 public static function aktifkan(int $id):void{
  $u=q("SELECT * FROM users WHERE id=?",[$id])->fetch();
  if(!$u)self::salah('Akun tidak ditemukan.');
  if($u['aktif'])self::salah('Akun sudah aktif.');
  q("UPDATE users SET aktif=1,nonaktif_pada=NULL,nonaktif_alasan=NULL WHERE id=?",[$id]);
  Log::aktivitas('akun.aktifkan','users',$id,"Akun {$u['email']} diaktifkan kembali");
 }
 public static function hapus(int $id):void{
  trx(function() use($id){
   $u=q("SELECT * FROM users WHERE id=? FOR UPDATE",[$id])->fetch();
   if(!$u)self::salah('Akun tidak ditemukan.');
   if($id===(int)user()['id'])self::salah('Anda tidak bisa menghapus akun sendiri.');
   if($u['role']==='admin'&&$u['aktif']&&self::adminAktifLain($id)===0)self::salah('Minimal harus ada satu admin aktif.');
   if($j=self::jejak($id))self::salah("Akun tidak bisa dihapus karena $j. Gunakan Nonaktifkan agar riwayat tetap terpelihara.");
   q("DELETE FROM users WHERE id=?",[$id]);
   Log::aktivitas('akun.hapus','users',$id,"Akun {$u['email']} ({$u['role']}) dihapus");
  });
 }
}

// ===================== Pengguna & peran =====================
// Abstraction + Encapsulation: atribut protected, diakses lewat getter
abstract class Pengguna{
 protected $id,$nama,$email,$role;
 public function __construct(array $r){$this->id=$r['id'];$this->nama=$r['nama'];$this->email=$r['email'];$this->role=$r['role'];}
 // Mengembalikan data akun, atau melempar InvalidArgumentException dengan pesan untuk pengguna
 public static function login(string $email,string $pass):array{
  $email=trim($email);$kunci=strtolower($email);
  $maks=(int)Pengaturan::get('login_maks_gagal');$menit=(int)Pengaturan::get('login_kunci_menit');
  $sejak=date('Y-m-d H:i:s',time()-$menit*60);
  $akhirOk=q("SELECT MAX(dibuat) FROM log_aktivitas WHERE aksi='login.berhasil' AND ringkasan=?",["Login: $kunci"])->fetchColumn()?:'1970-01-01';
  $gagal=(int)q("SELECT COUNT(*) FROM log_aktivitas WHERE aksi='login.gagal' AND ringkasan=? AND dibuat>? AND dibuat>?",["Login gagal: $kunci",$sejak,$akhirOk])->fetchColumn();
  if($gagal>=$maks)throw new InvalidArgumentException("Terlalu banyak percobaan login gagal. Coba lagi dalam $menit menit.");
  $u=q("SELECT * FROM users WHERE email=?",[$email])->fetch();
  if(!$u||!password_verify($pass,$u['password'])){
   Log::aktivitas('login.gagal','login',null,"Login gagal: $kunci",[],['id'=>null,'nama'=>'Tamu','role'=>null]);
   throw new InvalidArgumentException('Email atau password salah');
  }
  if(!$u['aktif'])throw new InvalidArgumentException('Akun Anda dinonaktifkan. Hubungi admin.');
  unset($u['password'],$u['aktif'],$u['nonaktif_pada'],$u['nonaktif_alasan']);
  Log::aktivitas('login.berhasil','login',$u['id'],"Login: $kunci",[],$u);
  return $u;
 }
 public static function buat(array $r):Pengguna{ // factory
  return match($r['role']){'admin'=>new Admin($r),'registrasi'=>new PetugasRegistrasi($r),'pemeriksaan'=>new PetugasPemeriksaan($r),default=>new Pendonor($r)};
 }
 // Register langkah 1: hanya nama, email, password. Data pendonor dilengkapi di langkah 2 (profil.php)
 public static function daftarPendonor(string $nama,string $email,string $pass,string $pass2):array{
  $nama=trim($nama);$email=trim($email);
  if($nama==='')throw new InvalidArgumentException('Nama wajib diisi.');
  if(!filter_var($email,FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('Email tidak valid.');
  if(strlen($pass)<6)throw new InvalidArgumentException('Password minimal 6 karakter.');
  if($pass!==$pass2)throw new InvalidArgumentException('Konfirmasi password tidak sama.');
  try{q("INSERT INTO users(nama,email,password,role) VALUES(?,?,?,'pendonor')",[$nama,$email,password_hash($pass,PASSWORD_DEFAULT)]);}
  catch(PDOException $e){if($e->getCode()==='23000')throw new InvalidArgumentException('Email sudah dipakai.');throw $e;}
  global $pdo;
  $u=['id'=>(int)$pdo->lastInsertId(),'nama'=>$nama,'email'=>$email,'role'=>'pendonor'];
  Log::aktivitas('akun.daftar','users',$u['id'],"Pendaftaran akun pendonor $email",[],$u);
  return $u;
 }
 public static function gantiPassword(int $id,string $lama,string $baru,string $baru2):void{
  $hash=q("SELECT password FROM users WHERE id=?",[$id])->fetchColumn();
  if(!$hash||!password_verify($lama,$hash))throw new InvalidArgumentException('Password lama salah.');
  if(strlen($baru)<6)throw new InvalidArgumentException('Password baru minimal 6 karakter.');
  if($baru!==$baru2)throw new InvalidArgumentException('Konfirmasi password baru tidak sama.');
  q("UPDATE users SET password=? WHERE id=?",[password_hash($baru,PASSWORD_DEFAULT),$id]);
  Log::aktivitas('akun.password','users',$id,'Password diganti oleh pemilik akun');
 }
 public function getId(){return $this->id;}
 public function getNama(){return $this->nama;}
 public function getRole(){return $this->role;}
 abstract public function menu():array; // Polymorphism: tiap role beda menu
}
class Admin extends Pengguna{
 // Tahap 2: menu dikelompokkan (nilai array = grup)
 public function menu():array{return ['dashboard.php'=>'Statistik',
  'Kegiatan'=>['kegiatan.php'=>'Kegiatan','jadwal.php'=>'Jadwal','lokasi.php'=>'Lokasi'],
  'Data'=>['pendonor.php'=>'Pendonor','wilayah.php'=>'Wilayah'],
  'Kunjungan'=>['riwayat.php'=>'Koreksi Riwayat','laporan.php'=>'Laporan'],
  'pengumuman.php'=>'Pengumuman',
  'Sistem'=>['users.php'=>'Akun','sistem.php'=>'Pengaturan','sistem.php?tab=log'=>'Log']];}
}
abstract class Petugas extends Pengguna{}
class PetugasRegistrasi extends Petugas{
 public function menu():array{return ['dashboard.php'=>'Beranda','kegiatan.php'=>'Kegiatan Saya','hari_ini.php'=>'Pendaftar Hari Ini','jadwal.php'=>'Jadwal','lokasi.php'=>'Lokasi','pendonor.php'=>'Pendonor','laporan.php'=>'Laporan'];}
 public function checkIn(int $riwayatId,string $nik){Pendaftaran::checkIn($riwayatId,$nik);}
 public function datangLangsung(array $in,int $jadwalId):array{return Pendaftaran::datangLangsung($in,$jadwalId);}
}
class PetugasPemeriksaan extends Petugas{
 public function menu():array{return ['dashboard.php'=>'Beranda','kegiatan.php'=>'Kegiatan Saya','pemeriksaan.php'=>'Antrean Pemeriksaan','pendonor.php'=>'Pendonor','laporan.php'=>'Laporan'];}
 public function periksa(int $riwayatId,array $d){Pendaftaran::putuskan($riwayatId,$d,(int)$this->id);}
 public function tandaiSelesai(int $riwayatId){Pendaftaran::selesai($riwayatId);}
}
class Pendonor extends Pengguna{
 private $cache=null;
 public function menu():array{return ['beranda.php'=>'Beranda','ingin_donor.php'=>'Ingin Donor','pendaftaran.php'=>'Pendaftaran Saya','riwayat_saya.php'=>'Riwayat','profil.php'=>'Profil','kartu_donor.php'=>'Kartu Tanda Donor'];}
 public function profil(){
  if($this->cache===null)$this->cache=q("SELECT p.*,k.nama kabupaten,k.provinsi_id,pr.nama provinsi FROM pendonor p JOIN kabupaten k ON k.id=p.kabupaten_id JOIN provinsi pr ON pr.id=k.provinsi_id WHERE p.user_id=?",[$this->id])->fetch()?:false;
  return $this->cache;
 }
 public function lengkap():bool{return (bool)$this->profil();}
 // Jumlah donor tidak disimpan di kolom: dihitung dari riwayat yang berhasil dan valid
 public function totalDonor():int{$p=$this->profil();return $p?(int)q("SELECT COUNT(*) FROM riwayat_donor WHERE pendonor_id=? AND status='berhasil' AND tidak_valid_pada IS NULL",[$p['id']])->fetchColumn():0;}
 public function donorTerakhir():?string{$p=$this->profil();return $p?(q("SELECT MAX(tanggal_donor) FROM riwayat_donor WHERE pendonor_id=? AND status='berhasil' AND tidak_valid_pada IS NULL",[$p['id']])->fetchColumn()?:null):null;}
 public function bolehLagi():?string{$t=$this->donorTerakhir();return $t?date('Y-m-d',strtotime("$t +".jedaHari()." days")):null;}
 public function pendaftaranAktif():?array{ // pendaftaran aktif terdekat (hari ini atau mendatang)
  $p=$this->profil();if(!$p)return null;
  return q("SELECT r.*,j.jam_mulai,j.jam_selesai,l.nama_lokasi,l.alamat,kg.nama nama_kegiatan,".Pendaftaran::ANTREAN." antrean FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id JOIN lokasi_donor l ON l.id=r.lokasi_id WHERE r.pendonor_id=? AND r.tidak_valid_pada IS NULL AND r.status IN ('terdaftar','hadir','layak') AND r.tanggal_donor>=? ORDER BY r.tanggal_donor,j.jam_mulai LIMIT 1",[$p['id'],hariIni()])->fetch()?:null;
 }
 public function pendaftaranSaya():array{
  $p=$this->profil();if(!$p)return [];
  return q("SELECT r.*,j.jam_mulai,j.jam_selesai,l.nama_lokasi,kg.nama nama_kegiatan,".Pendaftaran::ANTREAN." antrean FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id JOIN lokasi_donor l ON l.id=r.lokasi_id WHERE r.pendonor_id=? AND r.tidak_valid_pada IS NULL ORDER BY r.tanggal_donor DESC,r.id DESC",[$p['id']])->fetchAll();
 }
 // Izin kesehatan.lihat_sendiri: data kesehatan SELALU dikunci ke pendonor_id milik akun yang login, tidak pernah dari parameter request
 public function lihatRiwayat():array{ // kunjungan yang sudah selesai + hasil pemeriksaannya
  $p=$this->profil();if(!$p)return [];
  return q("SELECT r.*,l.nama_lokasi,kg.nama nama_kegiatan,x.tekanan_darah,x.hemoglobin,x.berat_badan,x.suhu,x.nadi,x.catatan catatan_periksa FROM riwayat_donor r JOIN lokasi_donor l ON l.id=r.lokasi_id LEFT JOIN jadwal_donor j ON j.id=r.jadwal_id LEFT JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id LEFT JOIN pemeriksaan x ON x.riwayat_id=r.id WHERE r.pendonor_id=? AND r.tidak_valid_pada IS NULL AND r.status IN ('berhasil','ditunda','tidak_memenuhi_syarat') ORDER BY r.tanggal_donor DESC,r.id DESC",[$p['id']])->fetchAll();
 }
}

// ===================== Kunjungan =====================
class RiwayatDonor{
 const STATUS=['terdaftar'=>'Terdaftar','hadir'=>'Hadir','layak'=>'Layak donor','berhasil'=>'Berhasil','batal'=>'Batal','ditunda'=>'Ditunda','tidak_memenuhi_syarat'=>'Tidak memenuhi syarat'];
 const INFO=['terdaftar'=>'Datang ke lokasi pada hari H dan check-in ke petugas registrasi (bawa KTP).','hadir'=>'Sudah check-in, menunggu pemeriksaan kesehatan.','layak'=>'Dinyatakan layak, silakan menuju ruang donor.','berhasil'=>'Donor selesai. Terima kasih!','batal'=>'Pendaftaran dibatalkan.','ditunda'=>'Donor ditunda, lihat alasan di Riwayat.','tidak_memenuhi_syarat'=>'Belum memenuhi syarat, lihat alasan di Riwayat.'];
 const KOLOM=['pendonor_id','lokasi_id','tanggal_donor','status','catatan'];
 private static function salah(string $m){throw new InvalidArgumentException($m);}
 private static function alasan($a):string{
  $a=trim((string)$a);
  if(preg_match('/^.{0,4}$/su',$a))self::salah('Alasan koreksi wajib diisi (minimal 5 karakter).');
  return potong($a,250);
 }
 private static function input(array $d):array{
  $v=['pendonor_id'=>(int)($d['pendonor_id']??0),'lokasi_id'=>(int)($d['lokasi_id']??0),'tanggal_donor'=>trim($d['tanggal_donor']??''),'status'=>$d['status']??'','catatan'=>trim($d['catatan']??'')?:null];
  if(!q("SELECT 1 FROM pendonor WHERE id=?",[$v['pendonor_id']])->fetch())self::salah('Pilih pendonor.');
  if(!q("SELECT 1 FROM lokasi_donor WHERE id=?",[$v['lokasi_id']])->fetch())self::salah('Pilih lokasi.');
  $t=DateTime::createFromFormat('Y-m-d',$v['tanggal_donor']);if(!$t||$t->format('Y-m-d')!==$v['tanggal_donor'])self::salah('Tanggal tidak valid.');
  if(!isset(self::STATUS[$v['status']]))self::salah('Status tidak valid.');
  return $v;
 }
 // Koreksi oleh admin (alur normal lewat class Pendaftaran). Semua wajib beralasan dan tercatat.
 public static function tambah(array $d){
  $alasan=self::alasan($d['alasan']??'');$v=self::input($d);
  trx(function() use($v,$alasan){
   global $pdo;
   q("INSERT INTO riwayat_donor(pendonor_id,lokasi_id,jadwal_id,tanggal_donor,status,catatan) VALUES(?,?,NULL,?,?,?)",[$v['pendonor_id'],$v['lokasi_id'],$v['tanggal_donor'],$v['status'],$v['catatan']]);
   $id=(int)$pdo->lastInsertId();
   Log::status($id,'status',null,$v['status'],"Ditambahkan admin. Alasan: $alasan");
   Log::aktivitas('riwayat.tambah','riwayat',$id,potong("Riwayat #$id ditambahkan. Alasan: $alasan",250),Log::beda([],$v,self::KOLOM));
  });
 }
 public static function ubah($id,array $d){
  $alasan=self::alasan($d['alasan']??'');$v=self::input($d);$id=(int)$id;
  trx(function() use($id,$v,$alasan){
   $lama=q("SELECT * FROM riwayat_donor WHERE id=? FOR UPDATE",[$id])->fetch();
   if(!$lama)self::salah('Riwayat tidak ditemukan.');
   if($lama['tidak_valid_pada'])self::salah('Riwayat ini ditandai tidak valid. Pulihkan dulu sebelum dikoreksi.');
   // makna status dijaga: "batal" hanya untuk pendaftaran yang belum check-in
   if($v['status']==='batal'&&!in_array($lama['status'],['terdaftar','batal'],true))
    self::salah('Status "Batal" hanya untuk pendaftaran yang belum check-in. Untuk data yang salah input, gunakan "Tandai tidak valid".');
   $b=Log::beda($lama,$v,self::KOLOM);
   if(!$b)self::salah('Tidak ada data yang berubah.');
   q("UPDATE riwayat_donor SET pendonor_id=?,lokasi_id=?,tanggal_donor=?,status=?,catatan=? WHERE id=?",[$v['pendonor_id'],$v['lokasi_id'],$v['tanggal_donor'],$v['status'],$v['catatan'],$id]);
   if($lama['status']!==$v['status'])Log::status($id,'status',$lama['status'],$v['status'],"Koreksi admin. Alasan: $alasan");
   Log::aktivitas('riwayat.koreksi','riwayat',$id,potong("Riwayat #$id dikoreksi. Alasan: $alasan",250),$b);
  });
 }
 // Pengganti hapus: data salah ditandai tidak valid. Status asli dan seluruh jejaknya tetap tersimpan.
 public static function tandaiTidakValid(int $id,string $alasan){
  $alasan=self::alasan($alasan);
  trx(function() use($id,$alasan){
   $r=q("SELECT * FROM riwayat_donor WHERE id=? FOR UPDATE",[$id])->fetch();
   if(!$r)self::salah('Riwayat tidak ditemukan.');
   if($r['tidak_valid_pada'])self::salah('Riwayat ini sudah ditandai tidak valid.');
   q("UPDATE riwayat_donor SET tidak_valid_pada=?,tidak_valid_oleh=?,tidak_valid_alasan=? WHERE id=?",[date('Y-m-d H:i:s'),user()['id']??null,$alasan,$id]);
   Log::aktivitas('riwayat.tidak_valid','riwayat',$id,potong("Riwayat #$id (status tetap: {$r['status']}) ditandai tidak valid. Alasan: $alasan",250));
  });
 }
 public static function pulihkan(int $id,string $alasan){
  $alasan=self::alasan($alasan);
  trx(function() use($id,$alasan){
   $r=q("SELECT * FROM riwayat_donor WHERE id=? FOR UPDATE",[$id])->fetch();
   if(!$r)self::salah('Riwayat tidak ditemukan.');
   if(!$r['tidak_valid_pada'])self::salah('Riwayat ini tidak sedang ditandai tidak valid.');
   if(in_array($r['status'],Pendaftaran::AKTIF,true)&&q("SELECT COUNT(*) FROM riwayat_donor WHERE pendonor_id=? AND id<>? AND tidak_valid_pada IS NULL AND status IN ('terdaftar','hadir','layak') AND tanggal_donor>=?",[$r['pendonor_id'],$id,hariIni()])->fetchColumn())
    self::salah('Tidak bisa dipulihkan: pendonor sudah punya pendaftaran aktif lain.');
   if($r['jadwal_id']&&$r['status']!=='batal'){
    $k=(int)q("SELECT kuota FROM jadwal_donor WHERE id=? FOR UPDATE",[$r['jadwal_id']])->fetchColumn();
    if(Pendaftaran::terisi((int)$r['jadwal_id'])>=$k)self::salah('Tidak bisa dipulihkan: kuota jadwal sudah penuh.');
   }
   q("UPDATE riwayat_donor SET tidak_valid_pada=NULL,tidak_valid_oleh=NULL,tidak_valid_alasan=NULL WHERE id=?",[$id]);
   Log::aktivitas('riwayat.pulihkan','riwayat',$id,potong("Riwayat #$id dipulihkan. Alasan: $alasan",250));
  });
 }
 public static function estimasi($tgl,$status){ // estimasi donor berikutnya (bukan keputusan medis)
  return $status==='berhasil'?date('d-m-Y',strtotime("$tgl +".jedaHari()." days")):'-';
 }
}

// Alur satu kunjungan di riwayat_donor: terdaftar -> hadir -> layak -> berhasil (cabang: batal, ditunda, tidak_memenuhi_syarat)
// Setiap perubahan status dicatat di riwayat_status_log (jenis=status).
class Pendaftaran{
 const AKTIF=['terdaftar','hadir','layak'];
 // nomor antrean = urutan daftar di jadwal yang sama (pendaftaran batal/tidak valid tetap menyimpan nomornya, jadi nomor orang lain tidak bergeser)
 const ANTREAN='(SELECT COUNT(*) FROM riwayat_donor a WHERE a.jadwal_id=r.jadwal_id AND a.id<=r.id)';
 private static function salah(string $m){throw new InvalidArgumentException($m);}

 public static function terisi(int $jadwalId):int{return (int)q("SELECT COUNT(*) FROM riwayat_donor WHERE jadwal_id=? AND status<>'batal' AND tidak_valid_pada IS NULL",[$jadwalId])->fetchColumn();}

 // $status='terdaftar' (pendonor daftar sendiri) atau 'hadir' (datang langsung, hari ini)
 public static function daftar(int $pendonorId,int $jadwalId,string $status='terdaftar'):int{
  return trx(function() use($pendonorId,$jadwalId,$status){
   $j=q("SELECT j.*,l.nama_lokasi,kg.status status_kegiatan FROM jadwal_donor j JOIN lokasi_donor l ON l.id=j.lokasi_id JOIN kegiatan_donor kg ON kg.id=j.kegiatan_id WHERE j.id=? FOR UPDATE",[$jadwalId])->fetch(); // kunci baris: kuota aman dari balapan
   if(!$j)self::salah('Jadwal tidak ditemukan.');
   // Tahap 2: hanya kegiatan yang dipublikasikan; pendaftaran online juga harus dibuka (walk-in cukup mengikuti kuota)
   if($j['status_kegiatan']!=='dipublikasikan')self::salah('Kegiatan ini tidak sedang menerima pendaftaran.');
   if($status!=='hadir'&&!(int)$j['pendaftaran_dibuka'])self::salah('Pendaftaran online untuk jadwal ini sedang ditutup.');
   if(!q("SELECT 1 FROM pendonor WHERE id=?",[$pendonorId])->fetch())self::salah('Data pendonor belum ada. Lengkapi profil dulu.');
   $hari=hariIni();
   if($status==='hadir'){
    if($j['tanggal']!==$hari)self::salah('Pendonor datang langsung hanya bisa didaftarkan ke jadwal hari ini.');
   }elseif($j['tanggal']<$hari||($j['tanggal']===$hari&&$j['jam_selesai']<=date('H:i:s')))self::salah('Jadwal ini sudah lewat.');
   if(q("SELECT COUNT(*) FROM riwayat_donor WHERE pendonor_id=? AND tidak_valid_pada IS NULL AND status IN ('terdaftar','hadir','layak') AND tanggal_donor>=?",[$pendonorId,$hari])->fetchColumn())
    self::salah('Masih ada pendaftaran aktif. Batalkan atau selesaikan dulu sebelum mendaftar lagi.');
   $akhir=q("SELECT MAX(tanggal_donor) FROM riwayat_donor WHERE pendonor_id=? AND status='berhasil' AND tidak_valid_pada IS NULL",[$pendonorId])->fetchColumn();
   if($akhir){$boleh=date('Y-m-d',strtotime("$akhir +".jedaHari()." days"));if($j['tanggal']<$boleh)self::salah('Belum boleh donor lagi. Jeda minimal '.jedaHari().' hari, paling cepat '.tglid($boleh).'.');}
   if(self::terisi($jadwalId)>=(int)$j['kuota'])self::salah('Kuota jadwal ini sudah penuh.');
   q("INSERT INTO riwayat_donor(pendonor_id,lokasi_id,jadwal_id,tanggal_donor,status) VALUES(?,?,?,?,?)",[$pendonorId,$j['lokasi_id'],$jadwalId,$j['tanggal'],$status]);
   global $pdo;$id=(int)$pdo->lastInsertId();
   Log::status($id,'status',null,$status,$status==='hadir'?'Datang langsung, didaftarkan & check-in oleh petugas':'Pendaftaran online');
   return $id;
  });
 }
 public static function batal(int $id,int $pendonorId):void{ // hanya milik sendiri dan hanya selama masih "terdaftar"
  trx(function() use($id,$pendonorId){
   $r=q("SELECT r.status,j.tanggal,j.jam_mulai FROM riwayat_donor r LEFT JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE r.id=? AND r.pendonor_id=? AND r.tidak_valid_pada IS NULL FOR UPDATE",[$id,$pendonorId])->fetch();
   if(!$r||$r['status']!=='terdaftar')self::salah('Pendaftaran tidak bisa dibatalkan (sudah check-in atau tidak ditemukan).');
   $jam=(int)Pengaturan::get('batas_batal_jam');
   if($jam>0&&$r['tanggal']&&time()>strtotime($r['tanggal'].' '.$r['jam_mulai'])-$jam*3600)
    self::salah("Pembatalan hanya bisa paling lambat $jam jam sebelum jadwal dimulai. Hubungi petugas bila berhalangan.");
   q("UPDATE riwayat_donor SET status='batal' WHERE id=? AND status='terdaftar'",[$id]);
   Log::status($id,'status','terdaftar','batal','Dibatalkan oleh pendonor');
  });
 }
 public static function checkIn(int $id,string $nik):void{
  wajibDi(Penugasan::bolehKunjungan('kunjungan.checkin',$id));
  $r=q("SELECT r.status,r.tanggal_donor,p.nik FROM riwayat_donor r JOIN pendonor p ON p.id=r.pendonor_id WHERE r.id=? AND r.tidak_valid_pada IS NULL",[$id])->fetch();
  if(!$r)self::salah('Pendaftaran tidak ditemukan.');
  if($r['status']!=='terdaftar')self::salah('Pendaftaran ini bukan berstatus terdaftar.');
  if($r['tanggal_donor']!==hariIni())self::salah('Check-in hanya bisa pada hari pelaksanaan.');
  if(!hash_equals((string)$r['nik'],trim($nik))){ // dicatat di luar transaksi supaya percobaan gagal tetap terekam
   Log::aktivitas('checkin.nik_tidak_cocok','riwayat',$id,"NIK tidak cocok saat check-in kunjungan #$id");
   self::salah('NIK tidak cocok dengan data pendaftar.');
  }
  trx(function() use($id){
   if(!q("UPDATE riwayat_donor SET status='hadir' WHERE id=? AND status='terdaftar' AND tidak_valid_pada IS NULL",[$id])->rowCount())
    self::salah('Pendaftaran ini bukan berstatus terdaftar.');
   Log::status($id,'status','terdaftar','hadir','Check-in oleh petugas (NIK cocok)');
  });
 }
 // Pendonor datang langsung: pakai data lama bila NIK sudah ada, kalau belum buat data baru; langsung berstatus hadir
 public static function datangLangsung(array $in,int $jadwalId):array{
  wajibDi(Penugasan::bolehJadwal('kunjungan.walkin',$jadwalId));
  return trx(function() use($in,$jadwalId){
   $nik=trim($in['nik']??'');
   if(!preg_match('/^[0-9]{16}$/',$nik))self::salah('NIK harus 16 digit angka.');
   $p=q("SELECT id,nama FROM pendonor WHERE nik=?",[$nik])->fetch();
   if($p){$pid=(int)$p['id'];$nama=$p['nama'];}
   else{
    try{$pid=DataPendonor::simpan($in);}catch(InvalidArgumentException $e){self::salah('NIK belum terdaftar, lengkapi data pendonor baru. '.$e->getMessage());}
    $nama=trim($in['nama']);
   }
   $rid=self::daftar($pid,$jadwalId,'hadir');
   return ['riwayat_id'=>$rid,'nama'=>$nama,'baru'=>!$p];
  });
 }
 // Keputusan petugas pemeriksaan: simpan data kesehatan, verifikasi golongan darah, tetapkan layak/ditunda/tidak_memenuhi_syarat
 public static function putuskan(int $id,array $d,int $petugasId):void{
  wajibDi(Penugasan::bolehKunjungan('kunjungan.periksa',$id));
  trx(function() use($id,$d,$petugasId){
   $r=q("SELECT id,pendonor_id,status FROM riwayat_donor WHERE id=? AND tidak_valid_pada IS NULL FOR UPDATE",[$id])->fetch();
   if(!$r)self::salah('Data kunjungan tidak ditemukan.');
   if(!in_array($r['status'],['hadir','layak']))self::salah('Pendonor ini belum check-in atau pemeriksaannya sudah selesai.');
   $putusan=$d['keputusan']??'';
   if(!in_array($putusan,['layak','ditunda','tidak_memenuhi_syarat']))self::salah('Pilih keputusan: layak, ditunda, atau tidak memenuhi syarat.');
   $alasan=trim($d['alasan']??'');
   if($putusan!=='layak'&&$alasan==='')self::salah('Alasan wajib diisi untuk keputusan ditunda / tidak memenuhi syarat.');
   $g=trim($d['golongan_darah']??'')?:null;$rh=trim($d['rhesus']??'')?:null;
   if($g!==null&&!in_array($g,['A','B','AB','O']))self::salah('Golongan darah tidak valid.');
   if($rh!==null&&!in_array($rh,['+','-']))self::salah('Rhesus tidak valid.');
   if(($g===null)!==($rh===null))self::salah('Isi golongan darah dan rhesus sekaligus, atau biarkan keduanya "Belum tahu".');
   $f=['tekanan_darah'=>'Tekanan darah','hemoglobin'=>'Hemoglobin','berat_badan'=>'Berat badan','suhu'=>'Suhu','nadi'=>'Nadi'];
   $v=[];foreach($f as $k=>$l)$v[$k]=trim((string)($d[$k]??''));
   if($putusan==='layak'){
    if($g===null)self::salah('Golongan darah harus diverifikasi sebelum dinyatakan layak.');
    foreach($f as $k=>$l)if($v[$k]==='')self::salah("$l wajib diisi untuk keputusan layak.");
   }
   if($v['tekanan_darah']!==''&&!preg_match('/^[0-9]{2,3}\/[0-9]{2,3}$/',$v['tekanan_darah']))self::salah('Tekanan darah harus berformat 120/80.');
   foreach(['hemoglobin'=>[1,25],'berat_badan'=>[10,300],'suhu'=>[30,45],'nadi'=>[20,250]] as $k=>[$a,$b])
    if($v[$k]!==''&&(!is_numeric($v[$k])||$v[$k]<$a||$v[$k]>$b))self::salah($f[$k]." harus berupa angka antara $a dan $b.");
   $v['catatan']=trim($d['catatan']??'')?:null;
   $lamaP=q("SELECT tekanan_darah,hemoglobin,berat_badan,suhu,nadi,catatan catatan_pemeriksaan FROM pemeriksaan WHERE riwayat_id=?",[$id])->fetch();
   $lamaG=q("SELECT golongan_darah,rhesus FROM pendonor WHERE id=?",[$r['pendonor_id']])->fetch();
   q("UPDATE pendonor SET golongan_darah=?,rhesus=? WHERE id=?",[$g,$rh,$r['pendonor_id']]); // verifikasi petugas menimpa isian pendonor
   Pemeriksaan::simpan($id,$v,$petugasId);
   q("UPDATE riwayat_donor SET status=?,catatan=? WHERE id=?",[$putusan,$alasan!==''?$alasan:null,$id]);
   if($r['status']!==$putusan)Log::status($id,'status',$r['status'],$putusan,$alasan!==''?"Keputusan pemeriksaan. Alasan: $alasan":'Keputusan pemeriksaan');
   // log aktivitas: hanya NAMA field kesehatan yang berubah, tanpa angka
   $norm=fn($x)=>$x===null||$x===''?null:(is_numeric($x)?rtrim(rtrim(number_format((float)$x,1,'.',''),'0'),'.'):$x);
   $baruP=['catatan_pemeriksaan'=>$v['catatan']];foreach(array_keys($f) as $k)$baruP[$k]=$norm($v[$k]);
   $lamaN=[];if($lamaP)foreach($lamaP as $k=>$x)$lamaN[$k]=$norm($x);
   $b=Log::beda($lamaN,$baruP,array_keys($baruP))+Log::beda($lamaG?:[],['golongan_darah'=>$g,'rhesus'=>$rh],['golongan_darah','rhesus']);
   Log::aktivitas($lamaP?'pemeriksaan.koreksi':'pemeriksaan.simpan','riwayat',$id,"Pemeriksaan kunjungan #$id: keputusan $putusan",$b);
  });
 }
 public static function selesai(int $id):void{
  wajibDi(Penugasan::bolehKunjungan('kunjungan.selesaikan',$id));
  trx(function() use($id){
   if(!q("UPDATE riwayat_donor SET status='berhasil' WHERE id=? AND status='layak' AND tidak_valid_pada IS NULL",[$id])->rowCount())
    self::salah('Hanya pendonor berstatus layak yang bisa ditandai selesai.');
   Log::status($id,'status','layak','berhasil','Donor selesai');
  });
 }
}
class Pemeriksaan{ // hanya menyimpan data kesehatan; status kunjungan diatur Pendaftaran::putuskan
 public static function simpan($riwayatId,array $d,$petugasId){
  q("INSERT INTO pemeriksaan(riwayat_id,tekanan_darah,hemoglobin,berat_badan,suhu,nadi,catatan,petugas_id) VALUES(?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE tekanan_darah=VALUES(tekanan_darah),hemoglobin=VALUES(hemoglobin),berat_badan=VALUES(berat_badan),suhu=VALUES(suhu),nadi=VALUES(nadi),catatan=VALUES(catatan),petugas_id=VALUES(petugas_id)",
   [$riwayatId,($d['tekanan_darah']??'')?:null,($d['hemoglobin']??'')?:null,($d['berat_badan']??'')?:null,($d['suhu']??'')?:null,($d['nadi']??'')?:null,$d['catatan']??null,$petugasId]);
 }
}

// ===================== Data master =====================
class Wilayah{
 private static function salah(string $m){throw new InvalidArgumentException($m);}
 public static function simpanProvinsi(?int $id,string $nama):void{
  $nama=trim($nama);if($nama==='')self::salah('Nama provinsi wajib diisi.');
  if(q("SELECT COUNT(*) FROM provinsi WHERE nama=? AND id<>?",[$nama,$id??0])->fetchColumn())self::salah('Provinsi sudah ada.');
  if($id){$l=q("SELECT nama FROM provinsi WHERE id=?",[$id])->fetchColumn();q("UPDATE provinsi SET nama=? WHERE id=?",[$nama,$id]);Log::aktivitas('wilayah.ubah','provinsi',$id,"Provinsi diubah",['nama'=>['dari'=>$l,'ke'=>$nama]]);}
  else{global $pdo;q("INSERT INTO provinsi(nama) VALUES(?)",[$nama]);Log::aktivitas('wilayah.tambah','provinsi',$pdo->lastInsertId(),"Provinsi $nama ditambahkan");}
 }
 public static function hapusProvinsi(int $id):void{
  if(q("SELECT COUNT(*) FROM kabupaten WHERE provinsi_id=?",[$id])->fetchColumn())self::salah('Provinsi masih punya kabupaten/kota. Hapus kabupaten/kotanya dulu.');
  $n=q("SELECT nama FROM provinsi WHERE id=?",[$id])->fetchColumn();
  q("DELETE FROM provinsi WHERE id=?",[$id]);Log::aktivitas('wilayah.hapus','provinsi',$id,"Provinsi $n dihapus");
 }
 public static function simpanKabupaten(?int $id,int $provId,string $nama):void{
  $nama=trim($nama);if($nama==='')self::salah('Nama kabupaten/kota wajib diisi.');
  if(!q("SELECT 1 FROM provinsi WHERE id=?",[$provId])->fetch())self::salah('Pilih provinsi.');
  if(q("SELECT COUNT(*) FROM kabupaten WHERE provinsi_id=? AND nama=? AND id<>?",[$provId,$nama,$id??0])->fetchColumn())self::salah('Kabupaten/kota itu sudah ada di provinsi tersebut.');
  if($id){$l=q("SELECT provinsi_id,nama FROM kabupaten WHERE id=?",[$id])->fetch()?:[];q("UPDATE kabupaten SET provinsi_id=?,nama=? WHERE id=?",[$provId,$nama,$id]);Log::aktivitas('wilayah.ubah','kabupaten',$id,"Kabupaten/kota diubah",Log::beda($l,['provinsi_id'=>$provId,'nama'=>$nama],['provinsi_id','nama']));}
  else{global $pdo;q("INSERT INTO kabupaten(provinsi_id,nama) VALUES(?,?)",[$provId,$nama]);Log::aktivitas('wilayah.tambah','kabupaten',$pdo->lastInsertId(),"Kabupaten/kota $nama ditambahkan");}
 }
 public static function hapusKabupaten(int $id):void{
  foreach(['pendonor'=>'pendonor','lokasi_donor'=>'lokasi donor'] as $t=>$l)
   if(q("SELECT COUNT(*) FROM $t WHERE kabupaten_id=?",[$id])->fetchColumn())self::salah("Kabupaten/kota masih dipakai oleh data $l.");
  $n=q("SELECT nama FROM kabupaten WHERE id=?",[$id])->fetchColumn();
  q("DELETE FROM kabupaten WHERE id=?",[$id]);Log::aktivitas('wilayah.hapus','kabupaten',$id,"Kabupaten/kota $n dihapus");
 }
}

// ===================== Tahap 2: kegiatan, penugasan, jadwal, lokasi =====================

// Penugasan petugas per kegiatan. Rumus akses (petugas):
//   boleh(izin) [role]  DAN  ada penugasan aktif di kegiatan itu yang tanggung jawabnya membuka izin tsb
//   (dan cakupan sesinya cocok). Admin: cukup boleh(izin).
class Penugasan{
 private static function salah(string $m){throw new InvalidArgumentException($m);}
 private static function syarat(string $izin):?array{ // null = admin (tanpa batas), [] = tidak boleh, [tj...] = butuh penugasan
  $u=user();if(!$u||!boleh($izin))return [];
  if($u['role']==='admin')return null;
  return Akses::tjUntuk($u['role'],$izin);
 }
 // Fragmen SQL: "jadwal alias $j masuk cakupan $izin pengguna saat ini" -> [sql, params]
 public static function cakupan(string $izin,string $j='j'):array{
  $tj=self::syarat($izin);
  if($tj===null)return ['1=1',[]];
  if(!$tj)return ['0=1',[]];
  $in=implode(',',array_fill(0,count($tj),'?'));
  return ["EXISTS(SELECT 1 FROM penugasan_petugas pp WHERE pp.user_id=? AND pp.dicabut_pada IS NULL AND pp.kegiatan_id=$j.kegiatan_id AND (pp.jadwal_id IS NULL OR pp.jadwal_id=$j.id) AND pp.tanggung_jawab IN ($in))",array_merge([(int)user()['id']],$tj)];
 }
 // Fragmen SQL tingkat kegiatan (alias $k): penugasan apa pun di kegiatan itu (seluruh kegiatan atau salah satu sesinya)
 public static function cakupanKegiatan(string $izin,string $k='k'):array{
  $tj=self::syarat($izin);
  if($tj===null)return ['1=1',[]];
  if(!$tj)return ['0=1',[]];
  $in=implode(',',array_fill(0,count($tj),'?'));
  return ["EXISTS(SELECT 1 FROM penugasan_petugas pp WHERE pp.user_id=? AND pp.dicabut_pada IS NULL AND pp.kegiatan_id=$k.id AND pp.tanggung_jawab IN ($in))",array_merge([(int)user()['id']],$tj)];
 }
 // $jadwalId null = butuh penugasan SELURUH kegiatan; $sesiApaPun = penugasan sesi mana pun cukup
 public static function boleh(string $izin,int $kegiatanId,?int $jadwalId=null,bool $sesiApaPun=false):bool{
  $tj=self::syarat($izin);
  if($tj===null)return true;
  if(!$tj)return false;
  $in=implode(',',array_fill(0,count($tj),'?'));
  $p=[(int)user()['id'],$kegiatanId];
  if($sesiApaPun)$c='1=1';elseif($jadwalId){$c='(pp.jadwal_id IS NULL OR pp.jadwal_id=?)';$p[]=$jadwalId;}else $c='pp.jadwal_id IS NULL';
  return (bool)q("SELECT 1 FROM penugasan_petugas pp WHERE pp.user_id=? AND pp.dicabut_pada IS NULL AND pp.kegiatan_id=? AND $c AND pp.tanggung_jawab IN ($in) LIMIT 1",array_merge($p,$tj))->fetch();
 }
 public static function bolehJadwal(string $izin,int $jadwalId):bool{
  $k=q("SELECT kegiatan_id FROM jadwal_donor WHERE id=?",[$jadwalId])->fetchColumn();
  return $k?self::boleh($izin,(int)$k,$jadwalId):(self::syarat($izin)===null);
 }
 // Kunjungan tanpa jadwal (entri manual admin) tidak masuk kegiatan mana pun: hanya admin yang berizin
 public static function bolehKunjungan(string $izin,int $riwayatId):bool{
  $r=q("SELECT r.jadwal_id,j.kegiatan_id FROM riwayat_donor r LEFT JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE r.id=?",[$riwayatId])->fetch();
  if(!$r||!$r['kegiatan_id'])return self::syarat($izin)===null;
  return self::boleh($izin,(int)$r['kegiatan_id'],(int)$r['jadwal_id']);
 }
 // Apakah penugasan masih berlaku untuk role akun saat ini (role bisa berubah setelah ditugaskan)
 public static function berlaku(string $role,int $aktif,string $tj):bool{return $aktif&&in_array($tj,Akses::TJ_ROLE[$role]??[],true);}
 public static function daftar(int $kegiatanId,bool $termasukDicabut=false):array{
  return q("SELECT p.*,u.nama,u.email,u.role,u.aktif,j.tanggal jadwal_tanggal,j.jam_mulai jadwal_jam,l.nama_lokasi jadwal_lokasi,a.nama oleh_nama,c.nama pencabut_nama
   FROM penugasan_petugas p JOIN users u ON u.id=p.user_id LEFT JOIN jadwal_donor j ON j.id=p.jadwal_id LEFT JOIN lokasi_donor l ON l.id=j.lokasi_id
   LEFT JOIN users a ON a.id=p.ditugaskan_oleh LEFT JOIN users c ON c.id=p.dicabut_oleh
   WHERE p.kegiatan_id=?".($termasukDicabut?'':' AND p.dicabut_pada IS NULL')." ORDER BY p.dicabut_pada IS NOT NULL,p.dicabut_pada DESC,FIELD(p.tanggung_jawab,'koordinator','registrasi','pemeriksaan','operasional'),u.nama",[$kegiatanId])->fetchAll();
 }
 public static function tugaskan(int $kegiatanId,int $userId,string $tj,?int $jadwalId,string $catatan=''):int{
  wajibDi(boleh('penugasan.kelola'),'Hanya admin yang dapat menugaskan petugas.');
  return trx(function() use($kegiatanId,$userId,$tj,$jadwalId,$catatan){
   $k=q("SELECT id,nama,status FROM kegiatan_donor WHERE id=? FOR UPDATE",[$kegiatanId])->fetch();
   if(!$k)self::salah('Kegiatan tidak ditemukan.');
   if(!Kegiatan::aktif($k['status']))self::salah('Kegiatan yang sudah selesai atau dibatalkan tidak bisa diberi penugasan baru.');
   $u=q("SELECT id,nama,role,aktif FROM users WHERE id=?",[$userId])->fetch();
   if(!$u)self::salah('Akun tidak ditemukan.');
   if(!(int)$u['aktif'])self::salah('Akun nonaktif tidak bisa ditugaskan.');
   if(!isset(Akses::TJ_ROLE[$u['role']]))self::salah('Hanya petugas registrasi atau petugas pemeriksaan yang bisa ditugaskan.');
   if(!isset(Akses::TJ[$tj]))self::salah('Pilih tanggung jawab.');
   if(!in_array($tj,Akses::TJ_ROLE[$u['role']],true))self::salah('Tanggung jawab "'.Akses::TJ[$tj].'" tidak sesuai dengan role '.Akses::ROLE[$u['role']].'.');
   if($jadwalId&&!q("SELECT 1 FROM jadwal_donor WHERE id=? AND kegiatan_id=?",[$jadwalId,$kegiatanId])->fetch())self::salah('Sesi yang dipilih bukan milik kegiatan ini.');
   if(q("SELECT COUNT(*) FROM penugasan_petugas WHERE kegiatan_id=? AND user_id=? AND tanggung_jawab=? AND dicabut_pada IS NULL AND ".($jadwalId?'jadwal_id=?':'jadwal_id IS NULL'),$jadwalId?[$kegiatanId,$userId,$tj,$jadwalId]:[$kegiatanId,$userId,$tj])->fetchColumn())
    self::salah('Penugasan yang sama sudah ada.');
   $catatan=trim($catatan);if(preg_match('/^.{256}/su',$catatan))self::salah('Catatan maksimal 255 karakter.');
   q("INSERT INTO penugasan_petugas(kegiatan_id,jadwal_id,user_id,tanggung_jawab,catatan,asal,ditugaskan_oleh,ditugaskan_pada) VALUES(?,?,?,?,?,'manual',?,NOW())",[$kegiatanId,$jadwalId,$userId,$tj,$catatan?:null,(int)user()['id']]);
   global $pdo;$id=(int)$pdo->lastInsertId();
   Log::aktivitas('penugasan.tambah','kegiatan',$kegiatanId,"{$u['nama']} ditugaskan sebagai ".Akses::TJ[$tj]." di kegiatan #$kegiatanId".($jadwalId?" (sesi #$jadwalId)":' (seluruh kegiatan)'));
   return $id;
  });
 }
 public static function cabut(int $id,string $alasan=''):void{
  wajibDi(boleh('penugasan.kelola'),'Hanya admin yang dapat mencabut penugasan.');
  trx(function() use($id,$alasan){
   $p=q("SELECT p.*,u.nama FROM penugasan_petugas p JOIN users u ON u.id=p.user_id WHERE p.id=? FOR UPDATE",[$id])->fetch();
   if(!$p||$p['dicabut_pada'])self::salah('Penugasan tidak ditemukan atau sudah dicabut.');
   q("UPDATE penugasan_petugas SET dicabut_oleh=?,dicabut_pada=NOW() WHERE id=?",[(int)user()['id'],$id]);
   $alasan=trim($alasan);
   Log::aktivitas('penugasan.cabut','kegiatan',$p['kegiatan_id'],"Penugasan {$p['nama']} (".Akses::TJ[$p['tanggung_jawab']].($p['asal']==='migrasi'?', dari migrasi':'').") dicabut".($alasan!==''?". Alasan: ".potong($alasan,150):''));
  });
 }
}

class Kegiatan{
 const STATUS=['draft'=>'Draft','dipublikasikan'=>'Dipublikasikan','berlangsung'=>'Berlangsung','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'];
 const KOLOM=['nama','deskripsi','penyelenggara','kontak_nama','kontak_telepon','kontak_email','target_peserta'];
 const POSTER_MAKS=2097152; // 2 MB
 const POSTER_JENIS=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
 private static function salah(string $m){throw new InvalidArgumentException($m);}
 public static function aktif(string $status):bool{return in_array($status,['draft','dipublikasikan'],true);}
 public static function folderPoster():string{return __DIR__.'/unggahan/poster/';}
 // Status tampilan. "berlangsung" TIDAK disimpan: dipublikasikan DAN ada jadwal bertanggal hari ini
 // (bukan rentang awal-akhir, jadi hari kosong di antara jadwal tidak dihitung berlangsung).
 public static function sqlStatus(string $k='k'):string{
  return "IF($k.status='dipublikasikan' AND EXISTS(SELECT 1 FROM jadwal_donor jx WHERE jx.kegiatan_id=$k.id AND jx.tanggal='".hariIni()."'),'berlangsung',$k.status)";
 }
 // jadwal dianggap terlaksana bila waktu selesainya sudah lewat
 public static function sqlJadwalLewat(string $j='j'):string{
  return "($j.tanggal<'".hariIni()."' OR ($j.tanggal='".hariIni()."' AND $j.jam_selesai<='".date('H:i:s')."'))";
 }
 // Daftar kegiatan + ringkasan, dibatasi cakupan kegiatan.lihat pengguna
 public static function daftar(string $filter=''):array{
  [$c,$p]=Penugasan::cakupanKegiatan('kegiatan.lihat','k');
  $st=self::sqlStatus('k');
  $rows=q("SELECT k.*,$st status_tampil,
    (SELECT MIN(tanggal) FROM jadwal_donor WHERE kegiatan_id=k.id) mulai,(SELECT MAX(tanggal) FROM jadwal_donor WHERE kegiatan_id=k.id) sampai,
    (SELECT COUNT(*) FROM jadwal_donor WHERE kegiatan_id=k.id) jml_jadwal,
    (SELECT COALESCE(SUM(kuota),0) FROM jadwal_donor WHERE kegiatan_id=k.id) kuota,
    (SELECT GROUP_CONCAT(DISTINCT l.nama_lokasi ORDER BY l.nama_lokasi SEPARATOR ', ') FROM jadwal_donor j JOIN lokasi_donor l ON l.id=j.lokasi_id WHERE j.kegiatan_id=k.id) lokasi,
    (SELECT COUNT(*) FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE j.kegiatan_id=k.id AND r.status<>'batal' AND r.tidak_valid_pada IS NULL) pendaftar,
    (SELECT COUNT(*) FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE j.kegiatan_id=k.id AND r.status='berhasil' AND r.tidak_valid_pada IS NULL) berhasil
    FROM kegiatan_donor k WHERE $c ORDER BY FIELD(k.status,'dipublikasikan','draft','selesai','dibatalkan'),mulai IS NULL,mulai,k.id DESC",$p)->fetchAll();
  return $filter===''?$rows:array_values(array_filter($rows,fn($r)=>$filter==='mendatang'?($r['status']==='dipublikasikan'&&$r['status_tampil']!=='berlangsung'):$r['status_tampil']===$filter));
 }
 public static function ambil(int $id):?array{
  $st=self::sqlStatus('k');
  $k=q("SELECT k.*,$st status_tampil,(SELECT MIN(tanggal) FROM jadwal_donor WHERE kegiatan_id=k.id) mulai,(SELECT MAX(tanggal) FROM jadwal_donor WHERE kegiatan_id=k.id) sampai FROM kegiatan_donor k WHERE k.id=?",[$id])->fetch();
  return $k?:null;
 }
 // Ringkasan per jadwal dari data aktual (kunjungan tidak valid tidak dihitung). "Tidak hadir" = masih terdaftar padahal jadwal sudah lewat.
 public static function ringkasan(int $id):array{
  $lewat=self::sqlJadwalLewat('j');
  return q("SELECT j.id,j.tanggal,j.jam_mulai,j.jam_selesai,j.kuota,j.pendaftaran_dibuka,l.nama_lokasi,$lewat lewat,
    COALESCE(SUM(r.status<>'batal'),0) terisi,COALESCE(SUM(r.status='terdaftar' AND NOT $lewat),0) terdaftar,
    COALESCE(SUM(r.status IN ('hadir','layak')),0) berjalan,COALESCE(SUM(r.status='berhasil'),0) berhasil,
    COALESCE(SUM(r.status IN ('ditunda','tidak_memenuhi_syarat')),0) tidak_lolos,COALESCE(SUM(r.status='batal'),0) batal,
    COALESCE(SUM(r.status='terdaftar' AND $lewat),0) tidak_hadir
    FROM jadwal_donor j JOIN lokasi_donor l ON l.id=j.lokasi_id LEFT JOIN riwayat_donor r ON r.jadwal_id=j.id AND r.tidak_valid_pada IS NULL
    WHERE j.kegiatan_id=? GROUP BY j.id,j.tanggal,j.jam_mulai,j.jam_selesai,j.kuota,j.pendaftaran_dibuka,l.nama_lokasi ORDER BY j.tanggal,j.jam_mulai",[$id])->fetchAll();
 }
 private static function bersihkan(array $in):array{
  $d=[];foreach(self::KOLOM as $c)$d[$c]=trim((string)($in[$c]??''));
  if($d['nama']==='')self::salah('Nama kegiatan wajib diisi.');
  if(preg_match('/^.{151}/su',$d['nama'])||preg_match('/^.{151}/su',$d['penyelenggara']))self::salah('Nama kegiatan dan penyelenggara maksimal 150 karakter.');
  if(preg_match('/^.{101}/su',$d['kontak_nama']))self::salah('Nama kontak maksimal 100 karakter.');
  if($d['kontak_telepon']!==''&&!preg_match('/^[0-9+\- ]{6,20}$/',$d['kontak_telepon']))self::salah('Telepon kontak tidak valid.');
  if($d['kontak_email']!==''&&!filter_var($d['kontak_email'],FILTER_VALIDATE_EMAIL))self::salah('Email kontak tidak valid.');
  if($d['target_peserta']!==''&&(!ctype_digit($d['target_peserta'])||(int)$d['target_peserta']<1||(int)$d['target_peserta']>100000))self::salah('Target peserta harus angka 1–100000 atau dikosongkan.');
  foreach($d as $k=>$v)if($v==='')$d[$k]=null;
  if($d['target_peserta']!==null)$d['target_peserta']=(int)$d['target_peserta'];
  return $d;
 }
 public static function simpan(?int $id,array $in):int{
  wajibDi(boleh('kegiatan.kelola'),'Hanya admin yang dapat mengelola kegiatan.');
  $d=self::bersihkan($in);
  return trx(function() use($id,$d){
   global $pdo;
   if($id){
    $lama=q("SELECT * FROM kegiatan_donor WHERE id=? FOR UPDATE",[$id])->fetch();
    if(!$lama)self::salah('Kegiatan tidak ditemukan.');
    if(!self::aktif($lama['status']))self::salah('Kegiatan yang sudah selesai atau dibatalkan tidak bisa diubah.');
    q("UPDATE kegiatan_donor SET ".implode('=?,',self::KOLOM)."=? WHERE id=?",array_merge(array_values($d),[$id]));
    if($b=Log::beda($lama,$d,self::KOLOM))Log::aktivitas('kegiatan.ubah','kegiatan',$id,"Kegiatan #$id diubah",$b);
    return $id;
   }
   q("INSERT INTO kegiatan_donor(".implode(',',self::KOLOM).",status,dibuat_oleh,dibuat_pada) VALUES(".implode(',',array_fill(0,count(self::KOLOM),'?')).",'draft',?,NOW())",array_merge(array_values($d),[(int)user()['id']]));
   $nid=(int)$pdo->lastInsertId();
   Log::aktivitas('kegiatan.tambah','kegiatan',$nid,"Kegiatan \"".potong($d['nama'],80)."\" dibuat (draft)");
   return $nid;
  });
 }
 // Poster: hanya JPG/PNG/WebP <= 2 MB, jenis dicek dari ISI file, nama acak, ekstensi dari daftar putih
 public static function simpanPoster(int $id,array $f):void{
  wajibDi(boleh('kegiatan.kelola'),'Hanya admin yang dapat mengelola kegiatan.');
  $k=q("SELECT status,poster FROM kegiatan_donor WHERE id=?",[$id])->fetch();
  if(!$k)self::salah('Kegiatan tidak ditemukan.');
  if(!self::aktif($k['status']))self::salah('Kegiatan yang sudah selesai atau dibatalkan tidak bisa diubah.');
  if(($f['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)self::salah(in_array($f['error']??0,[UPLOAD_ERR_INI_SIZE,UPLOAD_ERR_FORM_SIZE])?'Ukuran poster maksimal 2 MB.':'Poster gagal diunggah.');
  if(!is_uploaded_file($f['tmp_name']))self::salah('Poster gagal diunggah.');
  if($f['size']>self::POSTER_MAKS)self::salah('Ukuran poster maksimal 2 MB.');
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  if(!isset(self::POSTER_JENIS[$mime])||!@getimagesize($f['tmp_name']))self::salah('Poster harus berupa gambar JPG, PNG, atau WebP.');
  $dir=self::folderPoster();if(!is_dir($dir)&&!mkdir($dir,0755,true))self::salah('Folder poster tidak bisa dibuat.');
  $nama=bin2hex(random_bytes(16)).'.'.self::POSTER_JENIS[$mime];
  if(!move_uploaded_file($f['tmp_name'],$dir.$nama))self::salah('Poster gagal disimpan.');
  q("UPDATE kegiatan_donor SET poster=? WHERE id=?",[$nama,$id]);
  if($k['poster']&&preg_match('/^[0-9a-f]{32}\.(jpg|png|webp)$/',$k['poster']))@unlink($dir.$k['poster']);
  Log::aktivitas('kegiatan.poster','kegiatan',$id,"Poster kegiatan #$id ".($k['poster']?'diganti':'diunggah'));
 }
 public static function hapusPoster(int $id):void{
  wajibDi(boleh('kegiatan.kelola'),'Hanya admin yang dapat mengelola kegiatan.');
  $k=q("SELECT status,poster FROM kegiatan_donor WHERE id=?",[$id])->fetch();
  if(!$k||!$k['poster'])self::salah('Kegiatan ini tidak punya poster.');
  if(!self::aktif($k['status']))self::salah('Kegiatan yang sudah selesai atau dibatalkan tidak bisa diubah.');
  q("UPDATE kegiatan_donor SET poster=NULL WHERE id=?",[$id]);
  if(preg_match('/^[0-9a-f]{32}\.(jpg|png|webp)$/',$k['poster']))@unlink(self::folderPoster().$k['poster']);
  Log::aktivitas('kegiatan.poster','kegiatan',$id,"Poster kegiatan #$id dihapus");
 }
 // Syarat tiap aksi status untuk kegiatan $k: [aksi => '' (boleh) | alasan tidak boleh].
 // Dipakai halaman (tampilkan/nonaktifkan tombol) DAN server (dicek ulang di dalam transaksi) -> logika tidak ganda.
 public static function syarat(array $k):array{
  $id=(int)$k['id'];$lewat=self::sqlJadwalLewat('j');
  $jml=(int)q("SELECT COUNT(*) FROM jadwal_donor WHERE kegiatan_id=?",[$id])->fetchColumn();
  $belum=(int)q("SELECT COUNT(*) FROM jadwal_donor j WHERE j.kegiatan_id=? AND NOT $lewat",[$id])->fetchColumn();
  $berjalan=(int)q("SELECT COUNT(*) FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE j.kegiatan_id=? AND r.status IN ('hadir','layak') AND r.tidak_valid_pada IS NULL",[$id])->fetchColumn();
  $pendaftar=(int)q("SELECT COUNT(*) FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE j.kegiatan_id=? AND r.status<>'batal' AND r.tidak_valid_pada IS NULL",[$id])->fetchColumn();
  $pernah=(int)q("SELECT COUNT(*) FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE j.kegiatan_id=?",[$id])->fetchColumn();
  $tugas=(int)q("SELECT COUNT(*) FROM penugasan_petugas WHERE kegiatan_id=?",[$id])->fetchColumn();
  $st=$k['status'];$r=[];
  $r['publikasi']=$st!=='draft'?'Hanya kegiatan draft yang bisa dipublikasikan.':(trim((string)$k['deskripsi'])===''?'Lengkapi deskripsi kegiatan sebelum dipublikasikan.':(!$belum?'Tambahkan minimal satu jadwal yang belum lewat sebelum dipublikasikan.':''));
  $r['tarik']=$st!=='dipublikasikan'?'Hanya kegiatan yang dipublikasikan yang bisa ditarik.':($pendaftar?'Kegiatan sudah punya pendaftar, tidak bisa ditarik ke draft. Gunakan Batalkan bila kegiatan tidak jadi dilaksanakan.':'');
  $r['tutup']=$st!=='dipublikasikan'?'Hanya kegiatan yang dipublikasikan yang bisa ditutup sebagai selesai.':(!$jml?'Kegiatan tanpa jadwal tidak bisa ditutup sebagai selesai.':($belum?"Masih ada $belum jadwal yang belum terlaksana. Kegiatan hanya bisa ditutup setelah seluruh jadwal lewat. Bila jadwal tersebut tidak jadi dilaksanakan, gunakan Batalkan.":($berjalan?"Masih ada $berjalan kunjungan hadir/layak yang belum diselesaikan petugas pemeriksaan.":'')));
  $r['batal']=!self::aktif($st)?'Kegiatan ini sudah selesai atau dibatalkan.':($berjalan?"Masih ada $berjalan kunjungan hadir/layak. Selesaikan pemeriksaannya dulu sebelum membatalkan kegiatan.":'');
  $r['hapus']=$st!=='draft'?'Hanya kegiatan draft yang bisa dihapus. Gunakan Batalkan untuk kegiatan lain.':($pernah?'Kegiatan sudah pernah punya pendaftar, tidak bisa dihapus. Gunakan Batalkan.':($tugas?'Kegiatan sudah punya riwayat penugasan petugas, tidak bisa dihapus. Gunakan Batalkan.':''));
  return $r;
 }
 // Perpindahan status (hanya admin): publikasi, tarik, tutup (selesai), batal. Semua dalam satu transaksi.
 public static function ubahStatus(int $id,string $aksi,string $alasan=''):string{
  wajibDi(boleh('kegiatan.kelola'),'Hanya admin yang dapat mengelola kegiatan.');
  if(!in_array($aksi,['publikasi','tarik','tutup','batal'],true))self::salah('Aksi tidak dikenal.');
  return trx(function() use($id,$aksi,$alasan){
   $k=q("SELECT * FROM kegiatan_donor WHERE id=? FOR UPDATE",[$id])->fetch();
   if(!$k)self::salah('Kegiatan tidak ditemukan.');
   q("SELECT id FROM jadwal_donor WHERE kegiatan_id=? FOR UPDATE",[$id])->fetchAll(); // kunci jadwal: tidak ada pendaftaran baru selama proses
   if($t=self::syarat($k)[$aksi])self::salah($t);
   $lewat=self::sqlJadwalLewat('j');
   switch($aksi){
    case 'publikasi':
     q("UPDATE kegiatan_donor SET status='dipublikasikan',dipublikasikan_pada=NOW() WHERE id=?",[$id]);
     Log::aktivitas('kegiatan.publikasi','kegiatan',$id,"Kegiatan #$id dipublikasikan",['status'=>['dari'=>'draft','ke'=>'dipublikasikan']]);
     return 'Kegiatan dipublikasikan dan kini terlihat oleh publik.';
    case 'tarik':
     q("UPDATE kegiatan_donor SET status='draft' WHERE id=?",[$id]);
     Log::aktivitas('kegiatan.tarik','kegiatan',$id,"Publikasi kegiatan #$id ditarik",['status'=>['dari'=>'dipublikasikan','ke'=>'draft']]);
     return 'Publikasi ditarik. Kegiatan kembali menjadi draft.';
    case 'tutup':
     q("UPDATE kegiatan_donor SET status='selesai',ditutup_pada=NOW() WHERE id=?",[$id]);
     Log::aktivitas('kegiatan.tutup','kegiatan',$id,"Kegiatan #$id ditutup (selesai)",['status'=>['dari'=>'dipublikasikan','ke'=>'selesai']]);
     return 'Kegiatan ditutup sebagai selesai.';
    default: // batal
     $alasan=trim($alasan);
     if(!preg_match('/^.{5,}/su',$alasan))self::salah('Alasan pembatalan wajib diisi (minimal 5 karakter).');
     if(preg_match('/^.{256}/su',$alasan))self::salah('Alasan maksimal 255 karakter.');
     // Hanya pendaftar TERDAFTAR pada jadwal yang BELUM berakhir yang dibatalkan. Riwayat berhasil/ditunda/tidak memenuhi
     // syarat dan pendaftar tidak hadir pada jadwal yang sudah lewat tidak disentuh.
     $rs=q("SELECT r.id FROM riwayat_donor r JOIN jadwal_donor j ON j.id=r.jadwal_id WHERE j.kegiatan_id=? AND r.status='terdaftar' AND r.tidak_valid_pada IS NULL AND NOT $lewat ORDER BY r.id FOR UPDATE",[$id])->fetchAll(PDO::FETCH_COLUMN);
     $ket='Kegiatan dibatalkan: '.$alasan;
     foreach($rs as $rid){
      q("UPDATE riwayat_donor SET status='batal',catatan=? WHERE id=? AND status='terdaftar'",[potong($ket,250),$rid]);
      Log::status((int)$rid,'status','terdaftar','batal',$ket);
     }
     q("UPDATE kegiatan_donor SET status='dibatalkan',alasan_batal=?,dibatalkan_pada=NOW() WHERE id=?",[$alasan,$id]);
     Log::aktivitas('kegiatan.batal','kegiatan',$id,"Kegiatan #$id dibatalkan; ".count($rs)." pendaftaran ikut dibatalkan. Alasan: ".potong($alasan,120),['status'=>['dari'=>$k['status'],'ke'=>'dibatalkan']]);
     return 'Kegiatan dibatalkan. '.count($rs).' pendaftaran ikut dibatalkan.';
   }
  });
 }
 // Draft yang belum pernah punya kunjungan maupun penugasan boleh dihapus (beserta jadwalnya). Selain itu: Batalkan.
 public static function hapusDraft(int $id):void{
  wajibDi(boleh('kegiatan.kelola'),'Hanya admin yang dapat mengelola kegiatan.');
  trx(function() use($id){
   $k=q("SELECT * FROM kegiatan_donor WHERE id=? FOR UPDATE",[$id])->fetch();
   if(!$k)self::salah('Kegiatan tidak ditemukan.');
   if($t=self::syarat($k)['hapus'])self::salah($t);
   $nj=q("DELETE FROM jadwal_donor WHERE kegiatan_id=?",[$id])->rowCount();
   q("DELETE FROM kegiatan_donor WHERE id=?",[$id]);
   if($k['poster']&&preg_match('/^[0-9a-f]{32}\.(jpg|png|webp)$/',$k['poster']))@unlink(self::folderPoster().$k['poster']);
   Log::aktivitas('kegiatan.hapus','kegiatan',$id,"Kegiatan draft \"".potong($k['nama'],80)."\" dihapus beserta $nj jadwal");
  });
 }
}

class Jadwal{
 private static function salah(string $m){throw new InvalidArgumentException($m);}
 // Kegiatan yang boleh dipakai pengguna untuk MEMBUAT jadwal: aktif + (admin, atau penugasan seluruh kegiatan)
 public static function pilihanKegiatan():array{
  $rows=q("SELECT id,nama,status FROM kegiatan_donor WHERE status IN ('draft','dipublikasikan') ORDER BY nama")->fetchAll();
  $o=[];foreach($rows as $r)if(Penugasan::boleh('jadwal.kelola',(int)$r['id']))$o[$r['id']]=$r['nama'].($r['status']==='draft'?' (draft)':'');
  return $o;
 }
 public static function simpan(?int $id,array $in):void{
  trx(function() use($id,$in){
   global $pdo;
   $kg=(int)($in['kegiatan_id']??0);
   $lokasi=(int)($in['lokasi_id']??0);$tgl=trim($in['tanggal']??'');$mulai=trim($in['jam_mulai']??'');$selesai=trim($in['jam_selesai']??'');$kuota=(int)($in['kuota']??0);
   $k=q("SELECT id,status FROM kegiatan_donor WHERE id=? FOR UPDATE",[$kg])->fetch();
   if(!$k)self::salah('Pilih kegiatan.');
   if(!Kegiatan::aktif($k['status']))self::salah('Kegiatan yang sudah selesai atau dibatalkan tidak bisa diberi/diubah jadwalnya.');
   if(!q("SELECT 1 FROM lokasi_donor WHERE id=?",[$lokasi])->fetch())self::salah('Pilih lokasi.');
   $dt=DateTime::createFromFormat('Y-m-d',$tgl);if(!$dt||$dt->format('Y-m-d')!==$tgl)self::salah('Tanggal tidak valid.');
   if(!preg_match('/^[0-9]{2}:[0-9]{2}$/',$mulai)||!preg_match('/^[0-9]{2}:[0-9]{2}$/',$selesai))self::salah('Jam mulai/selesai tidak valid.');
   if($selesai<=$mulai)self::salah('Jam selesai harus setelah jam mulai.');
   if($kuota<1||$kuota>9999)self::salah('Kuota minimal 1.');
   $baru=['kegiatan_id'=>$kg,'lokasi_id'=>$lokasi,'tanggal'=>$tgl,'jam_mulai'=>$mulai,'jam_selesai'=>$selesai,'kuota'=>$kuota];
   if($id){
    $lama=q("SELECT j.*,k.status status_kegiatan FROM jadwal_donor j JOIN kegiatan_donor k ON k.id=j.kegiatan_id WHERE j.id=? FOR UPDATE",[$id])->fetch();
    if(!$lama)self::salah('Jadwal tidak ditemukan.');
    wajibDi(Penugasan::boleh('jadwal.kelola',(int)$lama['kegiatan_id'],$id));
    if(!Kegiatan::aktif($lama['status_kegiatan']))self::salah('Jadwal pada kegiatan yang sudah selesai atau dibatalkan tidak bisa diubah.');
    $n=Pendaftaran::terisi($id);$pernah=(int)q("SELECT COUNT(*) FROM riwayat_donor WHERE jadwal_id=?",[$id])->fetchColumn();
    if($kg!==(int)$lama['kegiatan_id']){
     if($pernah)self::salah('Jadwal yang sudah punya pendaftar tidak bisa dipindah ke kegiatan lain.');
     wajibDi(Penugasan::boleh('jadwal.kelola',$kg),'Anda tidak ditugaskan pada kegiatan tujuan.');
    }
    if($n&&($lama['tanggal']!==$tgl||(int)$lama['lokasi_id']!==$lokasi))self::salah("Jadwal sudah punya $n pendaftar, tanggal dan lokasi tidak bisa diubah. Buat jadwal baru bila perlu.");
    if($kuota<$n)self::salah("Kuota tidak boleh di bawah jumlah pendaftar ($n).");
    q("UPDATE jadwal_donor SET kegiatan_id=?,lokasi_id=?,tanggal=?,jam_mulai=?,jam_selesai=?,kuota=? WHERE id=?",[$kg,$lokasi,$tgl,$mulai,$selesai,$kuota,$id]);
    $lama['jam_mulai']=jam($lama['jam_mulai']);$lama['jam_selesai']=jam($lama['jam_selesai']);
    if($b=Log::beda($lama,$baru,array_keys($baru)))Log::aktivitas('jadwal.ubah','jadwal',$id,"Jadwal #$id diubah",$b);
   }else{
    wajibDi(Penugasan::boleh('jadwal.kelola',$kg),'Membuat jadwal baru membutuhkan penugasan pada seluruh kegiatan ini.');
    if($tgl<hariIni())self::salah('Tanggal jadwal baru tidak boleh di masa lalu.');
    q("INSERT INTO jadwal_donor(kegiatan_id,lokasi_id,tanggal,jam_mulai,jam_selesai,kuota) VALUES(?,?,?,?,?,?)",[$kg,$lokasi,$tgl,$mulai,$selesai,$kuota]);
    $nid=$pdo->lastInsertId();Log::aktivitas('jadwal.tambah','jadwal',$nid,"Jadwal #$nid dibuat untuk kegiatan #$kg",Log::beda([],$baru,array_keys($baru)));
   }
  });
 }
 public static function aturPendaftaran(int $id,bool $buka):void{
  trx(function() use($id,$buka){
   $j=q("SELECT j.*,k.status status_kegiatan FROM jadwal_donor j JOIN kegiatan_donor k ON k.id=j.kegiatan_id WHERE j.id=? FOR UPDATE",[$id])->fetch();
   if(!$j)self::salah('Jadwal tidak ditemukan.');
   wajibDi(Penugasan::boleh('jadwal.kelola',(int)$j['kegiatan_id'],$id));
   if(!Kegiatan::aktif($j['status_kegiatan']))self::salah('Jadwal pada kegiatan yang sudah selesai atau dibatalkan tidak bisa diubah.');
   if((int)$j['pendaftaran_dibuka']===(int)$buka)return;
   q("UPDATE jadwal_donor SET pendaftaran_dibuka=? WHERE id=?",[(int)$buka,$id]);
   Log::aktivitas('jadwal.pendaftaran','jadwal',$id,"Pendaftaran online jadwal #$id ".($buka?'dibuka':'ditutup'),['pendaftaran_dibuka'=>['dari'=>$buka?'0':'1','ke'=>$buka?'1':'0']]);
  });
 }
 public static function hapus(int $id):void{
  $j=q("SELECT j.tanggal,j.kegiatan_id,k.status status_kegiatan FROM jadwal_donor j JOIN kegiatan_donor k ON k.id=j.kegiatan_id WHERE j.id=?",[$id])->fetch();
  if(!$j)self::salah('Jadwal tidak ditemukan.');
  wajibDi(Penugasan::boleh('jadwal.kelola',(int)$j['kegiatan_id'],$id));
  if(!Kegiatan::aktif($j['status_kegiatan']))self::salah('Jadwal pada kegiatan yang sudah selesai atau dibatalkan tidak bisa dihapus.');
  if(q("SELECT COUNT(*) FROM riwayat_donor WHERE jadwal_id=?",[$id])->fetchColumn())self::salah('Jadwal sudah punya pendaftar (termasuk yang batal), tidak bisa dihapus.');
  if(q("SELECT COUNT(*) FROM penugasan_petugas WHERE jadwal_id=?",[$id])->fetchColumn())self::salah('Jadwal ini punya riwayat penugasan per sesi, tidak bisa dihapus.');
  q("DELETE FROM jadwal_donor WHERE id=?",[$id]);
  Log::aktivitas('jadwal.hapus','jadwal',$id,"Jadwal #$id ({$j['tanggal']}) dihapus dari kegiatan #{$j['kegiatan_id']}");
 }
}

// Lokasi = data bersama (bisa dipakai beberapa kegiatan). Petugas registrasi boleh menambah; boleh mengubah bila
// lokasi belum dipakai jadwal, atau SEMUA jadwal pemakainya ada di kegiatan tugasnya. Hapus hanya bila tidak dipakai sama sekali.
class Lokasi{
 private static function salah(string $m){throw new InvalidArgumentException($m);}
 public static function bolehUbah(int $id):bool{
  if(!boleh('lokasi.kelola'))return false;
  [$c,$p]=Penugasan::cakupan('lokasi.kelola','j');
  return !q("SELECT 1 FROM jadwal_donor j WHERE j.lokasi_id=? AND NOT ($c) LIMIT 1",array_merge([$id],$p))->fetch();
 }
 public static function dipakai(int $id):bool{
  return (bool)(q("SELECT COUNT(*) FROM jadwal_donor WHERE lokasi_id=?",[$id])->fetchColumn()||q("SELECT COUNT(*) FROM riwayat_donor WHERE lokasi_id=?",[$id])->fetchColumn());
 }
 public static function simpan(?int $id,array $in):void{
  $nama=trim($in['nama_lokasi']??'');$kab=(int)($in['kabupaten_id']??0);$alamat=trim($in['alamat']??'');
  if($nama==='')self::salah('Nama lokasi wajib diisi.');
  if(preg_match('/^.{101}/su',$nama))self::salah('Nama lokasi maksimal 100 karakter.');
  if(!q("SELECT 1 FROM kabupaten WHERE id=?",[$kab])->fetch())self::salah('Pilih provinsi dan kabupaten/kota.');
  if($id){
   $lama=q("SELECT nama_lokasi,alamat,kabupaten_id FROM lokasi_donor WHERE id=?",[$id])->fetch();
   if(!$lama)self::salah('Lokasi tidak ditemukan.');
   wajibDi(self::bolehUbah($id),'Lokasi ini dipakai jadwal pada kegiatan yang bukan penugasan Anda.');
   q("UPDATE lokasi_donor SET nama_lokasi=?,alamat=?,kabupaten_id=? WHERE id=?",[$nama,$alamat,$kab,$id]);
   if($b=Log::beda($lama,['nama_lokasi'=>$nama,'alamat'=>$alamat,'kabupaten_id'=>$kab],['nama_lokasi','alamat','kabupaten_id']))Log::aktivitas('lokasi.ubah','lokasi',$id,"Lokasi #$id diubah",$b);
  }else{
   global $pdo;q("INSERT INTO lokasi_donor(nama_lokasi,alamat,kabupaten_id) VALUES(?,?,?)",[$nama,$alamat,$kab]);
   Log::aktivitas('lokasi.tambah','lokasi',$pdo->lastInsertId(),"Lokasi $nama ditambahkan");
  }
 }
 // Berlaku untuk semua peran termasuk admin: lokasi yang masih direferensikan tidak boleh dihapus
 public static function hapus(int $id):void{
  if(self::dipakai($id))self::salah('Lokasi masih dipakai jadwal atau riwayat donor, tidak bisa dihapus.');
  $n=q("SELECT nama_lokasi FROM lokasi_donor WHERE id=?",[$id])->fetchColumn();
  if($n===false)self::salah('Lokasi tidak ditemukan.');
  q("DELETE FROM lokasi_donor WHERE id=?",[$id]);
  Log::aktivitas('lokasi.hapus','lokasi',$id,"Lokasi $n dihapus");
 }
}

// Simpan data pendonor. Dipakai petugas (simpan) dan pendonor sendiri (simpanProfil)
class DataPendonor{
 const KOLOM=['nama','nik','jk','tgl_lahir','golongan_darah','rhesus','telepon','alamat','kabupaten_id'];
 private static function salah(string $m){throw new InvalidArgumentException($m);}
 public static function bersihkan(array $in):array{
  $d=[];foreach(self::KOLOM as $k)$d[$k]=trim((string)($in[$k]??''));
  foreach(['golongan_darah','rhesus','kabupaten_id'] as $k)if($d[$k]==='')$d[$k]=null; // kosong = "belum tahu"
  return $d;
 }
 public static function validasi(array $d,?int $id):void{
  if($d['nama']==='')self::salah('Nama wajib diisi.');
  if(!preg_match('/^[0-9]{16}$/',$d['nik'])) self::salah('NIK harus 16 digit angka.');
  if(!in_array($d['jk'],['L','P']))self::salah('Pilih jenis kelamin.');
  $t=DateTime::createFromFormat('Y-m-d',$d['tgl_lahir']);
  if(!$t||$t->format('Y-m-d')!==$d['tgl_lahir']||$d['tgl_lahir']>hariIni())self::salah('Tanggal lahir tidak valid.');
  if($d['golongan_darah']!==null&&!in_array($d['golongan_darah'],['A','B','AB','O']))self::salah('Golongan darah tidak valid.');
  if($d['rhesus']!==null&&!in_array($d['rhesus'],['+','-']))self::salah('Rhesus tidak valid.');
  if(($d['golongan_darah']===null)!==($d['rhesus']===null))self::salah('Isi golongan darah dan rhesus sekaligus, atau pilih "Belum tahu" untuk keduanya.');
  if($d['telepon']!==''&&!preg_match('/^[0-9+\- ]{6,20}$/',$d['telepon']))self::salah('Nomor telepon tidak valid.');
  if($d['kabupaten_id']===null||!q("SELECT 1 FROM kabupaten WHERE id=?",[$d['kabupaten_id']])->fetch())self::salah('Pilih provinsi dan kabupaten/kota.');
  if(q("SELECT COUNT(*) FROM pendonor WHERE nik=? AND id<>?",[$d['nik'],$id??0])->fetchColumn())self::salah('NIK sudah terdaftar.');
 }
 // Oleh petugas/admin. Mengembalikan id pendonor. Email+password (opsional) membuat akun login sekaligus.
 public static function simpan(array $in,?int $id=null,string $email='',string $pass=''):int{
  $d=self::bersihkan($in);
  $userId=($in['user_id']??'')?:null;
  self::validasi($d,$id);
  if($userId&&q("SELECT COUNT(*) FROM pendonor WHERE user_id=? AND id<>?",[$userId,$id??0])->fetchColumn())self::salah('Akun itu sudah dipakai pendonor lain.');
  if($email!==''||$pass!==''){
   if($userId)self::salah('Pilih akun yang ada ATAU buat akun baru, jangan keduanya.');
   if(!filter_var($email,FILTER_VALIDATE_EMAIL))self::salah('Email tidak valid.');
   if(strlen($pass)<6)self::salah('Password minimal 6 karakter.');
   if(q("SELECT COUNT(*) FROM users WHERE email=?",[$email])->fetchColumn())self::salah('Email sudah dipakai.');
  }
  return trx(function() use($d,$id,$userId,$email,$pass){ // akun & data pendonor harus berhasil dua-duanya
   global $pdo;
   if($email!==''){
    q("INSERT INTO users(nama,email,password,role) VALUES(?,?,?,'pendonor')",[$d['nama'],$email,password_hash($pass,PASSWORD_DEFAULT)]);
    $userId=$pdo->lastInsertId();
    Log::aktivitas('akun.tambah','users',$userId,"Akun pendonor $email dibuat petugas");
   }
   $v=array_values($d);$v[]=$userId;
   if($id){
    $lama=q("SELECT * FROM pendonor WHERE id=?",[$id])->fetch()?:[];
    $v[]=$id;q("UPDATE pendonor SET ".implode('=?,',self::KOLOM)."=?,user_id=? WHERE id=?",$v);
    if($b=Log::beda($lama,$d+['user_id'=>$userId],array_merge(self::KOLOM,['user_id'])))Log::aktivitas('pendonor.ubah','pendonor',$id,'Data pendonor '.samarNik($d['nik']).' diubah',$b);
    return $id;
   }
   q("INSERT INTO pendonor(".implode(',',self::KOLOM).",user_id) VALUES(".implode(',',array_fill(0,count(self::KOLOM)+1,'?')).")",$v);
   $nid=(int)$pdo->lastInsertId();
   Log::aktivitas('pendonor.tambah','pendonor',$nid,'Pendonor baru '.samarNik($d['nik']).' ditambahkan');
   return $nid;
  });
 }
 // Oleh pendonor sendiri (register langkah 2 & ubah profil). Tidak ada fungsi hapus untuk pendonor: riwayatnya harus terjaga.
 public static function simpanProfil(int $userId,array $in):bool{ // true = pertama kali dilengkapi
  return trx(function() use($userId,$in){
   global $pdo;
   $lama=q("SELECT * FROM pendonor WHERE user_id=? FOR UPDATE",[$userId])->fetch()?:null;
   $d=self::bersihkan($in);
   self::validasi($d,$lama?(int)$lama['id']:null);
   $v=array_values($d);$v[]=$userId;
   if($lama){
    $v[]=$lama['id'];q("UPDATE pendonor SET ".implode('=?,',self::KOLOM)."=?,user_id=? WHERE id=?",$v);
    if($b=Log::beda($lama,$d,self::KOLOM))Log::aktivitas('pendonor.ubah','pendonor',$lama['id'],'Profil diubah oleh pendonor',$b);
   }else{
    q("INSERT INTO pendonor(".implode(',',self::KOLOM).",user_id) VALUES(".implode(',',array_fill(0,count(self::KOLOM)+1,'?')).")",$v);
    Log::aktivitas('pendonor.profil_lengkap','pendonor',$pdo->lastInsertId(),'Profil pendonor dilengkapi ('.samarNik($d['nik']).')');
   }
   q("UPDATE users SET nama=? WHERE id=?",[$d['nama'],$userId]);
   $_SESSION['user']['nama']=$d['nama'];
   return !$lama;
  });
 }
 // Hanya pendonor tanpa riwayat kunjungan (mis. salah input) yang boleh dihapus. Selebihnya dijaga RESTRICT.
 public static function hapus(int $id):void{
  trx(function() use($id){
   $p=q("SELECT * FROM pendonor WHERE id=? FOR UPDATE",[$id])->fetch();
   if(!$p)self::salah('Pendonor tidak ditemukan.');
   if(q("SELECT COUNT(*) FROM riwayat_donor WHERE pendonor_id=?",[$id])->fetchColumn())
    self::salah('Pendonor ini sudah punya riwayat kunjungan sehingga tidak bisa dihapus (jejak audit). Jika akunnya tidak boleh dipakai lagi, nonaktifkan akunnya di menu Akun.');
   q("DELETE FROM pendonor WHERE id=?",[$id]);
   Log::aktivitas('pendonor.hapus','pendonor',$id,'Pendonor '.samarNik($p['nik']).' dihapus (tanpa riwayat)');
  });
 }
}

// ===================== Algoritma pencarian dan pengurutan (halaman Ingin Donor) =====================

// Linear Search: memeriksa data satu per satu dari awal sampai akhir, lalu mengumpulkan semua yang cocok.
// Waktu O(n) pada semua kondisi, karena seluruh data tetap diperiksa walau sudah ada yang ketemu.
class LinearSearch{
 private int $pemeriksaan=0;
 private float $waktuMs=0.0;
 // $kolom: kolom yang dicocokkan dengan kata kunci (sebagian teks, huruf besar/kecil dianggap sama)
 // $filter: ['kolom'=>nilai] yang harus sama persis; nilai kosong berarti tidak disaring
 public function cari(array $data,string $kata,array $kolom,array $filter=[]):array{
  $this->pemeriksaan=0;$mulai=microtime(true);
  $kata=strtolower($kata);$hasil=[];
  foreach($data as $baris){
   $this->pemeriksaan++;
   if($this->cocokKata($baris,$kata,$kolom)&&$this->cocokFilter($baris,$filter))$hasil[]=$baris;
  }
  $this->waktuMs=(microtime(true)-$mulai)*1000;
  return $hasil;
 }
 private function cocokKata(array $baris,string $kata,array $kolom):bool{
  if($kata==='')return true;
  foreach($kolom as $k)if(strpos(strtolower((string)$baris[$k]),$kata)!==false)return true;
  return false;
 }
 private function cocokFilter(array $baris,array $filter):bool{
  foreach($filter as $k=>$nilai)if($nilai&&(string)$baris[$k]!==(string)$nilai)return false;
  return true;
 }
 public function pemeriksaan():int{return $this->pemeriksaan;}
 public function waktuMs():float{return $this->waktuMs;}
}

// Merge Sort: data dibelah dua sampai tersisa satu, lalu digabung lagi sambil diurutkan.
// Waktu O(n log n) pada semua kondisi, ruang tambahan O(n). Stabil: data yang nilainya sama tidak bertukar urutan.
class MergeSort{
 private int $perbandingan=0;
 private float $waktuMs=0.0;
 // $banding($a,$b): hasil <= 0 berarti $a di depan $b
 public function urutkan(array $data,callable $banding):array{
  $this->perbandingan=0;$mulai=microtime(true);
  $hasil=$this->belah(array_values($data),$banding);
  $this->waktuMs=(microtime(true)-$mulai)*1000;
  return $hasil;
 }
 private function belah(array $data,callable $banding):array{
  $n=count($data);
  if($n<=1)return $data;
  $tengah=intdiv($n,2);
  $kiri=$this->belah(array_slice($data,0,$tengah),$banding);
  $kanan=$this->belah(array_slice($data,$tengah),$banding);
  return $this->gabung($kiri,$kanan,$banding);
 }
 private function gabung(array $kiri,array $kanan,callable $banding):array{
  $hasil=[];$i=0;$j=0;$nKiri=count($kiri);$nKanan=count($kanan);
  while($i<$nKiri&&$j<$nKanan){
   $this->perbandingan++;
   if($banding($kiri[$i],$kanan[$j])<=0)$hasil[]=$kiri[$i++];
   else $hasil[]=$kanan[$j++];
  }
  while($i<$nKiri)$hasil[]=$kiri[$i++];
  while($j<$nKanan)$hasil[]=$kanan[$j++];
  return $hasil;
 }
 public function perbandingan():int{return $this->perbandingan;}
 public function waktuMs():float{return $this->waktuMs;}
}
