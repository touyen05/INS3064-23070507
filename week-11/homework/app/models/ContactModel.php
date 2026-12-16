<?php
class ContactModel extends Model {
    public function all(string $search, string $sort, string $order): array {
        $allowed = ['name','email','group_name','created_at'];
        if (!in_array($sort,$allowed,true)) $sort='created_at';
        $order = strtoupper($order)==='ASC' ? 'ASC' : 'DESC';
        $sql='SELECT * FROM contacts'; $params=[];
        if ($search!=='') { $sql.=' WHERE name LIKE :n OR email LIKE :e'; $params=['n'=>"%$search%",'e'=>"%$search%"]; }
        $sql.=" ORDER BY $sort $order, id DESC";
        $stmt=$this->db->prepare($sql); $stmt->execute($params); return $stmt->fetchAll();
    }
    public function count(): int { return (int)$this->db->query('SELECT COUNT(*) FROM contacts')->fetchColumn(); }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT * FROM contacts WHERE id=:id');$s->execute(['id'=>$id]);return $s->fetch() ?: null; }
    public function emailExists(string $email, int $excludeId=0): bool {
        $s=$this->db->prepare('SELECT COUNT(*) FROM contacts WHERE email=:email AND id != :id');
        $s->execute(['email'=>$email,'id'=>$excludeId]); return (int)$s->fetchColumn()>0;
    }
    public function create(array $d): void {
        $s=$this->db->prepare('INSERT INTO contacts (name,email,phone,group_name,notes) VALUES (:name,:email,:phone,:group_name,:notes)');$s->execute($d);
    }
    public function update(int $id,array $d): void {
        $d['id']=$id;$s=$this->db->prepare('UPDATE contacts SET name=:name,email=:email,phone=:phone,group_name=:group_name,notes=:notes WHERE id=:id');$s->execute($d);
    }
    public function delete(int $id): void { $s=$this->db->prepare('DELETE FROM contacts WHERE id=:id');$s->execute(['id'=>$id]); }
}
