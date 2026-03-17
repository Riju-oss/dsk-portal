/* EDUCATION FILTER SYSTEM */

function initEducationFilters(){

let category      = document.getElementById("edu_category");
let boardSelect   = document.getElementById("board");
let classSelect   = document.getElementById("class_select");

let boardBox  = document.getElementById("board_box");
let mediumBox = document.getElementById("medium_box");
let streamBox = document.getElementById("stream_box");

let mediumSelect = document.getElementById("medium");

/* CATEGORY CHANGE */

if(category){

category.onchange = function(){

let cat = this.value;

boardBox.style.display  = "none";
mediumBox.style.display = "none";
streamBox.style.display = "none";

if(cat === "school"){
boardBox.style.display = "block";
}

};

}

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

/* BOARD CHANGE */

if(boardSelect){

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

}

}

/* AUTO RUN */

document.addEventListener("DOMContentLoaded", initEducationFilters);