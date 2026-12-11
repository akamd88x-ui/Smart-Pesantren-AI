<?php
ini_set('display_errors','0');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
session_start(['cookie_httponly'=>true,'cookie_secure'=>getenv('HTTPS_ONLY')==='1','cookie_samesite'=>'Lax','use_strict_mode'=>true]);
if(time()-($_SESSION['active']??time())>1800) $_SESSION=[];
$_SESSION['active']=time();
$_SESSION['token']??=bin2hex(random_bytes(32));
function e($x){return htmlspecialchars((string)$x,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function token(){echo '<input type="hidden" name="token" value="'.e($_SESSION['token']).'">';}
function money($n){return 'Rp'.number_format((float)$n,0,',','.');}
function label($k){return ['student_id'=>'Santri','nis'=>'NIS','awal'=>'Ayat awal','akhir'=>'Ayat akhir','batas'=>'Batas kembali','nominal'=>'Nominal (Rp)'][$k]??ucfirst($k);}
require __DIR__.'/../src/db.php';
require __DIR__.'/../src/actions.php';
require __DIR__.'/../src/assistant.php';
$modules=require __DIR__.'/../src/modules.php';
$user=query('SELECT login,role FROM users WHERE id=?',[$_SESSION['uid']??0])->fetch();
$role=$user['role']??'';
$admin=$role==='Admin';
$academic=$admin||$role==='Pengajar';
$finance=$admin||$role==='Bendahara';
$nav=['home'=>'Ringkasan'];
foreach($modules as $key=>[$title,$writer])
    if($admin||$writer===$role||$key==='students') $nav[$key]=$title;
if($academic) $nav['ai']='Asisten AI';
if($admin) $nav['audit']='Log aktivitas';
$page=$_GET['p']??'home';
if(!isset($nav[$page])){http_response_code(403);exit('Akses ditolak.');}
$editable=isset($modules[$page]) && ($admin || $modules[$page][1]===$role);
$id=max(0,(int)($_GET['edit']??0));
$notice=$_SESSION['notice']??'';
unset($_SESSION['notice']);
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!hash_equals($_SESSION['token'],(string)($_POST['token']??''))){http_response_code(403);exit('Muat ulang halaman.');}
    try{
        if(!$user) authenticate();
        elseif(isset($_POST['logout'])){session_destroy();header('Location: ./');exit;}
        elseif($editable){
            saveRecord($page,$modules[$page][2],$id,$user['login']);
            $_SESSION['notice']='Perubahan tersimpan.';
            header("Location: ?p=$page");exit;
        }elseif($page!=='ai'){http_response_code(403);exit('Akses ditolak.');}
    }catch(Throwable $ex){
        if($db->inTransaction()) $db->rollBack();
        $error=$ex instanceof DomainException?$ex->getMessage():'Gagal menyimpan. Periksa isian dan kemungkinan data ganda.';
    }
}
$school=getenv('SCHOOL_NAME') ?: 'Pondok Pesantren';
?>
<!doctype html><html lang="id"><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($nav[$page].' · '.$school)?></title><link rel="stylesheet" href="style.css">
<body>
<?php if(!$user): ?>
<main class="login"><section><b class="logo">✧  SAKINAH</b><h1>Selamat datang</h1>
<p><?=e($school)?> · Portal pengurus</p>
<p role="alert"><?=e($error??'')?></p>
<form method="post"><?php token()?>
<label>Nama pengguna<input name="login" autocomplete="username" required></label>
<label>Kata sandi<input name="password" type="password" autocomplete="current-password" required></label>
<button>Masuk ke portal →</button></form></section></main>
<?php else: ?>
<aside><b class="logo">✧  SAKINAH</b><p><?=e($school)?></p>
<nav><?php foreach($nav as $k=>$v):?><a class="<?=$k===$page?'selected':''?>" href="?p=<?=$k?>"><?=$v?></a><?php endforeach?></nav>
<form method="post"><?php token()?><button name="logout">Keluar</button></form></aside>
<main><header><div><small>SMART PESANTREN / <?=date('d.m.Y')?></small>
<h1><?=$nav[$page]?></h1></div><b><?=e($user['login'])?> · <?=$role?></b></header>
<?php if($notice||isset($error)):?><section role="alert"><?=e($error??$notice)?></section><?php endif;
if(isset($modules[$page])): require __DIR__.'/../src/records.php';
elseif($page==='audit'):?>
<section><h2>100 perubahan terakhir</h2><table><tr><th>Waktu WIB<th>Pengguna<th>Modul<th>Aksi<th>ID</tr>
<?php foreach(query('SELECT * FROM audit ORDER BY id DESC LIMIT 100') as $r):?>
<tr><td><?=e($r['waktu'])?><td><?=e($r['petugas'])?><td><?=e($nav[$r['modul']]??$r['modul'])?><td><?=e($r['aksi'])?><td><?=$r['nomor']?></tr>
<?php endforeach?></table></section>
<?php else: require __DIR__.'/../src/dashboard.php'; endif;?>
</main><?php endif?></body></html>
