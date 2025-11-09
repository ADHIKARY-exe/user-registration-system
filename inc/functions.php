<?php
// inc/functions.php
session_start();

// Regenerate session id on login (call once after successful login)
function secure_session_regenerate() {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    session_regenerate_id(true);
}

// Simple function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Escape output for HTML
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
