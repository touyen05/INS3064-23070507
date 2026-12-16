<?php
class ProductModel {
 private PDO $db;
 public function __construct(){$this->db=Database::getConnection();}
 public function listing(string $q,int $cat,int $page): array {
  $args=['%'.$q.'%',$cat,$cat];
  $s=$this->db->prepare('SELECT COUNT(*) FROM products p WHERE p.name LIKE ? AND (?=0 OR p.category_id=?)');$s->execute($args);
  $total=(int)$s->fetchColumn();$pages=max(1,(int)ceil($total/10));$page=min(max(1,$page),$pages);
  $s=$this->db->prepare('SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.name LIKE ? AND (?=0 OR p.category_id=?) ORDER BY p.id DESC LIMIT 10 OFFSET ?');
  $s->bindValue(1,$args[0],PDO::PARAM_STR);$s->bindValue(2,$cat,PDO::PARAM_INT);$s->bindValue(3,$cat,PDO::PARAM_INT);$s->bindValue(4,($page-1)*10,PDO::PARAM_INT);$s->execute();return [$s->fetchAll(),$total,$pages,$page];
 }
 public function find(int $id): array|false {$s=$this->db->prepare('SELECT * FROM products WHERE id=?');$s->execute([$id]);return $s->fetch();}
 public function save(?int $id,array $v): void {if($id){$s=$this->db->prepare('UPDATE products SET name=?,description=?,price=?,category_id=?,image=? WHERE id=?');$s->execute([$v['name'],$v['description'],$v['price'],$v['category_id'],$v['image'],$id]);}else{$s=$this->db->prepare('INSERT INTO products(name,description,price,category_id,image) VALUES(?,?,?,?,?)');$s->execute([$v['name'],$v['description'],$v['price'],$v['category_id'],$v['image']]);}}
 public function delete(int $id): void {$s=$this->db->prepare('DELETE FROM products WHERE id=?');$s->execute([$id]);}
}
