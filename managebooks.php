
<?php
session_start();


if ($_SESSION['role'] === 'admin') {
    $dashboard = 'admindash.php';
} elseif ($_SESSION['role'] === 'librarian') {
    $dashboard = 'libdash.php';
} else {
    $dashboard = 'student_dashboard.php';
}
$search="";
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","library");
 if (isset($_GET['delete'])) {
    $book_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM books WHERE book_id='$book_id'");
    header("Location:managebooks.php");

 }
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
   


    $sql = "
        SELECT b.*, COUNT(t.id) AS issued_count 
        FROM books b
        LEFT JOIN transactions t 
            ON b.book_id = t.book_id 
            AND t.return_date IS NULL
        WHERE b.book_id LIKE '%$search%'
           OR b.title LIKE '%$search%'
           OR b.author LIKE '%$search%'
        GROUP BY b.book_id
    ";
} else {
    $sql = "
        SELECT b.*, COUNT(t.id) AS issued_count 
        FROM books b
        LEFT JOIN transactions t 
            ON b.book_id = t.book_id 
            AND t.return_date IS NULL
        GROUP BY b.book_id
    ";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Books</title>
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
    }
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #aaa;
    padding: 8px;
}
th {
    background: #2a5298;
    color: white;
}
</style>
</head>

<body>
    <div class="topbar">Smart Library System</div>

<h2>Manage Books</h2>
<form method="get" style="margin-bottom:15px;">
    <input type="text" name="search" placeholder="Search by ID/Title/Author" value="<?php echo isset($_GET['search'])? $_GET['search']: '';?>" style="padding:6px;width:250px;">
    <button type="submit">Search</button></form>
    <a href="<?= $dashboard; ?>" style="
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
    
<a href="add_book.php">➕ Add Book</a><br><br>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
      <th>Published year</th>
    <th>Rack No</th>
    <th>Row No</th>
    <th>Total</th>
    <th>Available</th>
    <th colspan=2>Action</th>
</tr>

<?php while($b = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $b['book_id']; ?></td>
    <td><?= $b['title']; ?></td>
    <td><?= $b['author']; ?></td>
    <td><?= $b['category']; ?></td>
    <td><?= $b['year']; ?></td>
    <td><?= $b['rack_no']; ?></td>
    <td><?= $b['row_no']; ?></td>
    <td><?= $b['total_copies']; ?></td>
    <td><?= $b['total_copies']-$b['issued_count']; ?></td>
    <td>
        <a href="edit_book.php?id=<?= $b['book_id']; ?>">Edit</a>
         <td colspan=1>  <a href="managebooks.php?delete=<?= $b['book_id']; ?>" onclick="return confirm('Delete book?')">Delete</a>
            </td>
 
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>