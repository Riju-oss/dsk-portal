<?php

session_start();
require_once "../../../config/db.php";

$search = $_GET['search'] ?? '';
$class = $_GET['class'] ?? '';

$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$sql = "SELECT * FROM students WHERE 1";

if(!empty($search)){
$sql .= " AND (student_name LIKE '%$search%' OR phone LIKE '%$search%')";
}

if(!empty($class)){
$sql .= " AND class='$class'";
}

$sql .= " ORDER BY id DESC LIMIT $start,$limit";

$result = mysqli_query($conn,$sql);

$total_sql = "SELECT COUNT(*) as total FROM students";
$total_result = mysqli_query($conn,$total_sql);
$total_row = mysqli_fetch_assoc($total_result);

$total_students = $total_row['total'];
$total_pages = ceil($total_students / $limit);

?>

<!DOCTYPE html>
<html>

<head>

<title>Students List</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Students List</h2>

<a href="admission.php" class="btn btn-success">
+ Admit Student
</a>

</div>

<!-- SEARCH -->

<form id="searchForm" class="mb-4" onsubmit="return false;">

<div class="row">

<div class="col-md-4">
<input type="text"
name="search"
class="form-control"
placeholder="Search name or phone"
value="<?php echo $search ?>">
</div>

<div class="col-md-3">

<select name="class" class="form-control">

<option value="">All Classes</option>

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

</select>

</div>

<!--<div class="col-md-2">
<button class="btn btn-primary">Search</button>
</div>-->

</div>

</form>

<!-- TABLE -->

<table class="table table-bordered table-striped">

<thead>
<tr>

<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Class</th>
<th>Board</th>
<th>Phone</th>
<th>City</th>
<th>Action</th>

</tr>
</thead>

<tbody id="studentsTable">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="../../uploads/photos/<?php echo $row['photo']; ?>"
width="50">
</td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['class']; ?></td>

<td><?php echo strtoupper($row['board']); ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['city']; ?></td>

<td>

<a href="view.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-info">
View
</a>

<a href="edit.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-warning">
Edit
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete student?')">
Delete
</a>

<a href="../fees/student_fee_edit.php?student=<?php echo $row['id']; ?>"
class="btn btn-sm btn-primary">
Fee
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<!-- PAGINATION -->

<nav>

<ul class="pagination">

<?php for($i=1;$i<=$total_pages;$i++){ ?>

<li class="page-item">

<a class="page-link"
href="?page=<?php echo $i ?>&search=<?php echo $search ?>">

<?php echo $i ?>

</a>

</li>

<?php } ?>

</ul>

</nav>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<script>

/* ELEMENTS */

const searchInput = document.querySelector("input[name='search']");
const classSelect = document.querySelector("select[name='class']");
const tableBody = document.getElementById("studentsTable");


/* LIVE SEARCH EVENTS */

searchInput.addEventListener("input", loadStudents);
classSelect.addEventListener("change", loadStudents);


/* LOAD STUDENTS */

function loadStudents(){

let search = searchInput.value;
let studentClass = classSelect.value;

fetch("../../../api/students/get_search_students.php?search="+search+"&class="+studentClass)

.then(res => res.json())

.then(data => {

let html = "";

if(data.data.length === 0){

html = `
<tr>
<td colspan="8" class="text-center">No students found</td>
</tr>
`;

}else{

data.data.forEach(s => {

html += `
<tr>

<td>${s.id}</td>

<td>
<img src="../../uploads/photos/${s.photo}" width="50">
</td>

<td>${s.student_name}</td>

<td>${s.class}</td>

<td>${s.board.toUpperCase()}</td>

<td>${s.phone}</td>

<td>${s.city}</td>

<td>

<a href="view.php?id=${s.id}" class="btn btn-sm btn-info">View</a>

<a href="edit.php?id=${s.id}" class="btn btn-sm btn-warning">Edit</a>

<a href="../fees/student_fee_edit.php?student=${s.id}" class="btn btn-sm btn-primary">Fee</a>

<a href="delete.php?id=${s.id}"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete student?')">
Delete
</a>

</td>

</tr>
`;

});

}

tableBody.innerHTML = html;

});

}
</script>

</body>
</html>