<?php
namespace LibrarySystem\Models;

use LibrarySystem\Core\App;
use LibrarySystem\Traits\LoggingTrait;
use LibrarySystem\Traits\SearchableTrait;
use PDO;

final class Book {
    use LoggingTrait, SearchableTrait;

    private PDO $db;
    public function __construct() { $this->db = App::db(); }

    public function all(): array {
        return $this->db->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array {
        $stm = $this->db->prepare("SELECT * FROM books WHERE id=:id");
        $stm->execute(['id'=>$id]);
        $row = $stm->fetch();
        return $row ?: null;
    }

    public function create(string $title, string $author, int $copies): int {
        $stm = $this->db->prepare("INSERT INTO books (title,author,copies) VALUES (:title,:author,:copies)");
        $stm->execute(['title'=>$title,'author'=>$author,'copies'=>$copies]);
        $id = (int)$this->db->lastInsertId();
        $this->log("Book created #$id: $title by $author ($copies copies)");
        return $id;
    }

    public function update(int $id, string $title, string $author, int $copies): void {
        $stm = $this->db->prepare("UPDATE books SET title=:title, author=:author, copies=:copies WHERE id=:id");
        $stm->execute(['title'=>$title,'author'=>$author,'copies'=>$copies,'id'=>$id]);
        $this->log("Book updated #$id");
    }

    public function delete(int $id): void {
        $stm = $this->db->prepare("DELETE FROM books WHERE id=:id");
        $stm->execute(['id'=>$id]);
        $this->log("Book deleted #$id");
    }
}
