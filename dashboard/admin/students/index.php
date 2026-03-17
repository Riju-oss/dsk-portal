<?php
session_start();

//if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
//header("Location:auth/login.php");
//exit;
//}
?>

<!DOCTYPE html>
<html>

<head>

<title>Students Module</title>

<link rel="stylesheet" href="assets/css/admin.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-5">Students Management</h2>

<div class="row g-4">

<div class="col-md-3">
<a href="admission.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Admission</h5>
<p>Add new student</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="students-list.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Students List</h5>
<p>View all students</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="promotion.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Promotion</h5>
<p>Promote students</p>
</div>
</a>
</div>


<div class="col-md-3">
<a href="../notice/admin_notice_list.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Notifications</h5>
<p>Send student alerts</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="index.php" class="module-card">
<div class="card p-4 text-center shadow bg-secondary text-white">
<h5>Back</h5>
</div>
</a>
</div>

</div>

</div>

</body>
</html>