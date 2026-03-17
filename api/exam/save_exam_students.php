<?php

require "../../config/db.php";

$exam_id = $_POST['exam_id'];
$target  = $_POST['exam_target'];

$board  = $_POST['board']  ?? '';
$class  = $_POST['class']  ?? '';
$medium = $_POST['medium'] ?? '';
$stream = $_POST['stream'] ?? '';

/* CLEAR OLD STUDENTS */

mysqli_query($conn,"DELETE FROM exam_students WHERE exam_id='$exam_id'");


/* INDIVIDUAL MODE */

if($target == "individual"){

if(!empty($_POST['students'])){

foreach($_POST['students'] as $student){

mysqli_query($conn,"
INSERT INTO exam_students (exam_id,student_id)
VALUES ('$exam_id','$student')
");

}

}

}


/* CLASS MODE */

if($target == "class"){

$q = "SELECT id FROM students WHERE 1=1";

if($board!=''){
$q .= " AND board='$board'";
}

if($class!=''){
$q .= " AND class='$class'";
}

if($medium!=''){
$q .= " AND medium='$medium'";
}

if($stream!=''){
$q .= " AND stream='$stream'";
}

$students = mysqli_query($conn,$q);

while($s=mysqli_fetch_assoc($students)){

mysqli_query($conn,"
INSERT INTO exam_students (exam_id,student_id)
VALUES ('$exam_id','".$s['id']."')
");

}

}


/* ALL STUDENTS MODE */

if($target == "all"){

$students = mysqli_query($conn,"SELECT id FROM students");

while($s=mysqli_fetch_assoc($students)){

mysqli_query($conn,"
INSERT INTO exam_students (exam_id,student_id)
VALUES ('$exam_id','".$s['id']."')
");

}

}

echo json_encode([
"status"=>"success"
]);