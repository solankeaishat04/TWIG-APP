<?php
session_start();
session_unset();
session_destroy();

// Toast message for next login
session_start();
$_SESSION['toast'] = [
    'type' => 'info',
    'message' => 'You have been logged out successfully.'
];

header('Location: login.php');
exit;
