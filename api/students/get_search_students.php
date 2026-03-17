<?php

require "../../config/db.php";

header("Content-Type: application/json");

$search = $_GET['search'] ?? '';
$class  = $_GET['class'] ?? '';

$sql = "SELECT * FROM students WHERE 1";

/* SEARCH */

if(!empty($search)){
$sql .= " AND (student_name LIKE '%$search%' OR phone LIKE '%$search%')";
}

/* CLASS FILTER */

if(!empty($class)){
$sql .= " AND class='$class'";
}

/* ORDER */

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

$data = [];

while($row = mysqli_fetch_assoc($result)){
$data[] = $row;
}

/* RESPONSE */

echo json_encode([
"status"=>"success",
"data"=>$data
]);

?>