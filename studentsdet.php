<?php
session_start();
if ($_SESSION['role'] === 'admin') {
    $dashboard = 'admindash.php';
} elseif ($_SESSION['role'] === 'librarian') {
    $dashboard = 'libdash.php';
} else {
    $dashboard = 'student_dashboard.php';
}
$conn = mysqli_connect("localhost","root","","library");

// only admin allowed
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn,
    "SELECT name, email, dob,pno  FROM register where role='user'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Students</title>
<style>
    body{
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
h2{
    color:#2a5298;
    margin-left:2%;
}
table {
    border-collapse: collapse;
    width: 80%;
    background:white;
}
th, td {
    border: 1px solid #555;
    padding: 10px;
}
th {
    background:#2a5298;
    color: white;
}
</style>
</head>
<div class="topbar">Smart Library System</div>
<body><center><div class="card">

<h2>Registered Users</h2>
<br><a href="<?= $dashboard; ?>" style="
    display:inline-block;
    margin-bottom:15px;
    margin-left:2%;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">
🏠 Dashboard
</a>

<center><table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>DOB</th>
    <th>Phone No</th>

    
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['dob']; ?></td>
    <td><?=$row['pno'];?></td>
</tr>
<?php } ?>

</table>
</center>
</body>
</html>