<?php

require_once "../../config/db.php";

header("Content-Type: application/json");

$id=$_GET['id'] ?? 0;

$sql="SELECT * FROM study_material_folders WHERE id='$id'";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

echo json_encode([
"status"=>"success",
"data"=>$row
]);

?>