<?php
include "connection.php";
//session_start();

if(isset($_POST['subi'])){
    $uname = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM tbl_login WHERE username='$uname' AND upasswd='$pass'";
    $result = $con->query($sql);

    if($result->num_rows > 0) {
        $sqlStatus = "SELECT * FROM tbl_login WHERE username='$uname' AND Status = 3";
        $statusResult = $con->query($sqlStatus);

        if ($statusResult->num_rows > 0)
         {
            echo "<script>alert('You have blocked ')
           
                window.location = 'login.php';
            
            </script>";
        }
        
        else {
            $row = $result->fetch_assoc();
            $type = $row['utype'];

            switch($type) {
                case 0:
                    $_SESSION['username'] = $uname;
                    //header("Location: ./admin/index.php");
                    // If login fails, redirect to login page with an error message
                    echo "
                    <!DOCTYPE html>
                    <html lang='en'>
                    <head>
                        <meta charset='UTF-8'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                        <title>Error</title>
                        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                    </head>
                    <body>
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: ' Successfully Log In',
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                window.location.href = './admin/index.php'; // Redirect to the admin page

                            });
                        </script>
                    </body>
                    </html>";
                    break;
                
                case 1:
                   $_SESSION['username']= $uname;
                    $sql = "SELECT * FROM tbl_seller WHERE username=?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $uname);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    

}
$_SESSION['userid'] = $row['s_id']; // Store the seller's ID in the session

                    echo "
                    <!DOCTYPE html>
                    <html lang='en'>
                    <head>
                        <meta charset='UTF-8'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                        <title>Error</title>
                        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                    </head>
                    <body>
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: ' Successfully Log In',
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                window.location.href = './seller/index.php'; // Redirect to the admin page

                            });
                        </script>
                    </body>
                    </html>";
                    break;



                   
                 
                case 2:
                    $_SESSION['username'] = $uname;


                    echo "
                    <!DOCTYPE html>
                    <html lang='en'>
                    <head>
                        <meta charset='UTF-8'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                        <title>Error</title>
                        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                    </head>
                    <body>
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: ' Successfully Log In',
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                window.location.href = './index.php'; // Redirect to the admin page

                            });
                        </script>
                    </body>
                    </html>";
                    
                    break;
                default:
                    header("Location: index.php");
                    break;
            }
        }
    } 
    else {
        ?>

<!DOCTYPE html>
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
                        icon: "error",
                        title: "Invalid Credential",
                        timer: 2000,
                        showConfirmButton: false,
                    }).then(() => {
                        window.location.href = "login.php"; // Redirect to the form page
                    });
                </script>
            </body>
            </html>
<?php
    }
   // Invalid login credentials
        ?>

<?php
    }




?>
