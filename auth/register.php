<?php
include "../config/db.php";

if(isset($_POST['register'])){

$name=$_POST['name'];
$mobile=$_POST['mobile'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$role="student";

$sql="INSERT INTO users(name,mobile,email,password,role)
VALUES('$name','$mobile','$email','$password','$role')";

mysqli_query($conn,$sql);

echo "<script>alert('Student Registered Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Student Signup</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(120deg,#4e73df,#1cc88a);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Segoe UI;
}

.register-card{
width:380px;
background:white;
border-radius:10px;
padding:30px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.register-card h2{
text-align:center;
margin-bottom:25px;
font-weight:600;
}

.form-control{
border-radius:6px;
}

button{
width:100%;
background:#4e73df;
border:none;
padding:10px;
color:white;
font-weight:600;
border-radius:6px;
}

button:hover{
background:#2e59d9;
}

</style>

</head>

<body>

<div class="register-card">

<h2>Student Registration</h2>

<form method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Mobile Number</label>
<input type="text" name="mobile" class="form-control" required>
</div>

<div class="mb-3">
<label>Email (Optional)</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button name="register">Register</button>

</form>

</div>

</body>

</html>