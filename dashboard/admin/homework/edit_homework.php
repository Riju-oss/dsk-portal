<?php
session_start();
require "../../../config/db.php";

$id = intval($_GET['id']);

$q = mysqli_query($conn,"SELECT * FROM homeworks WHERE id='$id'");
$hw = mysqli_fetch_assoc($q);

$assigned = [];
$sq = mysqli_query($conn,"SELECT student_id FROM homework_students WHERE homework_id='$id'");
while($s = mysqli_fetch_assoc($sq)){
$assigned[] = $s['student_id'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Homework</title>

<style>

form button{
display:block;
margin:25px auto 0;
min-width:200px;
}

*{
box-sizing:border-box;
}

body{
font-family:'Segoe UI', Tahoma, sans-serif;
background:linear-gradient(135deg,#eef2f7,#dbe6f6);
margin:0;
padding:0;
}

.container{
width:900px;
margin:40px auto 60px auto;
background:white;
padding:30px;
border-radius:6px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
margin-bottom:25px;
color:#2c3e50;
font-weight:600;
border-bottom:2px solid #f0f0f0;
padding-bottom:10px;
}

label{
font-weight:600;
color:#555;
font-size:14px;
}

input,select,textarea{
width:100%;
padding:11px;
margin-top:6px;
margin-bottom:18px;
border:1px solid #dcdcdc;
border-radius:6px;
font-size:14px;
background:#fff;
}

textarea{
height:120px;
resize:none;
}

button{
background:linear-gradient(135deg,#2c7be5,#1a68d1);
color:white;
padding:12px 28px;
border:none;
border-radius:6px;
font-size:14px;
cursor:pointer;
font-weight:600;
}

.row{
display:flex;
gap:20px;
}

.col{
flex:1;
}

#medium_box,#stream_box,#student_box{
display:none;
}

.student-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:10px;
font-size:14px;
background:#f7f9fc;
padding:8px 10px;
border-radius:6px;
border:1px solid #e4e7ec;
}

.student-header button{
background:#f1f3f6;
color:#333;
padding:4px 12px;
font-size:12px;
border-radius:4px;
}

#student_list{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:10px;
max-height:240px;
overflow-y:auto;
padding:10px;
border:1px solid #e4e7ec;
border-radius:6px;
background:#fafafa;
}

.student-card{
background:#ffffff;
border:1px solid #e2e6ea;
border-radius:6px;
padding:8px;
display:flex;
align-items:center;
gap:8px;
cursor:pointer;
}

.student-card input{
width:auto;
}

</style>
</head>

<body>

<div class="container">

<h2>Edit Homework</h2>

<form id="homeworkForm">

<input type="hidden" name="homework_id" value="<?php echo $id ?>">

<label>Homework Title</label>
<input type="text" name="homework_name" value="<?php echo $hw['homework_name']?>" required>

<label>Description</label>
<textarea name="description" required><?php echo $hw['description']?></textarea>

<label>Subject</label>
<input type="text" name="subject" value="<?php echo $hw['subject']?>" required>

<div class="row">

<div class="col">
<label>Homework Date</label>
<input type="date" name="homework_date" value="<?php echo $hw['homework_date']?>" required>
</div>

<div class="col">
<label>Submission Last Date</label>
<input type="date" name="last_date" value="<?php echo $hw['last_date']?>" required>
</div>

</div>

<label>Homework Type</label>

<select name="homework_type" id="homework_type">

<option value="all">All Students</option>
<option value="class">Class Wise</option>
<option value="individual">Individual Student</option>

</select>

<label>Board</label>

<select name="board" id="board">

<option value="">Select Board</option>
<option value="wbbse" <?php if($hw['board']=="wbbse") echo "selected";?>>WBBSE</option>
<option value="wbchse" <?php if($hw['board']=="wbchse") echo "selected";?>>WBCHSE</option>
<option value="cbse" <?php if($hw['board']=="cbse") echo "selected";?>>CBSE</option>
<option value="icse" <?php if($hw['board']=="icse") echo "selected";?>>ICSE</option>

</select>

<div class="row">

<div class="col">

<label>Class</label>
<select name="class" id="class_select"></select>

</div>

<div class="col" id="medium_box">

<label>Medium</label>

<select name="medium" id="medium">

<option value="">Select Medium</option>
<option value="Bengali">Bengali</option>
<option value="Hindi">Hindi</option>
<option value="English">English</option>

</select>

</div>

</div>

<div id="stream_box">

<label>Stream</label>

<select name="stream" id="stream">

<option value="">Select Stream</option>
<option value="science">Science</option>
<option value="commerce">Commerce</option>
<option value="arts">Arts</option>

</select>

</div>

<div id="student_box">

<label>Select Students</label>

<div class="student-header">

<label>
<input type="checkbox" id="select_all"> Select All
</label>

<button type="button" onclick="clearSelection()">Clear</button>

</div>

<div id="student_list"></div>

</div>

<button type="submit">Update Homework</button>

</form>

</div>

<script>

let assignedStudents = <?php echo json_encode($assigned) ?>;
assignedStudents = assignedStudents.map(String);

let savedClass = "<?php echo $hw['class']?>";
let savedMedium = "<?php echo $hw['medium']?>";
let savedStream = "<?php echo $hw['stream']?>";
let savedType = "<?php echo $hw['homework_type']?>";

document.getElementById("homework_type").value = savedType;

let boardSelect = document.getElementById("board");
let classSelect = document.getElementById("class_select");
let mediumBox = document.getElementById("medium_box");
let streamBox = document.getElementById("stream_box");
let mediumSelect = document.getElementById("medium");
let streamSelect = document.getElementById("stream");
let studentBox = document.getElementById("student_box");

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

function setClasses(){

let board = boardSelect.value;

mediumBox.style.display="none";
streamBox.style.display="none";

if(board==="wbbse"){
classSelect.innerHTML=wbbseClasses;
mediumBox.style.display="block";
}

else if(board==="wbchse"){
classSelect.innerHTML=wbchseClasses;
streamBox.style.display="block";
}

else{
classSelect.innerHTML=allClasses;
mediumBox.style.display="block";
mediumSelect.value="English";
mediumSelect.disabled=true;
}

classSelect.value=savedClass;
mediumSelect.value=savedMedium;
streamSelect.value=savedStream;

autoLoadStudents();

}

boardSelect.addEventListener("change",setClasses);

classSelect.addEventListener("change",autoLoadStudents);
mediumSelect.addEventListener("change",autoLoadStudents);
streamSelect.addEventListener("change",autoLoadStudents);

setClasses();

if(savedType==="individual"){
studentBox.style.display="block";
loadStudents();
}

function autoLoadStudents(){

if(document.getElementById("homework_type").value==="individual"){
loadStudents();
}

}

document.getElementById("homework_type").addEventListener("change",function(){

if(this.value==="individual"){
studentBox.style.display="block";
loadStudents();
}else{
studentBox.style.display="none";
}

});

function loadStudents(){

let board=boardSelect.value;
let classs=classSelect.value;
let medium=mediumSelect.value;
let stream=streamSelect.value;

fetch("../../../api/students/list_students.php?board="+board+"&class="+classs+"&medium="+medium+"&stream="+stream)

.then(res=>res.json())

.then(data=>{

let list=document.getElementById("student_list");
list.innerHTML="";

data.data.forEach(s=>{

let checked = assignedStudents.includes(s.id) ? "checked" : "";

list.innerHTML+=`
<label class="student-card">

<input type="checkbox" class="student_check" name="students[]" value="${s.id}" ${checked}>

<div>
<strong>${s.name}</strong><br>
<small>Class ${s.class}</small>
</div>

</label>
`;

});

});

}

document.getElementById("select_all").addEventListener("change",function(){

let checks=document.querySelectorAll(".student_check");

checks.forEach(c=>{
c.checked=this.checked;
});

});

function clearSelection(){

let checks=document.querySelectorAll(".student_check");

checks.forEach(c=>{
c.checked=false;
});

document.getElementById("select_all").checked=false;

}

document.getElementById("homeworkForm").addEventListener("submit",function(e){

e.preventDefault();

let form=new FormData(this);

fetch("../../../api/homework/update_homework.php",{
method:"POST",
body:form
})

.then(res=>res.json())

.then(data=>{
alert("Homework Updated Successfully");
window.location.href="homework_list.php";
});

});

</script>

</body>
</html>