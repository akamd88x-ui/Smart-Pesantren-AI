<?php
[$title,,$fields]=$modules[$page];
$row=$id&&$editable?query("SELECT * FROM $page WHERE id=?",[$id])->fetch():[];
if(isset($error)) $row=$_POST;
$roster=$page==='students'?[]:query('SELECT id,nis,nama FROM students ORDER BY nama')->fetchAll();
if($editable && ($page==='students'||$roster)): ?>
<section><details <?=$id||isset($error)?'open':''?>><summary><?=$id?'Ubah data':'＋ Tambah data'?></summary>
<form class="grid" method="post"><?php token();
foreach($fields as $name=>$type):
    $value=$row[$name]??match($type){'date'=>date('Y-m-d'),'month'=>date('Y-m'),default=>''};
?>
<label><?=label($name)?>
<?php if(is_array($type)||$type==='santri'):
    $options=$type==='santri'?array_column(array_map(fn($s)=>[$s['id'],$s['nama'].' · '.$s['nis']],$roster),1,0):array_combine($type,$type);?>
<select name="<?=$name?>" required><option value="">Pilih…</option>
<?php foreach($options as $key=>$option):?><option value="<?=e($key)?>" <?=(string)$value===(string)$key?'selected':''?>><?=e($option)?></option><?php endforeach?></select>
<?php else:
    if(is_int($type)) $attr='type="text" maxlength="'.$type.'"';
    elseif(in_array($type,['date','month'])) $attr='type="'.$type.'"';
    else {[$min,$max]=explode('-',$type);$attr="type=number min=$min max=$max";}
?>
<input required name="<?=$name?>" <?=$attr?> value="<?=e($value)?>">
<?php endif?></label>
<?php endforeach?><div><button>Simpan</button> <a href="?p=<?=$page?>">Batal</a></div></form></details></section>
<?php elseif($editable):?><section>Tambahkan santri terlebih dahulu melalui akun admin.</section><?php endif;
$q=trim((string)($_GET['q']??''));
$n=max(1,min(100000,(int)($_GET['n']??1)));
$join=$page==='students'?'students s':"$page t JOIN students s ON s.id=t.student_id";
$select=$page==='students'?'s.*':'t.*,s.nama,s.nis';
$where=' WHERE s.nama LIKE ? OR s.nis LIKE ? OR s.kelas LIKE ?';
$args=array_fill(0,3,"%$q%");
$count=scalar("SELECT COUNT(*) FROM $join $where",$args);
$rows=query("SELECT $select FROM $join $where ORDER BY ".($page==='students'?'s':'t').'.id DESC LIMIT 30 OFFSET '.(($n-1)*30),$args);
$link="?p=$page&amp;q=".urlencode($q).'&amp;n=';
?>
<section><form class="search"><input type="hidden" name="p" value="<?=$page?>">
<input aria-label="Cari" name="q" placeholder="Nama, NIS atau kelas" value="<?=e($q)?>"><button>Cari</button></form>
<p><?=$count?> data · Halaman <?=$n?></p>
<table><thead><tr><?php foreach($fields as $k=>$_):?><th><?=label($k)?></th><?php endforeach?>
<?php if($editable):?><th>Aksi</th><?php endif?></tr></thead><tbody>
<?php foreach($rows as $r):?><tr>
<?php foreach($fields as $k=>$_):?><td><?=e(match($k){'student_id'=>$r['nama'].' · '.$r['nis'],'nominal'=>money($r[$k]),default=>$r[$k]})?></td><?php endforeach?>
<?php if($editable):?><td><a href="?p=<?=$page?>&amp;edit=<?=$r['id']?>">Ubah</a></td><?php endif?></tr><?php endforeach?>
</tbody></table>
<?php if(!$count):?><p>Belum ada data yang cocok.</p><?php endif?>
<?php if($n>1):?><a href="<?=$link.($n-1)?>">← Sebelumnya</a><?php endif?>
<?php if($count>$n*30):?><a href="<?=$link.($n+1)?>">Berikutnya →</a><?php endif?></section>
