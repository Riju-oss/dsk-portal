<!DOCTYPE html>
<html>
<head>

<title>Edit Student Fee</title>

<style>

.container{
width:500px;
margin:50px auto;
background:white;
padding:30px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

input{
width:100%;
padding:10px;
margin-bottom:15px;
}

button{
background:#2c7be5;
color:white;
padding:10px 20px;
border:none;
cursor:pointer;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Student Fee</h2>

<form id="feeForm">

<input type="hidden" id="student_id" name="student_id">

<label>Monthly Fee</label>
<input type="number" id="monthly_fee" name="monthly_fee">

<label>Admission Fee</label>
<input type="number" id="admission_fee" name="admission_fee">

<button type="submit">Save Fee</button>

</form>

</div>


<script>

/* GET STUDENT ID FROM URL */

let params = new URLSearchParams(window.location.search);

let student_id = params.get("student");

document.getElementById("student_id").value = student_id;


/* LOAD STUDENT FEE */

fetch("../../../api/fees/get_student_fee.php?student_id="+student_id)

.then(res=>res.json())

.then(data=>{

let s = data.data;

document.getElementById("monthly_fee").value = s.monthly_fee ?? "";
document.getElementById("admission_fee").value = s.admission_fee ?? "";

});


/* SAVE */

document.getElementById("feeForm").addEventListener("submit",function(e){

e.preventDefault();

let form = new FormData(this);

fetch("../../../api/fees/update_student_fee.php",{
method:"POST",
body:form
})

.then(res=>res.json())

.then(data=>{

if(data.status==="success"){

alert("Fee Updated");

}

});

});

</script>

</body>
</html>