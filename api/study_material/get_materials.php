<?php

require_once "../../config/db.php";

header("Content-Type: application/json");

$sql="SELECT * FROM study_material_folders ORDER BY id DESC";

$result=mysqli_query($conn,$sql);

$data=[];

while($row=mysqli_fetch_assoc($result)){
$data[]=$row;
}

echo json_encode([
"status"=>"success",
"data"=>$data
]);

?>