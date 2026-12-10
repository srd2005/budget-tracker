<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\DashboardController;
use App\Controllers\TransactionController;

/** @var App\Core\Router $router */
$router->add('GET', '/', [DashboardController::class, 'index']);

$router->add('GET',  '/login',    [AuthController::class, 'showLogin']);
$router->add('POST', '/login',    [AuthController::class, 'login']);
$router->add('GET',  '/register', [AuthController::class, 'showRegister']);
$router->add('POST', '/register', [AuthController::class, 'register']);
$router->add('POST', '/logout',   [AuthController::class, 'logout']);

$router->add('GET',  '/transactions',              [TransactionController::class, 'index']);
$router->add('GET',  '/transactions/create',       [TransactionController::class, 'create']);
$router->add('POST', '/transactions',              [TransactionController::class, 'store']);
$router->add('GET',  '/transactions/{id}/edit',    [TransactionController::class, 'edit']);
$router->add('POST', '/transactions/{id}/update',  [TransactionController::class, 'update']);
$router->add('POST', '/transactions/{id}/delete',  [TransactionController::class, 'destroy']);

$router->add('GET',  '/categories',               [CategoryController::class, 'index']);
$router->add('POST', '/categories',               [CategoryController::class, 'store']);
$router->add('POST', '/categories/{id}/update',   [CategoryController::class, 'update']);
$router->add('POST', '/categories/{id}/delete',   [CategoryController::class, 'destroy']);
