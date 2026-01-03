<?php
// admin_registrations.php
require_once 'includes/db_connect.php';

// Fetch all registrations with event details
$sql = "SELECT r.id AS reg_id, r.name, r.email, r.event_id, r.timestamp, e.title AS event_title 
        FROM registrations r 
        JOIN events e ON r.event_id = e.id 
        ORDER BY r.timestamp DESC";

$result = $conn->query($sql);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container page-container">
    <h1 class="page-title">Event Registrations</h1>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-container">
            <table class="registrations-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Event</th>
                        <th>Registered At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['reg_id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['event_title']) ?></td>
                            <td><?= $row['timestamp'] ?></td>
                            <td>
                                <a href="delete_registration.php?id=<?= $row['reg_id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this registration?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p style="text-align:center; color:#888;">No registrations yet.</p>
    <?php endif; ?>
</div>

<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>
