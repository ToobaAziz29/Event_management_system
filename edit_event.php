<?php
require_once 'includes/db_connect.php';

// 1️⃣ Get event ID from URL
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2️⃣ Fetch current event details
if ($event_id > 0) {
    $sql = "SELECT * FROM events WHERE id = $event_id";
    $result = $conn->query($sql);
    if ($result->num_rows === 1) {
        $event = $result->fetch_assoc();
    } else {
        die("Event not found.");
    }
} else {
    die("Invalid Event ID.");
}

// 3️⃣ Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $venue = $_POST['venue'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $update_sql = "UPDATE events SET 
        title='$title',
        date='$date',
        venue='$venue',
        category='$category',
        description='$description'
        WHERE id=$event_id";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: admin_events.php");
        exit;
    } else {
        echo "Error updating event: " . $conn->error;
    }
}

$conn->close();
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<h1 class="page-title">Edit Event</h1>

<div class="event-card create-event-card">
    <form action="" method="post">
        <label for="title">Event Title</label>
        <input type="text" name="title" id="title" value="<?= htmlspecialchars($event['title']) ?>" required>

        <label for="date">Date</label>
        <input type="date" name="date" id="date" value="<?= $event['date'] ?>" required>

        <label for="venue">Venue</label>
        <input type="text" name="venue" id="venue" value="<?= htmlspecialchars($event['venue']) ?>" required>

        <label for="category">Category</label>
        <input type="text" name="category" id="category" value="<?= htmlspecialchars($event['category']) ?>" required>

        <label for="description">Description</label>
        <textarea name="description" id="description" rows="4" required><?= htmlspecialchars($event['description']) ?></textarea>

        <button type="submit" class="register-btn">Update Event</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
