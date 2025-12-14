<?php
session_start();
include("connection.php");

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $query = "SELECT p.*, u.full_name AS owner_name 
              FROM products p
              LEFT JOIN users u ON p.owner_id = u.id
              WHERE p.owner_id IS NOT NULL 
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
              WHERE p.owner_id IS NOT NULL ORDER BY p.id DESC"; // Added ORDER BY
}

$result = mysqli_query($con, $query);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Products Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/logo.png">
    
    <style>
        /* Optional: Actions buttons ko mobile par poori width den aur margin dein */
        @media (max-width: 991.98px) {
            .action-btns .btn {
                width: 100%;
                margin: 3px 0;
            }
        }
    </style>
</head>

<body>
    <main>
        <?php include("navbar.php"); ?>

        <div class="container mt-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 mt-5">
                <form action="" method="GET" class="d-flex w-100 w-md-auto mb-2 mb-md-0">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by name, category, brand, etc."
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-dark me-2">Search</button>
                    <?php if (!empty($search)) { ?>
                        <a href="userproducts.php" class="btn btn-secondary">Clear</a>
                    <?php } ?>
                </form>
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


            <div class="card shadow-lg mt-3">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Products List</h5>
                </div>
                <div class="card-body p-0"> <?php if (mysqli_num_rows($result) > 0) { ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="d-none d-sm-table-cell">Id</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th class="d-none d-lg-table-cell">Brand</th>
                                        <th class="d-none d-lg-table-cell">Category</th>
                                        <th class="d-none d-lg-table-cell">Price</th>
                                        <th class="d-none d-lg-table-cell">Owner</th>
                                        <th>Status</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    while ($product = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td class="d-none d-sm-table-cell"><?php echo $i++; ?></td>
                                            <td>
                                                <?php if (!empty($product['image_url'])) { ?>
                                                    <img src="../User/<?php echo $product['image_url']; ?>" width="60" height="60" style="object-fit:cover;border-radius:8px;">
                                                <?php } else { ?>
                                                    <span class="text-muted">No Image</span>
                                                <?php } ?>
                                            </td>
                                            <td class="text-truncate" style="max-width: 120px;"><?php echo htmlspecialchars($product['name']); ?></td>
                                            
                                            <td class="d-none d-lg-table-cell"><?php echo htmlspecialchars($product['brand']); ?></td>
                                            <td class="d-none d-lg-table-cell"><?php echo htmlspecialchars($product['category']); ?></td>
                                            <td class="d-none d-lg-table-cell">Rs. <?php echo number_format($product['price']); ?></td>
                                            <td class="d-none d-lg-table-cell"><span class="badge bg-info"><?php echo htmlspecialchars($product['owner_name']); ?></span></td>
                                            
                                            <td>
                                                <?php
                                                $status_class = '';
                                                if ($product['status'] == "approved") {
                                                    $status_text = "Approved";
                                                    $status_class = 'bg-success';
                                                } elseif ($product['status'] == "rejected") {
                                                    $status_text = "Rejected";
                                                    $status_class = 'bg-danger';
                                                } else {
                                                    $status_text = "Pending";
                                                    $status_class = 'bg-warning text-dark';
                                                }
                                                echo "<span class='badge {$status_class}'>{$status_text}</span>";
                                                ?>
                                            </td>
                                            
                                            <td class="action-btns p-2 d-flex flex-column flex-lg-row align-items-center justify-content-around">
                                                <button class="btn btn-primary btn-sm mb-1 mb-lg-0 me-lg-2" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#statusModal<?php echo $product['id']; ?>">
                                                    Status
                                                </button>

                                                <a href="deleteuserproducts.php?id=<?php echo $product['id']; ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Are you sure you want to delete this product?');">
                                                   Delete
                                                </a>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="statusModal<?php echo $product['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-dark text-white">
                                                        <h5 class="modal-title">Change Status</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <p>Do you want to approve or reject <b><?php echo htmlspecialchars($product['name']); ?></b>?</p>
                                                    </div>
                                                    <div class="modal-footer justify-content-center">
                                                        <a href="updatestatus.php?id=<?php echo $product['id']; ?>&status=approved" class="btn btn-success me-2">Approve</a>
                                                        <a href="updatestatus.php?id=<?php echo $product['id']; ?>&status=rejected" class="btn btn-danger me-2">Reject</a>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <p class="text-muted p-3">No products found.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>