<?php
require "../../config/db.php";

$name = $_POST['course_name'];
$fee  = $_POST['course_fee'];

mysqli_query($conn,"
INSERT INTO courses(course_name,course_fee)
VALUES('$name','$fee')
");

echo json_encode([
"status"=>"success"
]);