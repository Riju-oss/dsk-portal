<?php

require_once "../../config/db.php";

header("Content-Type: application/json");

$id=$_POST['id'] ?? 0;

$sql="DELETE FROM study_material_folders WHERE id='$id'";

if(mysqli_query($conn,$sql)){

echo json_encode([
"status"=>"success",
"message"=>"Material Deleted"
]);

}else{

echo json_encode([
"status"=>"error"
]);

}

?>