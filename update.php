<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$account = null;

// Check if ID is provided
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch account details
    $sql = "SELECT id, username, fullname, status FROM accounts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $account = $row;
    } else {
        $_SESSION['update_message'] = "Account not found!";
        header("Location: index.php");
        exit();
    }
    $stmt->close();
} else {
    header("Location: index.php");
    exit();
}

// Process update form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $status = $_POST['status'];
    $password = $_POST['password'];
    
    if (empty($fullname) || empty($username)) {
        $message = "Fullname and Username are required!";
    } else {
        // Check if username exists (excluding current account)
        $check_sql = "SELECT id FROM accounts WHERE username = ? AND id != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $username, $id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $message = "Username already exists!";
        } else {
            if (!empty($password)) {
                // Update with new password
                $update_sql = "UPDATE accounts SET fullname = ?, username = ?, password = ?, status = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("ssssi", $fullname, $username, $password, $status, $id);
            } else {
                // Update without password change
                $update_sql = "UPDATE accounts SET fullname = ?, username = ?, status = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("sssi", $fullname, $username, $status, $id);
            }
            
            if ($update_stmt->execute()) {
                $_SESSION['update_message'] = "Account updated successfully!";
                
                // If updating own account, update session
                if ($id == $_SESSION['user_id']) {
                    $_SESSION['fullname'] = $fullname;
                    $_SESSION['username'] = $username;
                }
                
                header("Location: index.php");
                exit();
            } else {
                $message = "Error updating account: " . $conn->error;
            }
            $update_stmt->close();
        }
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Update Account</h2>
            
            <?php if($message): ?>
                <div class="message error"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if($account): ?>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <input type="hidden" name="id" value="<?php echo $account['id']; ?>">
                
                <div class="form-group">
                    <label for="fullname">Full Name:</label>
                    <input type="text" id="fullname" name="fullname" 
                           value="<?php echo htmlspecialchars($account['fullname']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" 
                           value="<?php echo htmlspecialchars($account['username']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">New Password (leave blank to keep current):</label>
                    <input type="password" id="password" name="password">
                </div>

                <div class="form-group">
                    <label for="status">Status:</label>
                    <select id="status" name="status" required>
                        <option value="active" <?php echo ($account['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($account['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn-submit">Update Account</button>
                    <a href="index.php" class="btn-cancel">Cancel</a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>