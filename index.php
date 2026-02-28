<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Display session messages if any
if (isset($_SESSION['delete_message'])) {
    echo "<script>alert('" . $_SESSION['delete_message'] . "');</script>";
    unset($_SESSION['delete_message']);
}

if (isset($_SESSION['update_message'])) {
    echo "<script>alert('" . $_SESSION['update_message'] . "');</script>";
    unset($_SESSION['update_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <h2>View Accounts</h2>
                <a href="new_account.php" class="btn-add">Add Account</a>
            </div>
            <div class="user-info">
                <div class="welcome">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>!
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
                <div class="session-info">
                    <small>Logged in: <?php echo $_SESSION['login_time']; ?></small>
                    <?php if(isset($_COOKIE['last_visit'])): ?>
                        <small>Last visit: <?php echo $_COOKIE['last_visit']; ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Fullname</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT id, username, fullname, status FROM accounts ORDER BY id DESC";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                            echo "<td><span class='status " . $row['status'] . "'>" . $row['status'] . "</span></td>";
                            echo "<td class='actions'>";
                            
                            // Update button
                            echo "<a href='update.php?id=" . $row['id'] . "' class='btn-update'>Update</a>";
                            
                            // Delete button with JavaScript confirmation
                            echo "<a href='javascript:void(0);' onclick='confirmDelete(" . $row['id'] . ", \"" . htmlspecialchars($row['username']) . "\")' class='btn-delete'>Delete</a>";
                            
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='no-data'>No accounts found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function confirmDelete(id, username) {
        if (confirm("Are you sure you want to delete account: " + username + "?\n\nThis action cannot be undone!")) {
            window.location.href = "delete.php?id=" + id;
        }
    }
    </script>

    <script src="script.js"></script>
</body>
</html>
<?php $conn->close(); ?>