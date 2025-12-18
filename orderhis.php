<?php
include "connection.php";



if (!isset($_SESSION['username'])) {
    // Redirect to login page if user is not logged in
    header('Location: login.php');
    exit(); // Stop further execution
} else {
    $username = $_SESSION['username'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 30px;
            color: #333;
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

    <h1>Order History</h1>

    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Get user ID based on username
            $uql = "SELECT u_id FROM tbl_customer WHERE username = '$username';";
            $rq = $con->query($uql);
            $res = $rq->fetch_assoc();
            $useid = $res['u_id'];
            
            // Retrieve order history where sts is 2
            $sql = "SELECT c.cart_id, c.prod_id, c.qty, p.pro_name, p.price 
                    FROM tbl_cart AS c 
                    INNER JOIN tbl_product AS p ON c.prod_id = p.prod_id 
                    WHERE c.u_id = '$useid' AND c.sts = '2';";
            $result = $con->query($sql);
            
            while ($row = $result->fetch_assoc()) {
                $product_name = $row['pro_name'];
                $price = $row['price'];
                $quantity = $row['qty'];
                $total = $price * $quantity;
            ?>
                <tr>
                    <td><?php echo $product_name; ?></td>
                    <td><?php echo 'Rs.' . $price; ?></td>
                    <td><?php echo $quantity; ?></td>
                    <td><?php echo 'Rs.' . number_format($total, 2); ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

</body>
</html>
