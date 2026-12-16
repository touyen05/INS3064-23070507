<?php
class Router {
 public function dispatch(): void {
  $resource=$_GET['r']??'products';$action=$_GET['a']??'index';
  $map=['products'=>ProductController::class,'categories'=>CategoryController::class];
  $allowed=['index','create','edit','delete'];
  if(!isset($map[$resource])||!in_array($action,$allowed,true)){http_response_code(404);exit('Page not found');}
  (new $map[$resource]())->$action();
 }
}
