<?php
session_start();
$admin_id = 1;
?>

<!DOCTYPE html>
<html>
<head>

<title>Create Notice</title>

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

/* MAIN CARD */

.container{
width:900px;
margin:40px auto 60px auto;
background:white;
padding:30px;
border-radius:6px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

@keyframes fadeIn{
from{opacity:0;transform:translateY(10px);}
to{opacity:1;transform:translateY(0);}
}

h2{
margin-bottom:25px;
color:#2c3e50;
font-weight:600;
border-bottom:2px solid #f0f0f0;
padding-bottom:10px;
}

/* INPUTS */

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
transition:all 0.2s;
background:#fff;
}

input:focus,
select:focus,
textarea:focus{
border-color:#2c7be5;
outline:none;
box-shadow:0 0 0 2px rgba(44,123,229,0.15);
}

textarea{
height:120px;
resize:none;
}

/* BUTTON */

button{
background:linear-gradient(135deg,#2c7be5,#1a68d1);
color:white;
padding:12px 28px;
border:none;
border-radius:6px;
font-size:14px;
cursor:pointer;
font-weight:600;
transition:all 0.25s;
}

button:hover{
transform:translateY(-2px);
box-shadow:0 8px 18px rgba(0,0,0,0.18);
}

/* GRID ROW */

.row{
display:flex;
gap:20px;
}

.col{
flex:1;
}

/* STUDENT BOX */

#student_box{
margin-top:10px;
}

/* STUDENT HEADER */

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

.student-header button:hover{
background:#e2e5ea;
}

/* STUDENT GRID */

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

/* STUDENT CARD */

.student-card{
background:#ffffff;
border:1px solid #e2e6ea;
border-radius:6px;
padding:8px;
display:flex;
align-items:center;
gap:8px;
cursor:pointer;
transition:0.2s;
font-size:14px;
}

.student-card:hover{
background:#eef4ff;
border-color:#2c7be5;
box-shadow:0 3px 8px rgba(0,0,0,0.08);
}

.student-card input{
width:auto;
}

/* HIDDEN BOXES */

#board_box,
#medium_box,
#stream_box,
#student_box{
display:none;
}

</style>
</head>

<body>

<div class="container">

<h2>Send Notice</h2>

<form id="noticeForm">

<input type="hidden" name="created_by" value="<?php echo $admin_id ?>">

<label>Notice Title</label>
<input type="text" name="title" required>

<label>Description</label>
<textarea name="description" required></textarea>


<label>Notice Type</label>
<select name="notice_type" id="notice_type">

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

<button type="submit">Send Notice</button>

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


/* CATEGORY CHANGE */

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



/* BOARD CHANGE */

boardSelect.onchange = function(){

let board = this.value;

/* reset boxes */

mediumBox.style.display = "none";
streamBox.style.display = "none";

/* reset medium */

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



/* NOTICE TYPE */

document.getElementById("notice_type").onchange = function(){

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

/* reset select all */
document.getElementById("select_all").checked = false;

});

}



/* SEND NOTICE */

document.getElementById("noticeForm").addEventListener("submit", function(e){

e.preventDefault();

let form = new FormData(this);

fetch("../../../api/notices/add_notice.php",{
method:"POST",
body:form
})

.then(res => res.json())

.then(data => {

if(data.status === "success"){

alert("Notice Sent Successfully");

/* redirect to notice list */

window.location.href = "admin_notice_list.php";

}else{

alert("Error");

}

});

});
/* AUTO LOAD STUDENTS WHEN FILTER CHANGES */

boardSelect.addEventListener("change", autoLoadStudents);
classSelect.addEventListener("change", autoLoadStudents);
mediumSelect.addEventListener("change", autoLoadStudents);
document.getElementById("stream").addEventListener("change", autoLoadStudents);

function autoLoadStudents(){

let noticeType = document.getElementById("notice_type").value;

if(noticeType === "individual"){
loadStudents();
}

}
/* SELECT ALL STUDENTS */

document.getElementById("select_all").addEventListener("change", function(){

let checks = document.querySelectorAll(".student_check");

checks.forEach(c => {
c.checked = this.checked;
});

});


/* CLEAR SELECTION */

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