<?php
function validateFields(array $fields, array $input): array {
    $data=[];
    foreach($fields as $name=>$type){
        $value=is_string($input[$name]??null)?trim($input[$name]):'';
        $valid=match(true){
            is_array($type)=>in_array($value,$type,true),
            is_int($type)=>preg_match('/^.{1,'.$type.'}$/uD',$value),
            $type==='santri'=>preg_match('/^[1-9][0-9]{0,8}$/D',$value),
            $type==='date'=>$value!=='' && ($d=DateTime::createFromFormat('!Y-m-d',$value)) && $d->format('Y-m-d')===$value,
            $type==='month'=>preg_match('/^[12]\d{3}-(0[1-9]|1[0-2])$/D',$value),
            default=>preg_match('/^\d{1,10}$/D',$value) && $value>=explode('-',$type)[0] && $value<=explode('-',$type)[1]
        };
        if(!$valid) throw new DomainException("Periksa kolom $name.");
        $data[$name]=$value;
    }
    foreach(['awal'=>'akhir','tanggal'=>'batas'] as $from=>$to)
        if(isset($data[$to]) && $data[$from]>$data[$to]) throw new DomainException("Periksa urutan $from dan $to.");
    return $data;
}
function saveRecord($table,$fields,$id,$login){
    global $db;
    $values=validateFields($fields,$_POST);
    $keys=array_keys($values);
    $db->beginTransaction();
    if($id){
        if(!scalar("SELECT id FROM $table WHERE id=?",[$id])) throw new DomainException('Data tidak ditemukan.');
        query("UPDATE $table SET ".implode('=?,',$keys).'=? WHERE id=?',[...array_values($values),$id]);
    }else{
        query("INSERT INTO $table (".implode(',',$keys).') VALUES ('.implode(',',array_fill(0,count($keys),'?')).')',array_values($values));
    }
    $number=$id ?: $db->lastInsertId();
    query('INSERT INTO audit(petugas,modul,aksi,nomor) VALUES(?,?,?,?)',[$login,$table,$id?'Ubah':'Tambah',$number]);
    $db->commit();
}
function authenticate(){
    $ip=$_SERVER['REMOTE_ADDR'];
    $cutoff=date('Y-m-d H:i:s',time()-600);
    query('DELETE FROM attempts WHERE waktu < ?',[$cutoff]);
    if(scalar('SELECT COUNT(*) FROM attempts WHERE ip=?',[$ip])>=8)
        throw new DomainException('Tunggu 10 menit sebelum mencoba lagi.');
    $user=query('SELECT * FROM users WHERE login=?',[$_POST['login']??''])->fetch();
    if(!$user || !password_verify($_POST['password']??'',$user['pass'])){
        query('INSERT INTO attempts(ip) VALUES(?)',[$ip]);
        throw new DomainException('Nama pengguna atau kata sandi salah.');
    }
    session_regenerate_id(true);
    $_SESSION=['uid'=>$user['id']];
    header('Location: ./'); exit;
}
