<?php
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'barangay_system';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $db = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function currentUser() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function requireLogin() {
    if (!currentUser()) {
        header('Location: index.php');
        exit;
    }
}

function requireRole($roles = []) {
    $user = currentUser();
    if (!$user || !in_array($user['role'], (array) $roles)) {
        header('Location: index.php');
        exit;
    }
}

function flashMessage() {
    if (isset($_SESSION['flash'])) {
        $message = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $message;
    }
    return null;
}

function setFlash($message, $type = 'error') {
    $_SESSION['flash'] = $message;
    $_SESSION['flash_type'] = $type;
}
