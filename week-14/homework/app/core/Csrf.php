<?php
final class Csrf {
 public static function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
 public static function validate(): void {
  $token=$_POST['csrf']??null;
  if(!is_string($token)||!hash_equals(self::token(),$token)){http_response_code(403);exit('403 Forbidden: Invalid CSRF token');}
 }
}
