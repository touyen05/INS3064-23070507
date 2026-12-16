<?php
class Router {
 public function dispatch(): void {
  Auth::validateRememberMe();
  $r=$_GET['r']??'products';$a=$_GET['a']??'index';
  $map=['products'=>[ProductController::class,['index','create','edit','delete']],'categories'=>[CategoryController::class,['index','create','edit','delete']],'auth'=>[AuthController::class,['login','register','logout']],'user'=>[UserController::class,['index','password']]];
  if(!is_string($r)||!is_string($a)||!isset($map[$r])||!in_array($a,$map[$r][1],true)){http_response_code(404);exit('Page not found');}
  $guest=$r==='auth'&&in_array($a,['login','register'],true);
  if(!Auth::check()&&!$guest){$_SESSION['flash']='Please sign in to continue.';header('Location: index.php?r=auth&a=login');exit;}
  if(Auth::check()&&$guest){header('Location: index.php?r=products');exit;}
  (new $map[$r][0]())->$a();
 }
}
