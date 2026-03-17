<?php
require "../../../config/db.php";

$homework_id = intval($_GET['homework']);

/* GET HOMEWORK DETAILS */

$hw = mysqli_query($conn,"SELECT * FROM homeworks WHERE id='$homework_id'");
$homework = mysqli_fetch_assoc($hw);

/* GET STUDENTS WHO COMPLETED */

$q = mysqli_query($conn,"
SELECT s.student_name, s.class, d.done_at
FROM homework_done d
JOIN students s ON s.id = d.student_id
WHERE d.homework_id = '$homework_id'
ORDER BY d.done_at DESC
");

if(!$q){
die("Query Error: ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Homework Submissions</title>

<style>

body{
font-family:Segoe UI;
background:#f4f6f9;
margin:0;
}

.container{
width:1000px;
margin:auto;
margin-top:40px;
background:white;
padding:25px;
border-radius:8px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
margin-bottom:10px;
}

.hw-info{
background:#f7f9fc;
padding:15px;
border-radius:6px;
margin-bottom:20px;
border:1px solid #e4e7ec;
}

.hw-info p{
margin:6px 0;
font-size:14px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#f1f3f6;
padding:12px;
text-align:left;
}

td{
padding:10px;
border-bottom:1px solid #eee;
}

.no-data{
text-align:center;
padding:30px;
color:#777;
}

</style>

</head>

<body>

<div class="container">

<h2>Homework Submissions</h2>

<div class="hw-info">

<p><strong>Title:</strong> <?php echo $homework['homework_name']; ?></p>
<p><strong>Subject:</strong> <?php echo $homework['subject']; ?></p>
<p><strong>Class:</strong> <?php echo $homework['class']; ?></p>
<p><strong>Submission Last Date:</strong> <?php echo $homework['last_date']; ?></p>

</div>

<table>

<tr>
<th>Student Name</th>
<th>Class</th>
<th>Completed Time</th>
</tr>

<?php

if(mysqli_num_rows($q) > 0){

while($row = mysqli_fetch_assoc($q)){

echo "
<tr>
<td>{$row['student_name']}</td>
<td>{$row['class']}</td>
<td>{$row['done_at']}</td>
</tr>
";

}

}else{

echo "<tr><td colspan='3' class='no-data'>No student completed this homework yet</td></tr>";

}

?>

</table>

</div>

</body>
</html>