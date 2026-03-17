<?php

require_once "../../config/db.php";

header("Content-Type: application/json");

$board  = $_POST['board'] ?? '';
$class  = $_POST['class'] ?? '';
$stream = $_POST['stream'] ?? '';
$medium = $_POST['medium'] ?? '';
$subject = $_POST['subject'] ?? '';
$folder  = $_POST['folder_id'] ?? '';

if(!$board || !$class || !$medium || !$subject || !$folder){

echo json_encode([
"status"=>"error",
"message"=>"Missing fields"
]);
exit;

}

$sql="INSERT INTO study_material_folders
(board,class,stream,medium,subject,folder_id)

VALUES

('$board','$class','$stream','$medium','$subject','$folder')";

if(mysqli_query($conn,$sql)){

echo json_encode([
"status"=>"success",
"message"=>"Material Added"
]);

}else{

echo json_encode([
"status"=>"error",
"message"=>"Database error"
]);

}

?>