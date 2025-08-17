<?php
namespace LibrarySystem\Controllers;

use LibrarySystem\Models\Book;

final class BookController {
    public function index(): void {
        $book = new Book();
        $books = $book->all();
        require __DIR__."/../Views/layout/header.php";
        require __DIR__."/../Views/books/index.php";
    }

    public function create(): void {
        require __DIR__."/../Views/layout/header.php";
        require __DIR__."/../Views/books/create.php";
    }

    public function store(): void {
        (new Book())->create($_POST['title'], $_POST['author'], (int)$_POST['copies']);
        header("Location: /books");
    }

    public function destroy(): void {
        (new Book())->delete((int)$_POST['id']);
        header("Location: /books");
    }
}
