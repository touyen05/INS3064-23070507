<?php
session_start();
spl_autoload_register(function(string $class): void {
    foreach (['core','models','controllers'] as $dir) {
        $file=dirname(__DIR__).'/app/'.$dir.'/'.$class.'.php';
        if (is_file($file)) { require_once $file;return; }
    }
});
function e($value): string { return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
$router=new Router();$controller=new ContactController();
$router->add('GET','list',[$controller,'index']);
$router->add('GET','create',[$controller,'create']);
$router->add('POST','create',[$controller,'store']);
$router->add('GET','edit',[$controller,'edit']);
$router->add('POST','edit',[$controller,'update']);
$router->add('GET','delete',[$controller,'confirmDelete']);
$router->add('POST','delete',[$controller,'destroy']);
$router->dispatch($_SERVER['REQUEST_METHOD'],$_GET['action']??'list');
