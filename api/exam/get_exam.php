<?php

require "../../config/db.php";

$q = mysqli_query($conn,"SELECT * FROM exams ORDER BY id DESC");

$data = [];

while($row = mysqli_fetch_assoc($q)){
$data[] = $row;
}

echo json_encode([
"data" => $data
]);

?>