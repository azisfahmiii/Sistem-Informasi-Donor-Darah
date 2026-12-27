<?php // Form kegiatan (dipakai kegiatan.php untuk buat baru & ubah). Variabel: $e (nilai), $id (0 = baru).
if(!isset($e)||!is_array($e)||!function_exists('csrf'))exit; // tidak bisa dibuka langsung ?>
<form method="post" enctype="multipart/form-data"><?=csrf()?><input type="hidden" name="kegiatan_id" value="<?=$id?:''?>"><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="MAX_FILE_SIZE" value="<?=Kegiatan::POSTER_MAKS?>">
<label class="lbl">Nama kegiatan *</label><input name="nama" maxlength="150" required value="<?=h($e['nama']??'')?>">
<label class="lbl">Deskripsi (wajib sebelum dipublikasikan)</label><textarea name="deskripsi" style="max-width:100%;width:100%;min-height:80px"><?=h($e['deskripsi']??'')?></textarea>
<label class="lbl">Penyelenggara internal (unit)</label><input name="penyelenggara" maxlength="150" value="<?=h($e['penyelenggara']??'')?>" placeholder="mis. UTD PMI Kota Malang">
<label class="lbl">Kontak: nama / telepon / email</label><input name="kontak_nama" maxlength="100" value="<?=h($e['kontak_nama']??'')?>" placeholder="Nama kontak"> <input name="kontak_telepon" maxlength="20" value="<?=h($e['kontak_telepon']??'')?>" placeholder="Telepon"> <input type="email" name="kontak_email" maxlength="100" value="<?=h($e['kontak_email']??'')?>" placeholder="Email">
<label class="lbl">Target peserta (opsional)</label><input type="number" name="target_peserta" min="1" max="100000" style="width:160px" value="<?=h($e['target_peserta']??'')?>">
<label class="lbl">Poster (JPG/PNG/WebP, maks. 2 MB, opsional)</label><input type="file" name="poster" accept="image/jpeg,image/png,image/webp"><br><br>
<button>Simpan</button><?php if(!$id)echo ' <a class="btn sec" href="kegiatan.php">Batal</a>';?></form>
