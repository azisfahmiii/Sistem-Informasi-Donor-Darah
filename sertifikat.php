<?php require 'config.php'; wajibIzin('donor.mandiri');
$u=new Pendonor(user());$p=$u->profil();
$r=$p?q("SELECT r.*,l.nama_lokasi,k.nama kabupaten FROM riwayat_donor r JOIN lokasi_donor l ON l.id=r.lokasi_id JOIN kabupaten k ON k.id=l.kabupaten_id WHERE r.id=? AND r.pendonor_id=? AND r.status='berhasil' AND r.tidak_valid_pada IS NULL",[(int)($_GET['id']??0),$p['id']])->fetch():null;
if(!$r){http_response_code(404);exit(halamanGalat('Sertifikat tidak ditemukan'));}
$ke=q("SELECT COUNT(*) FROM riwayat_donor WHERE pendonor_id=? AND status='berhasil' AND tidak_valid_pada IS NULL AND (tanggal_donor<? OR (tanggal_donor=? AND id<=?))",[$p['id'],$r['tanggal_donor'],$r['tanggal_donor'],$r['id']])->fetchColumn();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sertifikat Donor</title>
<?=muatCss()?></head><body class="sertifikat">
<div class="s"><div class="logo-s" aria-hidden="true"></div><h1>SERTIFIKAT DONOR DARAH</h1><p>Dengan bangga diberikan kepada</p><div class="n"><?=h($p['nama'])?></div>
<p>atas donor darah sukarela yang telah dilakukan pada <b><?=tglid($r['tanggal_donor'])?></b><br>di <b><?=h($r['nama_lokasi'])?></b>, <?=h($r['kabupaten'])?>.</p><p>Ini adalah donor ke-<b><?=$ke?></b> Anda. Terima kasih telah menyelamatkan nyawa.</p>
<div class="k">No. SD-<?=str_pad($r['id'],6,'0',STR_PAD_LEFT)?> · SI Donor Darah</div></div>
<div class="aksi-cetak"><button type="button" onclick="print()">Cetak sertifikat</button></div></body></html>
