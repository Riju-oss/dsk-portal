<?php

require "../../config/db.php";

$id = $_POST['exam_id'];

$name = $_POST['exam_name'];
$subject = $_POST['subject'];
$board = $_POST['board'];
$class = $_POST['class'];
$medium = $_POST['medium'];
$stream = $_POST['stream'];

$date = $_POST['exam_date'];
$time = $_POST['exam_time'];
$full = $_POST['full_marks'];

/* UPDATE EXAM */

mysqli_query($conn,"
UPDATE exams SET
exam_name='$name',
subject='$subject',
board='$board',
class='$class',
medium='$medium',
stream='$stream',
exam_date='$date',
exam_time='$time',
full_marks='$full'
WHERE id='$id'
");

/* UPDATE STUDENTS */

/* GET OLD STUDENTS */

$old = [];

$q = mysqli_query($conn,"SELECT student_id FROM exam_students WHERE exam_id='$id'");

while($r=mysqli_fetch_assoc($q)){
$old[]=$r['student_id'];
}

/* NEW STUDENTS FROM FORM */

$new = $_POST['students'] ?? [];

/* FIND REMOVED STUDENTS */

$removed = array_diff($old,$new);

/* DELETE REMOVED STUDENTS MARKS */

foreach($removed as $sid){

mysqli_query($conn,"
DELETE FROM exam_marks
WHERE exam_id='$id' AND student_id='$sid'
");

}

/* DELETE OLD STUDENT LIST */

mysqli_query($conn,"DELETE FROM exam_students WHERE exam_id='$id'");

/* INSERT NEW STUDENTS */

foreach($new as $sid){

mysqli_query($conn,"
INSERT INTO exam_students (exam_id,student_id)
VALUES ('$id','$sid')
");

}

echo json_encode([
"status"=>"success"
]);