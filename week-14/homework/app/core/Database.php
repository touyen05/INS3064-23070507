<?php
class Database {
 private static ?PDO $db=null;
 public static function getConnection(): PDO {
  if(!self::$db){$c=require __DIR__.'/../../config/database.php';self::$db=new PDO("mysql:host={$c['host']};dbname={$c['dbname']};charset={$c['charset']}",$c['username'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
  return self::$db;
 }
}
