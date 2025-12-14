<?php
session_start();
include("../connection.php");

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $query = "SELECT p.*, u.full_name AS owner_name 
              FROM products p
              LEFT JOIN users u ON p.owner_id = u.id
              WHERE p.owner_id IS NULL 
                AND (p.name LIKE '%$search%' 
                 OR p.category LIKE '%$search%' 
                 OR p.brand LIKE '%$search%' 
                 OR p.gender LIKE '%$search%' 
                 OR p.occasion LIKE '%$search%' 
                 OR p.status LIKE '%$search%' 
                 OR u.full_name LIKE '%$search%')";
} else {
    $query = "SELECT p.*, u.full_name AS owner_name 
              FROM products p
              LEFT JOIN users u ON p.owner_id = u.id
              WHERE p.owner_id IS NULL";
}

$result = mysqli_query($con, $query);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/logo.png">
</head>

<body>
    <?php include("navbar.php"); ?>

    <main>
        <div class="container mt-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap mt-5"> 
                
                <form action="" method="GET" class="d-flex mb-2 mb-md-0">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by name, category, brand, gender, occasion, status"
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-dark me-2">Search</button>
                    <?php if (!empty($search)) { ?>
                        <a href="fetch.php" class="btn btn-secondary">Clear</a>
                    <?php } ?>
                </form>

                <a href="insert.php" class="btn btn-dark">+ Create Product</a>
            </div>

            <?php if (isset($_SESSION['success'])) { ?>
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>

            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">Products</h4>
                </div>

                <div class="card-body p-0">
                    <?php if (mysqli_num_rows($result) > 0) { ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Brand</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Occasion</th>
                                        <th>Gender</th>
                                        <th>Description</th>
                                        <th>Owner</th>
                                        <th width="200">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    while ($product = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td>
                                                <?php if (!empty($product['image_url'])) { ?>
                                                    <img src="../../User/<?php echo $product['image_url']; ?>"
                                                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                        width="80" height="80"
                                                        style="object-fit:cover; border-radius:8px;">
                                                <?php } else { ?>
                                                    <span class="text-muted">No Image</span>
                                                <?php } ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                                            <td><?php echo htmlspecialchars($product['brand']); ?></td>
                                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                                            <td>Rs. <?php echo number_format($product['price']); ?></td>
                                            <td><?php echo htmlspecialchars($product['occasion']); ?></td>
                                            <td><?php echo ucfirst(htmlspecialchars($product['gender'])); ?></td>
                                            <td><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . (strlen($product['description']) > 50 ? "..." : ""); ?></td>
                                            <td>
                                                <?php
                                                if ($product['owner_id'] === NULL) {
                                                    echo "<span class='badge bg-primary'>Admin</span>";
                                                } else {
                                                    echo "<span class='badge bg-info'>" . htmlspecialchars($product['owner_name']) . "</span>";
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="delete.php?id=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <p class="text-muted">No products found.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>