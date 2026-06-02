<?php
$conn = mysqli_connect("localhost","root","","library");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Entry Records</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
margin:0;
}
.topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
}
.container{
    background:#fff;
    width:100%;
    margin:40px auto;
    padding:25px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    top:0;

}

h2{
text-align:center;
color:#2a5298;
}

input{
padding:8px;
margin:10px;
}

button{
padding:8px 15px;
background:#2a5298;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
border:1px solid #ccc;
padding:10px;
text-align:center;
}

th{
background:#2a5298;
color:white;
}

</style>

</head>

<body>
    <div class="topbar">Smart Library System</div>

<div class="container">

<h2>User Entry Records</h2>
<a href="admindash.php" style="
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">
🏠 Dashboard
</a><br>
<form method="post">

Search by Date:
<input type="date" name="date" required>

<button type="submit" name="search">Search</button>

</form>

<?php

if(isset($_POST['search']))
{
$date = $_POST['date'];

$sql = "SELECT * FROM entry_log WHERE entry_date='$date'";
$result = mysqli_query($conn,$sql);

echo "<table>";
echo "<tr>
<th>ID</th>
<th>User Email</th>
<th>Entry Date</th>
<th>Entry Time</th>
<th>Exit Time</th>
</tr>";

while($row = mysqli_fetch_assoc($result))
{
echo "<tr>";
echo "<td>".$row['uid']."</td>";
echo "<td>".$row['user_email']."</td>";
echo "<td>".$row['entry_date']."</td>";
echo "<td>".$row['entry_time']."</td>";
echo "<td>".$row['exit_time']."</td>";
echo "</tr>";
}

echo "</table>";
}

?>

</div>

</body>
</html>