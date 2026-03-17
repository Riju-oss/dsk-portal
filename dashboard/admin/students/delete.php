<?php

session_start();

$id = intval($_GET['id'] ?? 0);

if(!$id){
header("Location: students-list.php");
exit();
}

/* PASS ID TO API */

$_GET['id'] = $id;
$_SERVER['REQUEST_METHOD'] = "DELETE";

/* CALL API FILE */

require "../../../api/students/delete_student.php";

/* REDIRECT */

header("Location: students-list.php");
exit();

?>