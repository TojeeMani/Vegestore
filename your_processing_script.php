<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['checkout_submit'])) {
    // Include your database connection code
    include('connection.php'); // Adjust the filename as per your actual database connection file

    // Check if form fields are set and not empty
    if (!empty($_POST['fname']) && !empty($_POST['lname']) && !empty($_POST['coun']) && !empty($_POST['stadd']) && !empty($_POST['town']) && !empty($_POST['state']) && !empty($_POST['pin']) && !empty($_POST['ph']) && !empty($_POST['email']) && !empty($_POST['onotes'])) {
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

    // Close database connection
    $con->close();
} else {
    echo "Form not submitted";
}
?>
