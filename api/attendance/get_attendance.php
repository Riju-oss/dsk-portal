<?php

require "../../config/db.php";

header("Content-Type: application/json");

$date = $_GET['date'] ?? '';
$category = $_GET['category'] ?? '';
$board = $_GET['board'] ?? '';
$class = $_GET['class'] ?? '';
$medium = $_GET['medium'] ?? '';
$stream = $_GET['stream'] ?? '';
$name = $_GET['name'] ?? '';

$sql = "SELECT students.id,students.student_name,attendance.status
FROM attendance
JOIN students ON students.id = attendance.student_id
WHERE attendance.date='$date'";

if($category!=''){
$sql .= " AND students.category='$category'";
}

if($board!=''){
$sql .= " AND students.board='$board'";
}

if($class!=''){
$sql .= " AND students.class='$class'";
}

if($medium!=''){
$sql .= " AND students.medium='$medium'";
}

if($stream!=''){
$sql .= " AND students.stream='$stream'";
}

if($name!=''){
$sql .= " AND students.student_name LIKE '%$name%'";
}

$q=mysqli_query($conn,$sql);

$data=[];

while($row=mysqli_fetch_assoc($q)){
$data[]=$row;
}

echo json_encode([
"status"=>"success",
"data"=>$data
]);