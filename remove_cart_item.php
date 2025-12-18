    <?php
    // Check if the form is submitted and cart_id is provided
    include 'connection.php';
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cart_id"])) {
        

        // Retrieve cart_id from POST data
        $cartId = $_POST["cart_id"];

        // Perform deletion query
        $sql = "DELETE FROM tbl_cart WHERE cart_id = '$cartId'";
    
        
        if ( $con->query($sql)) {
            echo "success";
        } else {
            echo "error";
        }

    } else {
        // If the form is not submitted or cart_id is not provided, return an error response
        echo "error";
    }
    ?>
