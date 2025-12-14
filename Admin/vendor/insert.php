<?php include("../includes/db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vendor Request</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS Files -->
  <link rel="stylesheet" href="../assets/libs/flot/css/float-chart.css">
  <link rel="stylesheet" href="../dist/css/style.min.css">
  <link rel="stylesheet" href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .card {
      max-width: 600px;
      margin: 40px auto;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .form-label {
      font-weight: bold;
    }
    .btn-purple {
      background-color: #6f42c1;
      color: white;
      border: none;
    }
    .btn-purple:hover {
      background-color: #5a36a0;
    }
    .left-sidebar a, .left-sidebar a:hover {
      text-decoration: none !important;
    }
    .view-btn-container {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<div id="main-wrapper">
  <?php include("navbar.php"); ?>

  <div class="page-wrapper">
    <div class="container-fluid">

      <div class="card">
        <div class="view-btn-container">
          <a href="fetch.php" class="btn btn-outline-secondary btn-sm">
            <i class="mdi mdi-eye"></i> View Vendor Requests
          </a>
        </div>

        <h2 class="text-center mb-4">Send Vendor Request</h2>

        <form action="savevendor.php" method="POST">
          <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Product ID</label>
            <input type="number" name="product_id" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Quantity Needed</label>
            <input type="number" name="quantity_requested" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="4"></textarea>
          </div>

          <button type="submit" class="btn btn-purple w-100">Send Request</button>
        </form>
      </div>

    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
