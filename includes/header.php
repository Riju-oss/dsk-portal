<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Debgyan Siksha Kendra | DSK Learning</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="dsk-header">
<div class="nav-container">
<div class="logo">
<img src="assets/images/logo1.png" alt="DSK Learning Logo">
<span>DSK Learning</span>
</div>

<div class="menu-toggle" onclick="toggleMenu()">&#9776;</div>

<ul class="nav-menu" id="navMenu">
<li><a href="index.php" class="<?php if ($current_page === 'index.php') echo 'active'; ?>">Home</a></li>
<li><a href="about-us.php" class="<?php if ($current_page === 'about-us.php') echo 'active'; ?>">About</a></li>
<li><a href="faculties.php" class="<?php if ($current_page === 'faculties.php') echo 'active'; ?>">Faculties</a></li>
<li><a href="courses.php" class="<?php if ($current_page === 'courses.php') echo 'active'; ?>">Courses</a></li>
<?php if (!$role): ?>
<li><a href="inquiry.php" class="<?php if ($current_page === 'inquiry.php') echo 'active'; ?>">Inquiry</a></li>
<li><a href="admission.php" class="<?php if ($current_page === 'admission.php') echo 'active'; ?>">Admission</a></li>
<li><a href="auth/login.php" class="<?php if ($current_page === 'login.php') echo 'active'; ?>">Login</a></li>
<?php elseif ($role === 'student'): ?>
<li><a href="dashboard/students/index.php">Dashboard</a></li>
<li><a href="quiz/">Quiz</a></li>
<li><a href="auth/logout.php">Logout</a></li>
<?php elseif ($role === 'teacher'): ?>
<li><a href="dashboard/teacher/index.php">Teacher Panel</a></li>
<li><a href="auth/logout.php">Logout</a></li>
<?php elseif ($role === 'admin'): ?>
<li><a href="dashboard/admin/index.php">Admin Dashboard</a></li>
<li><a href="auth/logout.php">Logout</a></li>
<?php elseif ($role === 'accountant'): ?>
<li><a href="dashboard/accountant/index.php">Accounts</a></li>
<li><a href="auth/logout.php">Logout</a></li>
<?php endif; ?>

<li><a href="contact.php" class="<?php if ($current_page === 'contact.php') echo 'active'; ?>">Contact</a></li>
</ul>
</div>
</header>
<script>
function toggleMenu() {
    var menu = document.getElementById("navMenu");
    menu.classList.toggle("active");
}

document.querySelectorAll('.nav-menu a').forEach(function(link) {
    link.addEventListener('click', function() {
        document.getElementById("navMenu").classList.remove("active");
    });
});
</script>
