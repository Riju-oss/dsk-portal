function loadStudents(){

let board  = document.getElementById("board").value;
let classs = document.getElementById("class_select").value;
let medium = document.getElementById("medium").value;
let stream = document.getElementById("stream").value;

let url = "/api/students/list_students.php?"
        + "board=" + board
        + "&class=" + classs
        + "&medium=" + medium
        + "&stream=" + stream;

fetch(url)

.then(res => res.json())

.then(data => {

let list = document.getElementById("student_list");

if(!list) return;

list.innerHTML = "";

data.data.forEach(s => {

list.innerHTML += `
<label class="student-card">

<input type="checkbox" class="student_check" name="students[]" value="${s.id}">

<div>
<strong>${s.name}</strong><br>
<small>Class ${s.class}</small>
</div>

</label>
`;

});

});

}