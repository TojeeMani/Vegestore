<?php
// Establish connection to your database (Assuming you're using MySQL)
$servername = "localhost";
$username = "root";
$password = "";
$database = "veg";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Get data from the AJAX request
$data = json_decode(file_get_contents("php://input"));

// Insert data into the cart table
$stmt = $conn->prepare("INSERT INTO tbl_cart (prod_id, u_id, qty) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $data->prod_id, $user_id, $data->qty);

// Assuming $user_id holds the ID of the currently logged-in user
$user_id = 1; // Replace this with your actual user ID logic

if ($stmt->execute()) {
    echo "Item added to cart successfully.";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
