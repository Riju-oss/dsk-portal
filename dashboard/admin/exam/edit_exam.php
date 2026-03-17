<?php
session_start();
require "../../../config/db.php";

$id = intval($_GET['id']);

$q = mysqli_query($conn,"SELECT * FROM exams WHERE id='$id'");
$exam = mysqli_fetch_assoc($q);

/* GET ASSIGNED STUDENTS */

$targets=[];

$tq = mysqli_query($conn,"SELECT student_id FROM exam_students WHERE exam_id='$id'");

while($t=mysqli_fetch_assoc($tq)){
$targets[]=$t['student_id'];
}

$targetJson=json_encode($targets);
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Exam</title>

<style>

*{
box-sizing:border-box;
}

body{
font-family:'Segoe UI',sans-serif;
background:linear-gradient(135deg,#eef2f7,#dbe6f6);
margin:0;
padding:0;
}

.container{
width:950px;
margin:40px auto;
background:white;
padding:35px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

h2{
margin-bottom:25px;
color:#2c3e50;
border-bottom:2px solid #f1f1f1;
padding-bottom:10px;
}

label{
font-weight:600;
font-size:14px;
color:#555;
}

input,select{
width:100%;
padding:11px;
margin-top:6px;
margin-bottom:16px;
border:1px solid #ddd;
border-radius:6px;
font-size:14px;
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
display:block;
margin:25px auto 0;
min-width:220px;
}

.row{
display:flex;
gap:20px;
}

.col{
flex:1;
}

#student_box{
display:none;
margin-top:15px;
}

#student_list{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:10px;
max-height:250px;
overflow-y:auto;
padding:10px;
border:1px solid #e4e7ec;
border-radius:6px;
background:#fafafa;
}

.student-card{
background:white;
border:1px solid #e2e6ea;
border-radius:6px;
padding:8px;
display:flex;
align-items:center;
gap:8px;
cursor:pointer;
font-size:14px;
}

.student-card input{
width:auto;
}

#board_box,
#medium_box,
#stream_box{
display:none;
}

.student-tools{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:10px;
background:#f7f9fc;
padding:8px 10px;
border-radius:6px;
border:1px solid #e4e7ec;
}

.student-tools button{
margin:0;
min-width:auto;
padding:4px 10px;
font-size:12px;
background:#f1f3f6;
color:#333;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Exam</h2>

<form id="examForm">

<input type="hidden" name="exam_id" value="<?php echo $exam['id']; ?>">

<label>Exam Name</label>
<input type="text" name="exam_name" value="<?php echo $exam['exam_name']; ?>" required>

<label>Subject</label>
<input type="text" name="subject" value="<?php echo $exam['subject']; ?>" required>

<label>Exam Target</label>
<select name="exam_target" id="exam_target">
<option value="all" <?php if($exam['exam_target']=="all") echo "selected"; ?>>All Students</option>
<option value="class" <?php if($exam['exam_target']=="class") echo "selected"; ?>>Class Wise</option>
<option value="individual" <?php if($exam['exam_target']=="individual") echo "selected"; ?>>Individual Students</option>
</select>

<label>Education Category</label>
<select id="edu_category">
<option value="school" selected>School</option>
</select>

<div id="board_box">

<label>Board</label>
<select name="board" id="board">

<option value="wbbse" <?php if($exam['board']=="wbbse") echo "selected"; ?>>WBBSE</option>
<option value="wbchse" <?php if($exam['board']=="wbchse") echo "selected"; ?>>WBCHSE</option>
<option value="cbse" <?php if($exam['board']=="cbse") echo "selected"; ?>>CBSE</option>
<option value="icse" <?php if($exam['board']=="icse") echo "selected"; ?>>ICSE</option>

</select>

</div>

<div class="row">

<div class="col">

<label>Class</label>
<select name="class" id="class_select"></select>

</div>

<div class="col" id="medium_box">

<label>Medium</label>
<select name="medium" id="medium">

<option value="Bengali" <?php if($exam['medium']=="Bengali") echo "selected"; ?>>Bengali</option>
<option value="Hindi" <?php if($exam['medium']=="Hindi") echo "selected"; ?>>Hindi</option>
<option value="English" <?php if($exam['medium']=="English") echo "selected"; ?>>English</option>

</select>

</div>

</div>

<div id="stream_box">

<label>Stream</label>
<select name="stream" id="stream">

<option value="science" <?php if($exam['stream']=="science") echo "selected"; ?>>Science</option>
<option value="commerce" <?php if($exam['stream']=="commerce") echo "selected"; ?>>Commerce</option>
<option value="arts" <?php if($exam['stream']=="arts") echo "selected"; ?>>Arts</option>

</select>

</div>

<label>Date</label>
<input type="date" name="exam_date" value="<?php echo $exam['exam_date']; ?>">

<label>Time</label>
<input type="time" name="exam_time" value="<?php echo $exam['exam_time']; ?>">

<label>Full Marks</label>
<input type="number" name="full_marks" value="<?php echo $exam['full_marks']; ?>">

<div id="student_box">

<label>Select Students</label>

<div class="student-tools">

<label>
<input type="checkbox" id="select_all"> Select All
</label>

<button type="button" onclick="clearSelection()">Clear</button>

</div>

<div id="student_list"></div>

</div>

<button type="submit">Update Exam</button>

</form>

</div>

<script>

/* PRESELECTED STUDENTS */

let selectedStudents=<?php echo $targetJson; ?>;


/* ELEMENTS */

let boardSelect=document.getElementById("board");
let classSelect=document.getElementById("class_select");

let mediumSelect=document.getElementById("medium");

let mediumBox=document.getElementById("medium_box");
let streamBox=document.getElementById("stream_box");
let studentBox=document.getElementById("student_box");


/* CLASS LIST */

let wbbseClasses=`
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

let wbchseClasses=`
<option value="11">Class 11</option>
<option value="12">Class 12</option>
`;

let allClasses=`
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


/* BOARD */

function loadClass(){

let board=boardSelect.value;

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
}

classSelect.value="<?php echo $exam['class']; ?>";

}

loadClass();


/* LOAD STUDENTS */

function loadStudents(){

let board=document.getElementById("board").value;
let classs=document.getElementById("class_select").value;
let medium=document.getElementById("medium").value;
let stream = document.getElementById("stream") ? document.getElementById("stream").value : "";

let url="../../../api/students/list_students_edit.php?board="+board+"&class="+classs+"&medium="+medium;

if(stream){
url += "&stream="+stream;
}

fetch(url)
.then(res=>res.json())
.then(data=>{
console.log(data);
let list=document.getElementById("student_list");

list.innerHTML="";

data.data.forEach(s=>{

let checked = selectedStudents.includes(String(s.id)) ? "checked" : "";

list.innerHTML += `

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


if(document.getElementById("exam_target").value==="individual"){

studentBox.style.display="block";
loadStudents();

}


/* SUBMIT */

document.getElementById("examForm").addEventListener("submit",function(e){

e.preventDefault();

let form=new FormData(this);

fetch("../../../api/exam/update_exam.php",{
method:"POST",
body:form
})
.then(res=>res.json())
.then(data=>{

if(data.status==="success"){

alert("Exam Updated Successfully");
window.location.href="exam_list.php";

}else{

alert("Error");

}

});

});

</script>

</body>
</html>