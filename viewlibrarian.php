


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
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM register WHERE id='$id' AND role='librarian'");
    header("Location: manage_librarians.php");
}

$result = mysqli_query($conn, "SELECT * FROM register WHERE role='librarian'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Librarians</title>
    <style>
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
        }
        th, td {
            border: 1px solid #555;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #333;
            color: white;
        }
        a {
            text-decoration: none;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <dic class="topbar">Smart Library System</div>

<h2>Manage Librarians</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>DOB</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['dob']; ?></td>
            <td>
                <a href="edit_librarian.php?id=<?= $row['id']; ?>">Edit</a>
                <a href="manage_librarians.php?delete=<?= $row['id']; ?>" onclick="return confirm('Delete librarian?')">Delete</a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>