<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include 'connection.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    if (in_array($status, ['approved', 'rejected'])) {
        // Update product status
        $query = "UPDATE products SET status='$status' WHERE id=$id";
        if (mysqli_query($con, $query)) {

            // Fetch product + owner info
            $sql = "SELECT p.name AS product_name, u.full_name, u.email 
                    FROM products p 
                    LEFT JOIN users u ON p.owner_id = u.id 
                    WHERE p.id = $id";
            $res = mysqli_query($con, $sql);
            $data = mysqli_fetch_assoc($res);

            $productName = $data['product_name'];
            $ownerName = $data['full_name'];
            $ownerEmail = $data['email'];

            // Send email notification using PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'haladawood2828@gmail.com'; // your Gmail
                $mail->Password   = 'nuzu paoi hmjy nzbx'; // your Gmail App Password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('haladawood2828@gmail.com', 'ClosetLoop Admin');
                $mail->addAddress($ownerEmail, $ownerName);

                $mail->isHTML(true);
                $mail->Subject = "Update on Your Product Submission – ClosetLoop";

                $statusColor = ($status == 'approved') ? '#28a745' : '#dc3545';
                $statusText = ucfirst($status);

                $mail->Body = "
                    <div style='font-family: Poppins, sans-serif; line-height:1.6; color:#333;'>
                        <p>Dear <strong>$ownerName</strong>,</p>

                        <p>We wanted to let you know that your product submission 
                        <strong>“$productName”</strong> has been 
                        <span style='color: $statusColor; font-weight: bold;'>$statusText</span>.</p>

                        " . ($status == 'approved' 
                            ? "<p>Your item is now live and visible to customers on ClosetLoop! We’re excited to see it featured on our platform.</p>" 
                            : "<p>Unfortunately, your product did not meet our current listing requirements. 
                               You can review and resubmit after making the necessary updates.</p>") . "

                        <p>Thank you for being part of <strong>ClosetLoop</strong>. 
                        We truly value your partnership and look forward to working with you.</p>

                        <p style='margin-top:20px;'>Warm regards,<br>
                        <strong>The ClosetLoop Admin Team</strong><br>
                        <a href='https://closetloop.com' style='color:#6c2bd9; text-decoration:none;'>www.closetloop.com</a></p>

                        <hr style='margin-top:25px; border:0; border-top:1px solid #ddd;'>
                        <p style='font-size:12px; color:#888;'>This is an automated message. Please do not reply.</p>
                    </div>
                ";

                $mail->send();
                header("Location: userproducts.php?msg=✅ Status updated & email sent successfully");
                exit;
            } catch (Exception $e) {
                header("Location: userproducts.php?msg=✅ Status updated but email not sent: {$mail->ErrorInfo}");
                exit;
            }

        } else {
            header("Location: userproducts.php?msg=❌ Error updating status");
        }
    } else {
        header("Location: userproducts.php?msg=❌ Invalid status");
    }
} else {
    header("Location: userproducts.php?msg=❌ Invalid request");
}
?>
