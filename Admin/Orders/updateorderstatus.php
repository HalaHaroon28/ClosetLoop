<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
include("../connection.php");

header('Content-Type: application/json');
$response = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $orderId = mysqli_real_escape_string($con, $_POST['order_id']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $email = mysqli_real_escape_string($con, $_POST['email']);

    $update = "UPDATE orders SET order_status='$status' WHERE order_id='$orderId'";
    if (mysqli_query($con, $update)) {
        // Get customer info
        $res = mysqli_query($con, "SELECT customer_email, customer_name FROM orders WHERE order_id='$orderId'");
        $order = mysqli_fetch_assoc($res);

        if ($order) {
            $to = $order['customer_email'];
            $name = $order['customer_name'];

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'haladawood2828@gmail.com';
                $mail->Password   = 'nuzu paoi hmjy nzbx'; // app password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('haladawood2828@gmail.com', 'ClosetLoop');
                $mail->addAddress($to, $name);
                $mail->isHTML(true);
                $mail->Subject = "Order #$orderId – Status Update from ClosetLoop";
                $mail->Body = "
                    <div style='font-family: Poppins, sans-serif; line-height:1.6; color:#333;'>
                        <p>Dear <strong>$name</strong>,</p>

                        <p>We wanted to let you know that the status of your order <strong>#$orderId</strong> has been updated to:</p>
                        <p style='font-size: 16px; font-weight: bold; color: #6c2bd9;'>$status</p>

                        <p>Thank you for choosing <strong>ClosetLoop</strong> for your fashion needs. 
                        We truly appreciate your trust and look forward to serving you again soon.</p>

                        <p style='margin-top:20px;'>Warm regards,<br>
                        <strong>The ClosetLoop Team</strong><br>
                        <a href='https://closetloop.com' style='color:#6c2bd9; text-decoration:none;'>www.closetloop.com</a></p>

                        <hr style='margin-top:25px; border:0; border-top:1px solid #ddd;'>
                        <p style='font-size:12px; color:#888;'>This is an automated message. Please do not reply to this email.</p>
                    </div>
                ";

                $mail->send();
                $response = ["success" => true, "message" => "✅ Status updated and email sent successfully."];
            } catch (Exception $e) {
                $response = ["success" => true, "message" => "✅ Status updated but email failed: " . $mail->ErrorInfo];
            }
        } else {
            $response = ["success" => true, "message" => "✅ Status updated but customer not found."];
        }
    } else {
        $response = ["success" => false, "message" => "❌ Database update failed: " . mysqli_error($con)];
    }
} else {
    $response = ["success" => false, "message" => "Invalid request method."];
}

echo json_encode($response);
