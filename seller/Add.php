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
$selleridSession=$_SESSION['userid'];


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
                                    
                                </div>

                            </div>


                        </div>
                        <a href="Add.php" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Add Product</a>
                        <div class="nav-item dropdown">
                            <a href="Add.php" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Update</a>
                            <div class="dropdown-menu bg-transparent border-0">
                                <a href="Deletesubcat.php" class="dropdown-item"> Delete SubCategories</a>
                                <a href="Deletecat.php" class="dropdown-item"> Delete Categores</a>
                           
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
                        <a href="">Show All</a>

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
                                <h2>Add Product</h2>
                               

                                <form id="productForm" method="post" action="insert_product.php" enctype="multipart/form-data" onsubmit="return validateForm()">
                                    <div class="form-group">
                    
   <?php echo $sellerid?> 
                                        <label for="productName">Product Name:</label> 
                                        <input type="text" class="form-control" id="productName" name="productName" required oninput="validateProductName()">
                                        <span id="productName_error" style="color: red;"></span>
                                    </div>

                                    <div class="form-group">
                                        <label for="subcategory">Subcategory:</label>
                                        <select class="form-control" id="subcategory" name="subcategory" required>
                                            <option value="">Select Subcategory</option>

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

                                            // Query to fetch categories from the database
                                            $sql = "SELECT DISTINCT subcat_id, subcat_name FROM tbl_subcategory";

                                            // Execute the query
                                            $result = $conn->query($sql);

                                            // Check if the query was successful
                                            if ($result && $result->num_rows > 0) {
                                                // Output the categories as options in the select dropdown
                                                while ($row = $result->fetch_assoc()) {
                                                    echo '<option value="' . $row['subcat_id'] . '">' . $row['subcat_name'] . '</option>';
                                                }
                                            } else {
                                                // If no categories found or query failed, display a message
                                                echo '<option value="">No categories found</option>';
                                            }

                                            // Close the database connection
                                            $conn->close();
                                            ?>
                                            <!-- PHP code to populate subcategories dynamically -->
                                        </select>
                                        <input type="hidden" id="subcatId" name="subcatId">
                                    </div>
                                    <div class="form-group">
                                        <label for="description">Description:</label>
                                        <input type="text" class="form-control" id="description" name="description" oninput="validateDescription()">
                                        <span id="description_error" style="color: red;"></span>
                                    </div>

                                    <div class="form-group">
                                        <label for="price">Price:</label>
                                        <input type="text" class="form-control" id="price" name="price" required oninput="validatePrice(event)">
                                        <span id="price_error" style="color: red;"></span>
                                    </div>
                                    <!-- <div class="form-group">
                <label for="unit">Unit:</label>
                <input type="text" class="form-control" id="unit" name="unit">
            </div> -->
                                    <div class="form-group">
                                        <label for="stock">Stock:</label>
                                        <input type="text" class="form-control" id="stock" name="stock" required oninput="validateStock(event)">
                                        <span id="stock_error" style="color: red;"></span>
                                 
                                    <div class="form-group">
                                        <label for="image">Image</label>
                                        <input type="file" class="form-control-file" id="image" name="image" accept="image/*" onchange="validateImage(event)" required>
                                        <img id="imagePreview" src="#" alt="Preview" style="display: none; max-width: 100%; height: auto; margin-top: 10px;">
                                        <span id="image_error" style="color: red;"></span>
                                    </div>

                                    <div class="form-group">
    <label for="origin">Origin:</label>
    <input type="text" class="form-control" id="origin" name="origin" oninput="validateOrigin(event)">
    <span id="origin_error" style="color: red;"></span>
</div>
                                    <input type="submit" class="btn btn-primary" value="Add Product" name="sub">
                                </form>
                            </div>
                            <script>
                                history.pushState(null, null, location.href);
                                window.onpopstate = function() {
                                    history.go(1);
                                };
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


    <script>
        function validateProductName() {
            var productNameInput = document.getElementById("productName");
            var productNameValue = productNameInput.value.trim();
            var errorMessageSpan = document.getElementById("productName_error");

            // Use a regex to allow only alphabetical characters
            var productNameRegex = /^[A-Za-z\s]+$/;

            if (!productNameRegex.test(productNameValue)) {
                errorMessageSpan.textContent = 'Only alphabetical characters are allowed';
                productNameInput.setCustomValidity('Only alphabetical characters are allowed');
            } else {
                errorMessageSpan.textContent = '';
                productNameInput.setCustomValidity('');
            }
        }


        function validateDescription() {
            var descriptionInput = document.getElementById('description').value.trim();
            var errorMessageSpan = document.getElementById('description_error');

            // Use a regex to allow only alphabetic characters and spaces
            var descriptionRegex = /^[A-Za-z\s]+$/;

            if (!descriptionRegex.test(descriptionInput)) {
                errorMessageSpan.textContent = 'Description can only contain alphabetical characters';
            } else {
                errorMessageSpan.textContent = '';
            }
        }

        function validateImage(event) {
            const file = event.target.files[0];
            const imageType = /^image\//; // Regular expression to check image types

            if (!file || !imageType.test(file.type)) {
                document.getElementById('image_error').textContent = 'Only image files are allowed';
                document.getElementById('imagePreview').style.display = 'none';
                event.target.value = ''; // Clear the input field
            } else {
                document.getElementById('image_error').textContent = '';
                displayImagePreview(file);
            }
        }

        function displayImagePreview(file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const imagePreview = document.getElementById('imagePreview');
                imagePreview.src = event.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        function validateStock(event) {
            const input = event.target;
            const inputValue = input.value;
            const regex = /^[0-9]*$/; // Regular expression to match only numbers

            if (!regex.test(inputValue)) {
                document.getElementById('stock_error').textContent = 'Only numbers are allowed';
                input.value = ''; // Clear the input field
            } else {
                document.getElementById('stock_error').textContent = '';
            }
        }

        function validatePrice(event) {
    const input = event.target;
    const inputValue = input.value;
    const regex = /^\d{1,4}(?:\.\d{1,2})?$/; // Regular expression to match numbers with up to 4 digits before the decimal point and up to 2 decimal places

    if (!regex.test(inputValue)) {
        document.getElementById('price_error').textContent = 'Price should have up to 4 digits before the decimal point and up to 2 decimal places';
        input.value = ''; // Clear the input field
    } else {
        document.getElementById('price_error').textContent = '';
    }
}


        function validateOrigin(event) {
        const input = event.target;
        const inputValue = input.value;
        const regex = /^[a-zA-Z\s]*$/; // Regular expression to match only alphabetical characters and spaces

        if (!regex.test(inputValue)) {
            document.getElementById('origin_error').textContent = 'Only characters are allowed';
            input.value = ''; // Clear the input field
        } else {
            document.getElementById('origin_error').textContent = '';
        }
    }
    </script>



    <!-- Bootstrap JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>

<!-- Template Javascript -->
<script src="js/main.js"></script>
</body>

</html>
