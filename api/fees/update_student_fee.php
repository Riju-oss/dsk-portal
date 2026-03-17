<?php
require "../../config/db.php";

$student_id = $_POST['student_id'];
$monthly = $_POST['monthly_fee'];
$admission = $_POST['admission_fee'];

$q = mysqli_query($conn,"
SELECT id FROM student_fees
WHERE student_id='$student_id'
");

if(mysqli_num_rows($q)>0){

mysqli_query($conn,"
UPDATE student_fees
SET
monthly_fee='$monthly',
admission_fee='$admission'
WHERE student_id='$student_id'
");

}else{

mysqli_query($conn,"
INSERT INTO student_fees
(student_id,monthly_fee,admission_fee)
VALUES
('$student_id','$monthly','$admission')
");

}

echo json_encode([
"status"=>"success"
]);