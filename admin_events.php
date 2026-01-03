<?php
require_once 'includes/db_connect.php';   // connect to your database
require_once __DIR__ . '/includes/header.php';  // include header with navigation
?>
<h1 class="page-title">Manage Events</h1>


<div class="admin-table-container">
<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Date</th>
            <th>Venue</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM events ORDER BY date ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0):
            while($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['date']); ?></td>
            <td><?php echo htmlspecialchars($row['venue']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td>
                <a href="edit_event.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                <a href="delete_event.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
            </td>
        </tr>
        <?php
            endwhile;
        else:
            echo "<tr><td colspan='6' style='text-align:center;'>No events found.</td></tr>";
        endif;
        ?>
    </tbody>
</table>
</div>
<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>
