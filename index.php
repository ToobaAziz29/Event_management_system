<?php
// index.php

// 1️⃣ Connect to Database
$servername = "localhost";
$username = "root";  // default for XAMPP
$password = "";       // default empty
$dbname = "event_system";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2️⃣ Fetch Events
$sql = "SELECT * FROM events ORDER BY date ASC";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<h1 class="page-title">Upcoming Events</h1>
<div class="filter-container">
    <input type="text" id="search-category" placeholder="Search by category">
    <input type="date" id="search-date">
</div>


<div class="event-list">
<?php
if ($result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
?>
    <div class="event-card"
         data-title="<?php echo strtolower($row['title']); ?>"
         data-category="<?php echo strtolower($row['category']); ?>">

        <h2><?php echo htmlspecialchars($row['title']); ?></h2>
        <p><strong>Date:</strong> <?php echo htmlspecialchars($row['date']); ?></p>
        <p><strong>Venue:</strong> <?php echo htmlspecialchars($row['venue']); ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($row['category']); ?></p>
        <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>

        <a href="register_event.php?event_id=<?php echo $row['id']; ?>" class="register-btn">Register</a>
    </div>
<?php
    endwhile;
else:
    echo "<p style='text-align:center; color:#888;'>No events available yet.</p>";
endif;
?>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
$conn->close();
?>
