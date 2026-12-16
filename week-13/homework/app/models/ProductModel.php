<?php
class ProductModel {
 private PDO $db;
 public function __construct(){$this->db=Database::getConnection();}
 private function filter(string $q,int $cat): array {$where=[];$args=[];if($q!==''){$where[]='p.name LIKE ?';$args[]='%'.$q.'%';}if($cat>0){$where[]='p.category_id=?';$args[]=$cat;}return [$where?' WHERE '.implode(' AND ',$where):'',$args];}
 public function listing(string $q,int $cat,int $page): array {[$where,$args]=$this->filter($q,$cat);$s=$this->db->prepare('SELECT COUNT(*) FROM products p'.$where);$s->execute($args);$total=(int)$s->fetchColumn();$pages=max(1,(int)ceil($total/10));$page=min(max(1,$page),$pages);$sql='SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id'.$where.' ORDER BY p.id DESC LIMIT 10 OFFSET '.(($page-1)*10);$s=$this->db->prepare($sql);$s->execute($args);return [$s->fetchAll(),$total,$pages,$page];}
 public function find(int $id): array|false {$s=$this->db->prepare('SELECT * FROM products WHERE id=?');$s->execute([$id]);return $s->fetch();}
 public function save(?int $id,array $v): void {if($id){$s=$this->db->prepare('UPDATE products SET name=?,description=?,price=?,category_id=?,image=? WHERE id=?');$s->execute([$v['name'],$v['description'],$v['price'],$v['category_id'],$v['image'],$id]);}else{$s=$this->db->prepare('INSERT INTO products(name,description,price,category_id,image) VALUES(?,?,?,?,?)');$s->execute([$v['name'],$v['description'],$v['price'],$v['category_id'],$v['image']]);}}
 public function delete(int $id): void {$s=$this->db->prepare('DELETE FROM products WHERE id=?');$s->execute([$id]);}
}
