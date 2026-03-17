<?php
session_start();
$admin_id = 1;
?>

<!DOCTYPE html>
<html>
<head>

<title>Create Fee Structure</title>

<style>

*{
box-sizing:border-box;
}

body{
font-family:'Segoe UI',Tahoma;
background:linear-gradient(135deg,#eef2f7,#dbe6f6);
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

h2{
margin-bottom:25px;
color:#2c3e50;
border-bottom:2px solid #f0f0f0;
padding-bottom:10px;
}

label{
font-weight:600;
font-size:14px;
}

input,select{
width:100%;
padding:11px;
margin-top:6px;
margin-bottom:18px;
border:1px solid #dcdcdc;
border-radius:6px;
}

button{
background:linear-gradient(135deg,#2c7be5,#1a68d1);
color:white;
padding:12px 28px;
border:none;
border-radius:6px;
cursor:pointer;
font-weight:600;
display:block;
margin:auto;
}

.row{
display:flex;
gap:20px;
}

.col{
flex:1;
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

<h2>Create Fee Structure</h2>

<form id="feeForm">

<input type="hidden" name="created_by" value="<?php echo $admin_id ?>">

<label>Education Category</label>

<select id="edu_category" name="category">

<option value="">Select Category</option>
<option value="school">School</option>

</select>


<div id="board_box">

<label>Board</label>

<select name="board" id="board">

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

<select name="class" id="class_select">

<option value="">Select Class</option>

</select>

</div>


<div class="col" id="medium_box">

<label>Medium</label>

<select name="medium" id="medium">

<option value="">Select Medium</option>
<option value="Bengali">Bengali</option>
<option value="Hindi">Hindi</option>
<option value="English">English</option>

</select>

</div>

</div>


<div id="stream_box">

<label>Stream</label>

<select name="stream" id="stream">

<option value="">Select Stream</option>
<option value="science">Science</option>
<option value="commerce">Commerce</option>
<option value="arts">Arts</option>

</select>

</div>


<label>Monthly Fee</label>
<input type="number" name="monthly_fee" required>


<label>Admission Fee</label>
<input type="number" name="admission_fee" required>


<button type="submit">Save Fee Structure</button>

</form>

</div>


<script>

/* ELEMENTS */

let category      = document.getElementById("edu_category");
let boardSelect   = document.getElementById("board");
let classSelect   = document.getElementById("class_select");

let boardBox  = document.getElementById("board_box");
let mediumBox = document.getElementById("medium_box");
let streamBox = document.getElementById("stream_box");

let mediumSelect = document.getElementById("medium");


category.onchange = function(){

let cat = this.value;

boardBox.style.display  = "none";
mediumBox.style.display = "none";
streamBox.style.display = "none";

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


/* SAVE FEE */

document.getElementById("feeForm").addEventListener("submit",function(e){

e.preventDefault();

let form = new FormData(this);

fetch("../../../api/fees/create_fee_structure.php",{
method:"POST",
body:form
})

.then(res=>res.json())

.then(data=>{
    console.log(data,"Data-------------------------------------------------------------------------------------------")

if(data.status==="success"){

alert("Fee Structure Saved");

}

});

});

</script>

</body>
</html>