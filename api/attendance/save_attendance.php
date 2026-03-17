<?php

require_once "../../config/db.php";

header("Content-Type: application/json");

/* READ JSON DATA */

$data = json_decode(file_get_contents("php://input"), true);

if(!$data){
echo json_encode([
"status"=>"error",
"message"=>"No data received"
]);
exit;
}

/* SAVE ATTENDANCE */

foreach($data as $row){

$student_id = $row['student_id'];
$date = $row['date'];
$status = $row['status'];

$sql = "
INSERT INTO attendance(student_id,date,status)
VALUES('$student_id','$date','$status')
ON DUPLICATE KEY UPDATE
status='$status'
";

if(!$conn->query($sql)){
echo json_encode([
"status"=>"error",
"message"=>$conn->error
]);
exit;
}

}

echo json_encode([
"status"=>"success",
"message"=>"Attendance saved successfully"
]);

?>