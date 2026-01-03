<?php
// includes/add_event.php
require_once __DIR__ . '/db_connect.php';

// Get and sanitize input
$title = trim($_POST['title'] ?? '');
$date = trim($_POST['date'] ?? '');
$venue = trim($_POST['venue'] ?? '');
$category = trim($_POST['category'] ?? '');
$description = trim($_POST['description'] ?? '');

// Basic server-side validation
$errors = [];
if ($title === '') $errors[] = 'Title is required';
if ($date === '') $errors[] = 'Date is required';
if ($venue === '') $errors[] = 'Venue is required';
if ($category === '') $errors[] = 'Category is required';

if (!empty($errors)) {
    $msg = implode(', ', $errors);
    header('Location: /event_system/create_event.php?error=' . urlencode($msg));
    exit;
}

// Prepared statement to avoid SQL injection
$stmt = $conn->prepare("INSERT INTO events (title, date, venue, category, description) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    header('Location: /event_system/create_event.php?error=' . urlencode('Prepare failed'));
    exit;
}
$stmt->bind_param('sssss', $title, $date, $venue, $category, $description);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: /event_system/create_event.php?success=1');
    exit;
} else {
    $err = $stmt->error ?: 'Insert failed';
    $stmt->close();
    $conn->close();
    header('Location: /event_system/create_event.php?error=' . urlencode($err));
    exit;
}
