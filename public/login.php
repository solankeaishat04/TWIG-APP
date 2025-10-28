<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader(__DIR__ . '/../templates');
$twig = new Environment($loader, ['cache' => false]);

// Load mock users
$usersFile = __DIR__ . '/mock_users.json';
$users = file_exists($usersFile)
    ? json_decode(file_get_contents($usersFile), true)
    : [];

$error = '';
$email = '';
$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']); // clear toast after reading

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $user = null;
    foreach ($users as $u) {
        if ($u['email'] === $email && password_verify($password, $u['password'])) {
            $user = $u;
            break;
        }
    }

    if ($user) {
        // Login success
        $_SESSION['user'] = [
            'name' => $user['name'],
            'email' => $user['email']
        ];

        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => 'Login successful! Welcome back, ' . htmlspecialchars($user['name'])
        ];

        header('Location: dashboard.php'); // redirect after login
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}

// Always render the login page when visiting login.php
echo $twig->render('login.html.twig', [
    'error' => $error,
    'email' => $email,
    'toast' => $toast
]);
