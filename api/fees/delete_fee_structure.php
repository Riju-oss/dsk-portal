<?php
require "../../config/db.php";

$id=intval($_GET['id']);

mysqli_query($conn,"DELETE FROM fee_structures WHERE id='$id'");

echo json_encode([
"status"=>"success"
]);