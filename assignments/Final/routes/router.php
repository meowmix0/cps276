<?php
require_once __DIR__ . '/../includes/security.php';
$page = $_GET['page'] ?? 'login';
$pages = [
    'login' => 'loginForm.php',
    'welcome' => 'welcome.php',
    'addContact' => 'addContactForm.php',
    'updateDeleteContacts' => 'updateDeleteContacts.php',
    'addAdmin' => 'addAdminForm.php',
    'updateDeleteAdmins' => 'updateDeleteAdmins.php'
];
if (!isset($pages[$page])) { header('Location: index.php?page=login'); exit; }
if ($page !== 'login' && !isset($_SESSION['status'])) { header('Location: index.php?page=login'); exit; }
if (($page === 'addAdmin' || $page === 'updateDeleteAdmins') && $_SESSION['status'] !== 'admin') {
    header('Location: logout.php'); exit;
}
if ($page === 'login' && isset($_SESSION['status'])) { header('Location: index.php?page=welcome'); exit; }
require_once __DIR__ . '/../views/' . $pages[$page];
$content = init();
