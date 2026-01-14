<?php
include "db.php";

$email = $_POST['email'];
$message = $_POST['message'];

mysqli_query($conn,"INSERT INTO messages(email,message) 
VALUES('$email','$message')");

echo "success";
?>
