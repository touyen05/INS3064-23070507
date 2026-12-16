<?php
class UserModel {
 private PDO $db;
 public function __construct(){ $this->db=Database::getConnection(); }
 private function one($sql,$args): ?array {$s=$this->db->prepare($sql);$s->execute($args);return $s->fetch()?:null;}
 private function run($sql,$args): void {$this->db->prepare($sql)->execute($args);}
 public function find($id): ?array {return $this->one('SELECT * FROM users WHERE id=?',[$id]);}
 public function findByUsername($v): ?array {return $this->one('SELECT * FROM users WHERE username=?',[$v]);}
 public function findByEmail($v): ?array {return $this->one('SELECT * FROM users WHERE email=?',[$v]);}
 public function create($u,$e,$p): void {$this->run('INSERT INTO users(username,email,password) VALUES(?,?,?)',[$u,$e,password_hash($p,PASSWORD_DEFAULT)]);}
 public function updateEmail($id,$e): void {$this->run('UPDATE users SET email=? WHERE id=?',[$e,$id]);}
 public function updatePassword($id,$p): void {$this->run('UPDATE users SET password=?,remember_token=NULL,remember_expires=NULL WHERE id=?',[password_hash($p,PASSWORD_DEFAULT),$id]);}
 public function token($id,$hash,$expires): void {$this->run('UPDATE users SET remember_token=?,remember_expires=? WHERE id=?',[$hash,$expires,$id]);}
 public function byToken($hash): ?array {return $this->one('SELECT * FROM users WHERE remember_token=? AND remember_expires>NOW()',[$hash]);}
}
