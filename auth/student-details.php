<?php
session_start();
require_once "../config/db.php";

//if(!isset($_SESSION['user_id'])){
//header("Location: login.php");
//exit();
//}


$user_id = $_SESSION['user_id'];

if(isset($_POST['submit'])){

/* PHOTO UPLOAD */

$photo_name = "";
if(!empty($_FILES['photo']['name'])){

$photo_name = time()."_".preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['photo']['name']);

$tmp = $_FILES['photo']['tmp_name'];

move_uploaded_file($tmp,"../../../uploads/photos/".$photo_name);

}


/* ID PROOF UPLOAD */

$id_name = "";
if(!empty($_FILES['id_proof']['name'])){

$id_name = time()."_".preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['id_proof']['name']);

$tmp2 = $_FILES['id_proof']['tmp_name'];

move_uploaded_file($tmp2,"../../../uploads/id/".$id_name);

}

/* FORM DATA */

$student_name = $_POST['student_name'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$religion = $_POST['religion'];
$caste = $_POST['caste'];
$blood = $_POST['blood'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$city = $_POST['city'];
$state = $_POST['state'];
$country = $_POST['country'];

$category = $_POST['category'];
$board = $_POST['board'] ?? '';
$medium = $_POST['medium'] ?? '';
$stream = $_POST['stream'] ?? '';

$class = $_POST['class'];
$section = $_POST['section'];

$father = $_POST['father'];
$father_phone = $_POST['father_phone'];
$father_occ = $_POST['father_occ'];

$mother = $_POST['mother'];
$mother_phone = $_POST['mother_phone'];
$mother_occ = $_POST['mother_occ'];

$sql="INSERT INTO students
(user_id,student_name,gender,dob,religion,caste,blood,address,phone,email,city,state,country,category,board,medium,stream,class,section,father,father_phone,father_occ,mother,mother_phone,mother_occ,photo,id_proof)

VALUES
('$user_id','$student_name','$gender','$dob','$religion','$caste','$blood','$address','$phone','$email','$city','$state','$country','$category','$board','$medium','$stream','$class','$section','$father','$father_phone','$father_occ','$mother','$mother_phone','$mother_occ','$photo_name','$id_name')";

mysqli_query($conn,$sql);

header("Location: ../dashboard/student/index.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Student Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fc;
font-family:Segoe UI;
}

.container{
max-width:1000px;
margin-top:40px;
}

.card{
border:none;
border-radius:10px;
box-shadow:0 6px 18px rgba(0,0,0,0.1);
margin-bottom:25px;
}

.card-header{
font-weight:600;
font-size:16px;
}

button{
background:#4e73df;
border:none;
padding:10px 30px;
color:white;
border-radius:6px;
font-weight:600;
}

button:hover{
background:#2e59d9;
}

</style>

</head>

<body>

<div class="container">

<h2 class="text-center mb-4">Student Registration</h2>

<form method="POST" enctype="multipart/form-data">

<!-- PERSONAL INFO -->

<div class="card">

<div class="card-header bg-primary text-white">
Personal Information
</div>

<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">
<label>Student Name</label>
<input type="text" name="student_name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Date of Birth</label>
<input type="date" name="dob" class="form-control">
</div>
<div class="col-md-6 mb-3">
<label>Caste</label>
<input type="text" name="caste" class="form-control" placeholder="Enter Caste">
</div>

<div class="col-md-6 mb-3">
<label>Religion</label>
<input type="text" name="religion" class="form-control" placeholder="Enter Religion">
</div>
<div class="col-md-6 mb-3">
<label>Blood Group</label>
<select name="blood" class="form-control">
<option>A+</option>
<option>B+</option>
<option>O+</option>
<option>AB+</option>
<option>A-</option>
<option>B-</option>
<option>O-</option>
<option>AB-</option>
</select>
</div>

<div class="col-md-12 mb-3">
<label>Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

<div class="col-md-4 mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>City</label>
<input type="text" name="city" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>State</label>
<input type="text" name="state" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Country</label>
<input type="text" name="country" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Caste</label>
<input type="text" name="caste" class="form-control" placeholder="Enter Caste">
</div>

<div class="col-md-6 mb-3">
<label>Religion</label>
<input type="text" name="religion" class="form-control" placeholder="Enter Religion">
</div>

</div>

</div>
</div>

<!-- EDUCATION -->

<div class="card">

<div class="card-header bg-success text-white">
Education Information
</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 mb-3">
<label>Category</label>
<select name="category" id="category" class="form-control">
<option value="">Select Category</option>
<option value="school">School</option>
<option value="competitive">Competitive</option>
</select>
</div>

<div class="col-md-4 mb-3" id="board_box" style="display:none;">
<label>Board</label>
<select name="board" id="board" class="form-control">
<option value="">Select board</option>
<option value="wbbse">WBBSE</option>
<option value="wbchse">WBCHSE</option>
<option value="cbse">CBSE</option>
<option value="icse">ICSE</option>
</select>
</div>

<div class="col-md-4 mb-3" id="medium_box" style="display:none;">
<label>Medium</label>
<select name="medium" class="form-control">
<option>Bengali</option>
<option>English</option>
<option>Hindi</option>
</select>
</div>

<div class="col-md-4 mb-3" id="stream_box" style="display:none;">
<label>Stream</label>
<select name="stream" class="form-control">
<option>Arts</option>
<option>Science</option>
<option>Commerce</option>
</select>
</div>

<div class="col-md-4 mb-3">
<label>Class</label>

<select name="class" id="class_select" class="form-control">
<option value="">Select Class</option>
</select>

</div>

<div class="col-md-4 mb-3">
<label>Section</label>
<input type="text" name="section" class="form-control">
</div>

</div>

</div>
</div>

<!-- PARENTS -->

<div class="card">

<div class="card-header bg-warning">
Parent Information
</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 mb-3">
<label>Father Name</label>
<input type="text" name="father" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Father Phone</label>
<input type="text" name="father_phone" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Father Occupation</label>
<input type="text" name="father_occ" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Mother Name</label>
<input type="text" name="mother" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Mother Phone</label>
<input type="text" name="mother_phone" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Mother Occupation</label>
<input type="text" name="mother_occ" class="form-control">
</div>

</div>

</div>
</div>

<!-- UPLOAD -->

<div class="card">

<div class="card-header bg-dark text-white">
Upload Documents
</div>

<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">
<label>Student Photo</label>
<input type="file" name="photo" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>ID Proof</label>
<input type="file" name="id_proof" class="form-control" required>
</div>

</div>

</div>
</div>

<div class="text-center mb-5">
<button name="submit">Register Student</button>
</div>

</form>

</div>

<script>
/* ELEMENTS */

let category = document.getElementById("category");
let boardSelect = document.getElementById("board");
let classSelect = document.getElementById("class_select");

let boardBox = document.getElementById("board_box");
let mediumBox = document.getElementById("medium_box");
let streamBox = document.getElementById("stream_box");

/* CATEGORY CHANGE */

category.onchange = function(){

let cat = this.value;

boardBox.style.display = "none";
mediumBox.style.display = "none";
streamBox.style.display = "none";
classSelect.innerHTML = "<option value=''>Select Class</option>";

if(cat === "school"){
boardBox.style.display = "block";
}

};


/* CLASS LISTS */

let wbbseClasses = `
<option value="">Select Class</option>
<option value="1">Class 1</option>
<option value="2">Class 2</option>
<option value="3">Class 3</option>
<option value="4">Class 4</option>
<option value="5">Class 5</option>
<option value="6">Class 6</option>
<option value="7">Class 7</option>
<option value="8">Class 8</option>
<option value="9">Class 9</option>
<option value="10">Class 10</option>
`;

let wbchseClasses = `
<option value="">Select Class</option>
<option value="11">Class 11</option>
<option value="12">Class 12</option>
`;

let allClasses = `
<option value="">Select Class</option>
<option value="1">Class 1</option>
<option value="2">Class 2</option>
<option value="3">Class 3</option>
<option value="4">Class 4</option>
<option value="5">Class 5</option>
<option value="6">Class 6</option>
<option value="7">Class 7</option>
<option value="8">Class 8</option>
<option value="9">Class 9</option>
<option value="10">Class 10</option>
<option value="11">Class 11</option>
<option value="12">Class 12</option>
`;


/* BOARD CHANGE */

boardSelect.onchange = function(){

let board = this.value;

mediumBox.style.display = "none";
streamBox.style.display = "none";

/* WBBSE */

if(board === "wbbse"){
classSelect.innerHTML = wbbseClasses;
mediumBox.style.display = "block";
}

/* WBCHSE */

else if(board === "wbchse"){
classSelect.innerHTML = wbchseClasses;
streamBox.style.display = "block";
}

/* CBSE OR ICSE */

else if(board === "cbse" || board === "icse"){
classSelect.innerHTML = allClasses;

mediumBox.style.display = "block";

/* AUTO SELECT ENGLISH */

let mediumSelect = document.querySelector("[name='medium']");
mediumSelect.value = "English";
}

};
</script>

</body>
</html>