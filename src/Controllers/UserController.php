<?php
namespace LibrarySystem\Controllers;

use LibrarySystem\Models\User;

final class UserController {
    public function index(): void {
        $users = (new User())->all();
        require __DIR__."/../Views/layout/header.php";
        require __DIR__."/../Views/users/index.php";
    }

    public function create(): void {
        require __DIR__."/../Views/layout/header.php";
        require __DIR__."/../Views/users/create.php";
    }

    public function store(): void {
        (new User())->create($_POST['name'], $_POST['email']);
        header("Location: /users");
    }

    public function destroy(): void {
        (new User())->delete((int)$_POST['id']);
        header("Location: /users");
    }
}
