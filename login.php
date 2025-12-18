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
	<title>Veg E Store | Home</title>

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

	<!-- Bootstrap JS Bundle (Bootstrap + Popper.js) -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

	<!-- Core Style CSS -->
	<link rel="stylesheet" href="css/core-style.css">
	<link rel="stylesheet" href="style.css">

	<style>

.standard-size {
    width: 300px;
    height: 40px;
}

		/* Customize the color scheme */
		body {
			background-color: #fff;
			/* White background */
			color: #28a745;
			/* Green text color */
		}

		/* Customize the navigation bar */
		.amado-navbar-brand a,
		.amado-navbar-brand a:hover,
		.amado-navbar-brand a:focus {
			color: #28a745;
			/* Green color for navbar brand */
		}

		.amado-nav a,
		.amado-nav a:hover,
		.amado-nav a:focus {
			color: #28a745;
			/* Green color for navigation links */
		}

		/* Customize buttons */
		.btn.amado-btn,
		.btn.amado-btn:hover,
		.btn.amado-btn:active,
		.btn.amado-btn:focus {
			background-color: #28a745;
			/* Green button background color */
			border-color: #28a745;
			/* Green button border color */
			color: #fff;
			/* White button text color */
		}

		/* Customize form input fields */
		.form-control {
			background-color: #fff;
			/* White input background color */
			color: #28a745;
			/* Green input text color */
		}

		/* Customize links */
		a {
			color: #28a745;
			/* Green link color */
		}

		a:hover,
		a:active,
		a:focus {
			color: #218838;
			/* Dark green color on hover/active/focus */
		}

		#emailError {
			font-size: medium;
			color: red;



		}

		#passwordError {
			font-size: medium;
			color: red;
		}

		.pos
		{
			margin-left: -20px;
			margin-bottom: -10px;
		}
	</style>
</head>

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
<!-- 
			<nav class="amado-nav">
				<ul>
					<li><a href=index.php>Home</a></li>
					<li><a href=shop.php>Shop</a></li>
					<li><a href="product-details.php">Product</a></li>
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
						<li class="active"><a href="login.php">Login</a></li>
					<?php
					}
					?>




				</ul>
			</nav> -->
			<!-- Button Group -->
			<!-- <div class="amado-btn-group mt-30 mb-100">
                <a href="#" class="btn amado-btn mb-15">%Discount%</a>
                <a href="#" class="btn amado-btn active">New this week</a>
            </div> -->
			<!-- Cart Menu -->

			<!-- Social Button -->
			<!-- <div class="social-info d-flex justify-content-between">
				<a href="#"><i class="fa fa-pinterest" aria-hidden="true"></i></a>
				<a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
				<a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
				<a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
			</div> -->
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
			<nav class="heading-nav">
				<ul>
					<li><a href="custosignup.php">Signup As customer</a></li>
					<li style="margin-right: 10px;"><a href="sellersignup.php">Signup As Seller</a></li>
				</ul>
			</nav>
			<div class="row justify-content-center">
				<div class="col-12 col-lg-8">
					<div class="checkout_details_area mt-50 clearfix loginbox">
						<div class="cart-title">
						</div>


						<div class="cart-title" style="text-align: center;">
							<h2>Login</h2>
						</div>

						<form action="loginsubmit.php" method="post">
    <div class="row">
        <div class="col-12 mb-3 inputcenter">
            <input type="email" class="form-control standard-size" id="email1" placeholder="Email" value="" required name="username">
        </div>
        <center><span id="emailError"></span></center>

        <div class="col-12 mb-3 inputcenter position-relative">
            <input type="password" class="form-control standard-size" id="pwd" placeholder="Password" value="" required name="password">
            <i class="fas fa-eye password-icon pos" onclick="togglePasswordVisibility('pwd')" style="right: 10px; top: 50%; transform: translateY(-50%); color: grey; cursor: pointer;"></i> 
        </div>
        <center><span id="passwordError"></span></center>
    </div>
    <div class="linklog d-flex justify-content-center text-center">
        <a style="position: relative;left: 0;" href="forgotpassword.php">Forgot password?</a> <a style="position: relative;right: 0;" href="custosignup.php">Register</a>
    </div>
    <br>
    <br>
    <button type="submit" name="subi" value="Signup" onkeyup="return validate()" class="btn amado-btn w-20 d-block mx-auto">Login</button>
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

	<script>
		const emailInput = document.getElementById('email1');
		const emailError = document.getElementById('emailError');
		const passwordInput = document.getElementById('pwd');
		const passwordError = document.getElementById('passwordError');






		emailInput.addEventListener('input', function() {
			validateEmail();
		});



		function validateEmail() {
			const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			if (!emailInput.value || !regex.test(emailInput.value)) {
				emailError.textContent = 'Please enter a valid email address.';
				return false;
			} else {
				emailError.textContent = '';
				return true;
			}
		}



		passwordInput.addEventListener('input', function() {
			validatePassword();
		});

		function validatePassword() {
			if (!passwordInput.value || passwordInput.value.length < 6) {
				passwordError.textContent = 'Password must be at least 6 characters long.';
				return false;
			} else {
				passwordError.textContent = '';
				return true;
			}
		}

		function togglePasswordVisibility(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordField.setAttribute('type', type);

    // Toggle the eye icon class
    const icon = passwordField.nextElementSibling;
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
}

	</script>
	<script>
		function validateEmail1() {
			var email = document.getElementById("email1").value;
			var xmlhttp = new XMLHttpRequest();
			xmlhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					document.getElementById("email-ajax").innerHTML = this.responseText;
				}
			};
			xmlhttp.open("GET", "check_email.php?email=" + email, true);
			xmlhttp.send();
		}
	</script>

</body>

</html>