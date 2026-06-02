<?php
session_start();
$msg="";
// Only students allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","library");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['updateProfile'])){
    $newName = $_POST['name'];
    $newDob = $_POST['dob'];
    $newPno = $_POST['pno'];

    mysqli_query($conn, "UPDATE register SET name='$newName', dob='$newDob', pno='$newPno' WHERE email='{$_SESSION['email']}'");
    $msg = "Profile updated successfully!";
    header("Location: studentdash.php"); // reload to view updated profile
    exit();
}
$email=$_SESSION['email'];
$today=date('Y-m-d');
$notify_date=date('Y-m-d',strtotime('+3 days'));
$notifications=mysqli_query($conn,"select b.title,t.due_date from transactions t 
join books b on t.book_id=b.book_id where t.user_email='$email'
and t.status='issued' and t.due_date between '$today' and '$notify_date'");
$query="select * from register where email='$email' and role='user' limit 1";
$result=mysqli_query($conn,$query);
$student=mysqli_fetch_assoc($result);
if(mysqli_num_rows($notifications)>0){
    echo "<div class='notification-box'>";
    while($note=mysqli_fetch_assoc($notifications)){
    echo "Reminder:Book
<b>{$note['title']}</b> is due on <b>{$note['due_date']}</b>.<br>";
}
echo "</div>";}
if (isset($_POST['change'])) {
    $email = $_SESSION['email'];
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Get current password hash
    $result = mysqli_query($conn, "SELECT password FROM register WHERE email='$email'");
    $row = mysqli_fetch_assoc($result);

    // Verify old password
    if (!password_verify($old_password, $row['password'])) {
        $msg = "Old password is incorrect!";
    }
    // Check new & confirm password
    elseif ($new_password !== $confirm_password) {
        $msg = "New passwords do not match!";
    }
    else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE register SET password='$hashed' WHERE email='$email'");
        $msg = "Password changed successfully!";
    }
}


?>


<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e1c7d7ff; margin: 0; }
        .header { background: #a8579eff; color: white; padding: 20px;width:100%; text-align: center; font-size: 24px;}
        .container { display: flex; flex-wrap: wrap; justify-content: center; margin: 30px; gap: 20px; }
        .card {
            background: white;
            width: 220px;
            height: 120px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.2); }
        h2{color: #a4378eff}
        .card h3 { margin: 0; color: #9e418bff; }
        .content { max-width: 900px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
       .table-container{
        max-height:300px;overflow-y:auto;border:1px solid #ccc;
       } table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #aa4986ff; color: white; }
        input[type="text"] { width: 100%; padding: 8px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc; }
        label { font-weight: bold; }
        input[type="submit"] { padding: 8px 15px; border-radius: 4px; border: none; background: #9b3a91ff; color: white; cursor: pointer; }

       input[type="submit"]:hover { background: #9b3a91ff; }
       .btn{background:#9b3a91ff;padding: 8px 15px; border-radius: 4px; border: none; background: #9b3a91ff; color: white; cursor: pointer; }
        .notification-box{
            background: #f5f7ec;
            padding:12px 20px;
            border-radius:8px;
            box-shadow:0px 2px 10px rgba(0,0,0,,0.2);
            z-index:999;
            font-weight:bold;
            position:fixed;
            top:1px;
            left:20px;
            color: #ee2323;
            max-width:350px;
        }
    </style>
</head>
<body style="
background-image:url('image3.jpeg');
background-size: cover;
background-position:center;
background-repeat:no-repeat;
background-attachment:fixed;">
<div class="header">Smart Library - User Dashboard</div>

<div class="container">
    <div class="card" onclick="loadModule('profile')"><h3>View Profile</h3></div>
    <div class="card" onclick="loadModule('books')"><h3>View Books</h3></div>
    <div class="card" onclick="loadModule('issued')"><h3>My Issued Books</h3></div>
    <div class="card" onclick="loadModule('password')"><h3>Change Password</h3></div>
    <div class="card" onclick="loadModule('logout')"><h3>Logout</h3></div>
</div>

<div class="content" id="content">
    <?php if (!empty($msg)){ ?>
    <p style="color:green;"<b><?=$msg ?></b></p>
    <?php }?>
    <h2>Welcome! <?php echo $student['name']; ?></h2>
    <p>Click any module above to see details here.</p>
</div>

<script>
function loadModule(module) {
    let content = document.getElementById('content');

    if(module === 'profile') {
    content.innerHTML = `<?php
        $email = $_SESSION['email'];
        $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name,email,dob,pno FROM register WHERE email='$email'"));
    ?>
    <div id="profileView">
        <h2>My Profile</h2>
        <p><b>Name:</b> <span id="nameText"><?= $data['name'] ?></span></p>
        <p><b>Email:</b> <?= $data['email'] ?></p>
        <p><b>Date of Birth:</b> <span id="dobText"><?= $data['dob'] ?></span></p>
        <p><b>Phone No:</b> <span id="pnoText"><?= $data['pno'] ?></span></p>
        <button id="editBtn" class="btn">Edit</button>
    </div>`;
    
    // Add JS for edit functionality
    const script = document.createElement('script');
    script.textContent = `
        document.getElementById("editBtn").addEventListener("click", function() {
            let name = document.getElementById("nameText").innerText;
            let dob = document.getElementById("dobText").innerText;
            let pno = document.getElementById("pnoText").innerText;

            document.getElementById("profileView").innerHTML = \`
                <h2>Edit Profile</h2>
                <form method="POST" id="editForm">
                    <label>Name:</label>
                    <input type="text" name="name" value="\${name}" required><br><br>
                    <label>Date of Birth:</label>
                    <input type="date" name="dob" value="\${dob}" required><br><br>
                    <label>Phone No:</label>
                    <input type="text" name="pno" value="\${pno}" required><br><br>
                    <input type="submit" name="updateProfile" value="Save Changes">
                    <button type="button" id="cancelBtn" class="btn">Cancel</button>
                </form>
            \`;

            document.getElementById("cancelBtn").addEventListener("click", function() {
                location.reload(); // revert to view mode
            });
        });
    `;
    document.body.appendChild(script);
}

        else if(module === 'books') {
    
    content.innerHTML = `<?php
            $books = mysqli_query($conn,"SELECT * FROM books");
            echo "<h2>All Books</h2>";
            echo "<input type='text' id='bookSearch' placeholder='Search books...'>";
            echo "<div class='table-container'><table id='booksTable'><thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Year</th><th>Rack No</th><th>Row No</th><th>Total</th><th>Available</th></tr></thead><tbody>";
            while($b=mysqli_fetch_assoc($books)){
                $issued = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as i FROM transactions WHERE book_id='{$b['book_id']}' AND status='issued'"))['i'];
                $avail = $b['total_copies']-$issued;
                echo "<tr><td>{$b['title']}</td><td>{$b['author']}</td><td>{$b['category']}</td><td>{$b['year']}</td><td>{$b['rack_no']}</td><td>{$b['row_no']}</td><td>{$b['total_copies']}</td><td>{$avail}</td></tr>";
            }
            echo "</tbody></table></div>";
        ?>`;

    
// Add search functionality
        const script = document.createElement('script');
        script.textContent = `
            document.getElementById("bookSearch").addEventListener("keyup", function() {
                const filter = this.value.toLowerCase();
                const rows = document.querySelectorAll("#booksTable tbody tr");
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? "" : "none";
                });
            });
        `;
        document.body.appendChild(script);
    }
    else if(module === 'issued') {
    content.innerHTML = `<?php
        $email = $_SESSION['email'];
        $today = date('Y-m-d');

        $trans = mysqli_query($conn,"
            SELECT b.title, t.issue_date, t.due_date, t.return_date, t.status, t.fine
            FROM transactions t
            JOIN books b ON t.book_id = b.book_id
            WHERE t.user_email = '$email'
            ORDER BY t.issue_date DESC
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

        while ($t = mysqli_fetch_assoc($trans)) {
            $fine_display = '';
            
            if ($t['status'] === 'issued') {
                $due = strtotime($t['due_date']);
                $now = strtotime(date('Y-m-d'));
                $days_late = max(0, floor(($now - $due)/(60*60*24)));

                if ($days_late > 0) {
                    $fine_display = $days_late . " × ₹" . $t['fine'] . " = ₹" . ($days_late * $t['fine']);
                } else {
                    $fine_display = "No Fine";
                }
            } else { // returned
                $fine_display = ($t['fine'] > 0) ? "₹" . number_format($t['fine'], 2) : "No Fine";
            }

            echo "<tr>
                <td>{$t['title']}</td>
                <td>{$t['issue_date']}</td>
                <td>{$t['due_date']}</td>
                <td>".($t['return_date'] ?: '-')."</td>
                <td>{$fine_display}</td>
                <td>{$t['status']}</td>
            </tr>";
        }

        echo "</table>";
    ?>`;
}
    else if(module === 'password') {
        content.innerHTML = `<h2>Change Password</h2>
            <form method='POST' action="">
                <label>Old Password:</label>
                <input type='password' name='old_password' required><br><br>
                <label>New Password:</label>
                <input type='password' name='new_password' required><br><br>
                <label>Confirm Password:</label>
                <input type='password' name='confirm_password' required><br><br>
                <input type='submit' value='Change Password' name='change'>
                                                                                                                                                
            </form>`;
    }
    else if(module === 'logout') {
        window.location='logout.php';
    }

}
</script>


</body>
</html>