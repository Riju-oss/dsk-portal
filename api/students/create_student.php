<?php

require_once "../../config/db.php";

header("Content-Type: application/json");

/* CHECK REQUEST */
if($_SERVER['REQUEST_METHOD'] != 'POST'){
echo json_encode(["status"=>"error","message"=>"Invalid Request"]);
exit;
}

/* BASIC DATA */

$student_name = $_POST['student_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';

/* CREATE USER LOGIN */

$password = password_hash($phone, PASSWORD_DEFAULT);
$role = "student";

$user_sql = "INSERT INTO users(name,email,password,role,mobile)
VALUES('$student_name','$email','$password','$role','$phone')";

if(!mysqli_query($conn,$user_sql)){
echo json_encode(["status"=>"error","message"=>"User creation failed"]);
exit;
}

$user_id = mysqli_insert_id($conn);

/* PHOTO UPLOAD */

$photo_name="";

if(isset($_FILES['photo']) && $_FILES['photo']['name']!=""){

$photo_name=time()."_".preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['photo']['name']);

$tmp=$_FILES['photo']['tmp_name'];

move_uploaded_file($tmp,"../../uploads/photos/".$photo_name);

}

/* ID PROOF */

$id_name="";

if(isset($_FILES['id_proof']) && $_FILES['id_proof']['name']!=""){

$id_name=time()."_".preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['id_proof']['name']);

$tmp2=$_FILES['id_proof']['tmp_name'];

move_uploaded_file($tmp2,"../../uploads/id/".$id_name);

}

/* OTHER DATA */

$gender = $_POST['gender'] ?? '';
$dob = $_POST['dob'] ?? '';
$religion = $_POST['religion'] ?? '';
$caste = $_POST['caste'] ?? '';
$blood = $_POST['blood'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$state = $_POST['state'] ?? '';
$country = $_POST['country'] ?? '';

$category = $_POST['category'] ?? '';
$board = $_POST['board'] ?? '';
$medium = $_POST['medium'] ?? '';
$class = $_POST['class'] ?? '';
$stream = $_POST['stream'] ?? '';

if($class < 11){
$stream='';
}

$section = $_POST['section'] ?? '';

$father = $_POST['father'] ?? '';
$father_phone = $_POST['father_phone'] ?? '';
$father_occ = $_POST['father_occ'] ?? '';

$mother = $_POST['mother'] ?? '';
$mother_phone = $_POST['mother_phone'] ?? '';
$mother_occ = $_POST['mother_occ'] ?? '';

/* INSERT STUDENT */

$sql="INSERT INTO students
(user_id,student_name,gender,dob,religion,caste,blood,address,phone,email,city,state,country,category,board,medium,stream,class,section,father,father_phone,father_occ,mother,mother_phone,mother_occ,photo,id_proof)

VALUES
('$user_id','$student_name','$gender','$dob','$religion','$caste','$blood','$address','$phone','$email','$city','$state','$country','$category','$board','$medium','$stream','$class','$section','$father','$father_phone','$father_occ','$mother','$mother_phone','$mother_occ','$photo_name','$id_name')";

if(mysqli_query($conn,$sql)){

$student_id = mysqli_insert_id($conn);

/* FETCH FEE STRUCTURE */

$fee_q = mysqli_query($conn,"
SELECT monthly_fee, admission_fee
FROM fee_structures
WHERE board='$board'
AND class='$class'
AND medium='$medium'
LIMIT 1
");

if(mysqli_num_rows($fee_q) > 0){

$fee = mysqli_fetch_assoc($fee_q);

$monthly_fee = $fee['monthly_fee'];
$admission_fee = $fee['admission_fee'];

/* INSERT STUDENT FEE */

mysqli_query($conn,"
INSERT INTO student_fees
(student_id,monthly_fee,admission_fee,created_at)
VALUES
('$student_id','$monthly_fee','$admission_fee',NOW())
");

}

/* RESPONSE */

echo json_encode([
"status"=>"success",
"message"=>"Student Registered Successfully",
"student_id"=>$student_id
]);

}else{

echo json_encode([
"status"=>"error",
"message"=>"Student Registration Failed"
]);

}

?>