<?php
$id = $_GET['id'] ?? 0;
?>

<!DOCTYPE html>
<html>

<head>

<title>Student Profile</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>

body{
background:#f4f7fc;
font-family:Segoe UI;
}

.profile-photo{
width:150px;
height:150px;
border-radius:50%;
object-fit:cover;
border:3px solid #ddd;
}

.card{
margin-bottom:20px;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">Student Profile</h2>

<!-- BASIC INFO -->

<div class="card">

<div class="card-body text-center">

<img id="photo" class="profile-photo mb-3">

<h4 id="student_name"></h4>

<p>
Class <span id="class"></span> |
<span id="board"></span>
</p>

</div>

</div>


<!-- PERSONAL INFO -->

<div class="card">

<div class="card-header bg-primary text-white">
Personal Information
</div>

<div class="card-body">

<table class="table table-bordered">

<tr><th>Gender</th><td id="gender"></td></tr>
<tr><th>Date of Birth</th><td id="dob"></td></tr>
<tr><th>Religion</th><td id="religion"></td></tr>
<tr><th>Caste</th><td id="caste"></td></tr>
<tr><th>Blood Group</th><td id="blood"></td></tr>
<tr><th>Phone</th><td id="phone"></td></tr>
<tr><th>Email</th><td id="email"></td></tr>
<tr><th>Address</th><td id="address"></td></tr>
<tr><th>City</th><td id="city"></td></tr>
<tr><th>State</th><td id="state"></td></tr>
<tr><th>Country</th><td id="country"></td></tr>

</table>

</div>

</div>


<!-- EDUCATION -->

<div class="card">

<div class="card-header bg-success text-white">
Education Information
</div>

<div class="card-body">

<table class="table table-bordered">

<tr><th>Category</th><td id="category"></td></tr>
<tr><th>Board</th><td id="board2"></td></tr>
<tr><th>Medium</th><td id="medium"></td></tr>
<tr><th>Stream</th><td id="stream"></td></tr>
<tr><th>Class</th><td id="class2"></td></tr>
<tr><th>Section</th><td id="section"></td></tr>

</table>

</div>

</div>


<!-- PARENTS -->

<div class="card">

<div class="card-header bg-warning">
Parent Information
</div>

<div class="card-body">

<table class="table table-bordered">

<tr><th>Father Name</th><td id="father"></td></tr>
<tr><th>Father Phone</th><td id="father_phone"></td></tr>
<tr><th>Father Occupation</th><td id="father_occ"></td></tr>

<tr><th>Mother Name</th><td id="mother"></td></tr>
<tr><th>Mother Phone</th><td id="mother_phone"></td></tr>
<tr><th>Mother Occupation</th><td id="mother_occ"></td></tr>

</table>

</div>

</div>


<!-- DOCUMENTS -->

<div class="card">

<div class="card-header bg-dark text-white">
Documents
</div>

<div class="card-body">

<p>
<strong>ID Proof:</strong>
<a id="id_link" target="_blank">View Document</a>
</p>

</div>

</div>


<a href="students-list.php" class="btn btn-secondary">
Back to Students List
</a>

</div>


<script>

let studentId = <?php echo $id ?>;

fetch("../../../api/students/student_manager.php?id="+studentId)

.then(res=>res.json())

.then(data=>{

if(data.status=="success"){

let s=data.data;

/* BASIC */

document.getElementById("student_name").innerText=s.student_name;
document.getElementById("class").innerText=s.class;
document.getElementById("class2").innerText=s.class;

document.getElementById("board").innerText=s.board.toUpperCase();
document.getElementById("board2").innerText=s.board.toUpperCase();

/* CONTACT */

document.getElementById("phone").innerText=s.phone;
document.getElementById("email").innerText=s.email;

/* PERSONAL */

document.getElementById("gender").innerText=s.gender;
document.getElementById("dob").innerText=s.dob;
document.getElementById("religion").innerText=s.religion;
document.getElementById("caste").innerText=s.caste;
document.getElementById("blood").innerText=s.blood;

document.getElementById("address").innerText=s.address;
document.getElementById("city").innerText=s.city;
document.getElementById("state").innerText=s.state;
document.getElementById("country").innerText=s.country;

/* EDUCATION */

document.getElementById("category").innerText=s.category;
document.getElementById("medium").innerText=s.medium;
document.getElementById("stream").innerText = s.stream ? s.stream : "-";
document.getElementById("section").innerText=s.section;

/* PARENTS */

document.getElementById("father").innerText=s.father;
document.getElementById("father_phone").innerText=s.father_phone;
document.getElementById("father_occ").innerText=s.father_occ;

document.getElementById("mother").innerText=s.mother;
document.getElementById("mother_phone").innerText=s.mother_phone;
document.getElementById("mother_occ").innerText=s.mother_occ;

/* PHOTO */

document.getElementById("photo").src =
"../../../uploads/photos/"+s.photo;

/* ID PROOF */

document.getElementById("id_link").href =
"../../../uploads/id/"+s.id_proof;

}

})

</script>

</body>
</html>