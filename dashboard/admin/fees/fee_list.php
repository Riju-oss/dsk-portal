<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Fee Structures</title>

<style>
.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
border-bottom:2px solid #eee;
padding-bottom:10px;
}

.add-btn{
background:#2c7be5;
color:white;
padding:10px 16px;
border-radius:5px;
text-decoration:none;
font-size:14px;
}

.add-btn:hover{
background:#1a68d1;
}

body{
font-family:'Segoe UI';
background:#f4f6f9;
margin:0;
}

.container{
width:1100px;
margin:40px auto;
background:white;
padding:30px;
border-radius:6px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
margin-bottom:25px;
border-bottom:2px solid #eee;
padding-bottom:10px;
}

.row{
display:flex;
gap:20px;
margin-bottom:20px;
}

.col{
flex:1;
}

select{
width:100%;
padding:10px;
border:1px solid #ddd;
border-radius:6px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
}

th{
background:#f7f9fc;
}

.action-btn{
padding:6px 12px;
border-radius:4px;
text-decoration:none;
font-size:13px;
}

.edit{
background:#2c7be5;
color:white;
}

.delete{
background:#e74c3c;
color:white;
}

#board_box,
#medium_box,
#stream_box{
display:none;
}

</style>

</head>

<body>

<div class="container">

<div class="header">

<h2>Fee Structures</h2>

<a href="create_fee_structure.php" class="add-btn">
+ Add Fee Structure
</a>

</div>

<!-- FILTERS -->

<label>Education Category</label>

<select id="edu_category">

<option value="">Select Category</option>
<option value="school">School</option>

</select>


<div id="board_box">

<label>Board</label>

<select id="board">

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

<select id="class_select">

<option value="">Select Class</option>

</select>

</div>


<div class="col" id="medium_box">

<label>Medium</label>

<select id="medium">

<option value="">Select Medium</option>
<option value="Bengali">Bengali</option>
<option value="Hindi">Hindi</option>
<option value="English">English</option>

</select>

</div>

</div>


<div id="stream_box">

<label>Stream</label>

<select id="stream">

<option value="">Select Stream</option>
<option value="science">Science</option>
<option value="commerce">Commerce</option>
<option value="arts">Arts</option>

</select>

</div>

<table>

<thead>

<tr>
<th>Board</th>
<th>Class</th>
<th>Medium</th>
<th>Stream</th>
<th>Monthly Fee</th>
<th>Admission Fee</th>
<th>Action</th>
</tr>

</thead>

<tbody id="feeTable"></tbody>

</table>

</div>


<script>

/* ELEMENTS */

const category      = document.getElementById("edu_category");
const boardSelect   = document.getElementById("board");
const classSelect   = document.getElementById("class_select");
const mediumSelect  = document.getElementById("medium");
const streamSelect  = document.getElementById("stream");

const boardBox  = document.getElementById("board_box");
const mediumBox = document.getElementById("medium_box");
const streamBox = document.getElementById("stream_box");


/* CATEGORY CHANGE */

category.onchange = function(){

boardBox.style.display="none";
mediumBox.style.display="none";
streamBox.style.display="none";

if(this.value==="school"){
boardBox.style.display="block";
}

loadFees();

};


/* CLASS LISTS */

const wbbseClasses=`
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

const wbchseClasses=`
<option value="">Select Class</option>
<option value="11">Class 11</option>
<option value="12">Class 12</option>
`;

const allClasses=`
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

mediumSelect.disabled=false;
mediumSelect.value="";

if(board==="wbbse"){

classSelect.innerHTML=wbbseClasses;
mediumBox.style.display="block";

}

else if(board==="wbchse"){

classSelect.innerHTML=wbchseClasses;
streamBox.style.display="block";

}

else if(board==="cbse" || board==="icse"){

classSelect.innerHTML=allClasses;
mediumBox.style.display="block";

mediumSelect.value="English";
mediumSelect.disabled=true;

}

loadFees();

};


/* LIVE FILTER EVENTS */

classSelect.addEventListener("change",loadFees);
mediumSelect.addEventListener("change",loadFees);
streamSelect.addEventListener("change",loadFees);


/* LOAD FEES */

function loadFees(){

let board  = boardSelect.value;
let classs = classSelect.value;
let medium = mediumSelect.value;
let stream = streamSelect.value;

let url="../../../api/fees/get_fee_structures.php?"
+"board="+board
+"&class="+classs
+"&medium="+medium
+"&stream="+stream;

fetch(url)

.then(res=>res.json())

.then(data=>{

let html="";

if(data.data.length===0){

html=`<tr><td colspan="7">No fee structures found</td></tr>`;

}else{

data.data.forEach(f=>{

html+=`

<tr>

<td>${f.board}</td>
<td>${f.class}</td>
<td>${f.medium}</td>
<td>${f.stream ? f.stream : '-'}</td>
<td>₹${f.monthly_fee}</td>
<td>₹${f.admission_fee}</td>

<td>

<a class="action-btn edit"
href="edit_fee_structure.php?id=${f.id}">
Edit
</a>

<a class="action-btn delete"
onclick="deleteFee(${f.id})">
Delete
</a>

</td>

</tr>

`;

});

}

document.getElementById("feeTable").innerHTML=html;

})

.catch(error=>{
console.log("Error loading fees:",error);
});

}


/* DELETE */

function deleteFee(id){

if(!confirm("Delete this fee structure?")) return;

fetch("../../../api/fees/delete_fee_structure.php?id="+id)

.then(res=>res.json())

.then(data=>{

if(data.status==="success"){

alert("Deleted successfully");
loadFees();

}

});

}


/* INITIAL LOAD */

document.addEventListener("DOMContentLoaded",loadFees);

</script>
</body>
</html>