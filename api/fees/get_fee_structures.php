<?php
require "../../config/db.php";

$board=$_GET['board'] ?? '';
$class=$_GET['class'] ?? '';
$medium=$_GET['medium'] ?? '';

$sql="SELECT * FROM fee_structures WHERE 1=1";

if($board!=''){
$sql.=" AND board='$board'";
}

if($class!=''){
$sql.=" AND class='$class'";
}

if($medium!=''){
$sql.=" AND medium='$medium'";
}

$q=mysqli_query($conn,$sql);

$data=[];

while($row=mysqli_fetch_assoc($q)){
$data[]=$row;
}

echo json_encode(["data"=>$data]);