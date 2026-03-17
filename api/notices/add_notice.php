<?php

require '../../config/db.php';

header("Content-Type: application/json");

$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$category = $_POST['category'] ?? '';
$notice_type = $_POST['notice_type'] ?? '';   // ✅ ADD THIS

$board = $_POST['board'] ?? '';
$class = $_POST['class'] ?? '';
$medium = $_POST['medium'] ?? '';
$stream = $_POST['stream'] ?? '';
$created_by = $_POST['created_by'] ?? '';

/* IF INDIVIDUAL NOTICE AND FILTERS EMPTY → TAKE FROM STUDENT */

if(isset($_POST['students']) && is_array($_POST['students']) && empty($board)){

$first_student = intval($_POST['students'][0]);

$q = mysqli_query($conn,"SELECT board, `class`, medium, stream 
FROM students WHERE id='$first_student'");

if($row = mysqli_fetch_assoc($q)){

$board  = $row['board'];
$class  = $row['class'];
$medium = $row['medium'];
$stream = $row['stream'];

}

}

/* INSERT NOTICE */

$insert = mysqli_query($conn,"INSERT INTO notices
(title,description,category,notice_type,board,class,medium,stream,created_by,created_at)
VALUES
('$title','$description','$category','$notice_type','$board','$class','$medium','$stream','$created_by',NOW())");

if(!$insert){

echo json_encode([
"status"=>"error",
"message"=>mysqli_error($conn)
]);
exit;

}

$notice_id = mysqli_insert_id($conn);

/* SAVE INDIVIDUAL STUDENTS */

if(isset($_POST['students']) && is_array($_POST['students'])){

foreach($_POST['students'] as $sid){

$sid = intval($sid);

mysqli_query($conn,"INSERT INTO notice_targets
(notice_id,student_id)
VALUES
('$notice_id','$sid')");

}

}

echo json_encode([
"status"=>"success",
"message"=>"Notice Added"
]);

?>