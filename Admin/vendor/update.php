<?php
include("../includes/db.php");

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE vendor_requests SET status='$status' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: fetch.php");
    exit();
} else {
    echo "Error updating request: " . mysqli_error($conn);
}
?>
