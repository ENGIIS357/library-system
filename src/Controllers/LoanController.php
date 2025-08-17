<?php
namespace LibrarySystem\Controllers;

use LibrarySystem\Models\Loan;
use LibrarySystem\Models\User;
use LibrarySystem\Models\Book;

final class LoanController {
    public function index(): void {
        $loans = (new Loan())->all();
        require __DIR__."/../Views/layout/header.php";
        require __DIR__."/../Views/loans/index.php";
    }

    public function create(): void {
        $users = (new User())->all();
        $books = (new Book())->all();
        require __DIR__."/../Views/layout/header.php";
        require __DIR__."/../Views/loans/create.php";
    }

    public function store(): void {
        (new Loan())->borrow((int)$_POST['user_id'], (int)$_POST['book_id'], $_POST['due_at']);
        header("Location: /loans");
    }

    public function return(): void {
        (new Loan())->return((int)$_POST['loan_id']);
        header("Location: /loans");
    }
}
