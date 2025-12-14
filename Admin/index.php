<?php
// PHP Error reporting and session setup
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// --- Configuration and Connection ---
include 'connection.php'; // Ensure this path is correct!

/**
 * Executes a SELECT query and returns the count of the result or a default value.
 * @param mysqli $con The database connection object.
 * @param string $sql The SQL query string.
 * @return int The count result or 0 on failure.
 */
function get_count(mysqli $con, string $sql): int
{
  $result = mysqli_query($con, $sql);
  // Use the null coalescing operator for safer data access
  return mysqli_fetch_assoc($result)['total'] ?? 0;
}

// Global data objects initialized with fallbacks
$orderCount = $pendingOrders = $userCount = $feedbackCount = 0;
$latestOrders = $latestUsers = $latestFeedback = $latestCategories = $latestProducts = false;

// Connection check
if (isset($con) && !mysqli_connect_errno()) {

  // --- Fetch Counts (Using the helper function) ---
  $orderCount    = get_count($con, "SELECT COUNT(*) as total FROM orders");
  $pendingOrders = get_count($con, "SELECT COUNT(*) as total FROM orders WHERE order_status='Pending'");
  $userCount     = get_count($con, "SELECT COUNT(*) as total FROM users");
  $feedbackCount = get_count($con, "SELECT COUNT(*) as total FROM feedbacks");

  // --- Fetch Latest Data ---
  // Note: mysqli_query returns a mysqli_result object or false
  $latestOrders     = mysqli_query($con, "SELECT * FROM orders ORDER BY order_date DESC LIMIT 4");
  $latestUsers      = mysqli_query($con, "SELECT id, full_name, email FROM users ORDER BY id DESC LIMIT 4");
  $latestFeedback   = mysqli_query($con, "SELECT id, firstname, message FROM feedbacks ORDER BY id DESC LIMIT 4");
  $latestCategories = mysqli_query($con, "SELECT category_name FROM categories ORDER BY id DESC LIMIT 4");
  $latestProducts   = mysqli_query($con, "SELECT name, price FROM products ORDER BY id DESC LIMIT 4");
}
// Fallback values are set before the if block, so no 'else' is needed here.
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | CLOSET-LOOP Admin</title>
  <link rel="icon" type="image/png" href="assets/logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* --- Root Variables: Vibrant Light Theme --- */
    :root {
      --primary-color: #007bff;
      /* Bright Blue */
      --accent-color: #dc3545;
      /* Red for alerts/contrast */
      --bg-light: #f4f6f9;
      /* Off-White/Light Gray background */
      --bg-card: #ffffff;
      /* Pure White card background */
      --bg-hover: #e9ecef;
      /* Very light gray hover */
      --text-dark: #343a40;
      /* Dark Gray text */
      --text-muted: #6c757d;
      /* Standard muted text */
      --sidebar-width: 260px;
    }

    body {
      background-color: var(--bg-light);
      color: var(--text-dark);
      font-family: 'Poppins', sans-serif;
      margin: 0;
      overflow-x: hidden;
      /* Removed animation for simplicity/performance */
    }

    /* --- Main Content Area --- */
    main {
      padding: 80px 25px 25px 25px;
      min-height: 100vh;
      /* Added margin-left for desktop view - assumes navbar.php is a sidebar */
      margin-left: 0;
      transition: margin-left 0.3s ease;
    }

    @media (min-width: 992px) {
      main {
        margin-left: var(--sidebar-width);
      }
    }

    .dashboard-title {
      font-weight: 700;
      color: var(--primary-color) !important;
      border-bottom: 2px solid var(--accent-color);
      padding-bottom: 5px;
    }

    /* --- Card Styles (Clean & Raised) --- */
    .card {
      background-color: var(--bg-card);
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 1px solid #dee2e6;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-3px);
      /* Slightly reduced lift */
      box-shadow: 0 8px 16px rgba(0, 123, 255, 0.2);
    }

    .card-header-text {
      /* New class for card titles */
      font-size: 1rem;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 1px;
      font-weight: 600;
    }

    .card-number {
      /* New class for count numbers */
      font-size: 3rem;
      font-weight: 800;
      color: var(--primary-color);
      line-height: 1;
    }

    /* Utility for card data layout */
    .card-data {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .icon-circle {
      background: rgba(0, 123, 255, 0.1);
      color: var(--primary-color);
      border-radius: 50%;
      padding: 15px;
      /* Reduced padding */
      font-size: 1.5rem;
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      /* Prevents icon from shrinking on small screens */
    }

    /* Specific color overrides */
    .card-warning .icon-circle {
      background: rgba(255, 193, 7, 0.1);
      color: #ffc107 !important;
    }

    .card-success .icon-circle {
      background: rgba(40, 167, 69, 0.1);
      color: #28a745 !important;
    }

    /* --- Table Styles (Clean) --- */
    .table {
      --bs-table-bg: var(--bg-card);
      --bs-table-color: var(--text-dark);
      font-size: 0.9rem;
      /* Slightly smaller font for density */
    }

    .table thead {
      background: var(--primary-color);
      color: #fff;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .table th,
    .table td {
      padding: 0.8rem 0.75rem;
      /* Standardized padding */
      border: none;
    }

    .table tbody tr td {
      border-top: 1px solid #f0f0f0;
    }

    .table-hover>tbody>tr:hover {
      --bs-table-hover-bg: var(--bg-hover);
      cursor: pointer;
    }

    /* Status Badges */
    .status-badge {
      font-weight: 600;
      padding: 0.3em 0.8em;
      border-radius: 20px;
      font-size: 0.75rem;
      text-transform: uppercase;
      display: inline-block;
    }

    /* Using standard Bootstrap utility classes for badges (already defined in your original CSS) */

    /* --- List Group Styles (Refined) --- */
    .list-group-flush .list-group-item {
      background: var(--bg-card);
      border-color: #eee;
      padding: 12px 10px;
      border-left: 3px solid transparent;
      transition: all 0.2s ease;
    }

    .list-group-item:hover {
      background-color: var(--bg-hover) !important;
      border-left-color: var(--primary-color);
      cursor: pointer;
    }

    /* Notification/Message Styling */
    .notification-item b,
    .latest-info b {
      color: var(--primary-color);
      font-weight: 600;
    }

    .notifications .list-group-item.text-danger {
      background-color: #f8d7da !important;
      border-left: 4px solid var(--accent-color);
      color: var(--text-dark) !important;
    }
  </style>
</head>

<body>
  <?php include 'navbar.php'; ?>

  <main>
    <div class="container-fluid">
      <h1 class="mb-4 display-6 text-dark dashboard-title">Admin Dashboard</h1>

      <div class="row g-4 mb-5">

        <div class="col-xl-3 col-md-6">
          <div class="card p-4">
            <div class="card-header-text">Total Orders</div>
            <div class="card-data mt-2">
              <div class="data-text">
                <div class="card-number"><?= $orderCount; ?></div>
                <small class="text-muted">All Time</small>
              </div>
              <div class="icon-circle"><i class="fas fa-receipt"></i></div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6">
          <div class="card p-4 card-warning">
            <div class="card-header-text">Pending Orders</div>
            <div class="card-data mt-2">
              <div class="data-text">
                <div class="card-number text-warning"><?= $pendingOrders; ?></div>
                <small class="text-muted">Requires Immediate Attention</small>
              </div>
              <div class="icon-circle"><i class="fas fa-hourglass-half"></i></div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6">
          <div class="card p-4">
            <div class="card-header-text">Users</div>
            <div class="card-data mt-2">
              <div class="data-text">
                <div class="card-number"><?= $userCount; ?></div>
                <small class="text-muted">Total Registered Users</small>
              </div>
              <div class="icon-circle"><i class="fas fa-users"></i></div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6">
          <div class="card p-4 card-success">
            <div class="card-header-text">Feedback</div>
            <div class="card-data mt-2">
              <div class="data-text">
                <div class="card-number"><?= $feedbackCount; ?></div>
                <small class="text-muted">Customer Messages</small>
              </div>
              <div class="icon-circle"><i class="fas fa-comment-dots"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-5">

        <div class="col-lg-8">
          <div class="card p-0">
            <div class="p-3 border-bottom">
              <h3 class="card-header-text mb-0 fs-5 text-dark"><i class="fas fa-clock me-2"></i> Latest Orders</h3>
            </div>
            <div class="table-responsive">
              <table class="table table-hover table-borderless text-center align-middle mb-0">
                <thead>
                  <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total (PKR)</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if ($latestOrders && mysqli_num_rows($latestOrders) > 0) {
                    while ($order = mysqli_fetch_assoc($latestOrders)) {
                      $statusText = $order['order_status'];
                      $statusColor = match ($statusText) {
                        'Pending'   => 'bg-warning',
                        'Completed' => 'bg-success',
                        'Rejected'  => 'bg-danger',
                        'Shipped'   => 'bg-info',
                        default     => 'bg-secondary',
                      };
                  ?>
                      <tr>
                        <td>#<?= htmlspecialchars($order['order_id']); ?></td>
                        <td><?= htmlspecialchars($order['customer_name']); ?></td>
                        <td><?= date('d-M-Y', strtotime($order['order_date'])); ?></td>
                        <td>
                          <span class="status-badge <?= $statusColor; ?>"><?= htmlspecialchars($statusText); ?></span>
                        </td>
                        <td><b class="text-primary">PKR <?= number_format($order['total_amount']); ?></b></td>
                      </tr>
                    <?php }
                  } else { ?>
                    <tr>
                      <td colspan="5" class="text-center text-muted py-3">No recent orders found.</td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="card p-3 h-100">
            <h3 class="card-header-text mb-3 fs-5 text-dark"><i class="fas fa-user-plus me-2"></i> Newest Users</h3>
            <ul class="list-group list-group-flush latest-info">
              <?php
              if ($latestUsers && mysqli_num_rows($latestUsers) > 0) {
                while ($user = mysqli_fetch_assoc($latestUsers)) { ?>
                  <li class="list-group-item">
                    <i class="fas fa-circle text-success me-2" style="font-size:0.5rem;"></i>
                    <b><?= htmlspecialchars($user['full_name']); ?></b> <br>
                    <small class="text-muted ms-3"><?= htmlspecialchars($user['email']); ?></small>
                  </li>
                <?php }
              } else { ?>
                <li class="list-group-item text-muted">No new users registered recently.</li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-5">

        <div class="col-lg-6">
          <div class="card p-3 h-100">
            <h3 class="card-header-text mb-3 fs-5 text-dark"><i class="fas fa-comment-alt me-2"></i> Latest Feedback</h3>
            <ul class="list-group list-group-flush latest-info">
              <?php
              if ($latestFeedback && mysqli_num_rows($latestFeedback) > 0) {
                while ($fb = mysqli_fetch_assoc($latestFeedback)) { ?>
                  <li class="list-group-item">
                    <i class="fas fa-quote-left text-muted me-2" style="font-size:0.75rem;"></i>
                    <b><?= htmlspecialchars($fb['firstname']); ?>:</b>
                    <span class="text-muted"><?= htmlspecialchars(substr($fb['message'], 0, 70)); ?>...</span>
                  </li>
                <?php }
              } else { ?>
                <li class="list-group-item text-muted">No new feedback messages.</li>
              <?php } ?>
            </ul>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card p-3 h-100">
            <h3 class="card-header-text mb-3 fs-5 text-dark"><i class="fas fa-tags me-2"></i> Newest Categories</h3>
            <ul class="list-group list-group-flush latest-info">
              <?php
              if ($latestCategories && mysqli_num_rows($latestCategories) > 0) {
                while ($cat = mysqli_fetch_assoc($latestCategories)) { ?>
                  <li class="list-group-item">
                    <i class="fas fa-dot-circle text-info me-2" style="font-size:0.5rem;"></i>
                    <b><?= htmlspecialchars($cat['category_name']); ?></b> <br>
                    <small class="text-muted ms-3">New collection added.</small>
                  </li>
                <?php }
              } else { ?>
                <li class="list-group-item text-muted">No categories found.</li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-5">

        <div class="col-lg-6">
          <div class="card p-3 h-100">
            <h3 class="card-header-text mb-3 fs-5 text-dark"><i class="fas fa-box-open me-2"></i> Newest Products</h3>
            <ul class="list-group list-group-flush latest-info">
              <?php
              if ($latestProducts && mysqli_num_rows($latestProducts) > 0) {
                while ($prod = mysqli_fetch_assoc($latestProducts)) { ?>
                  <li class="list-group-item">
                    <i class="fas fa-plus-circle text-primary me-2" style="font-size:0.75rem;"></i>
                    <b><?= htmlspecialchars($prod['name']); ?></b> <br>
                    <small class="text-muted ms-3">Price: PKR <?= number_format($prod['price']); ?></small>
                  </li>
                <?php }
              } else { ?>
                <li class="list-group-item text-muted">No products found.</li>
              <?php } ?>
            </ul>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card p-3 notifications h-100">
            <h3 class="card-header-text mb-3 fs-5 text-dark"><i class="fas fa-bell me-2"></i> System Notifications</h3>
            <ul class="list-group list-group-flush latest-info">
              <?php
              $latestUserName = 'A New User';
              if (isset($con) && !mysqli_connect_errno()) {
                $latestUserQuery = mysqli_query($con, "SELECT full_name FROM users ORDER BY id DESC LIMIT 1");
                // fetch_assoc returns an array or null. Check against null.
                $latestUserName = mysqli_fetch_assoc($latestUserQuery)['full_name'] ?? 'A New User';
              }
              ?>
              <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> <b class="text-primary">New user registered:</b> <?= htmlspecialchars($latestUserName); ?></li>
              <li class="list-group-item"><i class="fas fa-info-circle text-info me-2"></i> Latest order processed and ready for <b class="text-primary">shipping</b>.</li>
              <li class="list-group-item"><i class="fas fa-tools text-warning me-2"></i> System Maintenance scheduled tomorrow.</li>
              <li class="list-group-item text-danger"><i class="fas fa-exclamation-triangle me-2"></i> **CRITICAL:** Low Stock Alert: Item #45 (Only 2 left).</li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>