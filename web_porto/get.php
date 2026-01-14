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

$q = mysqli_query($conn,"SELECT * FROM messages ORDER BY id DESC");
$data=[];

while($r=mysqli_fetch_assoc($q)){
  $data[]=$r;
}

echo json_encode($data);
?>
