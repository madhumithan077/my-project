<?php
session_start();

/* Only librarian allowed */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'librarian') {
    header("Location: login.php");
    exit();
}

/* Dashboard link */
$dashboard = ($_SESSION['role'] === 'admin')
    ? 'admindash.php'
    : 'libdash.php';

$conn = mysqli_connect("localhost", "root", "", "library");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$msg = "";
$preview_msg = "";
$fine_preview = 0;
$selected_id = "";

/* -------- PREVIEW FINE -------- */
if (isset($_POST['preview'])) {

    $selected_id = $_POST['id'];
    $today = date('Y-m-d');

    $q = $conn->prepare("
        SELECT due_date, fine
        FROM transactions
        WHERE id = ? AND status = 'issued'
    ");
    $q->bind_param("i", $selected_id);
    $q->execute();
    $res = $q->get_result();

    if ($row = $res->fetch_assoc()) {

        $due_date = $row['due_date'];

        // SYSTEM FINE PER DAY (no new column, no new table)
        $fine_per_day=$row['fine'];

        if ($today > $due_date) {
            $days_late = floor(
                (strtotime($today) - strtotime($due_date)) / (60 * 60 * 24)
            );

            if ($days_late < 0) $days_late = 0;

            $fine_preview = $days_late * $fine_per_day;
            $preview_msg = "⚠ Fine till today: $days_late x ₹$fine_per_day = ₹$fine_preview";
        } else {
            $preview_msg = "✅ No fine till today.";
        }
    }
}

/* -------- CONFIRM RETURN -------- */
if (isset($_POST['return'])) {

    $id = $_POST['id'];
    $today = date('Y-m-d');

    $get = $conn->prepare("
        SELECT book_id, due_date,fine
        FROM transactions
        WHERE id = ? AND status = 'issued'
    ");
    $get->bind_param("i", $id);
    $get->execute();
    $res = $get->get_result();

    if ($row = $res->fetch_assoc()) {

        $book_id = $row['book_id'];
        $due_date = $row['due_date'];

        // SYSTEM FINE PER DAY
        $fine_per_day = $row['fine'];
        $fine_total = 0;

        if ($today > $due_date) {
            $days_late = floor(
                (strtotime($today) - strtotime($due_date)) / (60 * 60 * 24)
            );

            if ($days_late < 0) $days_late = 0;

            $fine_total = $days_late * $fine_per_day;
        }

        /* Update transaction */
        $upd = $conn->prepare("
            UPDATE transactions
            SET return_date = ?, fine = ?, status = 'returned'
            WHERE id = ?
        ");
        $upd->bind_param("sdi", $today, $fine_total, $id);
        $upd->execute();

        /* Increase available copies */
        $book = $conn->prepare("
            UPDATE books
            SET avail_copies = avail_copies + 1
            WHERE book_id = ?
        ");
        $book->bind_param("s", $book_id);
        $book->execute();

        $msg = "✅ Book returned successfully. Fine: ₹$fine_total";
    } else {
        $msg = "❌ Invalid record.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Return Book</title>
<style>
body{background:#f2f6fa;font-family:Arial;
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
    width:520px;
    margin:40px auto;
    padding:20px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
h2{color: #2a5298;
text-align:center;}
label{font-weight:bold;margin-top:10px;display:block;}
select,button{
    width:100%;
    padding:8px;
    margin-top:5px;
}
.preview{color:#d35400;margin-top:10px;}
.msg{color:green;margin-top:10px;}
button{
    background:#2a5298;
    color:white;
    border:none;
    cursor:pointer;
}
.secondary{
    background:#555;
}
</style>
</head>

<body>
    <div class="topbar">Smart Library System</div>

<div class="card">
<h2>Return Book</h2>

<?php if ($msg) echo "<div class='msg'>$msg</div>"; ?>
<?php if ($preview_msg) echo "<div class='preview'>$preview_msg</div>"; ?>

<form method="POST">

<label>Issued Books</label>
<select name="id" required>
<option value="">Select</option>
<?php
$q = $conn->query("
    SELECT t.id, r.name, b.title
    FROM transactions t
    JOIN register r ON t.user_email = r.email
    JOIN books b ON t.book_id = b.book_id
    WHERE t.status='issued'
");

while ($row = $q->fetch_assoc()) {
    $sel = ($row['id'] == $selected_id) ? "selected" : "";
    echo "<option value='{$row['id']}' $sel>
            {$row['name']} - {$row['title']}
          </option>";
}
?>
</select>

<button type="submit" name="preview" class="secondary">Preview Fine</button>
<button type="submit" name="return">Confirm Return</button>
<br>
<br>
<center>
<a href="<?= $dashboard ?>" style="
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