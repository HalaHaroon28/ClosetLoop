<?php
include("../includes/db.php");

$product_id = $_POST['product_id'];
$product_name = $_POST['product_name'];
$quantity_requested = $_POST['quantity_requested'];
$message = $_POST['message'];

$sql = "INSERT INTO vendor_requests (product_id, product_name, quantity_requested, message)
        VALUES ('$product_id', '$product_name', '$quantity_requested', '$message')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Vendor request sent successfully!'); window.location.href='fetch.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
