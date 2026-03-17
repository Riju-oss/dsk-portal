<?php

require_once "../../config/db.php";

header("Content-Type: application/json");

$id=$_POST['id'] ?? 0;

$board  = $_POST['board'] ?? '';
$class  = $_POST['class'] ?? '';
$stream = $_POST['stream'] ?? '';
$medium = $_POST['medium'] ?? '';
$subject = $_POST['subject'] ?? '';
$folder  = $_POST['folder_id'] ?? '';

$sql="UPDATE study_material_folders SET

board='$board',
class='$class',
stream='$stream',
medium='$medium',
subject='$subject',
folder_id='$folder'

WHERE id='$id'";

if(mysqli_query($conn,$sql)){

echo json_encode([
"status"=>"success",
"message"=>"Material Updated"
]);

}else{

echo json_encode([
"status"=>"error"
]);

}

?>