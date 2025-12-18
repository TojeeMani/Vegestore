<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
<nav class="heading-nav">
        <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user"></i>
                    <span class="d-none d-lg-inline-flex">

                        <?php
                        if (isset($_SESSION['username'])) {
                            $uname = $_SESSION['username'];
                            $s = "select u_fname,u_lname from tbl_customer where username = '$uname'";
                            $r = $con->query($s);
                            $row = $r->fetch_assoc();
                            echo $row['u_fname'] . ' ' . $row['u_lname'];
                        ?>

                    </span>
                <?php
                        }
                ?>
                </div>
            </a>
            <?php if (isset($_SESSION['username'])) { ?>
                <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0" style='z-index: 100; position: relative;'>
                    <a href="#" class="dropdown-item">My Profile</a>
                    <a href="logout.php" class="dropdown-item">Logout</a>
                </div>
            <?php } ?>

        </div>
    </nav>
</body>

</html>