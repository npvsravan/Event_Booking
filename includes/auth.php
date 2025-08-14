<?php
session_start();

function isLoggedInAdmin() {
    return isset($_SESSION['admin_logged_in']);
}

function isLoggedInUser() {
    return isset($_SESSION['user_logged_in']);
}

function redirect($url) {
    header("Location: $url");
    exit;
}
?>