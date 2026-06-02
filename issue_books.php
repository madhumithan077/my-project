<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'librarian') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","library");
if (!$conn) {
    die("Database connection failed");
}

$msg = "";

if (isset($_POST['issue'])) {
    $user_email = $_POST['user_email'];
    $book_id    = $_POST['book_id'];
    $issue_date = $_POST['issue_date'];
    $due_date   = $_POST['due_date'];
    $fine_q=mysqli_query($conn,"select fine from transactions limit 1");
    $fine_row=mysqli_fetch_assoc($fine_q);
    $fine=$fine_row ? $fine_row['fine']:0;

    $stmt = $conn->prepare(
        "INSERT INTO transactions (user_email, book_id, issue_date, due_date,fine)
         VALUES (?,?,?,?,?)"
    );
    $stmt->bind_param("ssssd",$user_email,$book_id,$issue_date,$due_date,$fine);

    if ($stmt->execute()) {
        $upd = $conn->prepare(
            "UPDATE books SET avail_copies = avail_copies - 1 
             WHERE book_id = ? AND avail_copies > 0"
        );
        $upd->bind_param("s",$book_id);
        $upd->execute();

        $msg = "Book issued successfully!";
    } else {
        $msg = "Error issuing book";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Issue Book</title>

<style>
body{background:#f2f6fa;font-family:Segoe UI;
margin:0;}
.topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
}
h2{
    color:#2a5298;}
.card{
    width:500px;
    background:#fff;
    margin:40px auto;
    padding:25px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,.15);
}
label{font-weight:600;margin-top:12px;display:block;}
input,select{
    width:100%;
    padding:8px;
    margin-top:6px;
}
button{
    margin-top:15px;
    width:100%;
    padding:10px;
    background:#2a5298;
    color:#fff;
    border:none;
}
.msg{color:green;margin-bottom:10px;}
</style>

<script>
function setDueDate(){
    let issue = document.getElementById("issue_date").value;
    if(!issue) return;

    let d = new Date(issue);
    d.setDate(d.getDate()+15);

    let y = d.getFullYear();
    let m = String(d.getMonth()+1).padStart(2,'0');
    let day = String(d.getDate()).padStart(2,'0');

    document.getElementById("due_date").value = `${y}-${m}-${day}`;
}
</script>

</head>
<body>
<div class="topbar">Smart Library System</div>
<div class="card">
<h2>Issue Book</h2>

<?php if($msg) echo "<div class='msg'>$msg</div>"; ?>

<form method="POST">

<label>User Email</label>
<select name="user_email" required>
    <option value="">Select User</option>
    <?php
    $students = $conn->query("SELECT email,name FROM register WHERE role='user'");
    while($s = $students->fetch_assoc()){
        echo "<option value='{$s['email']}'>{$s['name']} ({$s['email']})</option>";
    }
    ?>
</select>

<label>Select Book</label>
<select name="book_id" required>
    <option value="">Select Book</option>
    <?php
    $books = $conn->query("SELECT book_id,title FROM books WHERE avail_copies > 0");
    while($b = $books->fetch_assoc()){
        echo "<option value='{$b['book_id']}'>{$b['title']} (ID: {$b['book_id']})</option>";
    }
    ?>
</select>

<label>Issue Date</label>
<input type="date" name="issue_date" id="issue_date" onchange="setDueDate()" required>

<label>Due Date</label>
<input type="date" name="due_date" id="due_date" readonly>

<button type="submit" name="issue">Issue Book</button><br><br>
<center>
<a href="libdash.php" style="
    display:inline-block;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;">
🏠 Dashboard
</a>
</center>

</form>
</div>

</body>
</html>