<?php
// delete_registration.php
require_once 'includes/db_connect.php';

// Get registration ID from URL
if (isset($_GET['id'])) {
    $reg_id = intval($_GET['id']);

    // Delete registration
    $sql = "DELETE FROM registrations WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $reg_id);

    if ($stmt->execute()) {
        // Redirect back to admin registrations page
        header("Location: admin_registrations.php");
        exit();
    } else {
        echo "Error deleting registration: " . $conn->error;
    }
} else {
    echo "Invalid registration ID.";
}

$conn->close();
?>
