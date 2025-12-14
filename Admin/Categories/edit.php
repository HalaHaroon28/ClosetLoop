<?php
session_start();
include("../connection.php");

$id = $_GET['id'];
$result = mysqli_query($con, "SELECT * FROM categories WHERE Id=$id");
$category = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = $_POST['category_name'];

    $query = "UPDATE categories SET 
              category_name='$category_name', 
              updated_at = NOW()
              WHERE Id=$id";

    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Category updated successfully!";
        header("Location: fetch.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($con);
        header("Location: edit.php?id=$id");
        exit();
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/logo.png">
</head>

<body>
    <?php include("navbar.php"); ?>

    <main>
        <div class="container">
            <div class="row">
                <div class="d-flex justify-content-end p-0">
                    <a href="fetch.php" class="btn btn-dark mt-5">Back</a>
                </div>

                <div class="card p-0 mt-3">
                    <div class="card-header bg-dark text-white">
                        <h4 class="h4">Edit Category</h4>
                    </div>

                    <div class="card-body shadow-lg">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <input type="text" class="form-control" name="category_name" 
                                       value="<?php echo htmlspecialchars($category['category_name']); ?>" required>
                            </div>

                            <button type="submit" name="update" class="btn btn-dark">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
