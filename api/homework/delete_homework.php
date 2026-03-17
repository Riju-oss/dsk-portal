<?php

require "../../config/db.php";

header("Content-Type: application/json");

$id = $_GET['id'] ?? '';

if($id == ""){
echo json_encode([
"status"=>"error",
"message"=>"Invalid homework id"
]);
exit;
}


/* DELETE ASSIGNED STUDENTS */

mysqli_query($conn,"
DELETE FROM homework_students
WHERE homework_id='$id'
");


/* DELETE HOMEWORK */

$delete = mysqli_query($conn,"
DELETE FROM homeworks
WHERE id='$id'
");


if($delete){

echo json_encode([
"status"=>"success",
"message"=>"Homework deleted successfully"
]);

}else{

echo json_encode([
"status"=>"error",
"message"=>"Delete failed"
]);

}

?>