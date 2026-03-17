<?php

require "../../config/db.php";

header("Content-Type: application/json");

/* GET FILTER VALUES */

$category = $_GET['category'] ?? '';
$board = $_GET['board'] ?? '';
$class = $_GET['class'] ?? '';
$medium = $_GET['medium'] ?? '';
$stream = $_GET['stream'] ?? '';
$name = $_GET['name'] ?? '';

/* BASE QUERY */

$sql = "SELECT id, student_name FROM students WHERE 1=1";

/* FILTERS */

if($category != ''){
$sql .= " AND category='$category'";
}

if($board != ''){
$sql .= " AND board='$board'";
}

if($class != ''){
$sql .= " AND class='$class'";
}

if($medium != ''){
$sql .= " AND medium='$medium'";
}

if($stream != ''){
$sql .= " AND stream='$stream'";
}

if($name != ''){
$sql .= " AND student_name LIKE '%$name%'";
}

/* RUN QUERY */

$result = mysqli_query($conn,$sql);

if(!$result){
echo json_encode([
"status"=>"error",
"message"=>mysqli_error($conn)
]);
exit;
}

/* FETCH DATA */

$data=[];

while($row = mysqli_fetch_assoc($result)){
$data[]=$row;
}

/* RETURN JSON */

echo json_encode([
"status"=>"success",
"data"=>$data
]);

?>