<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","library");
if (!$conn) die("DB Error");

$msg ="";

if (isset($_POST['save'])) {
    $fine = $_POST['fine'];

    // Apply fine per day to all issued books
    $stmt = $conn->prepare("
        UPDATE transactions 
        SET fine = ? 

    ");
    $stmt->bind_param("d",$fine);
    $stmt->execute();
if($stmt->affected_rows>=0){


    $msg = "✅ Fine per day updated to ₹$fine";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Set Fine</title>
<style>
body{background:#f2f6fa;
font-family:Arial;
margin:0;}
.topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
}
.card{
    background:#fff;
    width:400px;
    margin:60px auto;
    padding:25px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}
h2{color:#2a5298;text-align:center;}
label{font-weight:bold;}
input,button{
    width:95%;
    padding:8px;
    margin-top:10px;
}
button{
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
    width:100%;
}
.msg{color:green;margin-top:10px;text-align:center;}
</style>
</head>

<body>
    <div class="topbar">Smart Library System</div>

<div class="card">
<h2>Set Fine Per Day</h2>

<?php if($msg) echo "<div class='msg'>$msg</div>"; ?>

<form method="POST">
    <label>Fine Amount (₹ per day)</label>
    <input type="number" name="fine" step="0.01" required>

    <button type="submit" name="save">Save Fine</button><br>
    <br><center><a href="admindash.php" style="
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">
🏠 Dashboard
</a></center>
</form>
</div>

</body>
</html>