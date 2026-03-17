<?php
include "../config/db.php";
session_start();

if(isset($_POST['login'])){

$login=$_POST['login'];   // email or mobile
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$login' OR mobile='$login'";

$result=mysqli_query($conn,$sql);

$user=mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];
$_SESSION['role']=$user['role'];

if($user['role']=="student"){

$uid=$user['id'];

$check="SELECT * FROM students WHERE user_id='$uid'";
$res=mysqli_query($conn,$check);

if(mysqli_num_rows($res)==0){

header("Location: student-details.php");

}else{

header("Location: ../dashboard/student/index.php");

}

}

if($user['role']=="teacher"){
header("Location: ../dashboard/teacher/index.php");
}

if($user['role']=="accountant"){
header("Location: ../dashboard/accountant/index.php");
}

if($user['role']=="admin"){
header("Location: ../dashboard/admin/index.php");
}

}else{

echo "Invalid Login";

}

}
?>

<h2>Login</h2>

<form method="POST">

<input type="text" name="login" placeholder="Email or Mobile" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<button name="login">Login</button>

</form>