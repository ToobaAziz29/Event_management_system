<?php
// includes/register_event_action.php
require_once __DIR__ . '/db_connect.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$event_id = intval($_POST['event_id'] ?? 0);

if ($name === '' || $email === '' || $event_id <= 0) {
    header('Location: /event_system/register_event.php?event_id=' . $event_id . '&error=' . urlencode('All fields are required.'));
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /event_system/register_event.php?event_id=' . $event_id . '&error=' . urlencode('Invalid email address.'));
    exit;
}

// Prevent duplicate registration (same email for same event)
$check = $conn->prepare("SELECT id FROM registrations WHERE email = ? AND event_id = ?");
$check->bind_param('si', $email, $event_id);
$check->execute();
$checkRes = $check->get_result();
if ($checkRes && $checkRes->num_rows > 0) {
    $check->close();
    header('Location: /event_system/register_event.php?event_id=' . $event_id . '&error=' . urlencode('You are already registered for this event.'));
    exit;
}
$check->close();

// Insert registration
$stmt = $conn->prepare("INSERT INTO registrations (event_id, name, email, timestamp) VALUES (?, ?, ?, NOW())");
$stmt->bind_param('iss', $event_id, $name, $email);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: /event_system/register_event.php?event_id=' . $event_id . '&success=1');
    exit;
} else {
    $err = $stmt->error ?: 'Registration failed.';
    $stmt->close();
    header('Location: /event_system/register_event.php?event_id=' . $event_id . '&error=' . urlencode($err));
    exit;
}
