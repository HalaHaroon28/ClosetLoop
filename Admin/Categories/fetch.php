<?php
session_start();
include("../connection.php");

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $query = "SELECT * FROM categories 
              WHERE category_name LIKE '%$search%'";
} else {
    $query = "SELECT * FROM categories";
}

$result = mysqli_query($con, $query);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/logo.png">
</head>

<body>
    <?php include("navbar.php"); ?>

    <main>
        <div class="container mt-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 mt-5"> 
                
                <form action="" method="GET" class="d-flex mb-2 mb-md-0">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by category name"
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-dark me-2">Search</button>
                    <?php if (!empty($search)) { ?>
                        <a href="fetch.php" class="btn btn-secondary">Clear</a>
                    <?php } ?>
                </form>
                
                <a href="insert.php" class="btn btn-dark">Create Category</a>
            </div>

            <?php if (isset($_SESSION['success'])) { ?>
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>

            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">Categories</h4>
                </div>

                <div class="card-body p-0">
                    <?php if (mysqli_num_rows($result) > 0) { ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Id</th>
                                        <th>Category Name</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; while ($cat = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                                            <td><?php echo date("d M Y, h:i A", strtotime($cat['created_at'])); ?></td>
                                            <td><?php echo date("d M Y, h:i A", strtotime($cat['updated_at'])); ?></td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $cat['Id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="delete.php?id=<?php echo $cat['Id']; ?>" class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <p class="text-muted p-3">No categories found.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>