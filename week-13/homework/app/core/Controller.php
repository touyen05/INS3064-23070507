<?php
abstract class Controller {
 protected function view(string $file,array $data=[]): void {extract($data);ob_start();require __DIR__.'/../views/'.$file.'.php';$content=ob_get_clean();require __DIR__.'/../views/layout.php';}
 protected function redirect(string $resource): never {header('Location: index.php?r='.$resource);exit;}
 protected function flash(string $message): void {$_SESSION['flash']=$message;}
 protected function csrf(): void {if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(403);exit('Invalid CSRF token');}}
 protected function id(): int {return max(0,(int)($_GET['id']??0));}
}
