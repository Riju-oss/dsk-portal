<?php

require "../../config/db.php";

$exam_name = $_POST['exam_name'];
$subject   = $_POST['subject'];
$target    = $_POST['exam_target'];

$board  = $_POST['board']  ?? '';
$class  = $_POST['class']  ?? '';
$medium = $_POST['medium'] ?? '';
$stream = $_POST['stream'] ?? '';

$date = $_POST['exam_date'];
$time = $_POST['exam_time'];
$full = $_POST['full_marks'];


/* INSERT EXAM */

$result = mysqli_query($conn,"
INSERT INTO exams
(exam_name,subject,board,`class`,medium,stream,exam_date,exam_time,full_marks,exam_target)
VALUES
('$exam_name','$subject','$board','$class','$medium','$stream','$date','$time','$full','$target')
");

if(!$result){
echo json_encode([
"status"=>"error",
"message"=>mysqli_error($conn)
]);
exit;
}

$exam_id = mysqli_insert_id($conn);


/* INDIVIDUAL MODE */

if($target=="individual" && !empty($_POST['students'])){

foreach($_POST['students'] as $s){

mysqli_query($conn,"
INSERT INTO exam_students (exam_id,student_id)
VALUES ('$exam_id','$s')
");

}

}


/* CLASS MODE */

if($target=="class"){

$q="SELECT id FROM students
WHERE board='$board'
AND class='$class'
AND medium='$medium'";

$res=mysqli_query($conn,$q);

while($s=mysqli_fetch_assoc($res)){

mysqli_query($conn,"
INSERT INTO exam_students (exam_id,student_id)
VALUES ('$exam_id','".$s['id']."')
");

}

}


/* ALL MODE */

if($target=="all"){

$res=mysqli_query($conn,"SELECT id FROM students");

while($s=mysqli_fetch_assoc($res)){

mysqli_query($conn,"
INSERT INTO exam_students (exam_id,student_id)
VALUES ('$exam_id','".$s['id']."')
");

}

}

echo json_encode([
"status"=>"success"
]);