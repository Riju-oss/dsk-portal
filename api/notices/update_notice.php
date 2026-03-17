<?php

require '../../config/db.php';

header("Content-Type: application/json");

$id = intval($_POST['id']);

$title = $_POST['title'];
$description = $_POST['description'];

$category = $_POST['category'];
$board = $_POST['board'];
$class = $_POST['class'];
$medium = $_POST['medium'];
$stream = $_POST['stream'];

mysqli_query($conn,"UPDATE notices SET
title='$title',
description='$description',
category='$category',
board='$board',
class='$class',
medium='$medium',
stream='$stream'
WHERE id='$id'");

/* RESET TARGETS */

mysqli_query($conn,"DELETE FROM notice_targets WHERE notice_id='$id'");

if(isset($_POST['students'])){

foreach($_POST['students'] as $sid){

mysqli_query($conn,"INSERT INTO notice_targets
(notice_id,student_id)
VALUES
('$id','$sid')");

}

}

echo json_encode([
"status"=>"success"
]);