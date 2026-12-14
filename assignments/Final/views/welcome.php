<?php
function init() {
    $firstName = isset($_SESSION['fname']) ? $_SESSION['fname'] : '';
    $lastName = isset($_SESSION['lname']) ? $_SESSION['lname'] : '';
    $name = htmlspecialchars(trim($firstName . ' ' . $lastName), ENT_QUOTES, 'UTF-8');
    if ($name === '') {
        $name = 'User';
    }
    return '<h1>Welcome Page</h1><p>Welcome ' . $name . '</p>';
}
