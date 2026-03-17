<?php

require "../../config/db.php";

header("Content-Type: application/json");

if(!isset($_GET['id'])){
echo json_encode(["status"=>"error","message"=>"ID missing"]);
exit;
}

$id = intval($_GET['id']);

$q = mysqli_query($conn,"SELECT * FROM students WHERE id=$id");

if(mysqli_num_rows($q)==0){
echo json_encode(["status"=>"error","message"=>"Student not found"]);
exit;
}

$data = mysqli_fetch_assoc($q);

echo json_encode([
"status"=>"success",
"data"=>$data
]);

?>