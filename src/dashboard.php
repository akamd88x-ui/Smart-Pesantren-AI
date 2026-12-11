<?php
$today=date('Y-m-d');
$start=date('Y-m-d',strtotime('-6 days'));
$total=scalar('SELECT COUNT(*) FROM students');
$stats=['Jumlah santri'=>$total];
if($academic){
    $stats['Hadir sekolah hari ini']=scalar("SELECT COUNT(*) FROM attendance WHERE tanggal=? AND kegiatan='Sekolah' AND status='Hadir'",[$today]);
    $stats['Setoran 7 hari']=scalar('SELECT COUNT(*) FROM tahfiz WHERE tanggal BETWEEN ? AND ?',[$start,$today]);
    $stats['Setoran perlu bimbingan 7 hari']=scalar("SELECT COUNT(*) FROM tahfiz WHERE tanggal BETWEEN ? AND ? AND mutu='Perlu bimbingan'",[$start,$today]);
    $stats['Izin lewat batas']=scalar("SELECT COUNT(*) FROM permits WHERE status='Di luar' AND batas<?",[$today]);
}
if($page==='ai'):?>
<section><h2>Tanya rekap</h2>
<p>Klasifikasi lokal · Coba “Berapa santri hadir hari ini?” atau “Berapa setoran pekan ini?”</p>
<form method="post" class="search"><?php token()?><input aria-label="Pertanyaan" required maxlength="160" name="question" placeholder="Tulis pertanyaan singkat" value="<?=e($_POST['question']??'')?>"><button>Tanya</button></form>
<?php if(isset($_POST['question'])):
    require __DIR__.'/intent.php';
    $intent=classifyQuestion(substr((string)$_POST['question'],0,160));?>
<b><?=e($intent===null?'Topik belum dikenali. Pilih salah satu rekap di bawah.':$intent.' · '.$stats[$intent])?></b>
<?php endif?></section>
<section class="hero"><small>OLLAMA · ANALISIS AGREGAT</small><h2>Rencanakan kegiatan pekan ini</h2>
<p>Hanya angka di bawah dan tugas yang dipilih akan dikirim ke model. Tinjau saran bersama pengurus sebelum digunakan.</p></section>
<section><?php foreach($stats as $key=>$v):?><p><?=e($key)?> <b>· <?=$v?></b></p><?php endforeach?>
<form method="post"><?php token()?><label>Tujuan<select name="task">
<?php foreach($tasks as $task):?><option <?=($_POST['task']??'')===$task?'selected':''?>><?=$task?></option><?php endforeach?>
</select></label><button>Buat rekomendasi ✧</button></form></section>
<?php if(isset($_POST['task'])&&in_array($_POST['task'],$tasks,true)):?>
<section class="output"><?=e(advise($stats,$_POST['task']))?></section>
<?php endif;return;endif;
if($finance){
    $stats['SPP lunas · '.date('m/Y')]=money(scalar("SELECT SUM(nominal) FROM bills WHERE periode=? AND status='Lunas'",[date('Y-m')]));
    $stats['Tagihan terbuka']=money(scalar("SELECT SUM(nominal) FROM bills WHERE status='Belum lunas'"));
}?>
<section class="hero"><small><?=e($school)?></small><h2>Assalamu’alaikum, <?=e($user['login'])?>.</h2>
<p><?=$total?'Berikut kabar terbaru pondok Anda.':'Mulai dengan mendaftarkan santri melalui akun admin.'?></p>
<a href="?p=<?=$academic?'attendance':'bills'?>"><?=$academic?'Buka presensi':'Kelola SPP'?> →</a></section>
<div class="grid"><?php foreach($stats as $k=>$v):?><section><small><?=e($k)?></small><strong><?=e($v)?></strong></section><?php endforeach?></div>
<?php if($academic):?>
<section><h2>Kehadiran sekolah</h2><p>Jumlah hadir dibandingkan dengan jumlah santri saat ini. Data kosong berarti presensi belum dicatat.</p>
<?php for($i=6;$i>=0;$i--):
    $day=date('Y-m-d',strtotime("-$i days"));
    $a=query("SELECT COUNT(*) AS jumlah,SUM(CASE WHEN status='Hadir' THEN 1 ELSE 0 END) AS hadir FROM attendance WHERE tanggal=? AND kegiatan='Sekolah'",[$day])->fetch();?>
<div class="bar"><?=date('d/m',strtotime($day))?> <progress value="<?=(int)$a['hadir']?>" max="<?=max(1,$total)?>"></progress>
<b><?=$a['jumlah']?$a['hadir'].' / '.$total:'—'?></b></div><?php endfor?></section>
<section><h2>Perlu konfirmasi kepulangan</h2>
<?php if(!$stats['Izin lewat batas']):?><p>Tidak ada izin yang melewati batas.</p><?php endif;
foreach(query("SELECT nama,nis,batas,p.id FROM permits p JOIN students s ON s.id=p.student_id WHERE status='Di luar' AND batas<? ORDER BY batas LIMIT 10",[$today]) as $r):?>
<p><a href="?p=permits&amp;edit=<?=$r['id']?>"><?=e($r['nama'].' · '.$r['nis'])?></a> — <?=e($r['batas'])?></p><?php endforeach?></section>
<?php endif?>
