<?php
session_start();
include("../connection.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete query
    $query = "DELETE FROM users WHERE id = $id";
    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "User deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete user: " . mysqli_error($con);
    }
} else {
    $_SESSION['error'] = "Invalid request!";
}

// Redirect back to users list
header("Location: fetch.php");
exit();
?>
