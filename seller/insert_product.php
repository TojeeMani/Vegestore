<?php
session_start();
// Check if the form is submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection parameters
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "veg";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Retrieve form data
    $productName = $_POST['productName'];
    $subcategoryId = $_POST['subcategory'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $origin = $_POST['origin'];
    $image_path = ""; // Placeholder for image URL
    $sellerId=$_SESSION['userid'];

    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = "../uploads/"; // Specify the correct upload directory
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $upload_dir . $image_name;

        // Check if the directory exists, if not, create it
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true); // Create the directory with full permissions
        }

        // Move uploaded file to destination
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        } else {
            // Handle file upload error
            echo "<script>alert('Failed to move the uploaded file to the destination.');</script>";
            exit;
        }
    } elseif ($_FILES['image']['error'] != 4) { // Error code 4 means no file was uploaded
        // Handle file upload error
        echo "<script>alert('Failed to upload the image. Error code: " . $_FILES['image']['error'] . "');</script>";
        exit;
    }
// Prepare and bind parameters for SQL statement
$status = '0';
$sql = "INSERT INTO tbl_product (s_id, subcat_id, pro_name, description, price, pro_stock, origin, pro_image, sts) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iisssdsss", $sellerId, $subcategoryId, $productName, $description, $price, $stock, $origin, $image_path, $status);





    // Execute SQL statement
    if ($stmt->execute()) {
        // Success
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
                Swal.fire({
                    icon: "success",
                    title: "Product Added successfully",
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    window.location.href = "Add.php"; // Redirect to the form page
                });
            </script>
        </body>
        </html>';
    } else {
        // Error
        $error_message = "Error: " . $conn->error;
        echo "<script>alert('$error_message');</script>";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
