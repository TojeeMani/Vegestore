<?php
include '../connection.php';

// if (isset($_SESSION['username'])) {
// } else {
//     header("Location: ../login.php");
// }

if (isset($_POST['dele'])) 
{
    $uname = $_POST['emailid'];
    echo $uname; 
//    echo $sql = "UPDATE tbl_login SET Status = '3' WHERE username = '$uname'";
    exit;
//header("Location: index.php");
   
    if ($con->query($sql) === true) 
    {
        echo '<script>alert("Blocked Seller Successfully");</script>';
       
        
    }
}

?>