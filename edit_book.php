<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
}

$conn = mysqli_connect("localhost","root","","library");

$id = $_GET['id'];
$book = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM books WHERE book_id='$id'")
);

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE books SET
        title='$_POST[title]',
        author='$_POST[author]',
        category='$_POST[category]',
        year='$_POST[year]',
        rack_no='$_POST[rack_no]',
        row_no='$_POST[row_no]',
        total_copies='$_POST[total]'
        WHERE book_id='$id'
    ");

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
           margin:0;
        }
        .topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
}
        .box {
            background: #fff;
            padding: 25px;
            width: 350px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            border-radius: 8px;
            padding-top:10px;
            
        }
        input {
            width: 100%;
            padding: 6px;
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
    <div class="topbar">Smart Library system</div>
  <center>  <div class="box">
<h2>Edit Book</h2>

<form method="post" style="text-align:left;">
     
Title:<input type="text" name="title" value="<?= $book['title']; ?>"><br><br>
Author: <input type="text" name="author" value="<?= $book['author']; ?>"><br><br>
Category: <input type="text" name="category" value="<?= $book['category']; ?>"><br><br>
Published Year: <input type="year" name="year" value="<?= $book['year']; ?>"><br><br>
Rack No: <input type="text" name="rack_no" value="<?= $book['rack_no']; ?>"><br><br>
Row No: <input type="text" name="row_no" value="<?= $book['row_no']; ?>"><br><br>
Total Copies: <input type="number" name="total" value="<?= $book['total_copies']; ?>"><br><br>

<input type="submit" name="update" value="Update" style="background:#2a5298;color:white;">

<br><center><a href="libdash.php" style="display:inline-block;
    
    padding:6px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;">🏠Dashboard</a></form></div>
<body>
    </html>