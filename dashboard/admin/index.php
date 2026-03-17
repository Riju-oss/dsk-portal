<?php
session_start();

//if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
//header("Location:auth/login.php");
//exit;
//}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>DSK Admin Dashboard</title>

<link rel="stylesheet" href="assets/css/admin.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-5">Debgyan Siksha Kendra – Admin Panel</h2>

<div class="row g-4">

<div class="col-md-3">
<a href="students/index.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Students</h5>
<p>Admission • ID Cards • Promotion</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="academic/dashboard.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Academic</h5>
<p>Classes • Subjects • Homework</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="accounting/dashboard.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Accounting</h5>
<p>Fees • Income • Expenses</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="examination/dashboard.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Examination</h5>
<p>Exams • Results • Admit Cards</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="staff/dashboard.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Staff</h5>
<p>Teachers • Attendance</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="reports/dashboard.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Reports</h5>
<p>Students • Fees • Exams</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="settings/dashboard.php" class="module-card">
<div class="card p-4 text-center shadow">
<h5>Settings</h5>
<p>System Configuration</p>
</div>
</a>
</div>

<div class="col-md-3">
<a href="auth/logout.php" class="module-card">
<div class="card p-4 text-center shadow bg-danger text-white">
<h5>Logout</h5>
</div>
</a>
</div>

</div>

</div>

</body>
</html>