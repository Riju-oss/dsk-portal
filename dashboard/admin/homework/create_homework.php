<?php
session_start();
$admin_id = 1;
?>

<!DOCTYPE html>
<html>
<head>

<title>Create Homework</title>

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

#board_box,
#medium_box,
#stream_box,
#student_box{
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

<h2>Create Homework</h2>

<form id="homeworkForm">

<input type="hidden" name="created_by" value="<?php echo $admin_id ?>">

<label>Homework Title</label>
<input type="text" name="homework_name" required>

<label>Description</label>
<textarea name="description" required></textarea>
<label>Subject</label>
<input type="text" name="subject" required>

<div class="row">

<div class="col">
<label>Homework Date</label>
<input type="date" name="homework_date" required>
</div>

<div class="col">
<label>Submission Last Date</label>
<input type="date" name="last_date" required>
</div>

</div>
<label>Homework Type</label>

<select name="homework_type" id="homework_type">

<option value="">Select Type</option>
<option value="all">All Students</option>
<option value="class">Class Wise</option>
<option value="individual">Individual Student</option>

</select>


<label>Education Category</label>

<select id="edu_category" name="category">

<option value="">Select Category</option>
<option value="school">School</option>

</select>


<div id="board_box">

<label>Board</label>

<select name="board" id="board">

<option value="">Select Board</option>
<option value="wbbse">WBBSE</option>
<option value="wbchse">WBCHSE</option>
<option value="cbse">CBSE</option>
<option value="icse">ICSE</option>

</select>

</div>


<div class="row">

<div class="col">

<label>Class</label>

<select name="class" id="class_select">

<option value="">Select Class</option>

</select>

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

<button type="submit">Create Homework</button>

</form>

</div>


<script>

/* ELEMENTS */

let category      = document.getElementById("edu_category");
let boardSelect   = document.getElementById("board");
let classSelect   = document.getElementById("class_select");

let boardBox  = document.getElementById("board_box");
let mediumBox = document.getElementById("medium_box");
let streamBox = document.getElementById("stream_box");
let studentBox = document.getElementById("student_box");

let mediumSelect = document.getElementById("medium");


category.onchange = function(){

let cat = this.value;

boardBox.style.display  = "none";
mediumBox.style.display = "none";
streamBox.style.display = "none";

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


boardSelect.onchange = function(){

let board = this.value;

mediumBox.style.display = "none";
streamBox.style.display = "none";

mediumSelect.disabled = false;
mediumSelect.value = "";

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
mediumSelect.value = "English";
mediumSelect.disabled = true;

}

};

/* AUTO LOAD STUDENTS WHEN FILTER CHANGES */

boardSelect.addEventListener("change", autoLoadStudents);
classSelect.addEventListener("change", autoLoadStudents);
mediumSelect.addEventListener("change", autoLoadStudents);
document.getElementById("stream").addEventListener("change", autoLoadStudents);

function autoLoadStudents(){

let type = document.getElementById("homework_type").value;

if(type === "individual"){
loadStudents();
}

}

/* HOMEWORK TYPE */

document.getElementById("homework_type").onchange = function(){

if(this.value === "individual"){

studentBox.style.display = "block";
loadStudents();

}
else{

studentBox.style.display = "none";

}

};


/* LOAD STUDENTS */

function loadStudents(){

let board  = document.getElementById("board").value;
let classs = document.getElementById("class_select").value;
let medium = document.getElementById("medium").value;
let stream = document.getElementById("stream").value;

let url = "../../../api/students/list_students.php?"
        + "board=" + board
        + "&class=" + classs
        + "&medium=" + medium
        + "&stream=" + stream;

fetch(url)

.then(res => res.json())

.then(data => {

let list = document.getElementById("student_list");

list.innerHTML = "";

data.data.forEach(s => {

list.innerHTML += `
<label class="student-card">

<input type="checkbox" class="student_check" name="students[]" value="${s.id}">

<div>
<strong>${s.name}</strong><br>
<small>Class ${s.class}</small>
</div>

</label>
`;

});

document.getElementById("select_all").checked = false;

});

}


/* CREATE HOMEWORK */

document.getElementById("homeworkForm").addEventListener("submit", function(e){

e.preventDefault();

let form = new FormData(this);

fetch("../../../api/homework/add_homework.php",{
method:"POST",
body:form
})

.then(res => res.json())

.then(data => {

if(data.status === "success"){

alert("Homework Created Successfully");

window.location.href = "homework_list.php";

}else{

alert("Error");

}

});

});


document.getElementById("select_all").addEventListener("change", function(){

let checks = document.querySelectorAll(".student_check");

checks.forEach(c => {
c.checked = this.checked;
});

});


function clearSelection(){

let checks = document.querySelectorAll(".student_check");

checks.forEach(c => {
c.checked = false;
});

document.getElementById("select_all").checked = false;

}

</script>

</body>
</html>