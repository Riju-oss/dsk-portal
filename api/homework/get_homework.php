<?php

require "../../config/db.php";

header("Content-Type: application/json");

$data = [];

/* GET HOMEWORK */

$q = mysqli_query($conn,"SELECT * FROM homeworks ORDER BY id DESC");

while($row = mysqli_fetch_assoc($q)){

$data[] = $row;

}

echo json_encode([
"status"=>"success",
"data"=>$data
]);

?>