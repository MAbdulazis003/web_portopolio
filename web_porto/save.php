<?php
$servername = "sqlXXX.epizy.com";  // host dari InfinityFree
$username = "porto_user";
$password = "passwordkamu";
$dbname = "porto_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

include "db.php";

$email = $_POST['email'];
$message = $_POST['message'];

mysqli_query($conn,"INSERT INTO messages(email,message) 
VALUES('$email','$message')");

echo "success";
?>
