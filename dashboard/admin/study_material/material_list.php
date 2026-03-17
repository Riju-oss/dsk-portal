<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Study Materials</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f4f7fb;}
.card{border-radius:12px;}
.table td, .table th{vertical-align:middle;}
</style>

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white d-flex justify-content-between">

<h5 class="mb-0">Study Materials</h5>

<a href="add_material.php" class="btn btn-light btn-sm">+ Add Material</a>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-light">

<tr>
<th>ID</th>
<th>Board</th>
<th>Class</th>
<th>Stream</th>
<th>Medium</th>
<th>Subject</th>
<th width="140">Actions</th>
</tr>

</thead>

<tbody id="materialsTable"></tbody>

</table>

</div>

</div>

</div>

<script>

fetch("../../../api/study_material/get_materials.php")
.then(res=>res.json())
.then(data=>{

let html="";

data.data.forEach(m=>{

html+=`
<tr>

<td>${m.id}</td>
<td>${m.board}</td>
<td>${m.class}</td>
<td>${m.stream ?? "-"}</td>
<td>${m.medium}</td>
<td>${m.subject}</td>

<td>

<a href="edit_material.php?id=${m.id}" class="btn btn-sm btn-warning">Edit</a>

<button class="btn btn-sm btn-danger" onclick="deleteMaterial(${m.id})">Delete</button>

</td>

</tr>
`;

});

document.getElementById("materialsTable").innerHTML=html;

});


function deleteMaterial(id){

if(confirm("Delete this material?")){

fetch("../../../api/study_material/delete_material.php",{

method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:"id="+id

})
.then(res=>res.json())
.then(data=>{
alert(data.message);
location.reload();
});

}

}

</script>

</body>
</html>