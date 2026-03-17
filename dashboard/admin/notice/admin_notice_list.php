<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Notice Management</title>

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

<h2>Notice List</h2>

<a href="create_notice.php" class="add-btn">+ Add Notice</a>

</div>


<!-- FILTERS -->

<div class="search-box">

<input type="text" id="search_title" placeholder="Search Notice Title">

<select id="search_category">
<option value="">All Category</option>
<option value="school">School</option>
<option value="coaching">Coaching</option>
</select>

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

<select id="search_medium">
<option value="">All Medium</option>
<option value="Bengali">Bengali</option>
<option value="English">English</option>
<option value="Hindi">Hindi</option>
</select>

</div>


<table>

<thead>

<tr>

<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Category</th>
<th>Board</th>
<th>Class</th>
<th>Medium</th>
<th>Stream</th>
<th>Date</th>
<th>Actions</th>

</tr>

</thead>

<tbody id="notice_table">

</tbody>

</table>

</div>


<script>

let notices = [];


/* LOAD NOTICES */

function loadNotices(){

fetch("../../../api/notices/get_notices.php")

.then(res => res.json())

.then(data => {

notices = data.data;

renderTable(notices);

});

}



/* RENDER TABLE */

function renderTable(data){

let table = document.getElementById("notice_table");

table.innerHTML = "";

data.forEach(n => {

table.innerHTML += `
<tr>

<td>${n.id}</td>

<td>${n.title}</td>

<td>${n.description}</td>

<td>${n.category}</td>

<td>${n.board}</td>

<td>${n.class}</td>

<td>${n.medium}</td>

<td>${n.stream}</td>

<td>${n.created_at}</td>

<td class="actions">

<button class="edit" onclick="editNotice(${n.id})">Edit</button>

<button class="delete" onclick="deleteNotice(${n.id})">Delete</button>

</td>

</tr>
`;

});

}


loadNotices();



/* EDIT NOTICE */

function editNotice(id){

window.location.href = "edit_notice.php?id="+id;

}



/* DELETE NOTICE */

function deleteNotice(id){

if(confirm("Delete this notice?")){

fetch("../../../api/notices/delete_notices.php?id="+id)

.then(res => res.json())

.then(data => {

alert(data.message);

loadNotices();

});

}

}



/* FILTER EVENTS */

document.querySelectorAll("#search_category,#search_class,#search_medium")
.forEach(select => {

select.addEventListener("change", filterNotices);

});

document.getElementById("search_title").addEventListener("keyup", filterNotices);



/* FILTER FUNCTION */

function filterNotices(){

let title = document.getElementById("search_title").value.toLowerCase();
let category = document.getElementById("search_category").value.toLowerCase();
let classVal = document.getElementById("search_class").value.toLowerCase();
let medium = document.getElementById("search_medium").value.toLowerCase();

let filtered = notices.filter(n =>

(title === "" || (n.title || "").toLowerCase().includes(title)) &&
(category === "" || (n.category || "").toLowerCase() === category) &&
(classVal === "" || (n.class || "").toLowerCase() === classVal) &&
(medium === "" || (n.medium || "").toLowerCase() === medium)

);

renderTable(filtered);

}

</script>

</body>
</html>