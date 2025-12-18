<?php
include "connection.php";

if (!isset($_SESSION['username'])) {
    // header('Location: login.php');
} else {
    $username = $_SESSION['username'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ogani Template">
    <meta name="keywords" content="Ogani, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Veg Store</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <style>
        /* Add your CSS styles for the invoice table */
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<script>
        // Disable the browser back button
        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.go(1);
        };
    </script>
<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <header class="header">
    <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6">

                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__right">
                            <div class="header__top__right__social">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-linkedin"></i></a>
                                <a href="#"><i class="fa fa-pinterest-p"></i></a>
                            </div>
                            
                            <?php

                            if (isset($_SESSION['username'])) {

                            ?>

                            <div class="header__top__right__language">
                                <img width="25" height="25" src="https://img.icons8.com/ios-glyphs/30/user--v1.png"
                                    alt="">
                                <div>
                                    <?php
                                            echo $username;
                                            ?>
                                </div>
                                <span class="arrow_carrot-down"></span>
                                <ul class="mt-4 w-50">
                                    <li><a href="#">Profile</a></li>
                                    <li><a href="./logout.php">Logout</a></li>
                                </ul>
                            </div>



                            <?php
                            } else {
                            ?>
                            <div class="header__top__right__auth mr-4">
                                <a href="login.php"><i class="fa fa-user"></i> Login</a>
                            </div>
                            <div class="header__top__right__auth">
                                <a href="custosignup.php"><i class="fa fa-user"></i> Register</a>
                            </div>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="header__logo">
                        <a href="./index.php"><img src="img/logo.png" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="header__menu">
                        <ul>
                            <li class="active"><a href="./index.php">Home</a></li>
                            <li><a href="./shop-grid.html">Shop</a></li>
                            
                            <li><a href="./blog.html">Blog</a></li>
                            <li><a href="./contact.html">Contact</a></li>
                        </ul>
                    </nav>
                </div>
                <?php

                            if (isset($_SESSION['username'])) {

                            ?>
                <div class="col-lg-3">
                    <div class="header__cart">
                        <ul>
                            
                            <li><a href="cart.php"><i class="fa fa-shopping-bag"></i> <span>3</span></a></li>
                            <li><a href="invoice.php"><i class="fa fa-shopping-bag"></i> <span>300</span></a></li>
                        </ul>
                        <!-- <div class="header__cart__price">item: <span>$150.00</span></div> -->
                    </div>
                </div>

                <?php } ?>
            </div>
            <div class="humberger__open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>
    <!-- Header Section End -->

    <!-- Hero Section Begin -->
    <section class="hero">
    <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="hero__categories">
                        <div class="hero__categories__all">
                            <i class="fa fa-bars"></i>
                            <span>Categories</span>
                        </div>
                        
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="hero__search">
                        
                        <div class="hero__search__phone">
                            <div class="hero__search__phone__icon">
                                <i class="fa fa-phone"></i>
                            </div>
                           
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->

    <div class="container">
    <center><h1 class="mt-4">Order History</h1></center> 
    <div class="table-responsive">
        <?php
        if (!isset($_SESSION['username'])) {
            // Redirect to login page or handle unauthorized access
            // header('Location: login.php');
            exit; // Stop execution if user is not logged in
        } else {
            $username = $_SESSION['username'];
        }

        // Fetch data from tbl_invo and join with tbl_product for the current user only
        $sql = "SELECT i.invono, i.Date, i.cart_id, p.pro_name, i.u_id, i.qty, p.price 
                FROM tbl_invo i
                JOIN tbl_product p ON i.prod_id = p.prod_id
                WHERE i.username = '$username'";
        $result = $con->query($sql);

        // Check if there are any rows returned
        if ($result->num_rows > 0) {
            // Initialize total amount
            $totalAmount = 0;
        ?>
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Ordered Date</th>
                        <th>Product Name</th>
                        <th>Quantity(Kg)</th>
                        <th>Amount</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Output data of each row
                    while ($row = $result->fetch_assoc()) {
                        // Calculate total amount for each product
                        $amount = $row["qty"] * $row["price"];
                        $totalAmount += $amount;
                    ?>
                        <tr>
                            <td><?php echo $row["invono"]; ?></td>
                            <td><?php echo $row["Date"]; ?></td>
                            <td><?php echo $row["pro_name"]; ?></td>
                            <td><?php echo $row["qty"]; ?></td>
                            <td><?php echo $row["price"]; ?></td>
                            <td><?php echo $amount; ?></td>
                        </tr>
                    <?php
                    }
                    // Output total amount row
                    ?>
                    <tr>
                        <td colspan="5"><strong>Total</strong></td>
                        <td><strong><?php echo $totalAmount; ?></strong></td>
                    </tr>
                </tbody>
            </table>
        <?php
        } else {
            echo "<p>No results found for the current user.</p>";
        }
        $con->close();
        ?>
    </div>
</div>


    <!-- Add your JavaScript files here -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
   
</body>

</html>
