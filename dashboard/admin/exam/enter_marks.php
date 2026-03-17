<?php

require "../../../config/db.php";

$exam_id = $_GET['exam'] ?? 0;

/* GET FULL MARKS */

$q = mysqli_query($conn,"SELECT full_marks FROM exams WHERE id='$exam_id'");
$exam = mysqli_fetch_assoc($q);

$full = $exam['full_marks'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Enter Marks</title>

<style>

body{
font-family:'Segoe UI';
background:linear-gradient(135deg,#eef2f7,#dbe6f6);
margin:0;
}

.container{
width:950px;
margin:auto;
margin-top:40px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
margin-bottom:5px;
color:#2c3e50;
}

.subtitle{
color:#888;
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#2c7be5;
color:white;
padding:12px;
text-align:left;
}

td{
padding:12px;
border-bottom:1px solid #eee;
}

tr:hover{
background:#f8f9fc;
}

input{
width:90px;
padding:7px;
border:1px solid #ccc;
border-radius:5px;
text-align:center;
}

input:focus{
border-color:#2c7be5;
outline:none;
box-shadow:0 0 4px rgba(44,123,229,0.3);
}

button{
display:block;
margin:30px auto;
padding:12px 30px;
background:linear-gradient(135deg,#2c7be5,#1a68d1);
color:white;
border:none;
border-radius:6px;
cursor:pointer;
font-size:14px;
font-weight:600;
}

button:hover{
opacity:.9;
}

.fullmarks{
background:#f1f5ff;
padding:8px 12px;
display:inline-block;
border-radius:6px;
margin-bottom:15px;
font-size:14px;
}

</style>

</head>

<body>

<div class="container">

<h2>Enter Student Marks</h2>
<div class="subtitle">Enter marks for each student</div>

<div class="fullmarks">
Full Marks : <b><?=$full?></b>
</div>

<table>

<thead>

<tr>
<th>Student Name</th>
<th>Marks</th>
</tr>

</thead>

<tbody id="studentTable"></tbody>

</table>

<button onclick="saveMarks()">Save Marks</button>

</div>

<script>

let exam_id = "<?=$exam_id?>";
let fullMarks = <?=$full?>;

let marks = {};

fetch("../../../api/exam/get_exam_students.php?exam="+exam_id)

.then(res=>res.json())

.then(data=>{

let html="";

data.forEach(s=>{

html+=`
<tr>

<td>${s.student_name}</td>

<td>

<input type="number"
min="0"
max="${fullMarks}"
value="${s.marks ?? ''}"

oninput="
if(this.value > fullMarks){
alert('Marks cannot exceed '+fullMarks);
this.value = fullMarks;
}
marks[${s.id}] = this.value;
">

</td>

</tr>
`;

});

document.getElementById("studentTable").innerHTML=html;

});


function saveMarks(){

let form = new FormData();

form.append("exam_id",exam_id);
form.append("marks",JSON.stringify(marks));

fetch("../../../api/exam/save_marks.php",{

method:"POST",
body:form

})
.then(res=>res.json())
.then(data=>{

alert("Marks Saved Successfully");

window.location.href = "exam_list.php";
});

}

</script>

</body>

</html>