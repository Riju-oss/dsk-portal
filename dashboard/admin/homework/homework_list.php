<!DOCTYPE html>
<html>
<head>

<title>Homework Management</title>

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

.view{
background:#5cb85c;
color:white;
}

.edit:hover{
background:#ec971f;
}

.delete:hover{
background:#c9302c;
}

.view:hover{
background:#449d44;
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

<h2>Homework List</h2>

<a href="create_homework.php" class="add-btn">+ Add Homework</a>

</div>


<!-- FILTERS -->

<div class="search-box">

<input type="text" id="search_homework" placeholder="Search Homework Title">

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

<input type="date" id="search_lastdate">

</div>


<table>

<thead>

<tr>

<th>ID</th>
<th>Homework Title</th>
<th>Subject</th>
<th>Class</th>
<th>Board</th>
<th>Medium</th>
<th>Last Date</th>
<th>Description</th>
<th>Actions</th>

</tr>

</thead>

<tbody id="homework_table"></tbody>

</table>

</div>


<script>

let homework = [];


/* LOAD HOMEWORK */

function loadHomework(){

fetch("../../../api/homework/get_homework.php")

.then(res => res.json())

.then(data => {

homework = data.data;

renderTable(homework);

});

}



/* RENDER TABLE */

function renderTable(data){

let table = document.getElementById("homework_table");

table.innerHTML = "";

data.forEach(h => {

table.innerHTML += `
<tr>

<td>${h.id}</td>

<td>${h.homework_name}</td>

<td>${h.subject}</td>

<td>${h.class}</td>

<td>${h.board}</td>

<td>${h.medium}</td>

<td>${h.last_date}</td>

<td>${h.description}</td>

<td class="actions">

<button class="edit" onclick="editHomework(${h.id})">Edit</button>

<button class="delete" onclick="deleteHomework(${h.id})">Delete</button>

<button class="view" onclick="viewSubmission(${h.id})">Submissions</button>

</td>

</tr>
`;

});

}

loadHomework();



/* EDIT */

function editHomework(id){

window.location.href = "edit_homework.php?id="+id;

}



/* DELETE */

function deleteHomework(id){

if(confirm("Delete this homework?")){

fetch("../../../api/homework/delete_homework.php?id="+id)

.then(res => res.json())

.then(data => {

alert(data.message);

loadHomework();

});

}

}



/* FILTER EVENTS */

document.getElementById("search_homework").addEventListener("keyup", filterHomework);
document.getElementById("search_subject").addEventListener("keyup", filterHomework);
document.getElementById("search_lastdate").addEventListener("change", filterHomework);
document.getElementById("search_class").addEventListener("change", filterHomework);



/* FILTER FUNCTION */

function filterHomework(){

let hw = document.getElementById("search_homework").value.toLowerCase();
let classVal = document.getElementById("search_class").value;
let subject = document.getElementById("search_subject").value.toLowerCase();
let lastdate = document.getElementById("search_lastdate").value;

let filtered = homework.filter(h =>

(hw === "" || (h.homework_name || "").toLowerCase().includes(hw)) &&

(classVal === "" || (h.class || "") == classVal) &&

(subject === "" || (h.subject || "").toLowerCase().includes(subject)) &&

(lastdate === "" || (h.last_date || "") === lastdate)

);

renderTable(filtered);

}



/* VIEW SUBMISSIONS */

function viewSubmission(id){

window.location.href = "homework_submission.php?homework="+id;

}

</script>

</body>
</html>