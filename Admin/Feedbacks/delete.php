<?php
session_start();
include("../connection.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete query
    $query = "DELETE FROM feedbacks WHERE id = $id";
    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Feedback deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete feedback: " . mysqli_error($con);
    }
} else {
    $_SESSION['error'] = "Invalid request!";
}

// Redirect back to feedback list page
header("Location: fetch.php");
exit();
?>
