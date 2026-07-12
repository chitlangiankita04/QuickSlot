<?php
include "../dp.php";

// PHPMailer include
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'C:\xampp\htdocs\QuickSlot-\admin\phpmailer\PHPMailer-master\src/PHPMailer.php';
require 'C:\xampp\htdocs\QuickSlot-\admin\phpmailer\PHPMailer-master\src/SMTP.php';
require 'C:\xampp\htdocs\QuickSlot-\admin\phpmailer\PHPMailer-master\src/Exception.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // 1. USER DATA FETCH
    $query = "SELECT client_name, email FROM bookings WHERE id=$id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    // 2. STATUS UPDATE
    $sql = "UPDATE bookings SET status='CANCELLED' WHERE id=$id";
    if(mysqli_query($conn, $sql)){

        // 3. EMAIL SEND
        $mail = new PHPMailer(true);

        try {
            // SMTP SETTINGS
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'quickslot05@gmail.com'; // 👈 apna gmail
            $mail->Password   = 'umea zrig deov qygk';   // 👈 app password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // FROM & TO
            $mail->setFrom('quickslot05@gmail.com', 'QuickSlot');
            $mail->addAddress($row['email'], $row['client_name']);

            // EMAIL CONTENT
            $mail->isHTML(true);
            $mail->Subject = 'Booking Cancelled - QuickSlot';
            $mail->Body    = "
                <h3>Hi {$row['client_name']},</h3>
                <p>Your booking has been <b>cancelled</b>.</p>
                <p>Refund will be processed in <b>3-4 working days</b>.</p>
                <br>
                <p>Thanks,<br>QuickSlot Team</p>
            ";

            $mail->send();

        } catch (Exception $e) {
            echo "Email error: {$mail->ErrorInfo}";
        }

        header("Location: all_bookings.php");
        exit();
    }
}
?>