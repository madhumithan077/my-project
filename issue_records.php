<?php
session_start();

/* Only librarian or admin can view */
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['librarian', 'admin'])) {
    header("Location: login.php");
    exit();
}

/* Dashboard link */
if ($_SESSION['role'] === 'admin') {
    $dashboard = 'admindash.php';
} else {
    $dashboard = 'libdash.php';
}

/* DB connection */
$conn = mysqli_connect("localhost", "root", "", "library");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$search = "";

/* Search Logic */
if (isset($_GET['search']) && $_GET['search'] != "") {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "
        SELECT 
            t.id,
            t.user_email,
            u.name AS user_name,
            t.book_id,
            b.title AS book_title,
            t.issue_date,
            t.due_date,
            t.return_date,
            CAST(t.fine AS DECIMAL(10,2)) AS total_fine,
            t.status
        FROM transactions t
        LEFT JOIN register u ON u.email = t.user_email
        LEFT JOIN books b ON b.book_id = t.book_id
        WHERE 
            u.name LIKE '%$search%' OR
            t.user_email LIKE '%$search%' OR
            b.title LIKE '%$search%' OR
            t.book_id LIKE '%$search%' OR
            t.issue_date LIKE '%$search%' OR
            t.due_date LIKE '%$search%' OR
            t.return_date LIKE '%$search%' OR
            t.status LIKE '%$search%'
        ORDER BY t.issue_date DESC
    ";

} else {

    $sql = "
        SELECT 
            t.id,
            t.user_email,
            u.name AS user_name,
            t.book_id,
            b.title AS book_title,
            t.issue_date,
            t.due_date,
            t.return_date,
            CAST(t.fine AS DECIMAL(10,2)) AS total_fine,
            t.status
        FROM transactions t
        LEFT JOIN register u ON u.email = t.user_email
        LEFT JOIN books b ON b.book_id = t.book_id
        ORDER BY t.issue_date DESC
    ";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Issue / Return Records</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background:#f2f6fa;
}
.topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
    width: 100%;
}
h2 {
    color: #2a5298;
    margin-left:2%;
}
table {
    border-collapse: collapse;
    width: 100%;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    margin-left:1%;
}
th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}
th {
    background: #2a5298;
    color: #fff;
}
tr:nth-child(even) {
    background: #f9f9f9;
}
.status-issued {
    color: #d32f2f;
    font-weight: bold;
}
.status-returned {
    color: #388e3c;
    font-weight: bold;
}
.search-box{
    margin-bottom:15px;
    margin-left:2%;
}
</style>
</head>

<body>
    <div class="topbar">Smart Library System</div>

<h2>  Issue / Return Records</h2>

<a href="<?= $dashboard; ?>" style="
    display:inline-block;
    margin-left:2%;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">
🏠 Dashboard
</a>

<!-- ✅ SEARCH BAR -->
<form method="GET" class="search-box">
    <input type="text" name="search"
        placeholder="Search by Name / Email / Book / Date / Status"
        value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>"
        style="padding:6px;width:300px;">
    <button type="submit">Search</button>
</form>

<table>
<thead>
<tr>
    <th>User Name</th>
    <th>Email</th>
    <th>Book Title</th>
    <th>Book ID</th>
    <th>Issue Date</th>
    <th>Due Date</th>
    <th>Return Date</th>
    <th>Fine (₹)</th>
    <th>Status</th>
</tr>
</thead>

<tbody>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['user_name']); ?></td>
    <td><?= htmlspecialchars($row['user_email']); ?></td>
    <td><?= htmlspecialchars($row['book_title']); ?></td>
    <td><?= htmlspecialchars($row['book_id']); ?></td>
    <td><?= $row['issue_date']; ?></td>
    <td><?= $row['due_date']; ?></td>
    <td><?= $row['return_date'] ?: '-'; ?></td>
    <td><?php $today=date("Y-m-d");
    if($row['status']=='returned'||$today>$row['due_date']){
        echo number_format((float)$row['total_fine'],2);}
        else{ echo "0.00";
        }?></td>
    <td class="<?= $row['status'] === 'issued' ? 'status-issued' : 'status-returned'; ?>">
        <?= ucfirst($row['status']); ?>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

</body>
</html>