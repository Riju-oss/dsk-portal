<?php

require '../../config/db.php';

header("Content-Type: application/json");

$id = intval($_GET['id'] ?? 0);

if($id == 0){
echo json_encode([
"status"=>"error",
"message"=>"Invalid ID"
]);
exit;
}

/* delete notice */

mysqli_query($conn,"DELETE FROM notices WHERE id='$id'");

/* delete student targets */

mysqli_query($conn,"DELETE FROM notice_targets WHERE notice_id='$id'");

echo json_encode([
"status"=>"success",
"message"=>"Notice Deleted"
]);

?>