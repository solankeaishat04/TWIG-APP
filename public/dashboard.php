<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

// Auth check
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Twig setup
$loader = new FilesystemLoader(__DIR__ . '/../templates');
$twig = new Environment($loader, ['cache' => false]);

// Initialize tickets if empty
if (!isset($_SESSION['tickets'])) {
    $_SESSION['tickets'] = [];
}

$tickets = $_SESSION['tickets'];

// Compute stats
$stats = [
    'total' => count($tickets),
    'pending' => count(array_filter($tickets, fn($t) => $t['status'] === 'open')),
    'resolved' => count(array_filter($tickets, fn($t) => $t['status'] === 'in_progress')),
    'closed' => count(array_filter($tickets, fn($t) => $t['status'] === 'closed')),
];

// Render Twig
echo $twig->render('dashboard.html.twig', [
    'user' => $_SESSION['user'],
    'tickets' => $tickets,
    'stats' => $stats,
    'toast' => $_SESSION['toast'] ?? null,
]);

unset($_SESSION['toast']); // clear toast
