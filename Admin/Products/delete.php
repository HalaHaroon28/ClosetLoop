<?php
session_start();
include '../connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM products WHERE id=$id";
    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Product deleted successfully!";
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($con);
    }
}
header("Location: fetch.php");
exit();
?>
