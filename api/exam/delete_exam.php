<?php

require "../../config/db.php";

$id = $_GET['id'] ?? 0;

if(!$id){
echo json_encode([
"status"=>"error",
"message"=>"Invalid exam ID"
]);
exit;
}

/* DELETE MARKS */

mysqli_query($conn,"
DELETE FROM exam_marks
WHERE exam_id='$id'
");

/* DELETE ASSIGNED STUDENTS */

mysqli_query($conn,"
DELETE FROM exam_students
WHERE exam_id='$id'
");

/* DELETE EXAM */

mysqli_query($conn,"
DELETE FROM exams
WHERE id='$id'
");

echo json_encode([
"status"=>"success",
"message"=>"Exam Deleted Successfully"
]);

?>