<?php
session_start();
$id = $_GET['id'] ?? 0;
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Student</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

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
margin-bottom:25px;
}

.profile-photo{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
border:2px solid #ddd;
}

</style>

</head>

<body>

<div class="container">

<h2 class="mb-4">Edit Student</h2>

<form id="editForm" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $id ?>">
<input type="hidden" name="user_id" id="user_id">
<input type="hidden" name="old_photo" id="old_photo">
<input type="hidden" name="old_id" id="old_id">

<!-- PHOTO -->

<div class="card">

<div class="card-header bg-dark text-white">
Student Photo
</div>

<div class="card-body text-center">

<img id="photo_preview" class="profile-photo">

<br><br>

<label>Change Photo</label>

<input type="file" name="photo" class="form-control">

</div>

</div>


<!-- PERSONAL INFO -->

<div class="card">

<div class="card-header bg-primary text-white">
Personal Information
</div>

<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">
<label>Student Name</label>
<input type="text" name="student_name" id="student_name" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>
<select name="gender" id="gender" class="form-control">
<option value="">Select Gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
<option value="Other">Other</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Date of Birth</label>
<input type="date" name="dob" id="dob" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Religion</label>
<input type="text" name="religion" id="religion" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Caste</label>
<input type="text" name="caste" id="caste" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Blood Group</label>
<select name="blood" id="blood" class="form-control">
<option value="">Select Blood Group</option>
<option value="A+">A+</option>
<option value="B+">B+</option>
<option value="O+">O+</option>
<option value="AB+">AB+</option>
<option value="A-">A-</option>
<option value="B-">B-</option>
<option value="O-">O-</option>
<option value="AB-">AB-</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" id="email" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" id="phone" class="form-control">
</div>

<div class="col-md-12 mb-3">
<label>Address</label>
<textarea name="address" id="address" class="form-control"></textarea>
</div>

<div class="col-md-4 mb-3">
<label>City</label>
<input type="text" name="city" id="city" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>State</label>
<input type="text" name="state" id="state" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Country</label>
<input type="text" name="country" id="country" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Category</label>
<input type="text" name="category" id="category" class="form-control">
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
<select name="edu_category" id="edu_category" class="form-control">
<option value="">Select Category</option>
<option value="school">School</option>
<option value="competitive">Competitive</option>
</select>
</div>

<div class="col-md-4 mb-3" id="board_box" style="display:none;">
<label>Board</label>
<select name="board" id="board" class="form-control">
<option value="">Select Board</option>
<option value="wbbse">WBBSE</option>
<option value="wbchse">WBCHSE</option>
<option value="cbse">CBSE</option>
<option value="icse">ICSE</option>
</select>
</div>

<div class="col-md-4 mb-3" id="medium_box" style="display:none;">
<label>Medium</label>
<select name="medium" id="medium" class="form-control">
<option>Bengali</option>
<option>English</option>
<option>Hindi</option>
</select>
</div>

<div class="col-md-4 mb-3" id="stream_box" style="display:none;">
<label>Stream</label>
<select name="stream" id="stream" class="form-control">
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
<input type="text" name="section" id="section" class="form-control">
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
<input type="text" name="father" id="father" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Father Phone</label>
<input type="text" name="father_phone" id="father_phone" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Father Occupation</label>
<input type="text" name="father_occ" id="father_occ" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Mother Name</label>
<input type="text" name="mother" id="mother" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Mother Phone</label>
<input type="text" name="mother_phone" id="mother_phone" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Mother Occupation</label>
<input type="text" name="mother_occ" id="mother_occ" class="form-control">
</div>

</div>

</div>

</div>


<!-- ID DOCUMENT -->

<div class="card">

<div class="card-header bg-secondary text-white">
ID Proof
</div>

<div class="card-body">

<p>
Current Document:
<a id="id_link" target="_blank">View ID Proof</a>
</p>

<label>Change ID Proof</label>
<input type="file" name="id_proof" class="form-control">

</div>

</div>


<!-- LOGIN -->

<div class="card">

<div class="card-header bg-dark text-white">
Login Information
</div>

<div class="card-body">

<label>New Password</label>
<input type="password" name="password" class="form-control">

</div>

</div>

<button type="submit" class="btn btn-success">Update Student</button>

<a href="students-list.php" class="btn btn-secondary">Back</a>

</form>

</div>


<script>

/* ELEMENTS */

let category = document.getElementById("edu_category");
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

if(board === "wbbse"){
classSelect.innerHTML = wbbseClasses;
mediumBox.style.display = "block";
}

else if(board === "wbchse"){
classSelect.innerHTML = wbchseClasses;
streamBox.style.display = "block";
}

else if(board === "cbse" || board === "icse"){

classSelect.innerHTML = allClasses;

mediumBox.style.display = "block";

/* AUTO SELECT ENGLISH */

let mediumSelect = document.getElementById("medium");
mediumSelect.value = "English";
/* LOCK MEDIUM */

mediumSelect.disabled = true;

}

};


/* LOAD STUDENT DATA */


let id = <?php echo $id ?>;

fetch("../../../api/students/student_manager.php?id="+id)

.then(res => res.json())

.then(data => {

let s = data.data;

/* AUTO FILL ALL INPUTS */

for(let key in s){

let field = document.getElementById(key);

if(field){
field.value = s[key];
}

}

/* PHOTO */

if(s.photo){
document.getElementById("photo_preview").src = "../../../uploads/photos/"+s.photo;
document.getElementById("old_photo").value = s.photo;
}

/* ID PROOF */

if(s.id_proof){
document.getElementById("id_link").href = "../../../uploads/id/"+s.id_proof;
document.getElementById("old_id").value = s.id_proof;
}

/* CATEGORY */

document.getElementById("edu_category").value = s.category;
category.onchange();

/* BOARD */

setTimeout(()=>{
boardSelect.value = s.board;
boardSelect.onchange();
},100);

/* CLASS */

setTimeout(()=>{
classSelect.value = s.class;
},200);

/* MEDIUM */

setTimeout(()=>{
document.getElementById("medium").value = s.medium;
},300);

/* STREAM */

setTimeout(()=>{
document.getElementById("stream").value = s.stream;
},300);

});
document.getElementById("editForm").addEventListener("submit", function(e){

e.preventDefault();

let form = document.getElementById("editForm");

/* ENABLE DISABLED FIELDS BEFORE SUBMIT */

document.querySelectorAll("select:disabled").forEach(el=>{
el.disabled = false;
});

let formData = new FormData(form);

fetch("../../../api/students/student_manager.php",{
method:"POST",
body:formData
})

.then(res=>res.json())
.then(data=>{

if(data.status==="success"){
alert("Student Updated Successfully");
location.href="students-list.php";
}
else{
alert("Update Failed");
}

})

.catch(err=>{
console.log(err);
alert("Server Error");
});

});
</script>
</body>
</html>