<?php
// register_event.php
require_once 'includes/db_connect.php';

// Get event_id from URL or POST
$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : (isset($_POST['event_id']) ? intval($_POST['event_id']) : 0);

// Fetch event details
$event_query = $conn->query("SELECT * FROM events WHERE id = $event_id");
$event = $event_query->fetch_assoc();

// If event not found
if (!$event) {
    die("<p style='text-align:center; color:red;'>Invalid Event.</p>");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);

    // Check for duplicate registration
    $check = $conn->query("SELECT * FROM registrations WHERE event_id=$event_id AND email='$email'");
    if ($check->num_rows > 0) {
        $message = "<p style='color:red; text-align:center;'>You are already registered for this event.</p>";
    } else {
        $conn->query("INSERT INTO registrations (name, email, event_id, timestamp) VALUES ('$name','$email',$event_id,NOW())");
        $message = "<p style='color:green; text-align:center;'>Registration successful!</p>";
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container page-container">
    <h1 class="page-title">Register for Event: <?php echo htmlspecialchars($event['title']); ?></h1>

    <?php if (isset($message)) echo $message; ?>

    <div class="event-card create-event-card">
        <form action="register_event.php" method="post">
            <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">

            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <button type="submit" class="register-btn">Register</button>
        </form>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
$conn->close();
?>
