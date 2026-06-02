<?php
session_start();

/* Only admin */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "library");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* Get selected date */
if (isset($_GET['report_date']) && $_GET['report_date'] != "") {
    $selected_date = $_GET['report_date'];
} else {
    $selected_date = date("Y-m-d"); // default today
}

/* Issued Books */
$issued_sql = "
    SELECT t.*, u.name, b.title
    FROM transactions t
    LEFT JOIN register u ON u.email = t.user_email
    LEFT JOIN books b ON b.book_id = t.book_id
    WHERE DATE(t.issue_date) = '$selected_date'
    ORDER BY t.issue_date DESC
";
$issued_result = mysqli_query($conn, $issued_sql);

/* Returned Books */
$returned_sql = "
    SELECT t.*, u.name, b.title
    FROM transactions t
    LEFT JOIN register u ON u.email = t.user_email
    LEFT JOIN books b ON b.book_id = t.book_id
    WHERE DATE(t.return_date) = '$selected_date'
    ORDER BY t.return_date DESC
";
$returned_result = mysqli_query($conn, $returned_sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Date Wise Report</title>
<style>
body{
    font-family: Arial;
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
}
table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:30px;
    background:#fff;
}
th,td{
    border:1px solid #ccc;
    padding:8px;
    text-align:center;
}
th{
    background:#2a5298;
    color:white;
}
.btn{
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
}
.form-box{
    margin-bottom:20px;
}
</style>
</head>

<body>
<div class="topbar">Smart Library System</div>
<h2>📊 Transaction Report</h2>

<a href="admindash.php" class="btn">🏠 Dashboard</a>

<!-- DATE SELECTION FORM -->
<form method="GET" class="form-box">
    <label>Select Date:</label>
    <input type="date" name="report_date" value="<?= $selected_date; ?>" required>
    <button type="submit">View Report</button>
</form>

<h3>📘 Issued Books on <?= $selected_date; ?></h3>

<table>
<tr>
    <th>User Name</th>
    <th>Email</th>
    <th>Book Title</th>
    <th>Issue Date</th>
    <th>Due Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($issued_result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['name']); ?></td>
    <td><?= htmlspecialchars($row['user_email']); ?></td>
    <td><?= htmlspecialchars($row['title']); ?></td>
    <td><?= $row['issue_date']; ?></td>
    <td><?= $row['due_date']; ?></td>
</tr>
<?php } ?>

</table>

<h3>📗 Returned Books on <?= $selected_date; ?></h3>

<table>
<tr>
    <th>User Name</th>
    <th>Email</th>
    <th>Book Title</th>
    <th>Return Date</th>
    <th>Fine (₹)</th>
</tr>

<?php while($row = mysqli_fetch_assoc($returned_result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['name']); ?></td>
    <td><?= htmlspecialchars($row['user_email']); ?></td>
    <td><?= htmlspecialchars($row['title']); ?></td>
    <td><?= $row['return_date']; ?></td>
    <td><?= number_format($row['fine'],2); ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>