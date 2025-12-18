<?php
include "connection.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title  -->
    <title>Veg Shop | Home</title>

    <!-- Favicon  -->
    <link rel="icon" href="img/core-img/favicon.ico">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">


    <!-- Your Fonts and Other Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Bootstrap JS Bundle (Bootstrap + Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Bootstrap JS Bundle (Bootstrap + Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Core Style CSS -->
    <link rel="stylesheet" href="css/core-style.css">
    <link rel="stylesheet" href="style.css">

</head>
<script>
    document.getElementById('license').addEventListener('change', function() {
        const fileInput = this;
        const file = fileInput.files[0];
        const fileType = file.type.toLowerCase();

        // Check if the selected file is a PDF
        if (fileType !== 'application/pdf') {
            document.getElementById('licenseError').textContent = 'Only PDF files are allowed';
            fileInput.value = ''; // Clear the file input
        } else {
            document.getElementById('licenseError').textContent = ''; // Clear any previous error message
        }
    });

    function validate() {
        var b = document.getElementById("fname").value;
        var st = /^[[a-zA-Z]+$/;
        if (b != "" && st.test(b) == false) {
            document.getElementById('rfname').style.display = "block";
            document.getElementById('rfname').innerHTML = "Invalid Firstname name";
            return false;
        } else {
            document.getElementById('rfname').style.display = "none";
        }
        var c = document.getElementById("lname").value;
        var str = /^[[a-zA-Z]+$/;
        if (c != "" && str.test(c) == false) {
            document.getElementById('rlname').style.display = "block";
            document.getElementById('rlname').innerHTML = "Invalid Lastname";
            return false;
        } else {
            document.getElementById('rlname').style.display = "none";
        }

        var a = document.getElementById("ema").value;


        var pw1 = document.getElementById("pass").value;
        var pw2 = document.getElementById("cpass").value;
        if (pw1.length < 6) {
            document.getElementById('msgpass').style.display = "block";
            document.getElementById('msgpass').innerHTML = "Password must be at least 6 characters long ";
        } else {
            document.getElementById('msgpass').style.display = "none";
        }
        var ph = document.getElementById("phn").value;
        var expr = /^[6-9]\d{9}$/; // Regular expression for Indian phone numbers

        if (ph != "" && expr.test(ph) == false) {
            document.getElementById('msg2').style.display = "block";
            document.getElementById('msg2').innerHTML = "Invalid Indian Phone number";
            return false;
        } else {
            document.getElementById('msg2').style.display = "none";
        }


        // var terms = document.getElementById("terms").value;
        // if(terms!="" && !terms.checked)
        // {
        // 	document.getElementById('msg3').style.display = "block";
        // 	document.getElementById('msg3').innerHTML = "Please check the terms and condition";
        // 	return false;
        // }
        // else
        // {
        // 	document.getElementById('msg3').style.display = "none";
        // }

        // var terms = document.getElementsByName("terms")[0];
        // if (!terms.checked)
        //     return "Please accept the Terms of Service and Privacy Policy";
        return true;
    }

    function validatePassword() {
        var password = document.getElementById('pass').value.trim();
        var minPasswordLength = 8;

        if (password === '') {
            document.getElementById('password-error').innerHTML = 'Password is required';
        } else if (password.length < minPasswordLength) {
            document.getElementById('password-error').innerHTML = 'Password must be at least 8 characters long';
        } else {
            document.getElementById('password-error').innerHTML = '';
        }
    }

    function validatePasswordMatch() {
        var password = document.getElementById('pass').value.trim();
        var confirmPassword = document.getElementById('cpass').value.trim();

        if (password !== confirmPassword) {
            document.getElementById('password-match-error').innerHTML = 'Passwords do not match';
        } else {
            document.getElementById('password-match-error').innerHTML = '';
        }
    }

    function validateIndianPhoneNumber() {
        // Get the input value
        var indianPhoneNumber = document.getElementById('phn').value;

        // Define a regular expression for Indian phone numbers
        var indianPhoneRegex = /^[6-9]\d{9}$/;

        // Test the input against the regular expression
        if (!indianPhoneRegex.test(indianPhoneNumber)) {
            document.getElementById('msg2').style.display = "block";
            document.getElementById('msg2').innerHTML = "Please enter a valid phone number";
        } else {
            document.getElementById('msg2').style.display = "none";

        }
    }

    $(document).ready(function() {
        // Add event listener for input change
        $('#zipCode').on('input', function() {
            validatePostalCode();
        });

        // Add event listener for form submission
        $('form').on('submit', function() {
            return validatePostalCode();
        });
    });

    function validatePostalCode() {
        var postalCodeInput = $('input[name="zcode"]');
        var postalCodeError = $('#postalCodeError');
        var postalCodeRegex = /^[1-9][0-9]{5}$/;

        if (!postalCodeRegex.test(postalCodeInput.val())) {
            postalCodeError.text('Postal code must be a 6-digit ');
            return false;
        } else {
            postalCodeError.text('');
            return true;
        }
    }


    function validateEmail() {
        var email = document.getElementById('ema').value;
        var emailRegex = /^[\w\+\'\.-]+@[\w\'\.-]+\.[a-zA-Z]{2,}$/;
        if (email !== "" && !emailRegex.test(email)) {
            document.getElementById('emailMessage').style.display = "block";
            document.getElementById('emailMessage').innerHTML = "Invalid email address";
            return false;
        } else {
            document.getElementById('emailMessage').style.display = "none";
        }
    }


    function validateDOB() {
        var dobInput = document.getElementById('dob').value;
        var today = new Date();
        var dob = new Date(dobInput);
        var minDate = new Date('1960-01-01');
        var minAgeDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate()); // Date for 18 years ago

        if (dob > today) {
            document.getElementById('dobError').innerHTML = 'Date of birth cannot be in the future.';
            return false;
        } else if (dob < minDate) {
            document.getElementById('dobError').innerHTML = 'You must be born after 1960.';
            return false;
        } else if (dob > minAgeDate) {
            document.getElementById('dobError').innerHTML = 'You must be at least 18 years old.';
            return false;
        } else {
            document.getElementById('dobError').innerHTML = '';
            return true;
        }
    }

    function calculateAge(dob) {
        var today = new Date();
        var age = today.getFullYear() - dob.getFullYear();
        var m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
            age--;
        }
        return age;
    }



    var email = document.getElementById("ema").value;


    xhr.send();
</script>




<body>
    <!-- Search Wrapper Area Start -->
    <div class="search-wrapper section-padding-100">
        <div class="search-close">
            <i class="fa fa-close" aria-hidden="true"></i>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="search-content">
                        <form action="#" method="get">
                            <input type="search" name="search" id="search" placeholder="Type your keyword...">
                            <button type="submit"><img src="img/core-img/search.png" alt=""></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Search Wrapper Area End -->

    <!-- ##### Main Content Wrapper Start ##### -->
    <div class="main-content-wrapper d-flex clearfix">

        <!-- Mobile Nav (max width 767px)-->
        <div class="mobile-nav">
            <!-- Navbar Brand -->
            <div class="amado-navbar-brand">
                <a href=index.php><img src="img/core-img/logo.png" alt=""></a>
            </div>
            <!-- Navbar Toggler -->
            <div class="amado-navbar-toggler">
                <span></span><span></span><span></span>
            </div>
        </div>

        <!-- Header Area Start -->
        <header class="header-area clearfix">
            <!-- Close Icon -->
            <div class="nav-close">
                <i class="fa fa-close" aria-hidden="true"></i>
            </div>
            <!-- Logo -->
            <div class="logo">
                <a href=index.php><img src="img/core-img/black planthaven logo.png" alt=""></a>
            </div>
            <!-- Amado Nav -->
            <!-- <nav class="amado-nav">
                <ul>
                    <li class="active"><a href=index.php>Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="product-details.php">Product</a></li>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="checkout.php">Checkout</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Signup</a></li>
                </ul>
            </nav> -->

            <nav class="amado-nav">
                <ul>
                    <li><a href=index.php>Home</a></li>


                    <li class="active"><a href="custosignup.php">Signup</a></li>
                    <?php
                    if (isset($_SESSION['username'])) {
                    ?>
                        <li><a href="cart.php">Cart</a></li>
                        <li><a href="checkout.php">Checkout</a></li>
                        <div class="cart-fav-search mb-100">
                            <a href="cart.php" class="cart-nav"><img src="img/core-img/cart.png" alt=""> Cart <span>(0)</span></a>
                            <a href="#" class="fav-nav"><img src="img/core-img/favorites.png" alt=""> Favourite</a>
                            <a href="#" class="search-nav"><img src="img/core-img/search.png" alt=""> Search</a>
                        </div>
                    <?php
                    } else {
                    ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="custosignup.php">Signup</a></li>

                    <?php
                    }
                    ?>

                </ul>
            </nav>
            <!-- Button Group -->
            <!-- <div class="amado-btn-group mt-30 mb-100">
                <a href="#" class="btn amado-btn mb-15">%Discount%</a>
                <a href="#" class="btn amado-btn active">New this week</a>
            </div> -->
            <!-- Cart Menu -->

            <!-- Social Button -->
            <div class="social-info d-flex justify-content-between">
                <a href="#"><i class="fa fa-pinterest" aria-hidden="true"></i></a>
                <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
            </div>
        </header>
        <!-- Header Area End -->

        <!-- Product Catagories Area Start -->
        <div class="products-catagories-area clearfix">


            <?php
            // include ('heading-nav.php');
            // if (isset($_SESSION['username'])) {
            //     $na=$_SESSION['username'];
            //     $s="select * from customer where username = '$na'";
            //     $result=$con->query($s);
            //     $row=$result->fetch_assoc(); 
            //     echo $row['u_fname'];
            // }
            ?>
            <nav class="heading-nav" style="background-color: green;">
                <ul>

                    <li style="margin-right: 10px;"><a href="custosignup.php" style="color: white;">Signup As Customer</a></li>
                </ul>
            </nav>
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <div class="checkout_details_area mt-50 clearfix selsignbox">
                        <div class="cart-title">
                        </div>


                        <div class="cart-title text-center mb-4">
                            <h2>Signup (Seller)</h2>
                        </div>
                        <form action="sellersubmit.php" method="post" onsubmit="return validate()" class="billing-form" enctype="multipart/form-data">


                            <div class="row">
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="text" class="form-control" id="fname" value="" placeholder="First Name*" pattern="[a-zA-Z]+" required onkeyup="return validate()" name="fname">
                                </div>
                                <label id="rfname" style="color:red;text-align:center;"></label>
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="text" class="form-control" id="lname" value="" placeholder="Last Name*" pattern="[a-zA-Z]+" required onkeyup="return validate()" name="lname">
                                </div>
                                <label id="rlname" style="color:red; text-align:center;"></label>
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="date" id="dob" placeholder="Date Of Birth" name="dob" max="2006-12-31" onchange="validateDOB()" onkeydown="return false;">
                                    <span id="dobError"></span>


                                </div>
                                <center>
                                    <div id="dobError" style="color: red;"></div>
                                </center>

                                <div class="col-12 mb-3 inputcenter">
                                    <input type="email" class="form-control" id="ema" oninput="validateEmail()" required placeholder="Email*" value="" name="email">
                                </div>
                                <label id="emailMessage" style="color:red;text-align:center;"></label>
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="password" class="form-control" id="pass" placeholder="Password*" value="" required name="pass" onkeyup="return validatePassword()">
                                </div>
                                <span style="color:red;text-align:center;" id="password-error" class="error-message"></span>
                                <!-- <span class="msg" id="msgpas" style="color:red;"></span> -->
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="password" class="form-control" id="cpass" placeholder="Confirm-Password*" value="" onkeyup="return validatePasswordMatch()" required name="cpass">
                                </div>
                                <!-- <span class="msg" id="msg1" style="color:red;"></span> -->
                                <span style="color:red;text-align:center;" id="password-match-error" class="error-message"></span>
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="text" class="form-control mb-3" id="street_address" placeholder="Street Address" value="" name="address">
                                </div>
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="text" class="form-control mb-3" id="hname" placeholder="House Address" value="" name="hname">
                                </div>
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="text" class="form-control mb-3" id="city" placeholder="City" value="" name="ucity">
                                </div>
                                <div class="col-12 mb-3 inputcenter">
                                    <input type="number" class="form-control" id="zipCode" placeholder="Zip Code" value="" name="zcode">


                                </div>
                                <center>
                                    <div id="postalCodeError" class="text-danger"></div>
                                </center>

                                <div class="col-12 mb-3 inputcenter">
                                <input type="file" class="form-control mb-3" id="pdfFile" name="pdfFile" accept=".pdf">


                                    <small class="text-danger" id="pdfFileError" style="display: none;">Please upload a PDF file.</small>
                                </div>

                                <div class="col-12 mb-3 inputcenter">
                                    <input type="number" class="form-control" id="phn" min="0" placeholder="Phone No*" value="" required pattern="^[6-9]\d{9}$" onkeyup="return validateIndianPhoneNumber()" name="phone" onblur="return validateIndianPhoneNumber()">
                                </div>
                                <span class="msg" id="msg2" style="color:red;text-align:center;"></span>
                            </div>
                            <br>
                            <div class="signbtn" style="text-align: center">
                                <button type="submit" name="sub" value="Signup" onkeyup="return validate()" class="btn amado-btn w-20" style="margin-left: 85px;">Register</button>
                                <button type="reset" name="res" class="btn amado-btn w-20">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Product Catagories Area End -->
    </div>
    <!-- ##### Main Content Wrapper End ##### -->

    <!-- ##### Newsletter Area Start ##### -->

    <!-- ##### Newsletter Area End ##### -->

    <!-- ##### Footer Area Start ##### -->

    <!-- ##### Footer Area End ##### -->

    <!-- ##### jQuery (Necessary for All JavaScript Plugins) ##### -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="js/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Plugins js -->
    <script src="js/plugins.js"></script>
    <!-- Active js -->
    <script src="js/active.js"></script>
    

</body>

</html>