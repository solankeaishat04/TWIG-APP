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

// Initialize tickets in session
if (!isset($_SESSION['tickets'])) {
    $_SESSION['tickets'] = [
        [
            'id' => time(),
            'title' => 'Welcome Ticket',
            'description' => 'This is your first ticket!',
            'status' => 'open',
            'created_at' => date('Y-m-d H:i:s'),
        ]
    ];
}

// Helper functions
function getTickets() {
    return $_SESSION['tickets'];
}

function saveTickets($tickets) {
    $_SESSION['tickets'] = $tickets;
}

function getTicket($id) {
    foreach ($_SESSION['tickets'] as $ticket) {
        if ($ticket['id'] == $id) return $ticket;
    }
    return null;
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tickets = getTickets();

    // Delete ticket
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $tickets = array_filter($tickets, fn($t) => $t['id'] != $id);
        saveTickets(array_values($tickets));
        $_SESSION['toast'] = ['message' => 'Ticket deleted!', 'type' => 'success'];
    } else {
        // Create or update ticket
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status = $_POST['status'] ?? 'open';

        if ($title === '') {
            $_SESSION['toast'] = ['message' => 'Title required!', 'type' => 'error'];
        } else {
            if (isset($_GET['edit'])) {
                // Update
                $id = $_GET['edit'];
                foreach ($tickets as &$t) {
                    if ($t['id'] == $id) {
                        $t['title'] = $title;
                        $t['description'] = $description;
                        $t['status'] = $status;
                        break;
                    }
                }
                saveTickets($tickets);
                $_SESSION['toast'] = ['message' => 'Ticket updated!', 'type' => 'success'];
            } else {
                // Create
                $tickets[] = [
                    'id' => time() + rand(1, 999),
                    'title' => $title,
                    'description' => $description,
                    'status' => $status,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                saveTickets($tickets);
                $_SESSION['toast'] = ['message' => 'Ticket created!', 'type' => 'success'];
            }
        }
    }

    header('Location: tickets.php');
    exit;
}

// Edit ticket (if edit param exists)
$editing_ticket = $_GET['edit'] ?? null;
if ($editing_ticket) {
    $editing_ticket = getTicket($editing_ticket);
}

// Render Twig
echo $twig->render('tickets.html.twig', [
    'tickets' => getTickets(),
    'editing_ticket' => $editing_ticket,
    'toast' => $_SESSION['toast'] ?? null,
    'form_action' => 'tickets.php',
]);

unset($_SESSION['toast']); // clear toast after rendering
