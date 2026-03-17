<?php
require_once $_SERVER['DOCUMENT_ROOT']."/dsk-portal/config/db.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>View Attendance</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>

body{
background:#f4f7fc;
font-family:Segoe UI;
}

.card{
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="card p-4">

<h4>View Attendance</h4>

<!-- DATE -->

<input type="date" id="date" class="form-control mb-3">

<!-- SEARCH BY NAME -->

<div class="row mb-3">

<div class="col-md-6">
<input type="text"
id="search_name"
class="form-control"
placeholder="Search student by name">
</div>

</div>

<!-- FILTERS -->

<div class="row mb-3">

<div class="col-md-2">
<select id="edu_category" class="form-control">
<option value="">Category</option>
<option value="school">School</option>
</select>
</div>

<div class="col-md-2" id="board_box" style="display:none">
<select id="board" class="form-control">
<option value="">Board</option>
<option value="wbbse">WBBSE</option>
<option value="wbchse">WBCHSE</option>
<option value="cbse">CBSE</option>
<option value="icse">ICSE</option>
</select>
</div>

<div class="col-md-2">
<select id="class_select" class="form-control">
<option value="">Class</option>
</select>
</div>

<div class="col-md-2" id="medium_box" style="display:none">
<select id="medium" class="form-control">
<option value="">Medium</option>
<option value="Bengali">Bengali</option>
<option value="English">English</option>
<option value="Hindi">Hindi</option>
</select>
</div>

<div class="col-md-2" id="stream_box" style="display:none">
<select id="stream" class="form-control">
<option value="">Stream</option>
<option value="Science">Science</option>
<option value="Arts">Arts</option>
<option value="Commerce">Commerce</option>
</select>
</div>

<div class="col-md-2">
<button class="btn btn-primary" onclick="loadAttendance()">Search</button>
</div>

</div>

<!-- TABLE -->

<table class="table table-bordered">

<thead>

<tr>
<th>ID</th>
<th>Student Name</th>
<th>Status</th>
</tr>

</thead>

<tbody id="attendance_list"></tbody>

</table>

</div>
</div>

<script>

/* BLOCK FUTURE DATE */

let today = new Date().toISOString().split("T")[0];
document.getElementById("date").setAttribute("max", today);
document.getElementById("date").value = today;


/* ELEMENTS */

let category = document.getElementById("edu_category");
let boardSelect = document.getElementById("board");
let classSelect = document.getElementById("class_select");

let boardBox = document.getElementById("board_box");
let mediumBox = document.getElementById("medium_box");
let streamBox = document.getElementById("stream_box");


/* CATEGORY CHANGE */

category.onchange=function(){

boardBox.style.display="block";

};


/* CLASS LIST */

let wbbseClasses=`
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

let wbchseClasses=`
<option value="">Select Class</option>
<option value="11">Class 11</option>
<option value="12">Class 12</option>
`;

let allClasses=`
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

boardSelect.onchange=function(){

let board=this.value;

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

else if(board==="cbse"||board==="icse"){

classSelect.innerHTML=allClasses;

mediumBox.style.display="block";

document.getElementById("medium").value="English";
document.getElementById("medium").disabled=true;

}

};


/* LOAD ATTENDANCE */

function loadAttendance(){

let date=document.getElementById("date").value;
let category=document.getElementById("edu_category").value;
let board=document.getElementById("board").value;
let class_name=document.getElementById("class_select").value;
let medium=document.getElementById("medium").value;
let stream=document.getElementById("stream").value;
let name=document.getElementById("search_name").value;

fetch(`../../../api/attendance/get_attendance.php?date=${date}&category=${category}&board=${board}&class=${class_name}&medium=${medium}&stream=${stream}&name=${name}`)

.then(res=>res.json())

.then(data=>{

let html="";

data.data.forEach(s=>{

html+=`
<tr>

<td>${s.id}</td>
<td>${s.student_name}</td>
<td>${s.status}</td>

</tr>
`;

});

document.getElementById("attendance_list").innerHTML=html;

});

}

</script>

</body>

</html>