<?php
session_start();
$_SESSION['csrf']??=bin2hex(random_bytes(32));
spl_autoload_register(function(string $class){foreach(['core','models','controllers'] as $folder){$path=__DIR__.'/../app/'.$folder.'/'.$class.'.php';if(is_file($path)){require_once $path;return;}}});
try{(new Router())->dispatch();}catch(Throwable $e){error_log((string)$e);http_response_code(500);echo 'Application error. Check database settings and PHP error log.';}
