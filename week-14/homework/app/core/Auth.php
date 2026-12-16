<?php
class Auth {
 public static function check(): bool {return self::user()!==null;}
 public static function user(): ?array {if(!isset($_SESSION['user_id']))return null;if(time()-(int)($_SESSION['last_activity']??0)>1800){unset($_SESSION['user_id'],$_SESSION['username'],$_SESSION['last_activity']);session_regenerate_id(true);return null;}$_SESSION['last_activity']=time();return (new UserModel())->find($_SESSION['user_id']);}
 public static function login(array $user): void {session_regenerate_id(true);$_SESSION['last_activity']=time();$_SESSION['user_id']=$user['id'];$_SESSION['username']=$user['username'];$_SESSION['csrf']=bin2hex(random_bytes(32));}
 private static function cookie(string $value,int $expires): void {setcookie('remember_me',$value,['expires'=>$expires,'path'=>dirname($_SERVER['SCRIPT_NAME']).'/','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']);}
 public static function rememberMe(int $id): void {$token=bin2hex(random_bytes(32));$expires=time()+86400*30;(new UserModel())->token($id,hash('sha256',$token),date('Y-m-d H:i:s',$expires));self::cookie($token,$expires);}
 public static function validateRememberMe(): void {if(self::check())return;$token=$_COOKIE['remember_me']??'';if(!is_string($token)||!preg_match('/^[a-f0-9]{64}$/D',$token))return;$user=(new UserModel())->byToken(hash('sha256',$token));if($user&&hash_equals($user['remember_token'],hash('sha256',$token))){self::login($user);self::rememberMe((int)$user['id']);}else self::cookie('',time()-3600);}
 public static function clearRemember(): void {if(isset($_SESSION['user_id']))(new UserModel())->token($_SESSION['user_id'],null,null);self::cookie('',time()-3600);unset($_COOKIE['remember_me']);}
 public static function logout(): void {self::clearRemember();$_SESSION=[];$p=session_get_cookie_params();setcookie(session_name(),'',time()-3600,$p['path'],$p['domain'],$p['secure'],$p['httponly']);session_destroy();}
}
