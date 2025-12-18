<?php

include "connection.php";

// Check if all required session variables are set
if (isset($_SESSION['fname'], $_SESSION['lname'], $_SESSION['email'], $_SESSION['phone'], $_SESSION['zcode'], $_SESSION['address'], $_SESSION['pass'], $_SESSION['hname'], $_SESSION['ucity'], $_SESSION['otp'])) 
{
    // Proceed with your code
    if (isset($_POST['checkotp'])) {
        // Retrieve form data and sanitize it to prevent SQL injection
        $fname = $_SESSION['fname'];
        $lname = $_SESSION['lname'];
        $email = $_SESSION['email'];
        $phone = $_SESSION['phone'];
        $zcode = $_SESSION['zcode'];
        $address = $_SESSION['address'];
        $pass = $_SESSION['pass'];
        $hname = $_SESSION['hname'];
        $ucity = $_SESSION['ucity'];
        $otp = $_SESSION['otp'];

        // Check if the entered OTP matches the stored OTP
        if ($_POST['otp'] == $otp) {
            // Current date and time
            date_default_timezone_set('Asia/Kolkata');
            $currentDateTime = date("Y-m-d H:i:s");

            // Insert data into tbl_login
            $sql_login = "INSERT INTO tbl_login (`username`, `upasswd`, `utype`, `Status`) VALUES ('$email', '$pass', '2', '0')";
            if ($con->query($sql_login) === TRUE) {
                // Insert data into tbl_customer
                $sql_customer = "INSERT INTO tbl_customer (`u_fname`, `u_lname`, `u_email`, `u_phone`, `u_pin`, `u_create_date`, `u_city`, `u_hname`, `username`) 
                                VALUES ('$fname', '$lname', '$email', '$phone', '$zcode', '$currentDateTime', '$ucity', '$hname', '$email')";
                if ($con->query($sql_customer) === TRUE) {
                    echo '<!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Success</title>
                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    </head>
                    <body>
                        <script>
                            Swal.fire({
                                icon: "success",
                                title: "Registration successfully Completed",
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                window.location.href = "login.php"; // Redirect to the form page
                            });
                        </script>
                    </body>
                    </html>';
                }
            }
        }
    }
} else {
}




?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">

    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">


    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">

</head>
<center>
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 ftco-animate">
                    <div class="otp-box">
                        <form action="" class="billing-form" method="post">
                            <h3 class="mb-4 billing-heading">Enter OTP</h3>

                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Enter OTP" name="otp" id="mail" required>
                            </div>

                            <div class="form-group">
                                <input type="submit" value="Verify-OTP" name="checkotp" id="login">
                            </div>
                        </form>
                    </div>
                </div> <!-- .col-md-8 -->
            </div>
        </div>
    </section>
</center>

<style>
    /* OTP Box Styles */
    .otp-box {
        width: 100%;
        max-width: 400px;
        padding: 30px;
        background-color: #f8f9fa;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        text-align: center;
        margin: 0 auto;
    }

    .billing-heading {
        font-size: 24px;
        color: black;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-control {
        width: calc(100% - 30px);
        /* Adjust width to fit padding */
        padding: 15px;
        border: none;
        border-radius: 5px;
        background-color: white;
        color: #000000;
        /* Set font color to black */
        font-size: 16px;

    }

    .form-control:focus {
        outline: none;
        background-color: #ffffff;
        border-color: black;
    }

    #login {
        width: calc(100% - 30px);
        /* Adjust width to fit padding */
        padding: 15px;
        border: none;
        border-radius: 5px;
        background-color: #6b38e8;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    #login:hover {
        background-color: #5632a9;
    }
</style>





<script src="js/jquery.min.js"></script>
<script src="js/jquery-migrate-3.0.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.easing.1.3.js"></script>
<script src="js/jquery.waypoints.min.js"></script>
<script src="js/jquery.stellar.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/aos.js"></script>
<script src="js/jquery.animateNumber.min.js"></script>
<script src="js/bootstrap-datepicker.js"></script>
<script src="js/scrollax.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
<script src="js/google-map.js"></script>
<script src="js/main.js"></script>
<script>
    function validateEmail() {
        const email = document.getElementById("mail").value;
        const emailLabel = document.getElementById("email");
        emailLabel.textContent = /^[\w\+\'\.-]+@[\w\'\.-]+\.[a-zA-Z]{2,}$/.test(email) ? "" : "*Invalid email address.";

    }

    function validatePassword() {
        const password = document.getElementById("password").value;
        const passLabel = document.getElementById("pass");
        passLabel.textContent = password.length >= 6 ? "" : "*Password should be at least 6 characters.";
    }

    function togglePasswordVisibility(fieldId) {
        const passwordField = document.getElementById(fieldId);
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);

        // Toggle the eye/eye-slash icon
        const icon = passwordField.nextElementSibling;
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    }
</script>
</body>

</html>