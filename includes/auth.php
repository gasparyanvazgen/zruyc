<?php

// session and the functions used in every page that requires
// authentication and user management

session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/queries.php';

// to show the inserted texts safely in the HTML page,
// we need to escape special characters like ', ", >, &
// and so on to prevent XSS attacks
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// if the user is not logged in, redirect to login page
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function formatDate($date) {
    return date('d.m.Y H:i', strtotime($date));
}
