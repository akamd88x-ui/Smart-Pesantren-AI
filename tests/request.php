<?php
// CLI only. Each invocation represents one HTTP request.
if(PHP_SAPI!=='cli') exit;
session_save_path(dirname(getenv("TEST_SESSION")));
session_id($argv[1]);
session_start();
$_SESSION['token']??='test';
$token=$_SESSION['token'];
session_write_close();
parse_str($argv[2],$_GET);
$_POST=isset($argv[3])?json_decode($argv[3],true)+['token'=>$token]:[];
$_SERVER['REMOTE_ADDR']='127.0.0.1';
$_SERVER['REQUEST_METHOD']=$_POST?'POST':'GET';
register_shutdown_function(function(){
    file_put_contents(getenv('TEST_SESSION'),session_id());
});
require __DIR__.'/../public/index.php';
