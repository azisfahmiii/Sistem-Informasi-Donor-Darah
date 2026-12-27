<?php require 'config.php'; wajibIzin('wilayah.kelola');
if(post()){
 $a=$_POST['aksi']??'';$id=(int)($_POST['id']??0)?:null;
 coba(function() use($a,$id){
  switch($a){
   case 'prov_simpan':Wilayah::simpanProvinsi($id,$_POST['nama']??'');break;
   case 'prov_hapus':Wilayah::hapusProvinsi((int)$id);break;
   case 'kab_simpan':Wilayah::simpanKabupaten($id,(int)($_POST['provinsi_id']??0),$_POST['nama']??'');break;
   case 'kab_hapus':Wilayah::hapusKabupaten((int)$id);break;
  }
 },str_contains($a,'hapus')?'Data dihapus.':'Data disimpan.');
 kembali('wilayah.php');
}
$ep=isset($_GET['ep'])?q("SELECT * FROM provinsi WHERE id=?",[$_GET['ep']])->fetch():[];
$ek=isset($_GET['ek'])?q("SELECT * FROM kabupaten WHERE id=?",[$_GET['ek']])->fetch():[];
$prov=q("SELECT p.*,(SELECT COUNT(*) FROM kabupaten k WHERE k.provinsi_id=p.id) jml FROM provinsi p ORDER BY p.nama")->fetchAll();
$kab=q("SELECT k.*,p.nama provinsi FROM kabupaten k JOIN provinsi p ON p.id=k.provinsi_id ORDER BY p.nama,k.nama")->fetchAll();
include 'header.php'; ?>
<div class="card"><b><?=$ep?'Edit':'Tambah'?> Provinsi</b><form method="post"><?=csrf()?><input type="hidden" name="aksi" value="prov_simpan"><input type="hidden" name="id" value="<?=h($ep['id']??'')?>">
<input name="nama" placeholder="Nama provinsi" required value="<?=h($ep['nama']??'')?>"> <button>Simpan</button><?php if($ep)echo ' <a class="btn sec" href="wilayah.php">Batal</a>';?></form>
<div class="wrap"><table><tr><th>Provinsi</th><th>Jumlah kab/kota</th><th></th></tr>
<?php foreach($prov as $r):?><tr><td><?=h($r['nama'])?></td><td><?=$r['jml']?></td><td><a class="btn" href="?ep=<?=$r['id']?>">Edit</a> <form method="post" class="inline" onsubmit="return confirm('Hapus provinsi?')"><?=csrf()?><input type="hidden" name="aksi" value="prov_hapus"><input type="hidden" name="id" value="<?=$r['id']?>"><button>Hapus</button></form></td></tr><?php endforeach;?></table></div></div>
<div class="card"><b><?=$ek?'Edit':'Tambah'?> Kabupaten / Kota</b><form method="post"><?=csrf()?><input type="hidden" name="aksi" value="kab_simpan"><input type="hidden" name="id" value="<?=h($ek['id']??'')?>">
<select name="provinsi_id" required><option value="">— Pilih provinsi —</option><?=opt(array_column($prov,'nama','id'),$ek['provinsi_id']??'')?></select>
<input name="nama" placeholder="Nama kabupaten/kota" required value="<?=h($ek['nama']??'')?>"> <button>Simpan</button><?php if($ek)echo ' <a class="btn sec" href="wilayah.php">Batal</a>';?></form>
<div class="wrap"><table><tr><th>Provinsi</th><th>Kabupaten / Kota</th><th></th></tr>
<?php foreach($kab as $r):?><tr><td><?=h($r['provinsi'])?></td><td><?=h($r['nama'])?></td><td><a class="btn" href="?ek=<?=$r['id']?>">Edit</a> <form method="post" class="inline" onsubmit="return confirm('Hapus kabupaten/kota?')"><?=csrf()?><input type="hidden" name="aksi" value="kab_hapus"><input type="hidden" name="id" value="<?=$r['id']?>"><button>Hapus</button></form></td></tr><?php endforeach;?></table></div></div>
<?php include 'footer.php'; ?>
