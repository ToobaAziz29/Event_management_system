<?php
// create_event.php

// 1️⃣ Include database connection
require_once __DIR__ . '/includes/db_connect.php';

// 2️⃣ Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $title = $conn->real_escape_string($_POST['title']);
    $date = $conn->real_escape_string($_POST['date']);
    $venue = $conn->real_escape_string($_POST['venue']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);

    // Insert event into database
    $sql = "INSERT INTO events (title, date, venue, category, description, created_at)
            VALUES ('$title', '$date', '$venue', '$category', '$description', NOW())";

    if ($conn->query($sql) === TRUE) {
        // ✅ Redirect to home page after successful creation
        header("Location: index.php");
        exit;
    } else {
        $errorMsg = "Error creating event: " . $conn->error;
    }
}
?>

<?php
// 3️⃣ Include header
require_once __DIR__ . '/includes/header.php';
?>

<div class="container page-container">
    <h1 class="page-title">Create New Event</h1>

    <div class="event-card create-event-card">

        <?php if(!empty($errorMsg)): ?>
            <p style="text-align:center; color:red;"><?= $errorMsg ?></p>
        <?php endif; ?>

        <form action="create_event.php" method="post">
            <label for="title">Event Title</label>
            <input type="text" name="title" id="title" required>

            <label for="date">Date</label>
            <input type="date" name="date" id="date" required>

            <label for="venue">Venue</label>
            <input type="text" name="venue" id="venue" required>

            <label for="category">Category</label>
            <input type="text" name="category" id="category" required>

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" required></textarea>

            <button type="submit" class="register-btn">Create Event</button>
        </form>
    </div>
</div>

<?php
// 4️⃣ Include footer
require_once __DIR__ . '/includes/footer.php';

// 5️⃣ Close DB connection
$conn->close();
?>
