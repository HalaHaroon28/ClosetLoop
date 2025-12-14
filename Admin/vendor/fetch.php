<?php
include("../includes/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Vendor Requests</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS files -->
  <link rel="stylesheet" href="../assets/libs/flot/css/float-chart.css">
  <link rel="stylesheet" href="../dist/css/style.min.css">
  <link rel="stylesheet" href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }
    .card {
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .table thead th {
      background-color: black;
      color: #fff;
    }
    .btn-update {
      background-color: grey;
      color: white;
      border: none;
      padding: 5px 12px;
      border-radius: 5px;
      font-size: 14px;
    }
    .btn-update:hover {
      background-color: #5b4acb;
    }
    .btn-back {
      background-color: #6f42c1;
      color: white;
      font-size: 14px;
      padding: 8px 16px;
      border: none;
      border-radius: 5px;
      margin-bottom: 20px;
    }
    .btn-back:hover {
      background-color: #5b34a1;
    }
  </style>
</head>
<body>

<div id="main-wrapper">
  <?php include("navbar.php"); ?>

  <div class="page-wrapper">
    <div class="container-fluid">
      <div class="card p-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <a href="insert.php" class="btn btn-secondary">
            <i class="mdi mdi-arrow-left"></i> Go Back
          </a>
          <h3 class="text-center flex-grow-1 mb-0">All Vendor Requests</h3>
          <div style="width: 100px;"></div> <!-- placeholder for balance -->
        </div>

        <div class="table-responsive">
          <table class="table table-hover text-center align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Message</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT * FROM vendor_requests ORDER BY id DESC";
              $result = mysqli_query($conn, $sql);

              if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  echo "<tr>
                          <td>{$row['id']}</td>
                          <td>{$row['product_id']}</td>
                          <td>{$row['product_name']}</td>
                          <td>{$row['quantity_requested']}</td>
                          <td>{$row['message']}</td>
                          <td><span class='badge bg-secondary'>{$row['status']}</span></td>
                          <td>
                            <a href='update.php?id={$row['id']}&status=Completed' class='btn btn-danger'>
                              Mark Completed
                            </a>
                          </td>
                        </tr>";
                }
              } else {
                echo "<tr><td colspan='7'>No vendor requests found.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
