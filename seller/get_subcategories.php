<?php
// Check if the category ID is provided and is not empty
if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
    // Retrieve the category ID from the request
    $category_id = $_GET['category_id'];

    // Establish a database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "veg";
    $conn = new mysqli($servername, $username, $password, $database);

    // Check if the connection was successful
    if ($conn->connect_error) {
        // If connection failed, output an error message
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare a SQL query to fetch subcategories based on the category ID
    $sql = "SELECT subcat_id, subcat_name FROM tbl_subcategory WHERE cat_id = ?";

    // Prepare the statement
    $stmt = $conn->prepare($sql);

    // Bind the category ID parameter
    $stmt->bind_param("i", $category_id);

    // Execute the query
    $stmt->execute();

    // Store the result
    $result = $stmt->get_result();

    // Check if subcategories were found
    if ($result->num_rows > 0) {
        // Output subcategory options
        while ($row = $result->fetch_assoc()) {
            echo '<option value="' . $row['subcat_id'] . '">' . $row['subcat_name'] . '</option>';
        }
    } else {
        // If no subcategories found, display a message
        echo '<option value="">No subcategories found</option>';
    }

    // Close the statement and database connection
    $stmt->close();
    $conn->close();
} else {
    // If category ID is not provided or empty, display an error message
    echo '<option value="">Error: Invalid Category ID</option>';
}
?>
