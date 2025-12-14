<?php
session_start();
include("../connection.php");

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $query = "SELECT * FROM users 
              WHERE full_name LIKE '%$search%' 
                 OR email LIKE '%$search%' 
                 OR contact_no LIKE '%$search%'";
} else {
    $query = "SELECT * FROM users ORDER BY id DESC"; // Added ORDER BY for consistency
}

$result = mysqli_query($con, $query);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/logo.png">
    
    <style>
        /* Optional: Action button ko chote screen par poori width den */
        @media (max-width: 767.98px) {
            .table-responsive table td:last-child a {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <?php include("navbar.php"); ?>

    <main>
        <div class="container mt-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 mt-5">
                <form action="" method="GET" class="d-flex w-100 w-md-auto mb-2 mb-md-0">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by name, email, contact no"
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-dark me-2">Search</button>
                    <?php if (!empty($search)) { ?>
                        <a href="fetch_users.php" class="btn btn-secondary">Clear</a>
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

            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">Users</h4>
                </div>

                <div class="card-body p-0"> <?php if (mysqli_num_rows($result) > 0) { ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="d-none d-sm-table-cell">Id</th>
                                        <th>Full Name</th>
                                        <th class="d-none d-md-table-cell">Email</th>
                                        <th>Contact No</th>
                                        <th class="d-none d-lg-table-cell">Created At</th>
                                        <th width="120">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; while ($user = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td class="d-none d-sm-table-cell"><?php echo $i++; ?></td>
                                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                            
                                            <td class="d-none d-md-table-cell text-truncate" style="max-width: 150px;">
                                                <?php echo htmlspecialchars($user['email']); ?>
                                            </td>
                                            
                                            <td><?php echo htmlspecialchars($user['contact_no']); ?></td>
                                            
                                            <td class="d-none d-lg-table-cell">
                                                <?php echo date("d M Y, h:i A", strtotime($user['created_at'])); ?>
                                            </td>
                                            
                                            <td class="p-2">
                                                <a href="delete.php?id=<?php echo $user['id']; ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Are you sure you want to delete this user?')">
                                                   Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <p class="text-muted p-3">No users found.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>