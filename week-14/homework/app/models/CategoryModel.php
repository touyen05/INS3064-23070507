<?php
class CategoryModel {
 private PDO $db;
 public function __construct(){$this->db=Database::getConnection();}
 public function all(): array {$s=$this->db->prepare('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) product_count FROM categories c ORDER BY c.name');$s->execute();return $s->fetchAll();}
 public function find(int $id): array|false {$s=$this->db->prepare('SELECT * FROM categories WHERE id=?');$s->execute([$id]);return $s->fetch();}
 public function save(?int $id,string $name,string $description): void {if($id){$s=$this->db->prepare('UPDATE categories SET name=?,description=? WHERE id=?');$s->execute([$name,$description,$id]);}else{$s=$this->db->prepare('INSERT INTO categories(name,description) VALUES(?,?)');$s->execute([$name,$description]);}}
 public function delete(int $id): void {$s=$this->db->prepare('DELETE FROM categories WHERE id=?');$s->execute([$id]);}
}
