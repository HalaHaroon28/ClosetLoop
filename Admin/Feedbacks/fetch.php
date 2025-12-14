<?php
session_start();
include("../connection.php");

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $query = "SELECT * FROM feedbacks 
              WHERE firstname LIKE '%$search%' 
                 OR lastname LIKE '%$search%' 
                 OR email LIKE '%$search%' 
                 OR contact_no LIKE '%$search%' 
                 OR message LIKE '%$search%'";
} else {
    $query = "SELECT * FROM feedbacks ORDER BY Id DESC";
}

$result = mysqli_query($con, $query);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feedbacks Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/logo.png">
    
    <style>
        /* Optional: Action button ko chote screen par poori width den */
        @media (max-width: 767.98px) {
            .table-responsive table td:last-child a,
            .table-responsive table td:last-child button {
                width: 100%;
                margin-top: 5px;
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
                        placeholder="Search by name, email, contact no, message"
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-dark me-2">Search</button>
                    <?php if (!empty($search)) { ?>
                        <a href="fetch.php" class="btn btn-secondary">Clear</a>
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
                    <h4 class="h4 mb-0">Feedbacks</h4>
                </div>

                <div class="card-body p-0">
                    <?php if (mysqli_num_rows($result) > 0) { ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="d-none d-sm-table-cell">Id</th>
                                        <th>Name</th>
                                        <th class="d-none d-md-table-cell">Email</th>
                                        <th class="d-none d-lg-table-cell">Contact No</th>
                                        <th>Message</th>
                                        <th width="120">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; while ($fb = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td class="d-none d-sm-table-cell"><?php echo $i++; ?></td>
                                            <td><?php echo htmlspecialchars($fb['firstname']) . " " . htmlspecialchars($fb['lastname']); ?></td>
                                            
                                            <td class="d-none d-md-table-cell"><?php echo htmlspecialchars($fb['email']); ?></td>
                                            <td class="d-none d-lg-table-cell"><?php echo htmlspecialchars($fb['contact_no']); ?></td>
                                            
                                            <td>
                                                <span class="d-none d-md-inline text-start d-block">
                                                    <?php echo htmlspecialchars($fb['message']); ?>
                                                </span>

                                                <button class="btn btn-info btn-sm d-md-none"
                                                    onclick="viewFullMessage('<?php echo htmlspecialchars($fb['firstname'] . ' ' . $fb['lastname'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($fb['message'], ENT_QUOTES); ?>')">
                                                    View Message
                                                </button>
                                            </td>
                                            
                                            <td class="d-flex flex-column justify-content-center p-2">
                                                <a href="delete.php?id=<?php echo $fb['Id']; ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Are you sure you want to delete this feedback?')">
                                                   Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <p class="text-muted p-3">No feedback found.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>
    
    <div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Full Message from <span id="messageModalName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="fullMessageContent" class="text-start"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script>
        /**
         * Opens the modal to display the full message.
         * @param {string} name - Customer's full name.
         * @param {string} message - The complete message content.
         */
        function viewFullMessage(name, message) {
            // Unescape single quotes which were necessary for HTML attribute
            const decodedMessage = message.replace(/&apos;/g, "'").replace(/&quot;/g, '"');
            
            document.getElementById('messageModalName').textContent = name;
            document.getElementById('fullMessageContent').textContent = decodedMessage;
            
            let messageModal = bootstrap.Modal.getInstance(document.getElementById('messageModal'));
            if (!messageModal) {
                 messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
            }
            messageModal.show();
        }

        // JavaScript for flash messages (Optional, pichle code se copied, agar aap use karte hain)
        window.addEventListener('load', () => {
            // ... (flash message handling code, agar aapne use add kiya hai)
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>