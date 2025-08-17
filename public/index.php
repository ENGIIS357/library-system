<?php
require_once __DIR__."/../vendor/autoload.php";

use LibrarySystem\Core\Router;
use LibrarySystem\Controllers\UserController;
use LibrarySystem\Controllers\BookController;
use LibrarySystem\Controllers\LoanController;

// تعريف الراوتر
$router = new Router();

// Users
$router->get('/users', [UserController::class,'index']);
$router->post('/users/store', [UserController::class,'store']);
$router->post('/users/delete', [UserController::class,'destroy']);

// Books
$router->get('/books', [BookController::class,'index']);
$router->post('/books/store', [BookController::class,'store']);
$router->post('/books/delete', [BookController::class,'destroy']);

// Loans
$router->get('/loans', [LoanController::class,'index']);
$router->get('/loans/create', [LoanController::class,'create']);
$router->post('/loans/store', [LoanController::class,'store']);
$router->post('/loans/return', [LoanController::class,'return']);

// تحويل الطلب
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
