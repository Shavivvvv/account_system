<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    // Don't allow deleting yourself
    if ($id == $_SESSION['user_id']) {
        $_SESSION['delete_message'] = "You cannot delete your own account!";
        header("Location: index.php");
        exit();
    }
    
    // Get user info for display
    $sql = "SELECT username FROM accounts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $username = $row['username'];
        
        // Delete the account
        $delete_sql = "DELETE FROM accounts WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $id);
        
        if ($delete_stmt->execute()) {
            $_SESSION['delete_message'] = "Account '$username' has been deleted successfully!";
        } else {
            $_SESSION['delete_message'] = "Error deleting account: " . $conn->error;
        }
        $delete_stmt->close();
    } else {
        $_SESSION['delete_message'] = "Account not found!";
    }
    $stmt->close();
} else {
    $_SESSION['delete_message'] = "Invalid account ID!";
}

// Redirect back to accounts page
header("Location: index.php");
exit();
?>