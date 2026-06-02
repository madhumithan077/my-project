<?php
session_start();
$conn=mysqli_connect("localhost","root","","library");
if(!$conn){
    die("Connection failed:".mysqli_connect_error());
}
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'librarian') {
    header("Location: login.php");
    exit;
}
$email=$_SESSION['email'];
$query="select * from register where email='$email' and role='librarian' limit 1";
$result=mysqli_query($conn,$query);
$librarian=mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Librarian Dashboard</title>

<style>
body{
    margin:0;
    font-family: "Segoe UI", Tahoma, sans-serif;
    background:#f2f6fa;
}

/* Top bar */
.topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    padding:15px 25px;
    font-size:22px;
}

/* Sidebar */
.sidebar{
    width:240px;
    background:#ffffff;
    height:100vh;
    position:fixed;
    box-shadow:2px 0 10px rgba(0,0,0,0.1);
}

.sidebar h3{
    text-align:center;
    padding:20px 0;
    color:#2a5298;
    border-bottom:1px solid #eee;
}

.sidebar a{
    display:block;
    padding:14px 20px;
    color:#333;
    text-decoration:none;
    border-left:4px solid transparent;
}

.sidebar a:hover{
    background:#f0f4ff;
    border-left:4px solid #2a5298;
    color:#2a5298;
}

/* Content */
.content{
    margin-left:260px;
    padding:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);

}

.card h2{
    color:#2a5298;
}
</style>

</head>
<body>

<div class="topbar">
    Smart Library – Librarian Panel
</div>

<div class="sidebar">
    <h3>Librarian</h3>
    <a href="libdash.php">Dashboard</a>
    <a href="libpro.php">Profile</a>
    <a href="addstudents.php">Register Users</a>
    <a href="studentsdet.php">View Users</a>
    <a href="userentry.php">User Enter</a>
    <a href="managebooks.php">Manage Books</a>
    <a href="issue_books.php">Issue Books</a>
    <a href="return_books.php">Return Books</a>
    <a href="issue_records.php">Issue Records</a>
    <a href="libpwd.php">Change Password</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <div class="card">
        <h2>Welcome ,<?php echo $librarian['name'];?>👋</h2>
        
        <p>
            You can manage books, students, and issue records from this dashboard.
            This panel is designed for daily library operations.
        </p>
         <img src="image2.jpeg" alt="Library Image" style="width:90%;margin-top:20px
         border-radius:8px;
height:420px;margin-left:70px;">
    </div>
</div>

</body>
</html>