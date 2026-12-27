<?php require 'config.php'; wajibIzin('akun.kelola');
if(post()){
 $id=(int)($_POST['id']??0)?:null;
 if(isset($_POST['nonaktif']))coba(fn()=>Akun::nonaktifkan((int)$_POST['nonaktif'],$_POST['alasan']??''),'Akun dinonaktifkan. Riwayatnya tetap tersimpan.');
 elseif(isset($_POST['aktifkan']))coba(fn()=>Akun::aktifkan((int)$_POST['aktifkan']),'Akun diaktifkan kembali.');
 elseif(isset($_POST['hapus']))coba(fn()=>Akun::hapus((int)$_POST['hapus']),'Akun dihapus.');
 else coba(fn()=>Akun::simpan($id,$_POST),'Akun disimpan.');
 kembali('users.php');
}
$e=isset($_GET['edit'])?q("SELECT * FROM users WHERE id=?",[$_GET['edit']])->fetch():[];
$rows=q("SELECT * FROM users ORDER BY aktif DESC,role,nama")->fetchAll();
$saya=(int)user()['id'];
include 'header.php'; ?>
<div class="card"><b><?=$e?'Edit':'Tambah'?> Akun</b><form method="post"><?=csrf()?><input type="hidden" name="id" value="<?=h($e['id']??'')?>">
<input name="nama" placeholder="Nama" required value="<?=h($e['nama']??'')?>"><input type="email" name="email" placeholder="Email" required value="<?=h($e['email']??'')?>">
<input type="password" name="password" placeholder="<?=$e?'Password baru (kosongkan jika tidak diganti)':'Password'?>" <?=$e?'':'required'?> minlength="6" autocomplete="new-password">
<select name="role" <?=$e&&(int)$e['id']===$saya?'disabled title="Role akun sendiri tidak bisa diubah"':''?>><?=opt(Akses::ROLE,$e['role']??'')?></select><?php if($e&&(int)$e['id']===$saya):?><input type="hidden" name="role" value="<?=h($e['role'])?>"><div class="muted">Role akun sendiri tidak bisa diubah.</div><?php endif;?><br><br><button>Simpan</button><?php if($e)echo ' <a class="btn sec" href="users.php">Batal</a>';?></form></div>
<div class="card wrap"><p class="muted">Akun yang sudah punya riwayat (donor, pemeriksaan, atau aktivitas) tidak bisa dihapus; gunakan <b>Nonaktifkan</b>. Akun nonaktif tidak bisa login, tetapi seluruh riwayatnya tetap tersimpan.</p>
<table><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr><?php foreach($rows as $r):$jejak=Akun::jejak((int)$r['id']);$diri=(int)$r['id']===$saya;?>
<tr style="<?=$r['aktif']?'':'opacity:.6'?>"><td><?=h($r['nama'])?><?=$diri?' <span class="badge">Anda</span>':''?></td><td><?=h($r['email'])?></td><td><?=h(Akses::ROLE[$r['role']]??$r['role'])?></td>
<td><?php if($r['aktif']):?><span class="badge b-berhasil">Aktif</span><?php else:?><span class="badge b-batal">Nonaktif</span><br><span class="muted"><?=tglid($r['nonaktif_pada'])?> · <?=h($r['nonaktif_alasan'])?></span><?php endif;?></td>
<td><a class="btn" href="?edit=<?=$r['id']?>">Edit</a>
<?php if(!$diri):?>
 <?php if($r['aktif']):?><form method="post" class="inline" onsubmit="var a=prompt('Alasan menonaktifkan akun ini (min. 5 karakter):');if(!a)return false;this.alasan.value=a;return true"><?=csrf()?><input type="hidden" name="alasan"><button name="nonaktif" value="<?=$r['id']?>" class="sec">Nonaktifkan</button></form>
 <?php else:?><form method="post" class="inline"><?=csrf()?><button name="aktifkan" value="<?=$r['id']?>">Aktifkan</button></form><?php endif;?>
 <?php if(!$jejak):?><form method="post" class="inline" onsubmit="return confirm('Hapus akun ini secara permanen?')"><?=csrf()?><button name="hapus" value="<?=$r['id']?>">Hapus</button></form>
 <?php else:?><span class="muted" title="<?=h('Tidak bisa dihapus: '.$jejak)?>">· tidak bisa dihapus</span><?php endif;?>
<?php endif;?></td></tr><?php endforeach;?></table></div>
<?php include 'footer.php'; ?>
