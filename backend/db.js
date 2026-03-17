const express = require("express");
const app = express();

require("./db"); // connect database

app.listen(5000,()=>{
console.log("Server running on port 5000");
});
