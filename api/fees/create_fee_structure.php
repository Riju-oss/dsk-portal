<?php
require "../../config/db.php";

$board  = $_POST['board'];
$class  = $_POST['class'];
$medium = $_POST['medium'];

$monthly_fee   = $_POST['monthly_fee'];
$admission_fee = $_POST['admission_fee'];

mysqli_query($conn,"
INSERT INTO fee_structures
(board,class,medium,monthly_fee,admission_fee)
VALUES
('$board','$class','$medium','$monthly_fee','$admission_fee')
");

echo json_encode([
"status"=>"success"
]);