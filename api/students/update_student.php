<?php

require "../../config/db.php";

header("Content-Type: application/json");

/* GET POST DATA */

$id = $_POST['id'] ?? 0;
$user_id = $_POST['user_id'] ?? 0;

$student_name = $_POST['student_name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';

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
$stream = $_POST['stream'] ?? '';
$class = $_POST['class'] ?? '';
$section = $_POST['section'] ?? '';

$father = $_POST['father'] ?? '';
$father_phone = $_POST['father_phone'] ?? '';
$father_occ = $_POST['father_occ'] ?? '';

$mother = $_POST['mother'] ?? '';
$mother_phone = $_POST['mother_phone'] ?? '';
$mother_occ = $_POST['mother_occ'] ?? '';

$password = $_POST['password'] ?? '';

$photo_name = $_POST['old_photo'] ?? '';
$id_name = $_POST['old_id'] ?? '';

/* PHOTO UPLOAD */

if(isset($_FILES['photo']) && !empty($_FILES['photo']['name'])){

$photo_name = time()."_".preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['photo']['name']);

move_uploaded_file(
$_FILES['photo']['tmp_name'],
"../../uploads/photos/".$photo_name
);

}

/* ID PROOF UPLOAD */

if(isset($_FILES['id_proof']) && !empty($_FILES['id_proof']['name'])){

$id_name = time()."_".preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['id_proof']['name']);

move_uploaded_file(
$_FILES['id_proof']['tmp_name'],
"../../uploads/id/".$id_name
);

}

/* UPDATE STUDENT TABLE */

mysqli_query($conn,"UPDATE students SET

student_name='$student_name',
gender='$gender',
dob='$dob',
religion='$religion',
caste='$caste',
blood='$blood',
address='$address',
phone='$phone',
email='$email',
city='$city',
state='$state',
country='$country',
category='$category',
board='$board',
medium='$medium',
stream='$stream',
class='$class',
section='$section',
father='$father',
father_phone='$father_phone',
father_occ='$father_occ',
mother='$mother',
mother_phone='$mother_phone',
mother_occ='$mother_occ',
photo='$photo_name',
id_proof='$id_name'

WHERE id='$id'");

if(!$update_student){
echo json_encode([
"status"=>"error",
"message"=>"Student update failed",
"mysql_error"=>mysqli_error($conn)
]);
exit;
}
/* CHECK FEE STRUCTURE */

$fee_q = mysqli_query($conn,"
SELECT monthly_fee, admission_fee
FROM fee_structures
WHERE LOWER(board)=LOWER('$board')
AND class='$class'
AND LOWER(medium)=LOWER('$medium')
LIMIT 1
");

if(mysqli_num_rows($fee_q)>0){

$fee = mysqli_fetch_assoc($fee_q);

$monthly_fee = $fee['monthly_fee'];
$admission_fee = $fee['admission_fee'];

/* CHECK IF STUDENT FEE EXISTS */

$check = mysqli_query($conn,"
SELECT id FROM student_fees
WHERE student_id='$id'
LIMIT 1
");

if(mysqli_num_rows($check)>0){

/* UPDATE EXISTING FEE */

mysqli_query($conn,"
UPDATE student_fees SET
monthly_fee='$monthly_fee',
admission_fee='$admission_fee'
WHERE student_id='$id'
");

}else{

/* INSERT NEW FEE */

mysqli_query($conn,"
INSERT INTO student_fees
(student_id,monthly_fee,admission_fee,created_at)
VALUES
('$id','$monthly_fee','$admission_fee',NOW())
");

}

}

/* UPDATE LOGIN TABLE */

if(!empty($password)){

$hash = password_hash($password,PASSWORD_DEFAULT);

mysqli_query($conn,"UPDATE users SET

name='$student_name',
email='$email',
mobile='$phone',
password='$hash'

WHERE id='$user_id'");

}else{

mysqli_query($conn,"UPDATE users SET

name='$student_name',
email='$email',
mobile='$phone'

WHERE id='$user_id'");

}

/* RESPONSE */

echo json_encode([
"status"=>"success"
]);