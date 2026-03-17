<?php
session_start();
require "../../../config/db.php";

$id = intval($_GET['id']);

$q = mysqli_query($conn,"SELECT * FROM fee_structures WHERE id='$id'");
$fee = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Fee Structure</title>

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

<h2>Edit Fee Structure</h2>

<form id="feeForm">

<input type="hidden" name="id" value="<?php echo $fee['id']; ?>">

<label>Education Category</label>

<select id="edu_category" name="category">

<option value="">Select Category</option>
<option value="school" selected>School</option>

</select>


<div id="board_box">

<label>Board</label>

<select name="board" id="board">

<option value="">Select Board</option>

<option value="wbbse" <?php if($fee['board']=="wbbse") echo "selected"; ?>>WBBSE</option>
<option value="wbchse" <?php if($fee['board']=="wbchse") echo "selected"; ?>>WBCHSE</option>
<option value="cbse" <?php if($fee['board']=="cbse") echo "selected"; ?>>CBSE</option>
<option value="icse" <?php if($fee['board']=="icse") echo "selected"; ?>>ICSE</option>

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
<input type="number" name="monthly_fee" value="<?php echo $fee['monthly_fee']; ?>">


<label>Admission Fee</label>
<input type="number" name="admission_fee" value="<?php echo $fee['admission_fee']; ?>">


<button type="submit">Update Fee</button>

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

boardBox.style.display="none";
mediumBox.style.display="none";
streamBox.style.display="none";

if(cat==="school"){
boardBox.style.display="block";
}

};


/* CLASS LIST */

let wbbseClasses=`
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

let wbchseClasses=`
<option value="">Select Class</option>
<option value="11">Class 11</option>
<option value="12">Class 12</option>
`;

let allClasses=`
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

};


/* PRELOAD DATA */

boardSelect.dispatchEvent(new Event("change"));

classSelect.value="<?php echo $fee['class']; ?>";
mediumSelect.value="<?php echo $fee['medium']; ?>";


/* UPDATE */

document.getElementById("feeForm").addEventListener("submit",function(e){

e.preventDefault();

let form=new FormData(this);

fetch("../../../api/fees/update_fee_structure.php",{
method:"POST",
body:form
})

.then(res=>res.json())

.then(data=>{

if(data.status==="success"){

alert("Fee Updated");
window.location="fee_list.php";

}

});

});

</script>

</body>
</html>