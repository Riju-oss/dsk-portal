<?php

require "../../config/db.php";

$exam_id = $_GET['exam'] ?? 0;

$sql = "
SELECT 
s.id,
s.student_name,
em.marks
FROM exam_students es
JOIN students s ON es.student_id = s.id
LEFT JOIN exam_marks em 
ON em.student_id = s.id AND em.exam_id = '$exam_id'
WHERE es.exam_id = '$exam_id'
";

$result = mysqli_query($conn,$sql);

$data = [];

while($row = mysqli_fetch_assoc($result)){
$data[] = $row;
}

echo json_encode($data);