<?php

require "../../config/db.php";

header("Content-Type: application/json");

$category = $_GET['category'] ?? '';
$board    = $_GET['board'] ?? '';
$class    = $_GET['class'] ?? '';
$medium   = $_GET['medium'] ?? '';
$stream   = $_GET['stream'] ?? '';

$sql = "SELECT id, student_name AS name, category, `class`, board, medium, stream FROM students WHERE 1=1";

if($board != ''){
$sql .= " AND board='$board'";
}

if($class != ''){
$sql .= " AND `class`='$class'";
}

if($medium != ''){
$sql .= " AND medium='$medium'";
}

if($stream != ''){
$sql .= " AND stream='$stream'";
}

if($category != ''){
$sql .= " AND category='$category'";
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