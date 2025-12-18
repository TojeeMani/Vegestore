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


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Seller Dashboard</title>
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
                <a href="index.php" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>Seller</h3>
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
                        <span>Seller</span>
                    </div>
                </div>
                <form action="" method="post">
                    <div class="navbar-nav w-100">
                        <a href="index.php" class="nav-item nav-link "><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                        <div>
                            <div>
                                <a href="Add.php" class="nav-link active dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Add</a>
                                <div class="dropdown-menu bg-transparent border-0">
                                    <a href="Addcat.php" class="dropdown-item">Categories</a>
                                    <a href="Addsubcat.php" class="dropdown-item">Subcategores</a>
                                    <a href="element.html" class="dropdown-item">Other Elements</a>
                                </div>


                            </div>

                        </div>
                        <a href="Add.php" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Add Product</a>
                        <div class="nav-item dropdown">
                    <a href="Add.php" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Update</a>
                    <div class="dropdown-menu bg-transparent border-0">
                            <a href="Deletesubcat.php" class="dropdown-item"> Delete SubCategories</a>
                            <a href="Deletecat.php" class="dropdown-item"> Delete Categores</a>
                            <a href="" class="dropdown-item">Other </a>
                        </div>

                    </div>



                        

                        <a href="table.html" class="nav-item nav-link"><i class="fa fa-table me-2"></i>Orders</a>
                        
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
                        <h6 class="mb-0" style="color: green;"></h6>
                        <a href="">Show All</a>

                    </div>
                    <div>


                        <!DOCTYPE html>
                        <html lang="en">

                        <head>
                            <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            <title>Add Category</title>
                            <style>
                                body {
                                    font-family: Arial, sans-serif;
                                    background-color: #f0f0f0;
                                }

                                .container {
                                    max-width: 400px;
                                    margin: 50px auto;
                                    background-color: #fff;
                                    padding: 20px;
                                    border-radius: 8px;
                                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                                }

                                h2 {
                                    text-align: center;
                                }

                                .form-group {
                                    margin-bottom: 20px;
                                }

                                label {
                                    font-weight: bold;
                                }

                                input[type="text"],
                                input[type="number"] {
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #ccc;
                                    border-radius: 5px;
                                }

                                input[type="submit"] {
                                    background-color: #007bff;
                                    color: #fff;
                                    border: none;
                                    padding: 12px 20px;
                                    border-radius: 5px;
                                    cursor: pointer;
                                }



                                .error {
                                    color: red;
                                }

                                .is-invalid {
                                    border: 1px solid red;
                                }
                            </style>
                        </head>

                        <body>

                            <?php
                            // Database connection
                            $servername = "localhost";
                            $username = "root";
                            $password = "";
                            $database = "veg";

                            // Create connection
                            $conn = new mysqli($servername, $username, $password, $database);

                            // Check connection
                            if ($conn->connect_error) {
                                die("Connection failed: " . $conn->connect_error);
                            }

                            // Function to check if the category already exists
                            function categoryExists($conn, $catName)
                            {
                                $sql = "SELECT cat_id FROM tbl_category WHERE cat_name = ?";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("s", $catName);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                return $result->num_rows > 0;
                            }

                            // Insert category into the database
                            if (isset($_POST['add'])) {
                                session_start();
                                $catName = $_POST['catName'];
                                $userId = $_SESSION['userid']; // Get the user ID from the session
                                //echo "<script>alert('$userId');</script>";


                                // Check if the category already exists
                                if (categoryExists($conn, $catName)) {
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
                                                title: "Category Already Exsists",
                                                timer: 2000,
                                                showConfirmButton: false,
                                            }).then(() => {
                                                window.location.href = "Addcat.php"; // Redirect to the form page
                                            });
                                        </script>
                                    </body>
                                    </html>';

                                }
                                else {
                                    

                                // Insert the category
                                $sql = "INSERT INTO tbl_category (cat_name, s_id) VALUES (?, ?)";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("si", $catName, $userId);
                                

                             
                                if ($stmt->execute()) {
                                    // Category added successfully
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
                    title: "Category Added successfully",
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    window.location.href = "Addcat.php"; // Redirect to the form page
                });
            </script>
        </body>
        </html>';
                                } else {
                                    // Error occurred while adding category
                                    echo "Error: " . $sql . "<br>" . $conn->error;
                                }
                            }
                        }

                            // Close connection
                            $conn->close();
                            ?>




                            <div class="container">
                                <h2>Add Category</h2>
                                <form action="#" method="post" onsubmit="return validateForm()">

                                    <div class="form-group">
                                        <label for="catName">Category Name:</label>
                                        <input type="text" id="catName" name="catName" required>
                                        <span id="catNameError" class="error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="submit" name="add" value="Add Category">
                                    </div>
                                </form>
                            </div>

                        </body>

                        </html>




                    </div>
                    <div class="table-responsive">

                    </div>
                </div>
            </div>
            <!-- Recent Sales End -->

            <!-- Rejected Sellers Start -->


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
    <script>
        window.onload = function() {
            // Get the input element
            var catNameInput = document.getElementById('catName');
            // Get the error span element
            var catNameError = document.getElementById('catNameError');
            // Add event listener for input
            catNameInput.addEventListener('input', function() {
                // Regular expression to allow only characters
                var regex = /^[a-zA-Z\s]*$/;
                // Check if the input value matches the regex
                if (!regex.test(catNameInput.value)) {
                    // Show error message if input doesn't match regex
                    catNameError.textContent = "Only characters are allowed.";
                    catNameInput.classList.add('is-invalid');
                } else {
                    // Clear error message if input matches regex
                    catNameError.textContent = "";
                    catNameInput.classList.remove('is-invalid');
                }
            });
        };
    </script>
    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>