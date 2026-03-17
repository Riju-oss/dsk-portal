<?php
require "../../config/db.php";

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

switch($method){

/* ======================================
   GET STUDENT / SEARCH STUDENTS
====================================== */

case 'GET':

if(isset($_GET['id'])){

$id = intval($_GET['id']);

$result = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");

$data = mysqli_fetch_assoc($result);

if(!$data){
echo json_encode(["status"=>"error","message"=>"Student not found"]);
}else{
echo json_encode(["status"=>"success","data"=>$data]);
}

}else{

$search = $_GET['search'] ?? '';
$class  = $_GET['class'] ?? '';

$sql = "SELECT * FROM students WHERE 1";

if(!empty($search)){
$sql .= " AND (student_name LIKE '%$search%' OR phone LIKE '%$search%')";
}

if(!empty($class)){
$sql .= " AND class='$class'";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

$data = mysqli_fetch_all($result,MYSQLI_ASSOC);

echo json_encode(["status"=>"success","data"=>$data]);

}

break;


/* ======================================
   UPDATE STUDENT
====================================== */

case 'POST':

$id = $_POST['id'] ?? 0;
$user_id = $_POST['user_id'] ?? 0;

if(!$id){
echo json_encode(["status"=>"error","message"=>"Student ID missing"]);
exit;
}


/* FILE UPLOAD */

$photo_name = $_POST['old_photo'] ?? '';
$id_name    = $_POST['old_id'] ?? '';

if(!empty($_FILES['photo']['name'])){

$photo_name = time()."_".preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['photo']['name']);

move_uploaded_file($_FILES['photo']['tmp_name'],"../../uploads/photos/".$photo_name);

}

if(!empty($_FILES['id_proof']['name'])){

$id_name = time()."_".preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['id_proof']['name']);

move_uploaded_file($_FILES['id_proof']['tmp_name'],"../../uploads/id/".$id_name);

}


/* STREAM SAFETY */

$stream = $_POST['stream'] ?? '';

if($_POST['class'] < 11){
$stream = '';
}


/* UPDATE STUDENT TABLE */

$sql="UPDATE students SET

student_name='{$_POST['student_name']}',
gender='{$_POST['gender']}',
dob='{$_POST['dob']}',
religion='{$_POST['religion']}',
caste='{$_POST['caste']}',
blood='{$_POST['blood']}',
address='{$_POST['address']}',
phone='{$_POST['phone']}',
email='{$_POST['email']}',
city='{$_POST['city']}',
state='{$_POST['state']}',
country='{$_POST['country']}',

category='{$_POST['category']}',
board='{$_POST['board']}',
medium='{$_POST['medium']}',
stream='$stream',
class='{$_POST['class']}',
section='{$_POST['section']}',

father='{$_POST['father']}',
father_phone='{$_POST['father_phone']}',
father_occ='{$_POST['father_occ']}',

mother='{$_POST['mother']}',
mother_phone='{$_POST['mother_phone']}',
mother_occ='{$_POST['mother_occ']}',

photo='$photo_name',
id_proof='$id_name'

WHERE id='$id'";

if(!mysqli_query($conn,$sql)){

echo json_encode(["status"=>"error","message"=>mysqli_error($conn)]);
exit;

}


/* UPDATE USERS TABLE */

$user_sql="UPDATE users SET

name='{$_POST['student_name']}',
email='{$_POST['email']}',
mobile='{$_POST['phone']}'";


if(!empty($_POST['password'])){

$hash=password_hash($_POST['password'],PASSWORD_DEFAULT);

$user_sql.=", password='$hash'";

}

$user_sql.=" WHERE id='$user_id'";

mysqli_query($conn,$user_sql);


echo json_encode(["status"=>"success","message"=>"Student updated successfully"]);

break;



/* ======================================
   DELETE STUDENT
====================================== */

case 'DELETE':

parse_str(file_get_contents("php://input"),$_DELETE);

$id = $_GET['id'] ?? $_DELETE['id'] ?? 0;

$res = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");

$row = mysqli_fetch_assoc($res);

if(!$row){

echo json_encode(["status"=>"error","message"=>"Student not found"]);
exit;

}


/* DELETE FILES */

if(!empty($row['photo']) && file_exists("../../uploads/photos/".$row['photo'])){

unlink("../../uploads/photos/".$row['photo']);

}

if(!empty($row['id_proof']) && file_exists("../../uploads/id/".$row['id_proof'])){

unlink("../../uploads/id/".$row['id_proof']);

}


/* DELETE RECORD */

mysqli_query($conn,"DELETE FROM students WHERE id='$id'");

mysqli_query($conn,"DELETE FROM users WHERE id='{$row['user_id']}'");

echo json_encode(["status"=>"success","message"=>"Student deleted"]);

break;



/* ======================================
   INVALID METHOD
====================================== */

default:

echo json_encode(["status"=>"error","message"=>"Invalid request method"]);

break;

}