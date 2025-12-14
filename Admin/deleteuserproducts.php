<?php
session_start();
include("connection.php");

// Check if product id is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Invalid product ID.";
    header("Location: userproducts.php");
    exit();
}

$product_id = intval($_GET['id']);

// Fetch the product to get image path
$query = "SELECT image_url FROM products WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Product not found.";
    header("Location: userproducts.php");
    exit();
}

$product = $result->fetch_assoc();

// Delete image file if exists
if (!empty($product['image_url'])) {
    $imagePath = "../User/" . $product['image_url'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// Delete the product from database
$deleteQuery = "DELETE FROM products WHERE id = ?";
$stmtDelete = $con->prepare($deleteQuery);
$stmtDelete->bind_param("i", $product_id);

if ($stmtDelete->execute()) {
    $_SESSION['success'] = "Product deleted successfully.";
} else {
    $_SESSION['error'] = "Failed to delete product. Try again.";
}

header("Location: userproducts.php");
exit();
?>
