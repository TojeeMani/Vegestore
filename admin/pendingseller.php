<?php
include '../connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require '../vendor/autoload.php';

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    header("Location: ../login.php");
    exit; // Ensure no further code execution after redirection
}

// Handle approval action
if (isset($_POST['acti'])) {
    $username = $_POST['username'];

    // Retrieve seller details from tbl_pendingseller using the provided username
    $query = "SELECT * FROM tbl_pendingseller WHERE s_email = '$username' AND sts='0'";
    $result = $con->query($query);

    if ($result->num_rows > 0) {
        // Fetch the seller details
        $row = $result->fetch_assoc();
        $fname = $row['s_fname'];
        $lname = $row['s_lname'];
        $email = $row['s_email'];
        $zcode = $row['s_pin'];
        $currentDateTime = date("Y-m-d H:i:s"); // Current date and time
        $address = $row['s_address'];
        $phone = $row['s_phone'];
        $uname = $_POST['username'];
       $dob=$row['dob'];
$city= $row['s_city'];

        // Insert seller details into tbl_seller
        $sql1 = "INSERT INTO tbl_seller (s_fname, s_lname, s_email, s_pin, s_create_date, s_address, s_phone, username,sts,dob,s_city) 
                VALUES ('$fname', '$lname', '$email', '$zcode', '$currentDateTime', '$address', '$phone', '$username','0','$dob','$city')";
                        //echo '<script>alert(" 2");</script>';
                        if ($con->query($sql1) === TRUE)
                        {
                            

                        }
                        else
                        {
                           
                        }


$sql = "UPDATE tbl_login SET Status='0' WHERE username = '$uname'";
//echo '<script>alert(" 3");</script>';



        if ($con->query($sql) === TRUE) {
            try {
                // Create a new PHPMailer instance
                $mail = new PHPMailer();

                // Set SMTPDebug property
                $mail->SMTPDebug = 0; // Set to 0 to disable debugging (useful in production)

                // Set SMTP configuration
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
                $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
                $mail->Username   = 'tojeemani8@gmail.com';                 // Your Gmail address
                $mail->Password   = 'untv kgri uzri luci';                  // Your Gmail password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable explicit TLS encryption
                $mail->Port       = 587;                                    // Use 587 for STARTTLS, or 465 for implicit TLS (SMTPS)
                $mail->isHTML(true);

                // Set email content and recipients
                $mail->setFrom('tojeemani8@gmail.com', 'Tojee');
                $mail->addAddress($email, 'Tojee');  // Add a recipient
                $mail->Subject = 'Message';
                $mail->Body = '
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Approval Notification</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            background-color: #f4f4f4;
                            color: #333;
                            padding: 20px;
                        }
                        .container {
                            max-width: 600px;
                            margin: 0 auto;
                            background-color: #fff;
                            padding: 40px;
                            border-radius: 8px;
                            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                        }
                        h1 {
                            color: #007bff;
                        }
                        p {
                            line-height: 1.6;
                        }
                        .button {
                            display: inline-block;
                            background-color: green; /* Changed to green */
                            color: #fff;
                            padding: 10px 20px;
                            text-decoration: none;
                            border-radius: 4px;
                        }
                        .button:hover {
                            background-color: #005200; /* Darker shade of green on hover */
                        }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <h1>Congratulations!</h1>
                        <p>Your request has been <strong>approved</strong> by the Administrator.</p>
                        <p>Feel free to proceed with your next steps. If you have any questions, don\'t hesitate to contact us.</p>
                        <a href="../login.php" class="button">Get Started</a>
                    </div>
                </body>
                </html>';
                

                // Send email
                $mail->send();
                echo  '<!DOCTYPE html>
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
                            title: "Confirmation Message Has Been Sent  Success",
                            timer: 2000,
                            showConfirmButton: false,
                        }).then(() => {
                            window.location.href = "pendingseller.php"; // Redirect to the form page
                        });
                    </script>
                </body>
                </html>';
            } catch (Exception $e) {
                echo "<script>alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}');</script>";
            }

            // Delete the approved seller from tbl_pendingseller
            $delPending = "DELETE FROM tbl_pendingseller WHERE s_email = '$username'";
            if ($con->query($delPending) !== TRUE) {
                echo "<script>alert('Error on Deleting from pending table: {$con->error}');</script>";
            }
        } else {
            echo '<script>alert("Query Failed: ' . $con->error . '");</script>';
        }
    } else {
        echo '<script>alert("Seller not found");</script>';
    }
}

// Handle rejection action
// Handle rejection action
if (isset($_POST['dele'])) {
    $uname = $_POST['username'];

    // Update status in database
    $sql = "UPDATE tbl_pendingseller SET sts='3' WHERE s_email = '$uname'";
    //$sql = "UPDATE tbl_login SET Status='3' WHERE username = '$uname'";
    if ($con->query($sql) === true) {
        echo '<script>alert("Rejected Seller Successfully");</script>';

        try {
            // Include PHPMailer autoloader
            

            // Create a new PHPMailer instance
            $mail = new PHPMailer();

            // Set SMTP configuration
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';             // SMTP server
            $mail->SMTPAuth   = true;                         // SMTP authentication
            $mail->Username   = 'tojeemani8@gmail.com'; // Corrected variable name
            $mail->Password   = 'untv kgri uzri luci';                  // Your Gmail password
            $mail->SMTPSecure = 'tls';                        // Enable TLS encryption
            $mail->Port       = 587;                          // TCP port to connect to
            
            // Set email content and recipients
            $mail->setFrom('tojeemani8@gmail.com', 'Tojee');
            $mail->addAddress($uname);                        // Add recipient
            $mail->isHTML(true);                              // Set email format to HTML
            $mail->Subject = 'Your Request Has Been Rejected By The Administrator';
            $mail->Body    = 'Your Request Has Been Rejected By The Administrator';

            // Send email
            if ($mail->send()) {
                echo '<script>alert("Message has been sent");</script>';
            } else {
                echo '<script>alert("Message could not be sent. Mailer Error: ' . $mail->ErrorInfo . '");</script>';
            }
        } catch (Exception $e) {
            echo '<script>alert("An error occurred: ' . $e->getMessage() . '");</script>';
        }
    } else {
        echo '<script>alert("Error: ' . $con->error . '");</script>';
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Veg Admin</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="index.html" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>Admin</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">
                            <?php
                            $uname = $_SESSION['username'];
                            echo $uname;
                            ?></h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="index.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="pendingseller.php" class="nav-item nav-link active"><i class="fa fa-th me-2"></i>Pending Requests</a>
                    <!-- <a href="form.html" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Forms</a>
                    <a href="table.html" class="nav-item nav-link"><i class="fa fa-table me-2"></i>Tables</a>
                    <a href="chart.html" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>Charts</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>Pages</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="signin.html" class="dropdown-item">Sign In</a>
                            <a href="signup.html" class="dropdown-item">Sign Up</a>
                            <a href="404.html" class="dropdown-item">404 Error</a>
                            <a href="blank.html" class="dropdown-item">Blank Page</a>
                        </div> -->
                    </div>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control border-0" type="search" placeholder="Search">
                </form>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-envelope me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Message</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all message</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-bell me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Notificatin</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Profile updated</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">New user added</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Password changed</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all notifications</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">

                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user"></i>
                                    <span class="d-none d-lg-inline-flex">
                                        <?php
                                        echo $uname;
                                        ?>
                                    </span>
                                </div>
                            </a>
                            <?php if (isset($_SESSION['username'])) {
                            ?>
                                <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                                    <a href="#" class="dropdown-item">My Profile</a>
                                    <a href="#" class="dropdown-item">Settings</a>
                                    <a href="../logout.php" class="dropdown-item">Logout</a>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">My Profile</a>
                            <a href="#" class="dropdown-item">Settings</a>
                            <a href="logout.php" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Pending Sellers</h6>
                        <a href="#">Show All</a>
                    </div>
                    <div class="table-responsive">
                    <table class="table text-start align-middle table-bordered table-hover mb-0">
    <thead>
        <tr class="text-dark">
            <th scope="col"><input class="form-check-input" type="checkbox"></th>
            <th scope="col">First Name</th>
            <th scope="col">Last Name</th>
            <th scope="col">Email</th>
            <th scope="col">Phone</th>
            <th scope="col">Zipcode</th>
            <th scope="col">City</th>
            <th scope="col">Reg Date</th>
           
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $sql = "SELECT * FROM tbl_pendingseller WHERE sts='0'";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <form action='' method='post'>
                    <td><input class='form-check-input' type='checkbox'></td>
                    <td>" . $row['s_fname'] . "</td>
                    <td>" . $row['s_lname'] . "</td>
                    <td>" . $row['s_email'] . "</td>
                    <td>" . $row['s_phone'] . "</td>
                    <td>" . $row['s_pin'] . "</td>
                    <td>" . $row['s_city'] . "</td>
                    <td>" . $row['s_create_date'] . "</td>
                  
                    <td>                       
                        <input type='hidden' name='username' value='" . $row['s_email'] . "' hidden>
                        <button type='submit' name='acti' class='btn btn-sm btn-success'>Approve</button>
                        <button type='submit' name='dele' class='btn btn-sm btn-danger'>Reject</button>
                    </td>
                </form>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='10'>No Pending Requests</td></tr>";
    }
    ?>
</tbody>


</table>


                    </div>
                </div>
            </div>
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>