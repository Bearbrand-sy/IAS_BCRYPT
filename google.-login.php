<?php
session_start();
$_SESSION['user'] = [
    'name' => 'Google User',
    'email' => 'google@example.com',
    'age' => 0,
    'address' => 'N/A',
    'status' => 'single',
    'role' => 'user'
];
header("Location: user.php");
?>