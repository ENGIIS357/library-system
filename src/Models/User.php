<?php
namespace LibrarySystem\Models;

use LibrarySystem\Core\App;
use LibrarySystem\Traits\LoggingTrait;
use PDO;

final class User {
    use LoggingTrait;

    private PDO $db;
    public function __construct() { $this->db = App::db(); }

    public function all(): array {
        return $this->db->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array {
        $stm = $this->db->prepare("SELECT * FROM users WHERE id=:id");
        $stm->execute(['id'=>$id]);
        $row = $stm->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $email): int {
        $stm = $this->db->prepare("INSERT INTO users (name,email) VALUES (:name,:email)");
        $stm->execute(['name'=>$name,'email'=>$email]);
        $id = (int)$this->db->lastInsertId();
        $this->log("User created #$id: $name <$email>");
        return $id;
    }

    public function update(int $id, string $name, string $email): void {
        $stm = $this->db->prepare("UPDATE users SET name=:name, email=:email WHERE id=:id");
        $stm->execute(['name'=>$name,'email'=>$email,'id'=>$id]);
        $this->log("User updated #$id");
    }

    public function delete(int $id): void {
        $stm = $this->db->prepare("DELETE FROM users WHERE id=:id");
        $stm->execute(['id'=>$id]);
        $this->log("User deleted #$id");
    }
}
