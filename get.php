<?php
include "db.php";

$q = mysqli_query($conn,"SELECT * FROM messages ORDER BY id DESC");
$data=[];

while($r=mysqli_fetch_assoc($q)){
  $data[]=$r;
}

echo json_encode($data);
?>
