<?php
namespace LibrarySystem\Traits;

use PDO;

trait SearchableTrait {
    protected PDO $db;

    public function searchByTitleOrAuthor(string $q): array {
        $stm = $this->db->prepare("SELECT * FROM books WHERE title LIKE :q OR author LIKE :q");
        $stm->execute(['q' => "%$q%"]);
        return $stm->fetchAll();
    }
}
