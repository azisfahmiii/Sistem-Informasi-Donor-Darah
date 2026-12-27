<?php require 'config.php'; wajibIzin('lokasi.kelola');
if(post()){
 coba(function(){ // Tahap 2: aturan di kelas Lokasi (ubah sesuai penugasan; hapus hanya bila tidak dipakai, termasuk admin)
  if(isset($_POST['hapus']))Lokasi::hapus((int)$_POST['hapus']);
  else Lokasi::simpan((int)($_POST['id']??0)?:null,$_POST);
 },isset($_POST['hapus'])?'Lokasi dihapus.':'Lokasi disimpan.');
 kembali('lokasi.php');
}
$e=isset($_GET['edit'])?q("SELECT * FROM lokasi_donor WHERE id=?",[$_GET['edit']])->fetch():[];
if($e)wajibDi(Lokasi::bolehUbah((int)$e['id']),'Lokasi ini dipakai jadwal pada kegiatan yang bukan penugasan Anda.');
$rows=q("SELECT l.*,k.nama kabupaten,p.nama provinsi,(SELECT COUNT(*) FROM jadwal_donor j WHERE j.lokasi_id=l.id) jml_jadwal FROM lokasi_donor l JOIN kabupaten k ON k.id=l.kabupaten_id JOIN provinsi p ON p.id=k.provinsi_id ORDER BY p.nama,k.nama,l.nama_lokasi")->fetchAll(); include 'header.php'; ?>
<div class="card"><b><?=$e?'Edit':'Tambah'?> Lokasi Donor</b><form method="post"><?=csrf()?><input type="hidden" name="id" value="<?=h($e['id']??'')?>"><input name="nama_lokasi" placeholder="Nama lokasi" required value="<?=h($e['nama_lokasi']??'')?>"><br><?=fieldWilayah(null,isset($e['kabupaten_id'])?(int)$e['kabupaten_id']:null)?><br><textarea name="alamat" placeholder="Alamat"><?=h($e['alamat']??'')?></textarea><br><button>Simpan</button><?php if($e)echo ' <a class="btn sec" href="lokasi.php">Batal</a>';?></form></div>
<div class="card wrap"><table><tr><th>Lokasi</th><th>Daerah</th><th>Alamat</th><th>Jadwal</th><th></th></tr><?php foreach($rows as $r):?><tr><td><?=h($r['nama_lokasi'])?></td><td><?=h($r['kabupaten'].', '.$r['provinsi'])?></td><td><?=h($r['alamat'])?></td><td><?=$r['jml_jadwal']?></td><td><?php if(Lokasi::bolehUbah((int)$r['id'])):?><a class="btn" href="?edit=<?=$r['id']?>">Edit</a><?php else:?><span class="muted" title="Dipakai jadwal kegiatan lain">Dipakai kegiatan lain</span><?php endif;?> <?php if(!Lokasi::dipakai((int)$r['id'])):?><form method="post" class="inline" onsubmit="return confirm('Hapus?')"><?=csrf()?><button name="hapus" value="<?=$r['id']?>">Hapus</button></form><?php endif;?></td></tr><?php endforeach;?></table></div>
<?php include 'footer.php'; ?>
