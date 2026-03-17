<?php

require "../../config/db.php";

$class  = $_GET['class'] ?? '';

$sql = "SELECT id, student_name AS name, class FROM students WHERE 1=1";

if($class != ''){
$sql .= " AND class='$class'";
}

$result = mysqli_query($conn,$sql);

$data = [];

while($row = mysqli_fetch_assoc($result)){
$data[] = $row;
}

echo json_encode([
"status"=>"success",
"data"=>$data
]);