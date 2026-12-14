<?php
$nav = '';
if (isset($_SESSION['status'])) {
    $nav = '<nav class="navbar navbar-expand-lg navbar-light bg-light"><a class="navbar-brand" href="index.php?page=welcome">Modular Website</a><div class="navbar-nav"><a class="nav-link" href="index.php?page=addContact">Add Contact</a><a class="nav-link" href="index.php?page=updateDeleteContacts">Update/Delete Contact</a>';
    if ($_SESSION['status'] === 'admin') {
        $nav .= '<a class="nav-link" href="index.php?page=addAdmin">Add Admin</a><a class="nav-link" href="index.php?page=updateDeleteAdmins">Update/Delete Admin</a>';
    }
    $nav .= '<a class="nav-link" href="logout.php">Logout</a></div></nav>';
}
