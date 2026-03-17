<?php
require "../../config/db.php";

$id = $_POST['id'];

$board = $_POST['board'];
$class = $_POST['class'];
$medium = $_POST['medium'];
$stream = $_POST['stream'];

$monthly_fee = $_POST['monthly_fee'];
$admission_fee = $_POST['admission_fee'];

mysqli_query($conn,"
UPDATE fee_structures
SET
board='$board',
class='$class',
medium='$medium',
stream='$stream',
monthly_fee='$monthly_fee',
admission_fee='$admission_fee'
WHERE id='$id'
");

echo json_encode([
"status"=>"success"
]);