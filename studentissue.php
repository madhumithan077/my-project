<?php
session_start();
$conn = mysqli_connect("localhost","root","","library");

$email = $_SESSION['email'];
$today = date('Y-m-d');

$q = mysqli_query($conn,"
    SELECT b.title,
           t.issue_date,
           t.due_date,
           t.return_date,
           t.status,
           t.fine
    FROM transactions t
    JOIN books b ON t.book_id = b.book_id
    WHERE t.user_email='$email'
");

echo "<h2>My Issued Books</h2>";
echo "<table>
<tr>
<th>Title</th>
<th>Issue Date</th>
<th>Due Date</th>
<th>Return Date</th>
<th>Fine</th>
<th>Status</th>
</tr>";

while($t = mysqli_fetch_assoc($q)){

    if($t['status']=='issued' && $today > $t['due_date']){
        $days = floor((strtotime($today) - strtotime($t['due_date'])) / 86400);
        $fine_display = "₹".($days * $t['fine']);
    }
    elseif($t['status']=='returned' && $t['fine'] > 0){
        $fine_display = "₹".$t['fine'];
    }
    else{
        $fine_display = "No Fine";
    }

    echo "<tr>
        <td>{$t['title']}</td>
        <td>{$t['issue_date']}</td>
        <td>{$t['due_date']}</td>
        <td>".($t['return_date'] ?: '-')."</td>
        <td>$fine_display</td>
        <td>{$t['status']}</td>
    </tr>";
}

echo "</table>";
?>