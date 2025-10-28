<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader(__DIR__ . '/../templates');
$twig = new Environment($loader, ['cache' => false]);

$usersFile = __DIR__ . '/mock_users.json';

// Load existing users
$users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $error = '';

    // Validation
    if (!$name || !$email || !$password) {
        $error = 'All fields are required.';
    } elseif (array_filter($users, fn($u) => $u['email'] === $email)) {
        $error = 'Email already registered.';
    } else {
        // Add new user
        $users[] = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

        $_SESSION['toast'] = "Account created successfully! Please log in.";
        header('Location: login.php');
        exit;
    }

    echo $twig->render('signup.html.twig', ['error' => $error, 'name' => $name, 'email' => $email]);
    exit;
}

echo $twig->render('signup.html.twig');
