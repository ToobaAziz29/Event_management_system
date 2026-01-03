<?php
// includes/db_connect.php
// Edit these values if your XAMPP/MySQL credentials are different.
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';         // default XAMPP root password is empty
$DB_NAME = 'event_system';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if ($conn->connect_error) {
    // In development show error (remove in production)
    die("Database connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8");

