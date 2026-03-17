<?php

require "../../config/db.php";

header("Content-Type: application/json");

/* GET DATA */

$homework_id    = $_POST['homework_id'] ?? '';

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


/* UPDATE HOMEWORK */

$sql = "UPDATE homeworks SET

homework_name='$homework_name',
subject='$subject',
class='$class',
board='$board',
medium='$medium',
stream='$stream',
homework_date='$homework_date',
last_date='$last_date',
description='$description'

WHERE id='$homework_id'
";

$update = mysqli_query($conn,$sql);

if(!$update){

echo json_encode([
"status"=>"error",
"message"=>"Homework update failed"
]);

exit;

}


/* REMOVE OLD STUDENTS */

mysqli_query($conn,"DELETE FROM homework_students WHERE homework_id='$homework_id'");


/* INDIVIDUAL STUDENTS */

if($type === "individual"){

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
"message"=>"Homework updated successfully"
]);

?>