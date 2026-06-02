<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
}

$conn = mysqli_connect("localhost","root","","library");

if (isset($_POST['save'])) {
    mysqli_query($conn, "INSERT INTO books
    (title, author, category, year, rack_no, row_no, total_copies, avail_copies)
    VALUES (
        '$_POST[title]',
        '$_POST[author]',
        '$_POST[category]',
        '$_POST[year]',
        '$_POST[rack_no]',
        '$_POST[row_no]',
        '$_POST[total]',
        '$_POST[avail]'
    )");

    header("Location: managebooks.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Librarian</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background:#f2f6fa;
            
            justify-content: center;
            
            margin:0;
        }
        .topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:10px 25px;
    font-size:22px;
}
        .box {
            background: #fff;
            padding: 25px;
            width: 350px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            border-radius: 8px;
            padding-top:15px;
            
        }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        
        h2 {
            color: #2a5298;
            text-align: center;
        }
    </style>

</head>
<body>
    <center>
    <div class="topbar">Smart Library System</div>
    <div class="box">
<h2>Add Book</h2>

<form method="post">
 <input type="text" name="title" placeholder="Book Name" required>
<input type="text" name="author" placeholder="Author Name" required><br>
<input type="text" name="category" placeholder="Category" required><br>
<input type="year" name="year"placeholder="Publication Year" required><br>
<input type="text" name="rack_no" placeholder="Rack No" required><br>
<input type="text" name="row_no" placeholder="Row No" required><br>
<input type="number" name="total" placeholder="Total Copies" required><br>
<input type="number" name="avail" placeholder="Available Copies" required><br>

<input type="submit" name="save" value="Save Book" style="background:#2a5298;color:white;"><br>
<center><br><a href="libdash.php" style="display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;">🏠Dashboard</a>
    
</form>

</div>
</body>
</html>