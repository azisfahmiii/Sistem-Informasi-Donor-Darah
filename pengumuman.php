<?php require 'config.php'; wajibIzin('pengumuman.kelola');
if(post()){
 coba(function(){
  if(isset($_POST['hapus'])){$i=(int)$_POST['hapus'];$jd=q("SELECT judul FROM pengumuman WHERE id=?",[$i])->fetchColumn();q("DELETE FROM pengumuman WHERE id=?",[$i]);Log::aktivitas('pengumuman.hapus','pengumuman',$i,potong("Pengumuman dihapus: $jd",250));return;}
  $j=trim($_POST['judul']??'');$i=trim($_POST['isi']??'');
  if($j===''||$i==='')throw new InvalidArgumentException('Judul dan isi pengumuman wajib diisi.');
  if(preg_match('/^.{151}/su',$j))throw new InvalidArgumentException('Judul maksimal 150 karakter.');
  if($pid=(int)($_POST['id']??0)){q("UPDATE pengumuman SET judul=?,isi=? WHERE id=?",[$j,$i,$pid]);Log::aktivitas('pengumuman.ubah','pengumuman',$pid,potong("Pengumuman diubah: $j",250));}
  else{global $pdo;q("INSERT INTO pengumuman(judul,isi) VALUES(?,?)",[$j,$i]);Log::aktivitas('pengumuman.tambah','pengumuman',$pdo->lastInsertId(),potong("Pengumuman dibuat: $j",250));}
 },isset($_POST['hapus'])?'Pengumuman dihapus.':'Pengumuman disimpan.');
 kembali('pengumuman.php');
}
$e=isset($_GET['edit'])?q("SELECT * FROM pengumuman WHERE id=?",[$_GET['edit']])->fetch():[];
$rows=q("SELECT * FROM pengumuman ORDER BY dibuat DESC,id DESC")->fetchAll();
include 'header.php'; ?>
<div class="card"><b><?=$e?'Edit':'Tambah'?> Pengumuman</b><p class="muted">Tampil di halaman home dan Beranda pendonor (3 terbaru).</p><form method="post"><?=csrf()?><input type="hidden" name="id" value="<?=h($e['id']??'')?>">
<input name="judul" placeholder="Judul" maxlength="150" required value="<?=h($e['judul']??'')?>"><br><textarea name="isi" placeholder="Isi pengumuman" required style="max-width:100%;width:100%;min-height:90px"><?=h($e['isi']??'')?></textarea><br><button>Simpan</button><?php if($e)echo ' <a class="btn sec" href="pengumuman.php">Batal</a>';?></form></div>
<div class="card wrap"><table><tr><th>Tanggal</th><th>Judul</th><th>Isi</th><th></th></tr>
<?php foreach($rows as $r):?><tr><td><?=tglid($r['dibuat'])?></td><td><?=h($r['judul'])?></td><td><?=nl2br(h($r['isi']))?></td><td><a class="btn" href="?edit=<?=$r['id']?>">Edit</a> <form method="post" class="inline" onsubmit="return confirm('Hapus pengumuman?')"><?=csrf()?><button name="hapus" value="<?=$r['id']?>">Hapus</button></form></td></tr><?php endforeach;?></table></div>
<?php include 'footer.php'; ?>
