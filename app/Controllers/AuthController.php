<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Category;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('/');
        }
        $this->render('auth/login', ['title' => 'Log in']);
    }

    public function login(): void
    {
        $this->verifyCsrf();
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $_SESSION['old'] = ['email' => $email];
            $this->flash('error', 'Invalid email or password.');
            $this->redirect('/login');
        }
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email']];
        $this->redirect('/');
    }

    public function showRegister(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('/');
        }
        $this->render('auth/register', ['title' => 'Create account']);
    }

    public function register(): void
    {
        $this->verifyCsrf();
        $name = trim((string)($_POST['name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm'] ?? '');

        $errors = [];
        if ($name === '' || mb_strlen($name) > 80) {
            $errors[] = 'Name is required (max 80 characters).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors[] = 'Enter a valid email address.';
        }
        if (strlen($password) < 8 || !preg_match('/\d/', $password) || !preg_match('/[A-Za-z]/', $password)) {
            $errors[] = 'Password must be at least 8 characters and include a letter and a number.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        if (!$errors && User::findByEmail($email)) {
            $errors[] = 'This email is already registered.';
        }
        if ($errors) {
            $_SESSION['old'] = ['name' => $name, 'email' => $email];
            foreach ($errors as $e) {
                $this->flash('error', $e);
            }
            $this->redirect('/register');
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $id = User::create($name, $email, $password);
        Category::seedDefaults($id);
        $pdo->commit();

        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $id, 'name' => $name, 'email' => $email];
        $this->flash('success', 'Welcome! Your account is ready.');
        $this->redirect('/');
    }

    public function logout(): void
    {
        $this->verifyCsrf();
        $_SESSION = [];
        session_destroy();
        session_start();
        $this->flash('success', 'You have been logged out.');
        $this->redirect('/login');
    }
}
