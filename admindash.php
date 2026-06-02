<?php
session_start();

// Allow only admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f6fa;
        }
        .header {
             background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    padding:15px 25px;
    font-size:22px;

        }
        .menu {
             width:240px;
    background:#ffffff;
    height:100vh;
    position:fixed;
    box-shadow:2px 0 10px rgba(0,0,0,0.1);
        }
        .menu h3{
             text-align: center;
    padding:20px 0;
    color:#2a5298;
    border-bottom:1px solid #eee;
        }
        .menu a {
           display:block;
    padding:14px 20px;
    color:#333;
    text-decoration:none;
    border-left:4px solid transparent;
        }
        .menu a:hover {
             background:#f0f4ff;
    border-left:4px solid #2a5298;
    color:#2a5298;
        }
        .content {
            margin-left: 240px;
            padding: 20px;
             

        }
        .content h2 {
            color:#2a5298;
        }
    </style>
</head>

<body>

<div class="header">Smart Library Admin Dashboard</div>

<div class="menu">
    <h3>Admin</h3>
    <a href="admindash.php">Dashboard</a>
    <a href="adminpro.php">My Profile</a>
    <a href="manage_librarian.php">Manage Librarians</a>
    <a href="add_librarian.php">Add Librarian</a>
    <a href="userrecords.php">Users Records</a>
    <a href="reports.php">Reports</a>
    <a href="setfine.php">Set Fine ₹</a>
    <a href="change_password.php">Change Password</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h2>Welcome Admin!</h2>
    <p>You can manage the entire library system from this panel.</p>

<img src="image1.jpeg" alt="Library Image" style="width:84%;margin-top:20px;border-radius:8px;
height:500px;margin-left:50px;">
</div>
</body>
</html>