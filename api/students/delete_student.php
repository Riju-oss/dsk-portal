<?php

require __DIR__ . "/../../config/db.php";

header("Content-Type: application/json");

/* GET STUDENT ID */

$id = $_GET['id'] ?? 0;

if(!$id){
echo json_encode([
"status"=>"error",
"message"=>"Student ID missing"
]);
exit();
}


/* GET STUDENT DATA */

$sql = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(!$row){

echo json_encode([
"status"=>"error",
"message"=>"Student not found"
]);

exit();
}

$user_id = $row['user_id'];
$photo = $row['photo'];
$id_proof = $row['id_proof'];


/* DELETE PHOTO */

$photo_path = "../../uploads/photos/".$photo;

if(!empty($photo) && file_exists($photo_path)){
unlink($photo_path);
}


/* DELETE ID DOCUMENT */

$id_path = "../../uploads/id/".$id_proof;

if(!empty($id_proof) && file_exists($id_path)){
unlink($id_path);
}


/* DELETE RELATED DATA FROM ALL TABLES */

mysqli_query($conn,"DELETE FROM attendance WHERE student_id='$id'");

mysqli_query($conn,"DELETE FROM student_fees WHERE student_id='$id'");

mysqli_query($conn,"DELETE FROM student_courses WHERE student_id='$id'");

mysqli_query($conn,"DELETE FROM exam_students WHERE student_id='$id'");

mysqli_query($conn,"DELETE FROM exam_marks WHERE student_id='$id'");

mysqli_query($conn,"DELETE FROM homework_students WHERE student_id='$id'");

mysqli_query($conn,"DELETE FROM homework_done WHERE student_id='$id'");

mysqli_query($conn,"DELETE FROM notice_targets WHERE student_id='$id'");


/* DELETE STUDENT */

mysqli_query($conn,"DELETE FROM students WHERE id='$id'");


/* DELETE LOGIN USER */

if(!empty($user_id)){
mysqli_query($conn,"DELETE FROM users WHERE id='$user_id'");
}


/* RESPONSE */

echo json_encode([
"status"=>"success",
"message"=>"Student and all related data deleted successfully"
]);