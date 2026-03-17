<?php
$id = $_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Notice</title>

<style>

body{
font-family:'Segoe UI',sans-serif;
background:#eef2f7;
margin:0;
}

.container{
width:900px;
margin:40px auto;
background:white;
padding:30px;
border-radius:6px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

input,select,textarea{
width:100%;
padding:10px;
margin-bottom:15px;
border:1px solid #ddd;
border-radius:6px;
}

textarea{
height:120px;
}

button{
background:#2c7be5;
color:white;
padding:12px 30px;
border:none;
border-radius:6px;
cursor:pointer;
}

.row{
display:flex;
gap:20px;
}

.col{
flex:1;
}

#student_list{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:10px;
max-height:250px;
overflow:auto;
border:1px solid #ddd;
padding:10px;
border-radius:6px;
}

.student-card{
border:1px solid #ddd;
padding:8px;
border-radius:6px;
display:flex;
gap:6px;
align-items:center;
}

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

<h2>Edit Notice</h2>

<form id="noticeForm">

<input type="hidden" name="id" value="<?php echo $id ?>">

<label>Title</label>
<input type="text" name="title" id="title">

<label>Description</label>
<textarea name="description" id="description"></textarea>


<label>Notice Type</label>
<select name="notice_type" id="notice_type">

<option value="">Select Type</option>
<option value="all">All Students</option>
<option value="class">Class Wise</option>
<option value="individual">Individual Student</option>

</select>


<label>Education Category</label>
<select id="edu_category" name="category">

<option value="">Select</option>
<option value="school">School</option>

</select>


<div id="board_box">

<label>Board</label>

<select name="board" id="board">

<option value="">Select</option>
<option value="wbbse">WBBSE</option>
<option value="wbchse">WBCHSE</option>
<option value="cbse">CBSE</option>
<option value="icse">ICSE</option>

</select>

</div>


<div class="row">

<div class="col">

<label>Class</label>

<select name="class" id="class_select"></select>

</div>


<div class="col" id="medium_box">

<label>Medium</label>

<select name="medium" id="medium">

<option value="">Select</option>
<option value="Bengali">Bengali</option>
<option value="Hindi">Hindi</option>
<option value="English">English</option>

</select>

</div>

</div>


<div id="stream_box">

<label>Stream</label>

<select name="stream" id="stream">

<option value="">Select</option>
<option value="science">Science</option>
<option value="commerce">Commerce</option>
<option value="arts">Arts</option>

</select>

</div>


<div id="student_box">

<label>Select Students</label>

<div id="student_list"></div>

</div>

<button type="submit">Update Notice</button>

</form>

</div>


<script>

/* ELEMENTS */

let category = document.getElementById("edu_category");
let boardSelect = document.getElementById("board");
let classSelect = document.getElementById("class_select");

let boardBox = document.getElementById("board_box");
let mediumBox = document.getElementById("medium_box");
let streamBox = document.getElementById("stream_box");
let studentBox = document.getElementById("student_box");

let mediumSelect = document.getElementById("medium");

let selectedStudents = [];

let noticeID = <?php echo $id ?>;


/* CLASS LIST */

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


/* CATEGORY */

category.onchange = function(){

if(this.value === "school"){
boardBox.style.display = "block";
}

};


/* BOARD */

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


/* NOTICE TYPE */

document.getElementById("notice_type").onchange = function(){

if(this.value === "individual"){

studentBox.style.display = "block";
loadStudents();

}else{

studentBox.style.display = "none";

}

};


/* LOAD NOTICE DATA */

fetch("../../../api/notices/get_notice.php?id="+noticeID)

.then(res=>res.json())

.then(data=>{

let n = data.notice;

document.getElementById("title").value = n.title;
document.getElementById("description").value = n.description;
document.getElementById("notice_type").value = n.notice_type;

/* FIX CATEGORY */

let cat = document.getElementById("edu_category");
cat.value = n.category;

/* trigger category logic */
cat.dispatchEvent(new Event('change'));

/* board */

boardSelect.value = n.board;
boardSelect.dispatchEvent(new Event('change'));

selectedStudents = data.targets;

setTimeout(()=>{

document.getElementById("class_select").value = n.class;
document.getElementById("medium").value = n.medium;
document.getElementById("stream").value = n.stream;

/* load students if individual */

if(n.notice_type === "individual"){
studentBox.style.display = "block";
loadStudents();
}

},200);

});


/* LOAD STUDENTS */

function loadStudents(){

let category = document.getElementById("edu_category").value;
let board = document.getElementById("board").value;
let classs = document.getElementById("class_select").value;
let medium = document.getElementById("medium").value;
let stream = document.getElementById("stream").value;

let url = "../../../api/students/list_students.php?"
+"category="+encodeURIComponent(category)
+"&board="+encodeURIComponent(board)
+"&class="+encodeURIComponent(classs)
+"&medium="+encodeURIComponent(medium)
+"&stream="+encodeURIComponent(stream);

fetch(url)

.then(res=>res.json())

.then(data=>{

let list = document.getElementById("student_list");

list.innerHTML="";

data.data.forEach(s=>{

let checked = selectedStudents.includes(s.id) ? "checked":"";

list.innerHTML += `

<label class="student-card">

<input type="checkbox" name="students[]" value="${s.id}" ${checked}>

<div>
<strong>${s.name}</strong>
</div>

</label>

`;

});

});

}


/* AUTO LOAD */

boardSelect.addEventListener("change",loadStudents);
classSelect.addEventListener("change",loadStudents);
mediumSelect.addEventListener("change",loadStudents);
document.getElementById("stream").addEventListener("change",loadStudents);


/* UPDATE */

document.getElementById("noticeForm").addEventListener("submit",function(e){

e.preventDefault();

let form = new FormData(this);

fetch("../../../api/notices/update_notice.php",{
method:"POST",
body:form
})

.then(res=>res.json())

.then(data=>{

if(data.status==="success"){

alert("Notice Updated");

/* redirect to notice list */

window.location.href = "admin_notice_list.php";

}else{

alert("Update Failed");

}

});

});

</script>

</body>
</html>