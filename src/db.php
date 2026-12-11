<?php
date_default_timezone_set('Asia/Jakarta');
$db = new PDO('mysql:host='.(getenv('DB_HOST') ?: 'db').';port='.(getenv('DB_PORT') ?: 3306).';dbname=pesantren;charset=utf8mb4',
    getenv('DB_USER') ?: 'pondok', getenv('DB_PASSWORD'), [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);
$db->exec("SET time_zone='+07:00'");
function query($sql,$args=[]){
    global $db;
    $stmt=$db->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}
function scalar($sql,$args=[]){return query($sql,$args)->fetchColumn();}
