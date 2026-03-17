<?php

require '../../config/db.php';

header("Content-Type: application/json");

$id = intval($_GET['id']);

/* GET NOTICE */

$q = mysqli_query($conn,"SELECT * FROM notices WHERE id='$id'");
$notice = mysqli_fetch_assoc($q);

/* GET TARGET STUDENTS */

$targets = [];

$tq = mysqli_query($conn,"SELECT student_id FROM notice_targets WHERE notice_id='$id'");

while($t = mysqli_fetch_assoc($tq)){
$targets[] = $t['student_id'];
}

echo json_encode([
"status"=>"success",
"notice"=>$notice,
"targets"=>$targets
]);