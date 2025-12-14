<?php
session_start();
include("../connection.php");
require("../vendor/autoload.php");

use Dompdf\Dompdf;

if (!isset($_GET['id'])) {
    die("Invalid order ID");
}

$order_id = intval($_GET['id']);

// Fetch order details
$query = "SELECT * FROM orders WHERE order_id = $order_id";
$result = mysqli_query($con, $query);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    die("Order not found.");
}

// Decode order items
$order_items = json_decode($order['order_items_json'], true);

// ✅ Fix logo path for Dompdf (absolute server path)
$logoPath = $_SERVER['DOCUMENT_ROOT'] . "/ClosetLoop/Admin/assets/logo.png"; // adjust if folder differs
if (file_exists($logoPath)) {
    $logoData = base64_encode(file_get_contents($logoPath));
    $logoSrc = "data:image/png;base64," . $logoData;
} else {
    $logoSrc = ""; // fallback if logo not found
}

// Build Invoice HTML
$html = '
<html>
<head>
    <style>
        body { font-family: "Poppins", Arial, sans-serif; margin: 30px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { width: 80px; margin-bottom: 8px; }
        .header h2 { margin: 0; font-size: 22px; letter-spacing: 1px; }
        .info p { margin: 3px 0; font-size: 13px; }
        .section-title { font-weight: 600; margin-top: 25px; font-size: 15px; text-decoration: underline; }
        ul { list-style: none; padding: 0; font-size: 13px; }
        ul li { margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; font-size: 13px; }
        th { background-color: #f5f5f5; font-weight: 600; }
        .total-row td { font-weight: bold; background-color: #f5f5f5; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #777; }
    </style>
</head>
<body>

    <div class="header">
        '.($logoSrc ? '<img src="'.$logoSrc.'" alt="ClosetLoop Logo">' : '').'
        <h2>CLOSET LOOP - ORDER INVOICE</h2>
    </div>

    <div class="info">
        <p><strong>Order ID:</strong> '.$order['order_id'].'</p>
        <p><strong>Date:</strong> '.$order['order_date'].'</p>
        <p><strong>Customer Name:</strong> '.$order['customer_name'].'</p>
        <p><strong>Email:</strong> '.$order['customer_email'].'</p>
        <p><strong>Phone:</strong> '.$order['customer_phone'].'</p>
        <p><strong>City:</strong> '.$order['shipping_city'].'</p>
        <p><strong>Address:</strong> '.$order['shipping_address'].'</p>
        <p><strong>Payment Method:</strong> '.$order['payment_method'].'</p>
        <p><strong>Order Status:</strong> '.ucfirst($order['order_status']).'</p>
    </div>

    <p class="section-title">Order Items</p>
    <ul>';

if (is_array($order_items)) {
    foreach ($order_items as $item) {
        $html .= '
        <li>
            &#128090; ' . htmlspecialchars($item['name']) . ' 
            (<strong>Rs.' . number_format($item['price'], 2) . '</strong> / day)
        </li>';
    }
} else {
    $html .= '<li>Error parsing item details.</li>';
}


$html .= '
    </ul>

    <p class="section-title">Order Summary</p>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price (Rs)</th>
                <th>Total (Rs)</th>
            </tr>
        </thead>
        <tbody>';

$total = 0;
if (is_array($order_items)) {
    foreach ($order_items as $index => $item) {
        $subtotal = $item['quantity'] * $item['price'];
        $total += $subtotal;

        $html .= '
            <tr>
                <td>'.($index + 1).'</td>
                <td>'.htmlspecialchars($item['name']).'</td>
                <td>'.$item['quantity'].'</td>
                <td>'.number_format($item['price']).'</td>
                <td>'.number_format($subtotal).'</td>
            </tr>';
    }
}

$html .= '
        <tr class="total-row">
            <td colspan="4" align="right">Grand Total</td>
            <td>Rs.'.number_format($total).'</td>
        </tr>
    </tbody>
    </table>

    <ul style="margin-top: 30px;">
        <li>All items are carefully inspected before dispatch.</li>
        <li>Keep this invoice for your records and future reference.</li>
        <li>For returns or queries, contact our customer support within 48 hours.</li>
        <li>Thank you for shopping with ClosetLoop!</li>
    </ul>

    <div class="footer">
        <p>This is a system-generated invoice — no signature required.</p>
        <p>&copy; '.date("Y").' ClosetLoop. All Rights Reserved.</p>
    </div>

</body>
</html>
';

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Create invoices folder if not exists
$invoiceDir = "invoices/";
if (!is_dir($invoiceDir)) {
    mkdir($invoiceDir, 0777, true);
}

// Save PDF file
$invoiceFile = $invoiceDir . "invoice-order-" . $order_id . ".pdf";
file_put_contents($invoiceFile, $dompdf->output());

// Save path in DB
$relativePath = "invoices/invoice-order-" . $order_id . ".pdf";
mysqli_query($con, "UPDATE orders SET invoice_file = '$relativePath' WHERE order_id = $order_id");

$_SESSION['success'] = "✅ Invoice generated successfully!";
header("Location: fetch.php");
exit;
?>
