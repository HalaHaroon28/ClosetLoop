<?php
session_start();
include("../connection.php");

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $query = "SELECT * FROM orders 
              WHERE order_id LIKE '%$search%'
                 OR user_id LIKE '%$search%'
                 OR customer_name LIKE '%$search%'
                 OR customer_email LIKE '%$search%'
                 OR customer_phone LIKE '%$search%'
                 OR shipping_city LIKE '%$search%'
                 OR payment_method LIKE '%$search%'
                 OR order_status LIKE '%$search%'";
} else {
    $query = "SELECT * FROM orders ORDER BY order_id DESC";
}
$result = mysqli_query($con, $query);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orders Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <style>
        /* Mobile (extra small devices) par apply hoga. */
        @media (max-width: 575.98px) {

            /* Table Responsive container ko viewport se bahar jaane se rokein */
            .table-responsive {
                width: 100%;
                /* Ensure it occupies full width of its parent */
                overflow-x: auto;
                /* Horizontal scroll jab zaruri ho */
                overflow-y: hidden;
                /* Vertical scroll ko disable karein, jisse page ka main scrollbar hi kaam kare. */
            }

            /* Agar aap table ke top par bhi horizontal scrollbar chahte hain, to yeh properties use karein: */
            /*
            .table-responsive {
                max-height: 70vh; 
                overflow: auto; 
            }
            */

            /* Actions button ko chote screen par stack karne ke liye */
            .table-responsive table td:last-child button,
            .table-responsive table td:last-child a {
                white-space: normal;
                margin-bottom: 5px !important;
            }

            .table-responsive table td:last-child {
                min-width: 120px;
                /* Action buttons ke liye jagah */
            }
        }

        /* Thodi badi screens (Medium/Desktop) par full table dikhana chahte hain to sirf 'table-responsive' class hi rehne den */
    </style>

</head>

<body>
    <?php include("navbar.php"); ?>

    <main>
        <div class="container mt-4">

            <div class="d-flex justify-content-between align-items-center mt-5 flex-wrap">
                <form action="" method="GET" class="d-flex mb-2 mb-md-0 w-100 w-md-auto">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by ID, name, email, phone, city, method, status"
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-dark me-2">Search</button>
                    <?php if (!empty($search)) { ?>
                        <a href="fetch.php" class="btn btn-secondary">Clear</a>
                    <?php } ?>
                </form>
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
                    <h4 class="h4 mb-0">Orders</h4>
                </div>

                <div class="card-body p-0">
                    <?php if (mysqli_num_rows($result) > 0) { ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="d-none d-lg-table-cell">Id</th>
                                        <th>Order ID</th>
                                        <th class="d-none d-lg-table-cell">User ID</th>
                                        <th class="d-none d-md-table-cell">Order Date</th>
                                        <th>Customer</th>
                                        <th class="d-none d-md-table-cell">Email</th>
                                        <th>Total</th>
                                        <th>Items</th>
                                        <th class="d-none d-md-table-cell">Payment</th>
                                        <th>Status</th>
                                        <th width="160">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    while ($order = mysqli_fetch_assoc($result)) { ?>
                                        <tr id="order-<?php echo $order['order_id']; ?>">
                                            <td class="d-none d-lg-table-cell"><?php echo $i++; ?></td>
                                            <td><?php echo $order['order_id']; ?></td>
                                            <td class="d-none d-lg-table-cell"><?php echo $order['user_id']; ?></td>
                                            <td class="d-none d-md-table-cell"><?php echo $order['order_date']; ?></td>
                                            <td><?php echo $order['customer_name']; ?></td>
                                            <td class="d-none d-md-table-cell"><?php echo $order['customer_email']; ?></td>
                                            <td>Rs.<?php echo number_format($order['total_amount']); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info"
                                                    onclick="viewItems('<?php echo htmlspecialchars($order['order_items_json']); ?>')">View</button>
                                            </td>
                                            <td class="d-none d-md-table-cell"><?php echo $order['payment_method']; ?></td>
                                            <td><span class="badge 
                                                <?php
                                                if ($order['order_status'] == 'Accepted') echo 'bg-success';
                                                else if ($order['order_status'] == 'Pending') echo 'bg-warning text-dark';
                                                else if ($order['order_status'] == 'Rejected') echo 'bg-danger';
                                                else echo 'bg-secondary';
                                                ?>"
                                                    id="status-<?php echo $order['order_id']; ?>">
                                                    <?php echo $order['order_status']; ?></span></td>
                                            <td>
                                                <button class="btn btn-sm btn-primary w-100 mb-1"
                                                    onclick="openStatusModal('<?php echo $order['order_id']; ?>', '<?php echo $order['customer_email']; ?>')">
                                                    Update Status
                                                </button>

                                                <a href="generateinvoice.php?id=<?php echo $order['order_id']; ?>"
                                                    class="btn btn-success btn-sm w-100 mb-1">
                                                    Generate Invoice
                                                </a>

                                                <?php
                                                $invoicePath = !empty($order['invoice_file']) ? '' . $order['invoice_file'] : '';
                                                ?>
                                                <?php if (!empty($invoicePath) && file_exists($invoicePath)) { ?>
                                                    <button class="btn btn-warning btn-sm w-100"
                                                        onclick="viewInvoice('<?php echo $invoicePath; ?>')">View Invoice</button>
                                                <?php } else { ?>
                                                    <button class="btn btn-danger btn-sm w-100"
                                                        onclick="viewInvoice('')">View Invoice</button>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <p class="text-muted p-3">No orders found.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="orderItemsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Order Items</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="orderItemsContent" class="bg-light p-3 rounded"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Update Order Status</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <input type="hidden" id="selectedOrderId">
                    <input type="hidden" id="selectedUserEmail">
                    <p>Select a new status for this order:</p>
                </div>

                <div class="modal-footer justify-content-center flex-wrap">
                    <a href="#" class="btn btn-success mb-1" onclick="updateStatus('Accepted')">Accept</a>
                    <a href="#" class="btn btn-warning mb-1" onclick="updateStatus('Pending')">Pending</a>
                    <a href="#" class="btn btn-danger mb-1" onclick="updateStatus('Rejected')">Reject</a>
                    <button type="button" class="btn btn-secondary mb-1" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade mt-5" id="invoiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Invoice</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <iframe id="invoiceFrame" src="" style="width:100%; height:600px;" frameborder="0"></iframe>
                    <p id="invoiceNotReady" class="text-center text-danger mt-3" style="display:none;">
                        Invoice not ready
                    </p>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Existing JavaScript functions (unchanged)
        function openStatusModal(orderId, email) {
            document.getElementById('selectedOrderId').value = orderId;
            document.getElementById('selectedUserEmail').value = email;
            new bootstrap.Modal(document.getElementById('updateStatusModal')).show();
        }

        function updateStatus(status) {
            const orderId = document.getElementById('selectedOrderId').value;
            const email = document.getElementById('selectedUserEmail').value;

            fetch('updateorderstatus.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `order_id=${orderId}&status=${status}&email=${email}`
                })
                .then(res => res.json())
                .then(data => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('updateStatusModal'));
                    if (modal) modal.hide();

                    if (data.success) {
                        sessionStorage.setItem('flash_success', data.message);
                        location.reload();
                    } else {
                        sessionStorage.setItem('flash_error', data.message);
                        location.reload();
                    }
                })
                .catch(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('updateStatusModal'));
                    if (modal) modal.hide();
                    sessionStorage.setItem('flash_error', '⚠️ Error updating status.');
                    location.reload();
                });
        }

        window.addEventListener('load', () => {
            const success = sessionStorage.getItem('flash_success');
            const error = sessionStorage.getItem('flash_error');

            if (success) {
                const alertBox = document.createElement('div');
                alertBox.className = 'alert alert-success alert-dismissible fade show mt-3';
                alertBox.innerHTML = success + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                document.querySelector('.container').prepend(alertBox);
                sessionStorage.removeItem('flash_success');
            }

            if (error) {
                const alertBox = document.createElement('div');
                alertBox.className = 'alert alert-danger alert-dismissible fade show mt-3';
                alertBox.innerHTML = error + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                document.querySelector('.container').prepend(alertBox);
                sessionStorage.removeItem('flash_error');
            }
        });

        function viewItems(json) {
            try {
                const items = JSON.parse(json);
                let html = '';

                if (Array.isArray(items) && items.length > 0) {
                    html += `
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle text-center mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Price (Each)</th>
                                    <th>Total Price</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    items.forEach((item, index) => {
                        const productName = item.product_name || 'N/A';
                        const quantity = parseInt(item.quantity) || 0;
                        const price = parseFloat(item.price) || 0;
                        const total = (quantity * price).toFixed(2);

                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${productName}</td>
                                <td>${quantity}</td>
                                <td>Rs.${price.toLocaleString()}</td>
                                <td><strong>Rs.${total.toLocaleString()}</strong></td>
                            </tr>
                        `;
                    });

                    html += `
                            </tbody>
                        </table>
                    </div>
                    `;
                } else {
                    html = '<p class="text-muted text-center">No items found in this order.</p>';
                }

                document.getElementById('orderItemsContent').innerHTML = html;
                const modal = new bootstrap.Modal(document.getElementById('orderItemsModal'));
                modal.show();
            } catch (e) {
                alert('⚠️ Invalid order items data.');
                console.error(e);
            }
        }

        function viewInvoice(path) {
            const frame = document.getElementById('invoiceFrame');
            const notReady = document.getElementById('invoiceNotReady');

            if (path) {
                frame.style.display = 'block';
                frame.src = path;
                notReady.style.display = 'none';
            } else {
                frame.style.display = 'none';
                frame.src = '';
                notReady.style.display = 'block';
            }

            const invoiceModal = new bootstrap.Modal(document.getElementById('invoiceModal'));
            invoiceModal.show();
        }
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>