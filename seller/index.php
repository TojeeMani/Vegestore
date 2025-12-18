<?php
include '../connection.php';

if (isset($_SESSION['username'])) {
} else {
    header("Location: ../login.php");
}
$selleridSession = $_SESSION['userid'];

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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                            // echo "<script>alert('".$uname."')</script>";

                            echo $uname;
                            ?></h6>
                        <span>Seller</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="index.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <div class="nav-item dropdown">
                        <a href="Add.php" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Add</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="Addcat.php" class="dropdown-item">Categories</a>
                            <a href="Addsubcat.php" class="dropdown-item">Subcategores</a>
                          
                        </div>

                    </div>


                    <a href="Add.php" class="nav-item nav-link "><i class="fa fa-keyboard me-2"></i>Add Product</a>
                    <div class="nav-item dropdown">
                        <a href="Add.php" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Update</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="Deletesubcat.php" class="dropdown-item"> Delete SubCategories</a>
                            <a href="Deletecat.php" class="dropdown-item"> Delete Categores</a>
                            <a href="edit.php" class="dropdown-item"> Edit Categores</a>
                            <a href="" class="dropdown-item">Other </a>
                        </div>

                    </div>


                    <a href="orders.php" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Orders</a>
                    <!-- <a href="table.html" class="nav-item nav-link"><i class="fa fa-table me-2"></i>Tables</a>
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
                            <span class="d-none d-lg-inline-flex">
                                <?php
                                if (isset($row['s_fname']) && isset($row['s_lname'])) {
                                    echo $row['s_fname'] . ' ' . $row['s_lname'];
                                } else {
                                    echo 'Unknown';
                                }
                                ?>
                            </span> </a>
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


            <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">


                    </div>
                    <div class="table-responsive">
                        <div class="container">
                            <h2>Product List</h2>
                            <table class="table">
                                <thead>
                                    <tr style="color: darkblue;">
                                    
                                        <th>Product Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Origin</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody>
    <?php
    // Ensure that $con is a valid database connection object
    // For demonstration purposes, I'll assume $con is already defined.

    $sql = "SELECT * FROM tbl_product WHERE s_id = $selleridSession AND sts='0'";
    $result = $con->query($sql);

    if ($result && $result->num_rows > 0) {
        $serialNumber = 1; // Initialize serial number counter
        while ($row = $result->fetch_assoc()) {
            $stockColor = '';
            $stock = intval($row['pro_stock']); // Convert stock to integer

            // Apply different colors based on the stock value
            if ($stock < 10) {
                $stockColor = 'color: red;'; // Less than 10, highlight in red
                $stockMessage = 'Low Stock';
            } elseif ($stock >= 10 && $stock <= 20) {
                $stockColor = 'color: purple;'; // Between 10 and 20, highlight in purple
                $stockMessage = '';
            } else {
                $stockColor = 'color: green;'; // Above 20, highlight in green
                $stockMessage = '';
            }

            echo "<tr>
                <td>" . $row['pro_name'] . "</td>
                <td>" . $row['description'] . "</td>
                <td>₹" . $row['price'] . "</td>
                <td style='" . $stockColor . "'>" . $row['pro_stock'];
            
            // Display message for low stock
            if ($stockMessage !== '') {
                echo "<br><span style='font-size: 10px; color: red;'>$stockMessage</span>";
            }
            
            echo "</td>
                <td>" . $row['origin'] . "</td>
                <td>
                    <div style='width: 100px; height: 100px; overflow: hidden; border-radius: 50%;'>
                        <img src='" . $row['pro_image'] . "' width='100' height='100' style='object-fit: cover;'>
                    </div>
                </td>
                <td>
                    <form action='#' method='post'>
                        <input type='hidden' name='prod_id' value='" . $row['prod_id'] . "'>
                        <button type='button' class='btn btn-sm btn-primary editButton' data-toggle='modal' data-target='#editModal'>Edit</button>
                        <button type='submit' name='delete' class='btn btn-sm btn-danger'>Delete</button>
                    </form>
                </td>
            </tr>";
            $serialNumber++; // Increment serial number counter
        }
    } else {
        echo "<tr><td colspan='8'>No products found</td></tr>";
    }



    
        








    ?>
</tbody>


                            </table>
                        </div>
                    </div>
                </div>
            </div>

















            <!-- Edit Modal -->
            <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Product</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="editForm" action="edit_product.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="prod_id" id="prod_id" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="product_name">Product Name</label>
                                    <input type="text" class="form-control" id="product_name" name="product_name">
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="price">Price</label>
                                    <input type="text" class="form-control" id="price" name="price">
                                </div>
                                <div class="form-group">
                                    <label for="stock">Stock</label>
                                    <input type="text" class="form-control" id="stock" name="stock">
                                </div>
                                <div class="form-group">
                                    <label for="origin">Origin</label>
                                    <input type="text" class="form-control" id="origin" name="origin">
                                </div>
                                <div class="form-group">
                                    Image :
                                    <img src="" class="img-fluid rounded-circle" id="product_image" style="width: 100px; height: 100px;">
                                    <input type="file" class="form-control" id="image" name="image">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" form="editForm" class="btn btn-primary">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>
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
    <script>
        history.pushState(null, null, location.href);
        window.onpopstate = function() {
            history.go(1);
        };
    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.editButton').click(function() {
                // Retrieve product details for editing
                var productRow = $(this).closest('tr');
                var productName = productRow.find('td:eq(0)').text();
                var description = productRow.find('td:eq(1)').text();
                var price = productRow.find('td:eq(2)').text();
                var stock = productRow.find('td:eq(3)').text();
                var origin = productRow.find('td:eq(4)').text();
                var productId = productRow.find('input[name="prod_id"]').val();
                var imagePath = productRow.find('td:eq(5) img').attr('src'); // Assuming the image path is in the 6th column

                // Populate modal with product details
                $('#product_name').val(productName);
                $('#description').val(description);
                $('#price').val(price);
                $('#stock').val(stock);
                $('#origin').val(origin);
                $('#prod_id').val(productId);

                // Set the src attribute of the product image
                $('#product_image').attr('src', imagePath);
            });
        });
    </script>


</body>

</html>
<?php
if (isset($_POST['delete'])) {
    // Retrieve product ID from form data
    $pid = $_POST['prod_id'];

    // JavaScript code to show confirmation dialog using SweetAlert
    echo '<script>
            // Display SweetAlert confirmation dialog
            Swal.fire({
                title: "Are you sure?",
                text: "You won\'t be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    // If user confirms, submit the form
                    document.getElementById("deleteForm").submit();
                }
            });
          </script>';

    // Form for deleting the product
    echo '<form id="deleteForm" action="#" method="post" style="display: none;">
            <input type="hidden" name="prod_id" value="' . $pid . '">
            <input type="hidden" name="confirm_delete" value="1">
          </form>';
}

// Check if confirmation is received and perform deletion
if (isset($_POST['confirm_delete']) && $_POST['confirm_delete'] == 1) {
    $pid = $_POST['prod_id'];

    $sql = "UPDATE tbl_product SET sts='1' WHERE prod_id='$pid'";
    if ($con->query($sql) === TRUE) {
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
                // Display SweetAlert success message
                Swal.fire({
                    icon: "success",
                    title: "Product Removed Successfully",
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    window.location.href = "index.php"; // Redirect to the form page
                });
            </script>
        </body>
        </html>';
    } else {
        // Handle failure
    }
}
?>