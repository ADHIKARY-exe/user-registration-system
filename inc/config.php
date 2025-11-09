<?php
// inc/config.php

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';  // Default for XAMPP is empty
$db_name = 'pca2_db'; // <--- your new DB name

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_error) {
    die('Database connection error: ' . $mysqli->connect_error);
}

$mysqli->set_charset('utf8mb4');
