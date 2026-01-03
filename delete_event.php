<?php
require_once 'includes/db_connect.php';

// Get event ID from URL
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($event_id > 0) {
    // Delete event
    $sql = "DELETE FROM events WHERE id = $event_id";
    if ($conn->query($sql) === TRUE) {
        // Redirect back to admin page
        header("Location: admin_events.php");
        exit;
    } else {
        echo "Error deleting event: " . $conn->error;
    }
} else {
    echo "Invalid Event ID.";
}

$conn->close();
?>
