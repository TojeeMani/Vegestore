<?php
include "connection.php";


if (!isset($_SESSION['username'])) {
    // header('Location: login.php');
} else {
    $username = $_SESSION['username'];
}

// if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['checkout_submit'])) {
//     // Include your database connection code
    
//     // Check if form fields are set and not empty
//     if (!empty($_POST['fname']) && !empty($_POST['lname']) && !empty($_POST['coun']) && !empty($_POST['stadd']) && !empty($_POST['town']) && !empty($_POST['state']) && !empty($_POST['pin']) && !empty($_POST['ph']) && !empty($_POST['email']) && !empty($_POST['onotes'])) {
//         // Assign form field values to variables
//         $fname = $_POST['fname'];
//         $lname = $_POST['lname'];
//         $coun = $_POST['coun'];
//         $stadd = $_POST['stadd'];
//         $town = $_POST['town'];
//         $state = $_POST['state'];
//         $pin = $_POST['pin'];
//         $ph = $_POST['ph'];
//         $email = $_POST['email'];
//         $onotes = $_POST['onotes'];
//         $prodid = $_POST['prodid'];

//         // Prepare and execute the SQL query to insert data into tbl_checkout
//         $sql = "INSERT INTO tbl_checkout (f_name, l_name, country, address, town, state, pin, email, note, phone,prod_id)
//                 VALUES ('$fname', '$lname', '$coun', '$stadd', '$town', '$state', '$pin', '$email', '$onotes', $ph,'$prodid')";

//         if ($con->query($sql) === TRUE) {
//             echo "New record created successfully";
            
//         } 
//     } else {
//         echo "All fields are required";
//     }

//     // Close database connection
//     $con->close();
// }
//  else {
//     echo "Form not submitted";
// }
?>
<!--  -->


<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ogani Template">
    <meta name="keywords" content="Ogani, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vege Store</title>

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
</head>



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
                            }
                            ?>




                            <!-- <div class="header__top__right__auth">
                                <a href="#"><i class="fa fa-user"></i> Login</a>
                            </div> -->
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

                            <li><a href="cart.php"><i class="fa fa-shopping-bag"></i> <span>3</span></a></li>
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
                        <ul>
                            <li><a href="#">Fresh Meat</a></li>
                            <li><a href="#">Vegetables</a></li>
                            <li><a href="#">Fruit & Nut Gifts</a></li>
                            <li><a href="#">Fresh Berries</a></li>
                            <li><a href="#">Ocean Foods</a></li>
                            <li><a href="#">Butter & Eggs</a></li>
                            <li><a href="#">Fastfood</a></li>
                            <li><a href="#">Fresh Onion</a></li>
                            <li><a href="#">Papayaya & Crisps</a></li>
                            <li><a href="#">Oatmeal</a></li>
                            <li><a href="#">Fresh Bananas</a></li>
                        </ul>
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
                        <h2>Checkout</h2>
                        <div class="breadcrumb__option">
                            <a href="./index.php">Home</a>
                            <span>Checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Checkout Section Begin -->
    <section class="checkout spad">
        <div class="container">
            <div class="row">

            </div>
            <div class="checkout__form">
                <?php
                $sql = "SELECT * FROM tbl_customer where username = '$username'";
                $result = $con->query($sql);
                $row = $result->fetch_assoc();
                ?>
                <h4>Billing Details</h4>


                <form id="myForm" action="success.php" method="post">
                   <div class="row">
                        <div class="col-lg-8 col-md-6">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>First Name<span>*</span></p>
                                        <input type="text" value="<?php echo $row['u_fname'];  ?>" name="fname" id="fname">
                                        <span id="fnameError" style="color: red;"></span>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Last Name<span>*</span></p>
                                        <input type="text" value="<?php echo $row['u_lname'];  ?>" name="lname" id="lname">
                                        <span id="lnameError" style="color: red;"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="checkout__input">
                                <p>Country<span>*</span></p>
                                <select id="countryDropdown" name="coun">
                                    <option value="India" selected name="coun">India</option>
                                    <!-- Options will be dynamically added here -->
                                </select>
                            </div>










                            <div class="checkout__input">
                                <p>Address<span>*</span></p>
                                <input type="text" placeholder="Street Address" class="checkout__input__add" name="stadd" id="stadd">
                                <input type="text" placeholder="Apartment, suite, unite ect (optional)" id="optionalStadd">
                                <span id="staddError" style="color: red;"></span>
                            </div>
                            <div class="checkout__input">
                                <p>Town/City<span>*</span></p>
                                <input type="text" name="town" id="town">
                                <span id="townError" style="color: red;"></span>
                            </div>
                            <div class="checkout__input">
                                <p>State<span>*</span></p>
                                <input type="text" name="state" id="state">
                                <span id="stateError" style="color: red;"></span>
                            </div>
                            <div class="checkout__input">
                                <p>Postcode / ZIP<span>*</span></p>
                                <input type="number" name="pin" id="pin">
                                <span id="pinError" style="color: red;"></span>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Phone<span>*</span></p>
                                        <input type="number" value="<?php echo $row['u_phone']; ?>" name="ph" id="ph">
                                        <span id="phError" style="color: red;"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Email<span>*</span></p>
                                    <input type="text" id="emailInput" name="email">
                                    <span id="emailError" style="color: red;"></span>
                                </div>
                            </div>
                        </div>


                        <div class="checkout__input">
                            <p>Order notes<span></span></p>
                            <input type="text" placeholder="Notes about your order, e.g. special notes for delivery." name="onotes">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="checkout__order">
                            <h4>Your Order</h4>
                            <div class="checkout__order__products">Products <span>Total</span></div>
                            <ul>
                                <?php
                                // Example of fetching $useid from a database query
                                $sql1 = "SELECT u_id FROM tbl_customer WHERE username = '$username';";
                                $rq = $con->query($sql1);
                                $res = $rq->fetch_assoc();
                                $useid = $res['u_id'];

                                // Fetch products and quantities from database
                                $sql = "SELECT p.pro_name, c.qty, p.price FROM tbl_cart c JOIN tbl_product p ON c.prod_id = p.prod_id WHERE c.u_id = '$useid';";
                                $result = $con->query($sql);

                                // Initialize subtotal and total
                                $subtotal = 0;
                                $total = 0;

                                // Loop through the results
                                while ($row = $result->fetch_assoc()) {
                                    $productName = $row['pro_name'];
                                    $quantity = $row['qty'];
                                    $price = $row['price'];

                                    // Calculate total for each product
                                    $productTotal = $quantity * $price;

                                    // Add to subtotal and total
                                    $subtotal += $productTotal;
                                    $total += $productTotal;
                                ?>
                                    <li><?php echo $productName; ?> (<?php echo $quantity . 'Kg'; ?>) <span>Rs<?php echo number_format($productTotal); ?></span></li>
                                <?php
                                }
                                ?>
                            </ul>
                            <div class="checkout__order__subtotal">Subtotal <span>Rs<?php echo ($subtotal); ?></span></div>
                            <div class="checkout__order__total">Total <span>Rs<?php echo ($total); ?></span></div>
                            <div class="checkout__input__checkbox">

                            





                            </div>
                        </div>
                        <!-- <button type="submit" name="checkout_submit"  class="btn btn-outline-dark btn-lg"><i class="fas fa-money-bill" name="d"></i> SAVE</button> -->

                        <div>
                            <button type="submit" name="checkout_submit" id="rzp-button1" class="btn btn-outline-dark btn-lg"><i class="fas fa-money-bill"></i> Own Checkout</button>
                        </div>
                </form>

                


            </div>
        </div>
    </section>

















    <!-- Checkout Section End -->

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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>




    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "rzp_test_pnxuhdYdB6PL7C", // Enter the Key ID generated from the Dashboard
            "amount": "<?php echo ($total * 100); ?>",
            "currency": "INR",
            "description": "Vege Store",
            "image": "https://s3.amazonaws.com/rzp-mobile/images/rzp.jpg",
            "prefill": {
                "email": "gaurav.kumar@example.com",
                "contact": "+919900000000" // Corrected the contact number format
            },
            "config": {
                "display": {
                    "blocks": {
                        "utib": { //name for Axis block
                            "name": "Pay using Axis Bank",
                            "instruments": [{
                                    "method": "card",
                                    "issuers": ["UTIB"]
                                },
                                {
                                    "method": "netbanking",
                                    "banks": ["UTIB"]
                                },
                                {
                                    "method": "upi"
                                } // Adding UPI as a payment method
                            ]
                        },
                        "other": { //  name for other block
                            "name": "Other Payment modes",
                            "instruments": [{
                                    "method": "card",
                                    "issuers": ["ICIC"]
                                },
                                {
                                    "method": "netbanking"
                                }
                            ]
                        }
                    },
                    "sequence": ["block.utib", "block.other"],
                    "preferences": {
                        "show_default_blocks": false // Should Checkout show its default blocks?
                    }
                }
            },
            "handler": function(response) {
                //console.log("Payment successful. Payment ID:", response.razorpay_payment_id);
                // Redirect to success.php after payment is complete
                document.getElementById('rzp-button1').value=true;
                document.getElementById('myForm').submit();
    //             var paymentId = response.razorpay_payment_id;
    
    // // Redirect to success.php with the payment ID as a query parameter
    // window.location.href = "success.php?payment_id=" + paymentId;
            },
            "modal": {
                "ondismiss": function() {
                    if (confirm("Are you sure, you want to close the form?")) {
                        console.log("Checkout form closed by the user");
                    } else {
                        console.log("Complete the Payment");
                    }
                }
            }
        };
        var rzp1 = new Razorpay(options);
        document.getElementById('rzp-button1').onclick = function(e) {
            rzp1.open();
            e.preventDefault();
        };


  


    </script>

    <script>
        const fnameInput = document.getElementById('fname');
        const lnameInput = document.getElementById('lname');
        const fnameError = document.getElementById('fnameError');
        const lnameError = document.getElementById('lnameError');

        function validateNames(input, errorElement) {
            const name = input.value.trim();

            // Regular expression to check if the name contains only alphabets
            const nameRegex = /^[A-Za-z]+$/;

            if (name === '') {
                errorElement.textContent = 'Name is required';
                return false;
            } else if (!nameRegex.test(name)) {
                errorElement.textContent = 'Name should contain only alphabets';
                return false;
            } else {
                errorElement.textContent = '';
                return true;
            }
        }

        // Event listener for input change in the first name field
        fnameInput.addEventListener('input', function() {
            validateNames(fnameInput, fnameError);
        });

        // Event listener for input change in the last name field
        lnameInput.addEventListener('input', function() {
            validateNames(lnameInput, lnameError);
        });

        // Event listener for form submission
        document.querySelector('form').addEventListener('submit', function(event) {
            if (!validateNames(fnameInput, fnameError) || !validateNames(lnameInput, lnameError)) {
                event.preventDefault(); // Prevent form submission if validation fails
            }
        });
    </script>
    <script>
        const staddInput = document.getElementById('stadd');
        const optionalStaddInput = document.getElementById('optionalStadd');
        const townInput = document.getElementById('town');
        const stateInput = document.getElementById('state');

        const staddError = document.getElementById('staddError');
        const townError = document.getElementById('townError');
        const stateError = document.getElementById('stateError');

        function validateFields() {
            let isValid = true;

            if (/\d/.test(staddInput.value) || /\d/.test(optionalStaddInput.value)) {
                staddError.textContent = 'Address cannot contain numbers';
                isValid = false;
            } else {
                staddError.textContent = '';
            }

            if (/\d/.test(townInput.value)) {
                townError.textContent = 'Town/City cannot contain numbers';
                isValid = false;
            } else {
                townError.textContent = '';
            }

            if (/\d/.test(stateInput.value)) {
                stateError.textContent = 'State cannot contain numbers';
                isValid = false;
            } else {
                stateError.textContent = '';
            }

            return isValid;
        }

        // Event listeners for input change in the fields
        staddInput.addEventListener('input', validateFields);
        optionalStaddInput.addEventListener('input', validateFields);
        townInput.addEventListener('input', validateFields);
        stateInput.addEventListener('input', validateFields);

        // Event listener for form submission
        document.querySelector('form').addEventListener('submit', function(event) {
            if (!validateFields()) {
                event.preventDefault(); // Prevent form submission if any field validation fails
            }
        });


    
    </script>
    

    <script>
        const pinInput = document.getElementById('pin');
        const phInput = document.getElementById('ph');

        const pinError = document.getElementById('pinError');
        const phError = document.getElementById('phError');

        function validateFields() {
            let isValid = true;

            // Validate Zip/Postcode
            if (pinInput.value === '') {
                pinError.textContent = 'ZIP/Postcode cannot be empty';
                isValid = false;
            } else if (!/^\d{6}$/.test(pinInput.value)) {
                pinError.textContent = 'Enter a valid 6-digit Indian ZIP/Postcode';
                isValid = false;
            } else {
                pinError.textContent = '';
            }

            // Validate Phone number
            if (phInput.value === '') {
                phError.textContent = 'Phone number cannot be empty';
                isValid = false;
            } else if (!/^[6-9]\d{9}$/.test(phInput.value)) {
                phError.textContent = 'Enter a valid Indian phone number';
                isValid = false;
            } else {
                phError.textContent = '';
            }

            return isValid;
        }

        // Event listeners for input change in the fields
        pinInput.addEventListener('input', validateFields);
        phInput.addEventListener('input', validateFields);

        // Event listener for form submission
        document.querySelector('form').addEventListener('submit', function(event) {
            if (!validateFields()) {
                event.preventDefault(); // Prevent form submission if any field validation fails
            }
        });
    </script>

    <script>
        const emailInput = document.getElementById('emailInput');
        const emailError = document.getElementById('emailError');

        // Function to validate email
        function validateEmail(email) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return regex.test(email);
        }

        // Function to handle input event on email input
        emailInput.addEventListener('input', function() {
            const email = emailInput.value.trim();

            // Reset error message
            emailError.textContent = '';

            if (email === '') {
                emailError.textContent = 'Email is required';
            } else if (!validateEmail(email)) {
                emailError.textContent = 'Enter a valid email address';
            }
        });
    </script>

</body>



</html>