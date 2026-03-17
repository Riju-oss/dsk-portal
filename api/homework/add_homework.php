<?php

require "../../config/db.php";

header("Content-Type: application/json");

/* GET DATA */

$homework_name  = $_POST['homework_name'] ?? '';
$description    = $_POST['description'] ?? '';
$subject        = $_POST['subject'] ?? '';
$type           = $_POST['homework_type'] ?? '';

$board          = $_POST['board'] ?? '';
$class          = $_POST['class'] ?? '';
$medium         = $_POST['medium'] ?? '';
$stream         = $_POST['stream'] ?? '';

$homework_date  = $_POST['homework_date'] ?? '';
$last_date      = $_POST['last_date'] ?? '';

$students       = $_POST['students'] ?? [];


/* INSERT HOMEWORK */

$sql = "INSERT INTO homeworks
(homework_name,subject,homework_type,class,board,medium,stream,homework_date,last_date,description)
VALUES
('$homework_name','$subject','$type','$class','$board','$medium','$stream','$homework_date','$last_date','$description')";

$insert = mysqli_query($conn,$sql);

if(!$insert){

echo json_encode([
"status"=>"error",
"message"=>"Homework insert failed"
]);
exit;

}

$homework_id = mysqli_insert_id($conn);


/* REMOVE OLD ASSIGNMENTS (safety) */

mysqli_query($conn,"DELETE FROM homework_students WHERE homework_id='$homework_id'");


/* INDIVIDUAL STUDENTS */

if($type === "individual" && !empty($students)){

foreach($students as $sid){

mysqli_query($conn,"
INSERT INTO homework_students
(homework_id,student_id)
VALUES
('$homework_id','$sid')
");

}

}


/* CLASS OR ALL STUDENTS */

if($type === "class" || $type === "all"){

$q = "SELECT id FROM students WHERE 1=1";

if($board != ""){
$q .= " AND board='$board'";
}

if($class != ""){
$q .= " AND class='$class'";
}

if($medium != ""){
$q .= " AND medium='$medium'";
}

if($stream != ""){
$q .= " AND stream='$stream'";
}

$res = mysqli_query($conn,$q);

while($row = mysqli_fetch_assoc($res)){

$sid = $row['id'];

mysqli_query($conn,"
INSERT INTO homework_students
(homework_id,student_id)
VALUES
('$homework_id','$sid')
");

}

}


/* RESPONSE */

echo json_encode([
"status"=>"success",
"message"=>"Homework created successfully"
]);

?>