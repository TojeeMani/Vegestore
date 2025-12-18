<?php
include '../connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $prod_id = $_POST['prod_id'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $numericPrice = preg_replace("/[^0-9]/", "", $price);
    $stock = $_POST['stock'];
    $origin = $_POST['origin'];
    
    // Handle file upload
    $image_path = ""; // Placeholder for image URL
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

    // Update the product in the database
    $sql = "UPDATE tbl_product SET pro_name='$product_name', description='$description', price='$numericPrice', pro_stock='$stock', origin='$origin'";
    
    // Append image path to SQL query if an image was uploaded
    if (!empty($image_path)) {
        $sql .= ", pro_image='$image_path'";
    }

    $sql .= " WHERE prod_id='$prod_id'";

    // Execute the SQL query
    if ($con->query($sql) === TRUE) {
        // Product updated successfully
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
                    title: "Product Updated Successfully",
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    window.location.href = "index.php"; // Redirect to the form page
                });
            </script>
        </body>
        </html>';
    } else {
        // Handle execution error
        echo "Error updating product: " . $con->error;
    }
} else {
    // Handle invalid request method
    echo "Invalid request method";
}
?>
