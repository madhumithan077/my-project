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
       background: #f2f6fa;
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
h2{
    color:#2a5298;
}
</style>
</head>

<body>

<center><h2>Users List</h2></center>
<br>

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
<a href="<?= $dashboard; ?>" style="
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">🏠 Dashboard
</a>
</center>
</body>
</html>