<?php
include "connection.php";


if (!isset($_SESSION['username'])) {
    // header('Location: login.php');
} else {
    $username = $_SESSION['username'];
}
if (isset($_POST['minus'])) {
    $prodid = $_POST['prodid'];
    $mql = "update tbl_cart set qty = qty - 1 where prod_id = $prodid;";
    $con->query($mql);
}
if (isset($_POST['plus'])) {
    $prodid = $_POST['prodid'];
    $mql = "update tbl_cart set qty = qty + 1 where prod_id = $prodid;";
    $con->query($mql);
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <style>
        .cart-item-image {
            width: 100px;
            /* Adjust width as needed */
            height: auto;
            /* Maintain aspect ratio */
            /* You can also specify a fixed height if necessary */
        }
    </style>

    <!-- Header Section Begin -->
    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="header__top__left">
                           
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="header__top__right">
                            <div class="header__top__right__social">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-linkedin"></i></a>
                                <a href="#"><i class="fa fa-pinterest-p"></i></a>
                            </div>
                            

                            <?php

                            if (isset($_SESSION['username'])) {

                                //echo "<script> alert('" . $_SESSION['username'] . "');</script>";

                            ?>

                                <div class="header__top__right__language">
                                    <img width="25" height="25" src="https://img.icons8.com/ios-glyphs/30/user--v1.png" alt="">
                                    <div>
                                        <?php
                                        echo $username;
                                        ?>
                                    </div>
                                    <span class="arrow_carrot-down"></span>
                                    <ul class="mt-4 w-50">
                                        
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
                        <a href="./index.html"><img src="img/logo.png" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="header__menu">
                        <ul>
                            <li><a href="./index.php">Home</a></li>
                            <li class="active"><a href="./index.php">Shop</a></li>
                            
                            <li><a href="./blog.html">Blog</a></li>
                            <li><a href="./contact.html">Contact</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-3">
                    <div class="header__cart">
                        <ul>
                            
                            <li><a href="#"><i class="fa fa-shopping-bag"></i> <span>3</span></a></li>
                        </ul>
                       
                    </div>
                </div>
            </div>
            <div class="humberger__open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>
    <!-- Header Section End -->

    <!-- Hero Section Begin -->
    <!-- <section class="hero hero-normal">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="hero__categories">
                        <div class="hero__categories__all">
                            <i class="fa fa-bars"></i>
                            <span>All departments</span>
                        </div>
                        
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="hero__search">
                        <div class="hero__search__form">
                            <form action="#">
                                <div class="hero__search__categories">
                                    All Categories
                                    <span class="arrow_carrot-down"></span>
                                </div>
                                <input type="text" placeholder="What do yo u need?">
                                <button type="submit" class="site-btn">SEARCH</button>
                            </form>
                        </div>
                        <div class="hero__search__phone">
                            <div class="hero__search__phone__icon">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="hero__search__phone__text">
                                <h5>+65 11.188.888</h5>
                                <span>support 24/7 time</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Hero Section End -->

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Shopping Cart</h2>
                        <div class="breadcrumb__option">
                            <a href="./index.html">Home</a>
                            <span>Shopping Cart</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Shoping Cart Section Begin -->
    <section class="shoping-cart spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="shoping__cart__table">
                        <table>
                            <thead>
                                <tr>
                                    <th class="shoping__product">Products</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uql = "SELECT u_id FROM tbl_customer WHERE username = '$username';";
                                $rq = $con->query($uql);
                                $res = $rq->fetch_assoc();
                                $useid = $res['u_id'];
                                $sql = "SELECT * FROM tbl_cart where u_id = '$useid';";
                                $result = $con->query($sql);
                                while ($row = $result->fetch_assoc()) {
                                    $cart_id = $row['cart_id'];
                                    $prodid = $row['prod_id'];
                                    $pql = "SELECT * FROM tbl_product WHERE prod_id = '$prodid';";
                                    $resna = $con->query($pql);
                                    while ($row1 = $resna->fetch_assoc()) {
                                ?>
                                        <tr>
                                            <td class="shoping__cart__item">
                                                <img src="<?php echo 'uploads/' . $row1['pro_image'] ?>" alt="" class="cart-item-image">
                                                <h5><?php echo $row1['pro_name'] ?></h5>
                                            </td>

                                            <td class="shoping__cart__price">
                                                <?php echo 'Rs.' . $row1['price']; ?>
                                            </td>

                                            <td>
                                                <div class="quantity">
                                                    <div>
                                                        <form action="#" method="post">
                                                            <input type="hidden" name="prodid" value="<?php echo $prodid; ?>">
                                                            <!-- <button type="button" class="decrement">-</button> -->
                                                            <input type="submit" value="-" name="minus">
                                                      
                                                            <span class="quantity-value">1</span>
                                                            <input type="submit" value="+" name="plus">
                                                            
                                                            <!-- <button type="button" class="increment">+</button> -->
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>


                                            <td class="shoping__cart__total">
                                                <?php
                                                // Calculate total
                                                $total = $row1['price'] * $row['qty'];
                                                echo 'Rs' . number_format($total, 2); // Format total with two decimal places
                                                ?>
                                            </td>

                                            <td class="shoping__cart__item__close">
    <button class="remove-cart-item" data-cart-id="<?php echo $cart_id; ?>">
        <i class="fas fa-times"></i> <!-- Font Awesome icon for remove symbol -->
    </button>
</td>

                                        </tr>
                                <?php
                                    }
                                }

                                ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="shoping__cart__btns">
                        <a href="index.php" class="primary-btn cart-btn">CONTINUE SHOPPING</a>
                        <!-- <a href="#" class="primary-btn cart-btn cart-btn-right"><span class="icon_loading"></span>
                            Upadate Cart</a>
                    </div> -->
                </div>
                <!-- <div class="col-lg-6">
                    <div class="shoping__continue">
                        <div class="shoping__discount">
                            <h5>Discount Codes</h5>
                            <form action="#">
                                <input type="text" placeholder="Enter your coupon code">
                                <button type="submit" class="site-btn">APPLY COUPON</button>
                            </form>
                        </div>
                    </div>
                </div> -->
                <div class="col-lg-6">
                    <div class="shoping__checkout">
                        <h5>Cart Total</h5>
                        <ul>
                            <?php
                            // Initialize total amount
                            $totalAmount = 0;

                            // Query to fetch cart items
                            $sql = "SELECT * FROM tbl_cart WHERE u_id = '$useid';";
                            $result = $con->query($sql);

                            // Loop through cart items
                            while ($row = $result->fetch_assoc()) {
                                $prodid = $row['prod_id'];
                                $qty = $row['qty'];

                                // Query to fetch product details
                                $pql = "SELECT * FROM tbl_product WHERE prod_id = '$prodid';";
                                $resna = $con->query($pql);

                                // Fetch product details
                                if ($row1 = $resna->fetch_assoc()) {
                                    // Calculate total for each item
                                    $totalItem = $row1['price'] * $qty;

                                    // Display total for each item


                                    // Add total of current item to total amount
                                    $totalAmount += $totalItem;
                                }
                            }

                            // Display overall total
                            echo '<li><div style="text-align: center;"><span>Rs' . number_format($totalAmount, 2) . '</span></div></li>';

                            ?>



                        </ul>
                        <a href="checkout.php" class="primary-btn">PROCEED TO CHECKOUT</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Shoping Cart Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="footer__about">
                        <div class="footer__about__logo">
                            <a href="./index.html"><img src="img/logo.png" alt=""></a>
                        </div>
                        <ul>
                            <li>Address: 60-49 Road 11378 New York</li>
                            <li>Phone: +65 11.188.888</li>
                            <li>Email: hello@colorlib.com</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-1">
                    <div class="footer__widget">
                        <h6>Useful Links</h6>
                        <ul>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">About Our Shop</a></li>
                            <li><a href="#">Secure Shopping</a></li>
                            <li><a href="#">Delivery infomation</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Our Sitemap</a></li>
                        </ul>
                        <ul>
                            <li><a href="#">Who We Are</a></li>
                            <li><a href="#">Our Services</a></li>
                            <li><a href="#">Projects</a></li>
                            <li><a href="#">Contact</a></li>
                            <li><a href="#">Innovation</a></li>
                            <li><a href="#">Testimonials</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="footer__widget">
                        <h6>Join Our Newsletter Now</h6>
                        <p>Get E-mail updates about our latest shop and special offers.</p>
                        <form action="#">
                            <input type="text" placeholder="Enter your mail">
                            <button type="submit" class="site-btn">Subscribe</button>
                        </form>
                        <div class="footer__widget__social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-pinterest"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="footer__copyright">
                        <div class="footer__copyright__text">
                            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                                Copyright &copy;<script>
                                    document.write(new Date().getFullYear());
                                </script> All rights reserved | This template is made with <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
                                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                        </div>
                        <div class="footer__copyright__payment"><img src="img/payment-item.png" alt=""></div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        document.querySelectorAll('.pro-qty').forEach(item => {
            const quantityValue = item.querySelector('.quantity-value');
            const incrementBtn = item.querySelector('.increment');
            const decrementBtn = item.querySelector('.decrement');

            incrementBtn.addEventListener('click', function() {
                let quantity = parseInt(quantityValue.textContent);
                quantity++;
                quantityValue.textContent = quantity;
            });

            decrementBtn.addEventListener('click', function() {
                let quantity = parseInt(quantityValue.textContent);
                if (quantity > 1) {
                    quantity--;
                    quantityValue.textContent = quantity;
                }
            });
        });


        $('.remove-cart-item').on('click', function() {
            // Retrieve cart_id from the clicked button's data attribute
            var cartId = $(this).data('cart-id');

            // Displaying 'Remove' alert for testing
            // alert('Remove');

            // AJAX request to remove the item from the cart
            $.ajax({
                url: 'remove_cart_item.php',
                type: 'POST',
                data: {
                    cart_id: cartId
                },
                success: function(response) {
                    if (response.trim() === "success") {
                        // Item removed successfully, perform any UI update if needed
                        // alert("Item removed from cart successfully.");
                        // For example, you can reload the cart or remove the item from the UI
                        location.reload(); // Example: Reload the page
                    } else {
                        // Handle failure case
                        // alert("Failed to remove item from cart.");
                    }
                },
                error: function() {
                    // Handle AJAX error
                    // alert("An error occurred while processing your request.");
                }
            });
        });
    </script>


</body>

</html>