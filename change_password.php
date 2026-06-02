<?php
session_start();

// User must be logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "library");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$msg = "";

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
    <title>Change Password</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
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
        .box {
            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;                      
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input,button {
            width: 95%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
             display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background: #2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
    width:100%

        }
        .msg {
            margin-top: 10px;
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>
<div class="topbar">Smart Library System</div>
<div class="box">
    
    <h2>Change Password</h2>


    <form method="POST">
        <input type="password" name="old_password" placeholder="Old Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
        <button type="submit" name="change">Change Password</button>
    </form>


    <?php if ($msg) echo "<div class='msg'>$msg</div>"; ?>
   <br> <center><a href="admindash.php" style="
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background: #2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
    

">
🏠 Dashboard
</a><br></center>
</div>


</body>
</html>