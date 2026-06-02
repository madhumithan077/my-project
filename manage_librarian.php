<?php
session_start();

// Only admin allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Delete librarian
if (isset($_GET['delete'])) {
    $email = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM register WHERE email='$email' AND role='librarian'");
    header("Location: manage_librarian.php");
}

$result = mysqli_query($conn, "SELECT * FROM register WHERE role='librarian'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Librarians</title>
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
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px;
            justify-content:center;
            background:white;
        }
        th, td {
            border: 1px solid #555;
            padding: 10px;
            text-align: left;
        } 
        th {
            background:#2a5298;
            color: white;
        }
        a {
            text-decoration: none;
            margin-right: 10px;
        }
        h2{
            color:#2a5298;
        }
    </style>
</head>
<body>
    <div class="topbar">Smart Library System</div>
    <center>

<h2>Manage Librarians</h2>

<br><a href="admindash.php" style="
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">
🏠 Dashboard
</a>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th> 
        
        <th>DOB</th>
        <th>Phone No</th>
        <th colspan=3>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            
            <td><?= $row['dob']; ?></td>
            <td><?=$row['pno'];?></td>

        
              <td colspan=1>  <a href="manage_librarian.php?delete=<?= $row['email']; ?>" onclick="return confirm('Delete librarian?')">Delete</a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>