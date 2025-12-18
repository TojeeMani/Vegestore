<?php
session_start();
$con=new mysqli('localhost','root',"","veg");
if($con->connect_error){
    die("Error in connection".$con->error);
}
?>