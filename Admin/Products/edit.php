<?php
session_start();
include '../connection.php';

$id = $_GET['id'];
$result = mysqli_query($con, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);


$gender = $product['gender']; // default from DB

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $occasion = $_POST['occasion'];
    $gender = $_POST['gender']; // <-- keep submitted value
    $description = $_POST['description'];

    // Image update
    $image_url = $product['image_url']; // existing value
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $_FILES['image']['name']);
        $upload_path = "../../User/uploads/" . $image_name; // actual file location
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
            $image_url = "uploads/" . $image_name; // store relative path in DB
        } else {
            $_SESSION['error'] = "Image upload failed!";
            header("Location: edit.php?id=$id");
            exit();
        }
    }



     $query = "UPDATE products SET 
              name='$name', brand='$brand', category='$category', price='$price', 
              occasion='$occasion', gender='$gender', description='$description', image_url='$image_url'
              WHERE id=$id";

    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Product updated successfully!";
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
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/logo.png">
</head>

<body>
    <?php include("navbar.php"); ?>

    <main>
        <div class="container">
            <div class="row">
                <div class="d-flex justify-content-end p-0 mt-5">
                    <a href="fetch.php" class="btn btn-dark">Back</a>
                </div>

                <div class="card p-0 mt-3">
                    <div class="card-header bg-dark text-white">
                        <h4 class="h4">Edit Product</h4>
                    </div>

                    <div class="card-body shadow-lg">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name"
                                    value="<?php echo $product['name']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Brand</label>
                                <input type="text" class="form-control" name="brand"
                                    value="<?php echo $product['brand']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" name="category"
                                    value="<?php echo $product['category']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" step="0.01" class="form-control" name="price"
                                    value="<?php echo $product['price']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3" required><?php echo $product['description']; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Occasion</label>
                                <input type="text" class="form-control" name="occasion"
                                    value="<?php echo $product['occasion']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gender</label>
                                <input type="text" class="form-control" name="gender"
                                    value="<?php echo $product['gender']; ?>" required>
                            </div>

                            <?php if (!empty($product['image_url'])) { ?>
                                <div class="mb-3">
                                    <img src="../../User/<?php echo $product['image_url']; ?>" width="100" height="100" class="rounded">
                                </div>
                            <?php } ?>

                            <div class="mb-3">
                                <label class="form-label">Change Image</label>
                                <input type="file" class="form-control" name="image">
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