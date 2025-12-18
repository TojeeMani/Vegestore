<?php
error_reporting(E_ERROR | E_PARSE);
include '../connection.php';

// Start session if not already started
session_start();

// Redirect to login page if session username is not set
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit; // Terminate script to prevent further execution
}

// Handle form submissions for blocking sellers
if (isset($_POST['del'])) {
    $username = $_POST['username'];

    // Query to fetch the status of the seller
    $s = "SELECT Status FROM tbl_login WHERE username = '$username'";
    $result = $con->query($s);

    // Check if the query was successful
    if ($result) {
        // Check if the seller is already blocked
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $status = $row['Status'];
            if ($status == 3) {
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
                            icon: "error",
                            title: "Seller Already Blocked",
                            timer: 2000,
                            showConfirmButton: false,
                        }).then(() => {
                            window.location.href = "index.php"; // Redirect to the form page
                        });
                    </script>
                </body>
                </html>';
                exit; // Terminate script execution
            }
        } else {
            echo '<script>alert("Seller not found.");</script>';
            exit; // Terminate script execution
        }
    } else {
        echo '<script>alert("Error fetching seller status.");</script>';
        exit; // Terminate script execution
    }

    // Update the status of the seller to blocked
    $sql = "UPDATE tbl_login SET Status = '3' WHERE username = '$username'";
    if ($con->query($sql) === true) {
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
                    title: "Seller Blocked Successfully",
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    window.location.href = "index.php"; // Redirect to the form page
                });
            </script>
        </body>
        </html>';
    } else {
        echo '<script>alert("Failed to block seller.");</script>';
    }
}


// Check if form is submitted
if (isset($_POST['act'])) {
    // Retrieve username from form
    $username = $_POST['username'];
    $s = "SELECT Status FROM tbl_login WHERE username = '$username'";
    $result = $con->query($s);

    // Check if the query was successful
    if ($result) {
        // Check if the seller is already blocked
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $status = $row['Status'];
            if ($status == 0) {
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
                            icon: "error",
                            title: "Seller Already Active",
                            timer: 2000,
                            showConfirmButton: false,
                        }).then(() => {
                            window.location.href = "index.php"; // Redirect to the form page
                        });
                    </script>
                </body>
                </html>';
                exit; // Terminate script execution
            }
        } else {
            echo '<script>alert("Seller not found.");</script>';
            exit; // Terminate script execution
        }
    } else {
        echo '<script>alert("Error fetching seller status.");</script>';
        exit; // Terminate script execution
    }
    // SQL query to update status
    $sql = "UPDATE tbl_login SET Status = '0' WHERE username = '$username'";

    // Execute the SQL query
    if ($con->query($sql) === TRUE) {
        // Output success message using SweetAlert2
        echo <<<HTML
        <!DOCTYPE html>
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
                    title: "Status Updated Successfully",
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    window.location.href = "index.php"; // Redirect to the login page
                });
            </script>
        </body>
        </html>
HTML;

        // End PHP script after displaying the success message
        exit();
    } else {
        // Display error message if SQL query fails
        echo "Error updating status: " . $con->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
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
                <form action="" method="post">
                    <div class="navbar-nav w-100">
                        <a href="index.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                        <div>
                            <div>
                                <a href="pendingseller.php" class="nav-item nav-link"><i class="fa fa-th me-2"></i>Pending Requests</a>
                            </div>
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
                </form>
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
                            <span class="d-none d-lg-inline-flex">
                                <?php
                                if (isset($row['s_fname']) && isset($row['s_lname'])) {
                                    echo $row['s_fname'] . ' ' . $row['s_lname'];
                                } else {
                                    echo 'Unknown';
                                }
                                ?>
                            </span>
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
                </div>
            </nav>
            <!-- Navbar End -->

            <!-- Recent Sales Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0"  style="color: green;">Registered Sellers</h6>
                        <a href="">Show All</a>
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
                                $sql = "SELECT * FROM tbl_seller";
                                $result = $con->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>
                <td><input class='form-check-input' type='checkbox'></td>
                <td>" . $row['s_fname'] . "</td>
                <td>" . $row['s_lname'] . "</td>
                <td>" . $row['s_email'] . "</td>
                <td>" . $row['s_phone'] . "</td>
                <td>" . $row['s_pin'] . "</td>
                <td>" . $row['s_city'] . "</td>
                <td>" . $row['s_create_date'] . "</td>
                <td>
                    <form action='' method='post'>
                        <input type='hidden' name='username' value='" . $row['s_email'] . "'>
                        <button type='submit' name='act' class='btn btn-sm btn-success'>Active</button>
                        <button type='submit' name='del' class='btn btn-sm btn-danger'>Inactive</button>
                    </form>
                </td>
            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='9'>No sellers found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Recent Sales End -->

            <!-- Rejected Sellers Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0 text-center" style="color: red;">Rejected Sellers</h6>
                        <a href="">Show All</a>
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
                                    </tr>
                            </thead>
                            <tbody>
                                
                                <?php
                                $sql = "SELECT * FROM tbl_pendingseller where sts='3'";
                                $result = $con->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>
                                        <td><input class='form-check-input' type='checkbox'></td>
                                        <td>" . $row['s_fname'] . "</td>
                                        <td>" . $row['s_lname'] . "</td>
                                        <td>" . $row['s_email'] . "</td>
                                        <td>" . $row['s_phone'] . "</td>
                                        <td>" . $row['s_pin'] . "</td>
                                        <td>" . $row['s_city'] . "</td>
                                        <td>" . $row['s_create_date'] . "</td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='9'>No sellers found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Rejected Sellers End -->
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
    <script>
        history.pushState(null, null, location.href);
        window.onpopstate = function() {
            history.go(1);
        };
    </script>

</body>

</html>
