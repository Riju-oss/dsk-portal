<?php

require "../../config/db.php";

$exam_id = $_POST['exam_id'];
$marks = json_decode($_POST['marks'],true);

foreach($marks as $student=>$mark){

$check = mysqli_query($conn,"
SELECT * FROM exam_marks
WHERE exam_id='$exam_id'
AND student_id='$student'
");

if(mysqli_num_rows($check)>0){

mysqli_query($conn,"
UPDATE exam_marks
SET marks='$mark'
WHERE exam_id='$exam_id'
AND student_id='$student'
");

}else{

mysqli_query($conn,"
INSERT INTO exam_marks (exam_id,student_id,marks)
VALUES ('$exam_id','$student','$mark')
");

}

}

echo json_encode(["status"=>"success"]);