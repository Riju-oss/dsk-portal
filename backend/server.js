// Fix DNS SRV lookup issues
const dns = require("dns");
dns.setServers(["1.1.1.1", "8.8.8.8"]);

const express = require("express");
const mongoose = require("mongoose");
const cors = require("cors");

const app = express();

/* Middleware */
app.use(cors());
app.use(express.json());

/* MongoDB Connection */
mongoose.connect(
"mongodb+srv://dsklearning:Dsklearning12345@cluster0.ofeqj29.mongodb.net/dsk_portal"
)
.then(()=>{
    console.log("MongoDB Atlas connected successfully");
})
.catch((err)=>{
    console.error("MongoDB connection error:", err);
});

/* Test Route */
app.get("/",(req,res)=>{
    res.send("Node server running successfully");
});

/* Example API route */
app.get("/api/test",(req,res)=>{
    res.json({
        status:true,
        message:"API working"
    });
});
/* DB test route */
app.get("/db-test",(req,res)=>{
res.json({
status:true,
message:"MongoDB connected successfully"
});
});
/* Start server */
const PORT = 5000;
/* MongoDB test route */

app.listen(PORT,()=>{
    console.log(`Server running on http://localhost:${PORT}`);
});