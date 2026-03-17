<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>

<title>Edit Study Material</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f4f7fb;}
.card{border-radius:12px;}
</style>

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h5>Edit Study Material</h5>
</div>

<div class="card-body">

<form id="editForm">

<input type="hidden" name="id" id="id">

<div class="row g-3">

<!-- CATEGORY -->

<div class="col-md-6">

<label>Category</label>

<select id="edu_category" class="form-control">

<option value="">Select</option>
<option value="school">School</option>

</select>

</div>


<!-- BOARD -->

<div class="col-md-6" id="board_box" style="display:none">

<label>Board</label>

<select name="board" id="board" class="form-control">

<option value="wbbse">WBBSE</option>
<option value="wbchse">WBCHSE</option>
<option value="cbse">CBSE</option>
<option value="icse">ICSE</option>

</select>

</div>


<!-- CLASS -->

<div class="col-md-6">

<label>Class</label>

<select name="class" id="class_select" class="form-control">
<option value="">Select Class</option>
</select>

</div>


<!-- MEDIUM -->

<div class="col-md-6" id="medium_box" style="display:none">

<label>Medium</label>

<select name="medium" id="medium" class="form-control">

<option value="Bengali">Bengali</option>
<option value="Hindi">Hindi</option>
<option value="English">English</option>

</select>

</div>


<!-- STREAM -->

<div class="col-md-6" id="stream_box" style="display:none">

<label>Stream</label>

<select name="stream" id="stream" class="form-control">

<option value="">Select Stream</option>
<option value="Science">Science</option>
<option value="Commerce">Commerce</option>
<option value="Arts">Arts</option>

</select>

</div>


<!-- SUBJECT -->

<div class="col-md-6">

<label>Subject</label>
<input type="text" name="subject" id="subject" class="form-control">

</div>


<!-- FOLDER ID -->

<div class="col-md-6">

<label>Google Drive Folder ID</label>
<input type="text" name="folder_id" id="folder_id" class="form-control">

</div>

</div>

<br>

<button class="btn btn-primary">Update</button>
<a href="material_list.php" class="btn btn-secondary">Back</a>

</form>

</div>

</div>

</div>


<script>

/* ELEMENTS */

let category = document.getElementById("edu_category");
let boardSelect = document.getElementById("board");
let classSelect = document.getElementById("class_select");

let boardBox = document.getElementById("board_box");
let mediumBox = document.getElementById("medium_box");
let streamBox = document.getElementById("stream_box");


/* CATEGORY CHANGE */

category.onchange = function(){

let cat = this.value;

boardBox.style.display = "none";
mediumBox.style.display = "none";
streamBox.style.display = "none";

classSelect.innerHTML = "<option value=''>Select Class</option>";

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

mediumBox.style.display = "none";
streamBox.style.display = "none";

let mediumSelect = document.getElementById("medium");

mediumSelect.disabled = false;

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


/* LOAD MATERIAL DATA */

let id = new URLSearchParams(window.location.search).get("id");

fetch("../../../api/study_material/get_single_material.php?id="+id)

.then(res => res.json())

.then(data => {

let m = data.data;

/* AUTO FILL */

for(let key in m){

let field = document.getElementById(key);

if(field){
field.value = m[key];
}

}

/* CATEGORY */

document.getElementById("edu_category").value = "school";
category.onchange();

/* BOARD */

setTimeout(()=>{
boardSelect.value = m.board;
boardSelect.onchange();
},100);

/* CLASS */

setTimeout(()=>{
classSelect.value = m.class;
},200);

/* MEDIUM */

setTimeout(()=>{
document.getElementById("medium").value = m.medium;
},300);

/* STREAM */

setTimeout(()=>{
document.getElementById("stream").value = m.stream;
},300);

});


/* UPDATE FORM */

document.getElementById("editForm").addEventListener("submit", function(e){

e.preventDefault();

let formData = new FormData(this);

fetch("../../../api/study_material/update_material.php",{
method:"POST",
body:formData
})

.then(res=>res.json())
.then(data=>{

alert(data.message);
location.href="material_list.php";

})

.catch(err=>{
console.log(err);
alert("Server Error");
});

});

</script>

</body>
</html>