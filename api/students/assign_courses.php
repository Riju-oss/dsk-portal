<?php
require "../../config/db.php";

$student_id = $_POST['student_id'];
$courses = $_POST['courses'];

foreach($courses as $course){

mysqli_query($conn,"
INSERT INTO student_courses
(student_id,course_id)
VALUES
('$student_id','$course')
");

}

echo json_encode([
"status"=>"success"
]);