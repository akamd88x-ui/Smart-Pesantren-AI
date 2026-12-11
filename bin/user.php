<?php
require __DIR__.'/../src/db.php';
[, $login,$role]=array_pad($argv,3,'');
$password=rtrim((string)fgets(STDIN),"\r\n");
if(!preg_match('/^[A-Za-z0-9_.-]{3,60}$/D',$login) ||
   !in_array($role,['Admin','Pengajar','Bendahara']) || strlen($password)<12 || strlen($password)>72){
    fwrite(STDERR,"Periksa nama pengguna, peran dan kata sandi (12–72 byte).\n"); exit(1);
}
query('INSERT INTO users(login,role,pass) VALUES(?,?,?)',[$login,$role,password_hash($password,PASSWORD_DEFAULT)]);
echo "Akun berhasil dibuat.\n";
