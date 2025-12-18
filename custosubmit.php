
<?php
include "connection.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor\autoload.php';

if (isset($_POST['sub'])) {
    $_SESSION['fname'] = $_POST["fname"];
    $_SESSION['lname'] = $_POST["lname"];
    $_SESSION['email'] = $_POST["email"];
    $_SESSION['phone'] = $_POST["phone"];
    $_SESSION['zcode'] = $_POST["zcode"];
    $_SESSION['address'] = $_POST["address"];
    $_SESSION['pass'] = $_POST["pass"];
    $_SESSION['hname'] = $_POST["hname"];
    $_SESSION['ucity'] = $_POST["ucity"];

    // Current date and time
    date_default_timezone_set('Asia/Kolkata');
    $_SESSION['currentDateTime'] = date("Y-m-d H:i:s");

    $otp = mt_rand(100000, 999999);
    $_SESSION['otp']=$otp;
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Set the SMTP server to send through
        $mail->SMTPAuth   = true;               // Enable SMTP authentication
        $mail->Username   = 'tojeemani8@gmail.com'; // Your Gmail address
        $mail->Password   = 'untv kgri uzri luci';   // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('tojeemani8@gmail.com', 'Mailer');
        $mail->addAddress($_POST['email']); // Add a recipient, using the email from the form

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Vege Store ';
        $mail->Body    = 'Your OTP is For Registration Is: ' . $otp;

        $mail->send();
        echo 'Message has been sent';
        header("Location: checkotpcust.php");
        exit();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

}
   ?>
    

