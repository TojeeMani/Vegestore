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


<?php
// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "veg";
$conn = new mysqli($servername, $username, $password, $database);

// Check if the connection was successful
if ($conn->connect_error) {
    // If connection failed, output an error message
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $categoryName = $_POST['catName'];

    // Check if category name already exists
    $sql_check = "SELECT * FROM tbl_subcategory WHERE subcat_name = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $categoryName);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // Category name already exists, display an error message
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
                    title: "Sub Category Already Exsists",
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    window.location.href = "Addsubcat.php"; // Redirect to the form page
                });
            </script>
        </body>
        </html>';

    } else {
        // Retrieve other form data
        $categoryId = $_POST['category'];

        // Prepare and bind parameters for SQL statement
        $sql_insert = "INSERT INTO tbl_subcategory (cat_id, subcat_name) VALUES (?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("is", $categoryId, $categoryName);

        // Execute SQL statement
        if ($stmt_insert->execute()) {
            // Success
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
                        title: "Sub Category Added successfully",
                        timer: 2000,
                        showConfirmButton: false,
                    }).then(() => {
                        window.location.href = "Addsubcat.php"; // Redirect to the form page
                    });
                </script>
            </body>
            </html>';
        } else {
            // Error
            echo '<script>alert("Error adding subcategory: ' . $conn->error . '");</script>';
        }

        // Close statement
        $stmt_insert->close();
    }

    // Close statement for check
    $stmt_check->close();
}

// Close the database connection
$conn->close();
?>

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
                        

                    </div>
                    <div>

                        <!DOCTYPE html>
                        <html lang="en">

                        <head>
                            <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            <title>Add Product</title>
                            <style>
                                body {
                                    font-family: Arial, sans-serif;
                                    background-color: #f0f0f0;
                                    color: #333;
                                    margin: 0;
                                    padding: 0;
                                }

                                .container {
                                    max-width: 600px;
                                    margin: 50px auto;
                                    background-color: #fff;
                                    padding: 20px;
                                    border-radius: 8px;
                                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                                }

                                h2 {
                                    color: #28a745;
                                }

                                .form-group {
                                    margin-bottom: 20px;
                                }

                                label {
                                    display: block;
                                    font-weight: bold;
                                }

                                input[type="text"],
                                select {
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #ccc;
                                    border-radius: 5px;
                                }

                                input[type="submit"] {
                                    background-color: #28a745;
                                    color: #fff;
                                    border: none;
                                    padding: 12px 20px;
                                    border-radius: 5px;
                                    cursor: pointer;
                                }

                                .error {
                                    color: #dc3545;
                                    font-size: 14px;
                                }
                            </style>
                        </head>

                        <body>

                            <div class="container">
                                <h2 style="color: lightblue;">Add Sub Categories</h2>
                                <form id="productForm" onsubmit="return validateForm()" method="post" action="#">
                                    <div class="container">
                                        <div class="form-group">
                                            <label for="category">Category:</label>
                                            <select id="category" name="category" onchange="updateCatId()">
                                                <option value="">Select Category</option>
                                                <!-- PHP code to populate categories dynamically -->
                                                <?php
// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "veg";
$conn = new mysqli($servername, $username, $password, $database);

// Check if the connection was successful
if ($conn->connect_error) {
    // If connection failed, output an error message
    die("Connection failed: " . $conn->connect_error);
}

session_start();
$userId = $_SESSION['userid']; // Get the user ID from the session

// Query to fetch categories added by the current user from the database
$sql = "SELECT DISTINCT cat_id, cat_name FROM tbl_category WHERE s_id = $userId";

// Execute the query
$result = $conn->query($sql);

// Check if the query was successful
if ($result && $result->num_rows > 0) {
    // Output the categories as options in the select dropdown
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . $row['cat_id'] . '">' . $row['cat_name'] . '</option>';
    }
} else {
    // If no categories found or query failed, display a message
    echo '<option value="">No categories found</option>';
}

// Close the database connection
$conn->close();
?>

                                            </select>
                                            <input type="hidden" id="catId" name="catId"> <!-- Hidden input field for cat_id -->
                                            <span id="categoryError" class="error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="catName">Sub Category Name:</label>
                                        <input type="text" id="catName" name="catName" required>
                                        <span id="subcategoryError" class="error"></span>
                                    </div>
                                    <!-- <div class="form-group">
                                        <label for="productName">Product Name:</label>
                                        <input type="text" id="productName" name="productName">
                                        <span id="productNameError" class="error"></span>
                                    </div> -->
                                    <input type="submit" value="Add ">
                                </form>

                                <script>
                                    function updateCatId() {
                                        var categorySelect = document.getElementById('category');
                                        var catIdInput = document.getElementById('catId');
                                        catIdInput.value = categorySelect.value;
                                    }
                                </script>

                            </div>

                            <script>
                                function updateCatId() {
                                    var categorySelect = document.getElementById('category');
                                    var catIdInput = document.getElementById('catId');
                                    catIdInput.value = categorySelect.value;
                                }

                                document.getElementById('catName').addEventListener('input', function() {
                                    validateSubcategoryName();
                                });

                                function validateSubcategoryName() {
                                    var subcategoryInput = document.getElementById('catName').value.trim();
                                    var errorMessageSpan = document.getElementById('subcategoryError');

                                    // Use a regex to allow only alphabetic characters and spaces
                                    var subcategoryRegex = /^[A-Za-z\s]+$/;

                                    if (!subcategoryRegex.test(subcategoryInput)) {
                                        errorMessageSpan.textContent = 'Subcategory name can only contain alphabetical characters';
                                    } else {
                                        errorMessageSpan.textContent = '';
                                    }
                                }
                            </script>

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

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>