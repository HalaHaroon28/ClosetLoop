<?php
session_start();
include("../connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = mysqli_real_escape_string($con, $_POST['name']);
    $brand       = mysqli_real_escape_string($con, $_POST['brand']);
    $category    = mysqli_real_escape_string($con, $_POST['category']);
    $price       = mysqli_real_escape_string($con, $_POST['price']);
    $occasion    = mysqli_real_escape_string($con, $_POST['occasion']);
    $gender      = mysqli_real_escape_string($con, $_POST['gender']);
    $description = mysqli_real_escape_string($con, $_POST['description']);

    // Handle image
    $image_url = "";
    if (!empty($_FILES['image']['name'])) {
        // generate unique filename
        $filename   = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = "../../User/uploads/" . $filename;  // save in User/uploads folder

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            // Save only "uploads/filename" in DB (same structure as users)
            $image_url = "uploads/" . $filename;
        }
    }

    // ✅ Admin insert → owner_id = NULL, status = 'approved'
    $query = "INSERT INTO products 
                (name, brand, category, price, occasion, gender, description, image_url, owner_id, status) 
              VALUES 
                ('$name', '$brand', '$category', '$price', '$occasion', '$gender', '$description', '$image_url', NULL, 'approved')";

    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Product added successfully!";
        header("Location: fetch.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($con);
        header("Location: insert.php");
        exit();
    }
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Product (Admin)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <link rel="icon" type="image/png" href="../assets/logo.png">
</head>

<body>
    <?php include("navbar.php"); ?>

    <main>
        <div class="container">

            <div class="row">
                <div class="d-flex justify-content-end p-0 mt-5">
                    <a href="fetch.php" class="btn btn-dark">View Products</a>
                </div>
                <div class="card p-0 mt-3">
                    <div class="card-header bg-dark text-white">
                        <h4 class="h4">Create Product</h4>
                    </div>

                    <div class="card-body shadow-lg">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Product Name" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Brand</label>
                                <input type="text" class="form-control" name="brand" placeholder="Brand" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" name="category" placeholder="Category" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" step="0.01" class="form-control" name="price" placeholder="Price" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" placeholder="Description" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Occasion</label>
                                <input type="text" class="form-control" name="occasion" placeholder="Occasion" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-control" name="gender" required>
                                    <option value="">-- Select Gender --</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product Image</label>
                                <input type="file" class="form-control" name="image" required>
                            </div>

                            <button type="submit" name="submit" class="btn btn-dark">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
