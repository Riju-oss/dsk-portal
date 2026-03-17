<!DOCTYPE html>
<html>
<head>

<title>Exam Management</title>

<style>

body{
font-family:Segoe UI;
background:#f4f6f9;
margin:0;
}

.container{
width:1200px;
margin:auto;
margin-top:40px;
background:white;
padding:25px;
border-radius:8px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

h2{
margin:0;
color:#333;
}

.add-btn{
background:#2c7be5;
color:white;
padding:10px 18px;
border-radius:5px;
text-decoration:none;
font-size:14px;
}

.add-btn:hover{
background:#1a68d1;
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

.actions button{
border:none;
padding:6px 10px;
border-radius:4px;
cursor:pointer;
margin-right:5px;
}

.edit{
background:#f0ad4e;
color:white;
}

.delete{
background:#d9534f;
color:white;
}

.edit:hover{
background:#ec971f;
}

.delete:hover{
background:#c9302c;
}

/* FILTER BAR */

.search-box{
display:flex;
gap:10px;
margin-bottom:15px;
flex-wrap:wrap;
}

.search-box input,
.search-box select{
padding:8px;
border:1px solid #ddd;
border-radius:4px;
font-size:13px;
width:200px;
}

</style>

</head>

<body>

<div class="container">

<div class="header">

<h2>Exam List</h2>

<a href="create_exam.php" class="add-btn">+ Add Exam</a>

</div>


<!-- FILTERS -->

<div class="search-box">

<input type="text" id="search_exam" placeholder="Search Exam Name">

<select id="search_class">
<option value="">All Class</option>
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
</select>

<input type="text" id="search_subject" placeholder="Search Subject">
<input type="date" id="search_date">

</div>


<table>

<thead>

<tr>

<th>ID</th>
<th>Exam Name</th>
<th>Subject</th>
<th>Class</th>
<th>Board</th>
<th>Medium</th>
<th>Date</th>
<th>Time</th>
<th>Full Marks</th>
<th>Actions</th>

</tr>

</thead>

<tbody id="exam_table"></tbody>

</table>

</div>


<script>

let exams = [];


/* LOAD EXAMS */

function loadExams(){

fetch("../../../api/exam/get_exam.php")

.then(res => res.json())

.then(data => {

exams = data.data;

renderTable(exams);

});

}



/* RENDER TABLE */

function renderTable(data){

let table = document.getElementById("exam_table");

table.innerHTML = "";

data.forEach(e => {

table.innerHTML += `
<tr>

<td>${e.id}</td>

<td>${e.exam_name}</td>

<td>${e.subject}</td>

<td>${e.class}</td>

<td>${e.board}</td>

<td>${e.medium}</td>

<td>${e.exam_date}</td>

<td>${e.exam_time}</td>

<td>${e.full_marks}</td>

<td class="actions">

<button class="edit" onclick="editExam(${e.id})">Edit</button>

<button class="delete" onclick="deleteExam(${e.id})">Delete</button>

<button onclick="enterMarks(${e.id})">Marks</button>

</td>

</tr>
`;

});

}

loadExams();



/* EDIT EXAM */

function editExam(id){

window.location.href = "edit_exam.php?id="+id;

}



/* DELETE EXAM */

function deleteExam(id){

if(confirm("Delete this exam?")){

fetch("../../../api/exam/delete_exam.php?id="+id)

.then(res => res.json())

.then(data => {

alert(data.message);

loadExams();

});

}

}



/* FILTER EVENTS */

document.getElementById("search_class").addEventListener("change", filterExams);
document.getElementById("search_subject").addEventListener("keyup", filterExams);
document.getElementById("search_exam").addEventListener("keyup", filterExams);
document.getElementById("search_date").addEventListener("change", filterExams);



/* FILTER FUNCTION */

function filterExams(){

let exam = document.getElementById("search_exam").value.toLowerCase();
let classVal = document.getElementById("search_class").value.toLowerCase();
let subject = document.getElementById("search_subject").value.toLowerCase();
let date = document.getElementById("search_date").value;

let filtered = exams.filter(e =>

(exam === "" || (e.exam_name || "").toLowerCase().includes(exam)) &&
(classVal === "" || (e.class || "").toLowerCase() === classVal) &&
(subject === "" || (e.subject || "").toLowerCase().includes(subject)) &&
(date === "" || e.exam_date === date)

);

renderTable(filtered);

}
function enterMarks(id){
window.location.href = "enter_marks.php?exam="+id;
}
</script>

</body>
</html>