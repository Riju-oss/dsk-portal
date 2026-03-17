<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>

<title>Study Materials</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fb;
}

.card{
border-radius:10px;
}

.material-item{
padding:12px;
border-bottom:1px solid #eee;
display:flex;
justify-content:space-between;
align-items:center;
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h5 id="subjectTitle" class="mb-0">
Loading...
</h5>

</div>

<div class="card-body">

<div id="materialsList">

Loading materials...

</div>

</div>

</div>

</div>

<script>

/* GET MATERIAL ID */

let id = new URLSearchParams(window.location.search).get("id");


/* LOAD MATERIAL DATA */

fetch("../../api/study_material/get_single_material.php?id="+id)

.then(res=>res.json())

.then(data=>{

let m = data.data;

/* SET TITLE */

document.getElementById("subjectTitle").innerText = m.subject+" Materials";

/* GET DRIVE FILES */

loadFiles(m.folder_id);

});


function loadFiles(folder_id){

fetch("../../api/study_material/get_drive_files.php?folder_id="+folder_id)

.then(res=>res.json())

.then(data=>{

let files = data.files;

let html="";

if(!files || files.length===0){

html = "<p>No materials found.</p>";

}else{

files.forEach(file=>{

let link="https://drive.google.com/file/d/"+file.id+"/view";

html+=`

<div class="material-item">

<div>

📄 ${file.name}

</div>

<div>

<a href="${link}" target="_blank" class="btn btn-sm btn-primary">

Open

</a>

</div>

</div>

`;

});

}

document.getElementById("materialsList").innerHTML=html;

})

.catch(err=>{

console.log(err);

document.getElementById("materialsList").innerHTML="Failed to load materials.";

});

}

</script>

</body>

</html>