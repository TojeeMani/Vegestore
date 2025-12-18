<?php
include "connection.php";



if (!isset($_SESSION['username'])) {
    // Redirect to login page if user is not logged in
    header('Location: login.php');
    exit(); // Stop further execution
} else {
    $username = $_SESSION['username'];
}

// Get the user ID from the database based on the username
$uql = "SELECT u_id FROM tbl_customer WHERE username = '$username';";
$rq = $con->query($uql);
$res = $rq->fetch_assoc();
$useid = $res['u_id'];

// Check if payment ID is received
if(isset($_GET['payment_id'])) {
    $payment_id = $_GET['payment_id'];
    
    // Assuming you have stored the user's ID in a session variable
    if(isset($useid)) {
        // Delete items from tb_cart for the user
        $query = "INSERT INTO tbl_invo (Date, prod_id, u_id, qty, cart_id, username)
        SELECT CURRENT_DATE, c.prod_id, c.u_id, c.qty, c.cart_id, '$username'
        FROM tbl_cart c";

if ($con->query($query) === true) {
  
} else {
  
  echo "Error: " . $con->error;
}




        $delete_query = "DELETE FROM tbl_cart WHERE u_id = $useid";
        $result = $con->query($delete_query);
        
        if($result) {
            // Items deleted successfully from cart, now update product stock
            $update_query = "UPDATE tbl_product AS p
                             JOIN tbl_cart AS c ON p.prod_id = c.prod_id
                             SET p.pro_stock = p.pro_stock - c.qty
                             WHERE c.u_id = $useid";
            $update_result = $con->query($update_query);
            
            if($update_result) {
                echo  '<!DOCTYPE html>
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
                            title: " Success",
                            timer: 2000,
                            showConfirmButton: false,
                        }).then(() => {
                            window.location.href = "invoice.php"; // Redirect to the form page
                        });
                    </script>
                </body>
                </html>';
                
            } else {
                echo "Error updating product stock: " . $con->error;
            }
        } else {
            echo "Error deleting items from cart: " . $con->error;
        }
    } else {
        echo "User ID not found in session.";
    }
} else {
    // Handle case where payment ID is not received
    echo "Payment ID not found.";
}







if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if form fields are set and not empty
    if (
        isset($_POST['fname']) && isset($_POST['lname']) && isset($_POST['coun']) && isset($_POST['stadd']) &&
        isset($_POST['town']) && isset($_POST['state']) && isset($_POST['pin']) && isset($_POST['ph']) &&
        isset($_POST['email']) && isset($_POST['onotes'])
    ) {
        // Assign form field values to variables
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $coun = $_POST['coun'];
        $stadd = $_POST['stadd'];
        $town = $_POST['town'];
        $state = $_POST['state'];
        $pin = $_POST['pin'];
        $ph = $_POST['ph'];
        $email = $_POST['email'];
        $onotes = $_POST['onotes'];

        // Prepare and execute the SQL query to insert data into tbl_checkout
        $sql = "INSERT INTO tbl_checkout (f_name, l_name, country, address, town, state, pin, email, note, phone)
                VALUES ('$fname', '$lname', '$coun', '$stadd', '$town', '$state', '$pin', '$email', '$onotes', '$ph')";

        if ($con->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $con->error;
        }
    } else {
        echo "All fields are required";
    }
}













?>
